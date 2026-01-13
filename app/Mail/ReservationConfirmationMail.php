<?php

namespace App\Mail;

use App\Models\Sejour;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReservationConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $sejour;
    public $subject;

    /**
     * Create a new message instance.
     */
    public function __construct(Sejour $sejour)
    {
        $this->sejour = $sejour;
        $this->subject = 'Confirmation de votre demande de réservation - GestResa';
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subject,
            from: config('app.from_address', 'noreply@gestresa.com'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.reservation-confirmation',
            with: [
                'sejour' => $this->sejour,
                'client' => $this->sejour->client,
                'logement' => $this->sejour->logement,
                'residence' => $this->sejour->logement->residence ?? null,
                'reference' => 'RES-' . str_pad($this->sejour->id, 6, '0', STR_PAD_LEFT),
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
