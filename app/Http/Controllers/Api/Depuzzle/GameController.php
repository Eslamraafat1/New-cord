<?php

namespace App\Http\Controllers\Api\Depuzzle;

use App\Http\Controllers\Controller;
use App\Models\Depuzzle\GameSession;
use App\Services\Depuzzle\GameService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;
use Throwable;

class GameController extends Controller
{
    public function __construct(private readonly GameService $game) {}

    public function start(Request $request): JsonResponse
    {
        try {
            $session = $this->game->getOrCreateSession($request);
            return response()->json([
                'ok'   => true,
                'data' => $this->game->buildStatePayload($session),
            ]);
        } catch (RuntimeException $e) {
            return $this->fail($e->getMessage(), 422);
        } catch (Throwable $e) {
            report($e);
            return $this->fail('Unable to start game.', 500);
        }
    }

    public function state(Request $request): JsonResponse
    {
        $session = $this->currentSession($request);
        if (! $session) {
            return response()->json(['ok' => false, 'error' => 'no_session'], 404);
        }
        return response()->json([
            'ok'   => true,
            'data' => $this->game->buildStatePayload($session),
        ]);
    }

    public function attempt(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'piece_id' => ['required', 'integer', 'min:1'],
        ]);

        $session = $this->currentSession($request);
        if (! $session) {
            return $this->fail('Session expired. Reload to start again.', 410);
        }

        try {
            $reward = $this->game->recordAttempt($session, (int) $validated['piece_id']);
            return response()->json([
                'ok'   => true,
                'data' => [
                    'reward' => $reward,
                    'state'  => $this->game->buildStatePayload($session->refresh()->load(['campaign.activePieces', 'campaign.logoPieces'])),
                ],
            ]);
        } catch (RuntimeException $e) {
            return $this->fail($e->getMessage(), 422);
        }
    }

    public function back(Request $request): JsonResponse
    {
        $session = $this->currentSession($request);
        if (! $session) {
            return $this->fail('Session expired.', 410);
        }

        try {
            $session = $this->game->undoLastDecision($session);
            return response()->json([
                'ok'   => true,
                'data' => $this->game->buildStatePayload($session),
            ]);
        } catch (RuntimeException $e) {
            return $this->fail($e->getMessage(), 422);
        }
    }

    public function decide(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'decision' => ['required', 'string', 'in:accept,reject'],
        ]);

        $session = $this->currentSession($request);
        if (! $session) {
            return $this->fail('Session expired.', 410);
        }

        try {
            $session = $this->game->decide($session, $validated['decision']);
            return response()->json([
                'ok'   => true,
                'data' => $this->game->buildStatePayload($session),
            ]);
        } catch (RuntimeException $e) {
            return $this->fail($e->getMessage(), 422);
        }
    }

    private function currentSession(Request $request): ?GameSession
    {
        $id = $request->session()->get('depuzzle.game_session_id');
        if (! $id) {
            return null;
        }
        return GameSession::with(['campaign.activePieces', 'campaign.logoPieces'])->find($id);
    }

    private function fail(string $message, int $status): JsonResponse
    {
        return response()->json(['ok' => false, 'error' => $message], $status);
    }
}
