<?php
// ──────────────────────────────────────────

// Declare namespace
namespace App\Mail;

// Import: Order model
use App\Models\Order;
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

/** Mailable for order confirmation emails — sent after successful PayPal payment */
// Definition: Mailable class for order confirmation emails after successful payment
class OrderConfirmationMail extends Mailable
// Begin: OrderConfirmationMail class definition
{
// Begin: class body
    // Use: Queueable and SerializesModels traits
    use Queueable, SerializesModels;

    /** Load order relations and auto-load for the email view */
    // Method: Constructor — accept order and eager-load relations
    public function __construct(
    // Begin: constructor parameters
        public Order $order,
        // Set: The order instance for the confirmation email
    ) {
    // Begin: constructor body
        // Set: Eager-load order relations for the email view
        $this->order->load('items.shop', 'items.product', 'collectionSlot', 'customer');
    // End: constructor body
    }

    /** Set the email subject with the order ID */
    // Method: Build the email envelope with order ID in subject
    public function envelope(): Envelope
    // Begin: envelope method signature
    {
    // Begin: envelope method body
        // Return: New Envelope instance with order ID in subject
        return new Envelope(
        // Begin: new Envelope arguments
            subject: 'Order Confirmed — #'.$this->order->order_id,
        // End: new Envelope arguments
        );
    // End: envelope method body
    }

    /** Render the order confirmation email view */
    // Method: Define the email content (view)
    public function content(): Content
    // Begin: content method signature
    {
    // Begin: content method body
        // Return: New Content instance pointing to the order confirmation view
        return new Content(
        // Begin: new Content arguments
            view: 'emails.order-confirmation',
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
