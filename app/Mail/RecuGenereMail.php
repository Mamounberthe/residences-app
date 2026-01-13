<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Recu;

class RecuGenereMail extends Mailable
{
    use Queueable, SerializesModels;

    public $recu;
    public $urlVerification;

    /**
     * Create a new message instance.
     */
    public function __construct(Recu $recu)
    {
        $this->recu = $recu;
        $this->urlVerification = $recu->verification_url;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Reçu de paiement - ' . $this->recu->reference,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.recu_genere',
            with: [
                'recu' => $this->recu,
                'urlVerification' => $this->urlVerification,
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
        $attachments = [];
        
        // Attacher le PDF du reçu s'il existe
        if ($this->recu->chemin_pdf) {
            $attachments[] = \Illuminate\Mail\Mailables\Attachment::fromStorage($this->recu->chemin_pdf)
                ->as('recu_' . $this->recu->reference . '.pdf')
                ->withMime('application/pdf');
        }
        
        return $attachments;
    }
}
