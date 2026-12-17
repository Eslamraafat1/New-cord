<?php

namespace App\Http\Controllers\Api\Depuzzle;

use App\Http\Controllers\Controller;
use App\Mail\Depuzzle\LeadSubmitted;
use App\Models\Depuzzle\GameSession;
use App\Models\Depuzzle\Lead;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;

class LeadController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'full_name'    => ['required', 'string', 'min:2', 'max:120'],
            'phone_number' => ['required', 'string', 'min:6', 'max:32', 'regex:/^[+\d\s\-()]+$/'],
            'email'        => ['nullable', 'email', 'max:180'],
            'honeypot'     => ['nullable', 'max:0'],
        ]);

        $sessionId = $request->session()->get('depuzzle.game_session_id');
        if (! $sessionId) {
            return response()->json(['ok' => false, 'error' => 'Session expired.'], 410);
        }

        $gameSession = GameSession::find($sessionId);
        if (! $gameSession) {
            return response()->json(['ok' => false, 'error' => 'Session not found.'], 404);
        }

        if ($gameSession->status === GameSession::STATUS_IN_PROGRESS) {
            return response()->json(['ok' => false, 'error' => 'Finish the game first.'], 422);
        }

        if (Lead::where('game_session_id', $gameSession->id)->exists()) {
            return response()->json(['ok' => false, 'error' => 'Lead already submitted.'], 409);
        }

        $lead = Lead::create([
            'game_session_id' => $gameSession->id,
            'full_name'       => $validated['full_name'],
            'phone_number'    => $validated['phone_number'],
            'email'           => $validated['email'] ?? null,
            'reward_piece_id' => $gameSession->accepted_piece_id,
        ]);

        $notifyEmail = config('mail.depuzzle_notify')
            ?? env('DEPUZZLE_NOTIFY_EMAIL')
            ?? config('mail.from.address');

        if ($notifyEmail) {
            try {
                $lead->load(['gameSession.campaign', 'rewardPiece']);
                Mail::to($notifyEmail)->send(new LeadSubmitted($lead));
            } catch (Throwable $e) {
                report($e);
            }
        }

        return response()->json([
            'ok'   => true,
            'data' => ['lead_id' => $lead->id],
        ]);
    }
}
