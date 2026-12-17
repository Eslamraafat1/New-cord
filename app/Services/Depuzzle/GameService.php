<?php

namespace App\Services\Depuzzle;

use App\Models\Depuzzle\Attempt;
use App\Models\Depuzzle\Campaign;
use App\Models\Depuzzle\GameSession;
use App\Models\Depuzzle\Piece;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class GameService
{
    private const SESSION_KEY = 'depuzzle.game_session_id';

    public function resolveActiveCampaign(): Campaign
    {
        $campaign = Campaign::with(['activePieces', 'logoPieces'])->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            })
            ->orderByDesc('id')
            ->first();

        if (! $campaign) {
            throw new RuntimeException('No active campaign is currently running.');
        }

        if ($campaign->activePieces->count() < 3) {
            throw new RuntimeException('Active campaign must have at least 3 active pieces.');
        }

        if ($campaign->logoPieces->count() !== 3) {
            throw new RuntimeException('Active campaign must have all 3 logo pieces uploaded.');
        }

        if (! $campaign->logoPieces->firstWhere('is_missing', true)) {
            throw new RuntimeException('Active campaign must mark one logo piece as missing.');
        }

        return $campaign;
    }

    public function getOrCreateSession(Request $request): GameSession
    {
        $existingId = $request->session()->get(self::SESSION_KEY);
        if ($existingId) {
            $session = GameSession::with('campaign')->find($existingId);
            if ($session && $session->campaign && $session->campaign->is_active) {
                return $session;
            }
        }

        $campaign = $this->resolveActiveCampaign();

        $session = GameSession::create([
            'session_uuid'    => (string) Str::uuid(),
            'campaign_id'    => $campaign->id,
            'attempts_used'  => 0,
            'status'         => GameSession::STATUS_IN_PROGRESS,
            'ip_hash'        => $this->hash($request->ip() ?? ''),
            'user_agent_hash' => $this->hash((string) $request->userAgent()),
        ]);
        $session->setRelation('campaign', $campaign);

        $request->session()->put(self::SESSION_KEY, $session->id);

        return $session;
    }

    public function buildStatePayload(GameSession $session): array
    {
        $campaign = $session->campaign;

        if (! $campaign->relationLoaded('logoPieces')) {
            $campaign->load('logoPieces');
        }

        $logoPieces = $campaign->logoPieces->map(fn ($lp) => [
            'position'   => $lp->position,
            'asset_url'  => $lp->asset_url,
            'is_missing' => (bool) $lp->is_missing,
        ])->values();

        $missing = $campaign->logoPieces->firstWhere('is_missing', true);
        $missingAssetUrl = $missing?->asset_url;

        $pieceItems = $campaign->activePieces->map(fn (Piece $p) => [
            'id'    => $p->id,
            'label' => $p->label,
        ])->values();

        $pieces = $this->shuffleDistinctFromPrevious($pieceItems, $campaign->id);

        return [
            'session_uuid'        => $session->session_uuid,
            'status'              => $session->status,
            'attempts_used'       => $session->attempts_used,
            'max_attempts'        => (int) $campaign->max_attempts,
            'attempts_remaining'  => $session->attemptsRemaining(),
            'logo_pieces'         => $logoPieces,
            'missing_asset_url'   => $missingAssetUrl,
            'pieces'              => $pieces,
            'pending_reward'      => $this->pendingRewardPayload($session),
            'accepted_reward'     => $this->acceptedRewardPayload($session),
            'lead_submitted'      => $session->lead()->exists(),
        ];
    }

    private function pendingRewardPayload(GameSession $session): ?array
    {
        if (! $session->isActive()) {
            return null;
        }
        $pending = $session->latestPendingAttempt();
        if (! $pending) {
            return null;
        }
        $piece = Piece::find($pending->piece_id);
        return $piece ? $piece->toRewardArray() : null;
    }

    private function acceptedRewardPayload(GameSession $session): ?array
    {
        if ($session->status !== GameSession::STATUS_ACCEPTED || ! $session->accepted_piece_id) {
            return null;
        }
        $piece = Piece::find($session->accepted_piece_id);
        return $piece ? $piece->toRewardArray() : null;
    }

    public function recordAttempt(GameSession $session, int $pieceId): array
    {
        return DB::transaction(function () use ($session, $pieceId) {
            $session = GameSession::with('campaign')->lockForUpdate()->findOrFail($session->id);

            if (! $session->isActive()) {
                throw new RuntimeException('Game session is not active.');
            }

            if ($session->attempts_used >= $session->campaign->max_attempts) {
                throw new RuntimeException('No attempts remaining.');
            }

            if ($session->latestPendingAttempt()) {
                throw new RuntimeException('An attempt is already awaiting decision.');
            }

            $piece = Piece::where('campaign_id', $session->campaign_id)
                ->where('is_active', true)
                ->where('id', $pieceId)
                ->first();

            if (! $piece) {
                throw new RuntimeException('Invalid piece selected.');
            }

            Attempt::create([
                'game_session_id'   => $session->id,
                'piece_id'          => $piece->id,
                'outcome'           => Attempt::OUTCOME_PENDING,
                'discount_snapshot' => $piece->discount_percentage,
                'bonus_snapshot'    => $piece->bonus_type,
            ]);

            return $piece->toRewardArray();
        });
    }

    public function undoLastDecision(GameSession $session): GameSession
    {
        return DB::transaction(function () use ($session) {
            $session = GameSession::with('campaign')->lockForUpdate()->findOrFail($session->id);

            if ($session->status !== GameSession::STATUS_ACCEPTED) {
                throw new RuntimeException('Cannot undo decision in current state.');
            }

            if ($session->lead()->exists()) {
                throw new RuntimeException('Cannot undo after submitting contact form.');
            }

            $lastAttempt = $session->attempts()
                ->where('outcome', Attempt::OUTCOME_ACCEPTED)
                ->latest('id')
                ->first();

            if (! $lastAttempt) {
                throw new RuntimeException('No decision to undo.');
            }

            $lastAttempt->outcome = Attempt::OUTCOME_PENDING;
            $lastAttempt->save();

            $session->attempts_used = max(0, $session->attempts_used - 1);
            $session->status = GameSession::STATUS_IN_PROGRESS;
            $session->accepted_piece_id = null;
            $session->save();

            return $session->refresh()->load(['campaign.activePieces', 'campaign.logoPieces']);
        });
    }

    public function decide(GameSession $session, string $decision): GameSession
    {
        if (! in_array($decision, ['accept', 'reject'], true)) {
            throw new RuntimeException('Invalid decision.');
        }

        return DB::transaction(function () use ($session, $decision) {
            $session = GameSession::with('campaign')->lockForUpdate()->findOrFail($session->id);

            if (! $session->isActive()) {
                throw new RuntimeException('Game session is not active.');
            }

            $attempt = $session->latestPendingAttempt();
            if (! $attempt) {
                throw new RuntimeException('No pending attempt to decide.');
            }

            $attempt->outcome = $decision === 'accept' ? Attempt::OUTCOME_ACCEPTED : Attempt::OUTCOME_REJECTED;
            $attempt->save();

            $session->attempts_used += 1;

            if ($decision === 'accept') {
                $session->status            = GameSession::STATUS_ACCEPTED;
                $session->accepted_piece_id = $attempt->piece_id;
            } elseif ($session->attempts_used >= $session->campaign->max_attempts) {
                $session->status = GameSession::STATUS_EXHAUSTED;
            }

            $session->save();

            return $session->refresh()->load(['campaign.activePieces', 'campaign.logoPieces']);
        });
    }

    private function hash(string $value): string
    {
        return hash_hmac('sha256', $value, (string) config('app.key'));
    }

    private function shuffleDistinctFromPrevious($items, int $campaignId)
    {
        $key = "depuzzle.last_order.{$campaignId}";
        $previous = session($key) ?: [];

        $shuffled = $items;
        for ($i = 0; $i < 8; $i++) {
            $shuffled = $items->shuffle()->values();
            $currentIds = $shuffled->pluck('id')->all();
            if ($currentIds !== $previous) {
                session([$key => $currentIds]);
                return $shuffled;
            }
        }

        session([$key => $shuffled->pluck('id')->all()]);
        return $shuffled;
    }
}
