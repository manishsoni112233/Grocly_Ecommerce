<?php
// Declare namespace
namespace App\Mail;

// Import: User model
use App\Models\User;
// Import: Queueable trait for queueing mail
use Illuminate\Bus\Queueable;
// Import: Base Mailable class
use Illuminate\Mail\Mailable;
// Import: Content class for defining email view
use Illuminate\Mail\Mailables\Content;
// Import: Envelope class for defining email metadata
use Illuminate\Mail\Mailables\Envelope;
// Import: SerializesModels trait for model serialization
use Illuminate\Queue\SerializesModels;

// Mailable for trader approval notification
class TraderApprovedMail extends Mailable
{
    // Use: Queueable and SerializesModels traits
    use Queueable, SerializesModels;

    // Constructor: accept user
    public function __construct(public User $user) {}

    // Build the email envelope
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Grocly Trader Account Approved',
        );
    }

    // Define the email content (view)
    public function content(): Content
    {
        return new Content(
            view: 'emails.trader-approved',
        );
    }

    // Define email attachments (none)
    public function attachments(): array
    {
        return [];
    }
}
