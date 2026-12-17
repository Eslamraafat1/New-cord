<?php

namespace App\Http\Controllers\Dashboard\Depuzzle;

use App\Http\Controllers\Controller;
use App\Models\Depuzzle\Lead;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        $q = Lead::with(['gameSession.campaign', 'rewardPiece'])->orderByDesc('id');

        if ($search = $request->string('q')->toString()) {
            $q->where(function ($w) use ($search) {
                $w->where('full_name', 'like', "%{$search}%")
                    ->orWhere('phone_number', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $leads = $q->paginate(25)->withQueryString();

        return view('dashboard.depuzzle.leads.index', compact('leads'));
    }

    public function show(Lead $lead)
    {
        $lead->load(['gameSession.campaign', 'gameSession.attempts.piece', 'rewardPiece']);
        return view('dashboard.depuzzle.leads.show', compact('lead'));
    }

    public function export(Request $request): StreamedResponse
    {
        $filename = 'depuzzle-leads-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Name', 'Phone', 'Email', 'Campaign', 'Reward %', 'Bonus', 'Attempts', 'Status', 'Created']);

            Lead::with(['gameSession.campaign', 'gameSession.attempts', 'rewardPiece'])
                ->orderByDesc('id')
                ->chunk(500, function ($chunk) use ($out) {
                    foreach ($chunk as $lead) {
                        fputcsv($out, [
                            $lead->id,
                            $lead->full_name,
                            $lead->phone_number,
                            $lead->email,
                            $lead->gameSession?->campaign?->name,
                            $lead->rewardPiece?->discount_percentage,
                            $lead->rewardPiece?->bonus_type,
                            $lead->gameSession?->attempts_used,
                            $lead->gameSession?->status,
                            optional($lead->created_at)->toDateTimeString(),
                        ]);
                    }
                });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
