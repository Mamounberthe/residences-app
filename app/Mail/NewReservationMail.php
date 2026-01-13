<?php

namespace App\Mail;

use App\Models\Sejour;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewReservationMail extends Mailable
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
        $this->subject = 'Nouvelle demande de réservation - ' . $sejour->logement->reference;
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
            view: 'emails.new-reservation',
            with: [
                'sejour' => $this->sejour,
                'client' => $this->sejour->client,
                'logement' => $this->sejour->logement,
                'residence' => $this->sejour->logement->residence ?? null,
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
