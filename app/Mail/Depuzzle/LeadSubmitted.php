<?php

namespace App\Mail\Depuzzle;

use App\Models\Depuzzle\Lead;
use App\Support\SiteParts;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LeadSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Lead $lead) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: str_replace('{name}', $this->lead->full_name, SiteParts::email('De-Puzzle: New lead — {name}')),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.depuzzle.lead-submitted',
            with: [
                'lead'    => $this->lead,
                'reward'  => $this->lead->rewardPiece,
                'session' => $this->lead->gameSession,
            ],
        );
    }
}
