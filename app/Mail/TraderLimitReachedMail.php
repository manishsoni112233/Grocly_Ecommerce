<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TraderLimitReachedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public int $currentTraderCount,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Grocly — Trader Registration Paused',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.trader-limit-reached',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
