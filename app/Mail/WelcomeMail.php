<?php
// ──────────────────────────────────────────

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

/** Mailable for welcome emails — sent to new customers or new traders (different subject lines) */
// Definition: Mailable class for welcome emails to new customers or traders
class WelcomeMail extends Mailable
// Begin: WelcomeMail class definition
{
// Begin: class body
    // Use: Queueable and SerializesModels traits
    use Queueable, SerializesModels;

    // Method: Constructor — accept user and trader flag
    public function __construct(
    // Begin: constructor parameters
        public User $user,
        // Set: The user receiving the welcome email
        public bool $isTrader = false,
        // Set: Flag indicating if the user is a trader
    ) {}
    // End: constructor

    /** Set the subject line based on whether the recipient is a customer or trader */
    // Method: Build the email envelope with subject line
    public function envelope(): Envelope
    // Begin: envelope method signature
    {
    // Begin: envelope method body
        // Set: Determine subject line based on whether user is a trader
        $subject = $this->isTrader
        // Begin: ternary condition for subject
            ? 'Welcome to Grocly — Trader Application Received'
            : 'Welcome to Grocly — Account Created';
        // End: ternary condition for subject

        // Return: New Envelope instance with the subject
        return new Envelope(
        // Begin: new Envelope arguments
            subject: $subject,
        // End: new Envelope arguments
        );
    // End: envelope method body
    }

    /** Render the welcome email view */
    // Method: Define the email content (view)
    public function content(): Content
    // Begin: content method signature
    {
    // Begin: content method body
        // Return: New Content instance pointing to the welcome email view
        return new Content(
        // Begin: new Content arguments
            view: 'emails.welcome',
        // End: new Content arguments
        );
    // End: content method body
    }

    // Method: Define email attachments (none)
    public function attachments(): array
    // Begin: attachments method signature
    {
    // Begin: attachments method body
        // Return: Empty array — no attachments
        return [];
    // End: attachments method body
    }
// End: class body
}
