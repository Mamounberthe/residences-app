<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Contrat;

class ContratSigneMail extends Mailable
{
    use Queueable, SerializesModels;

    public $contrat;
    public $urlSignature;

    /**
     * Create a new message instance.
     */
    public function __construct(Contrat $contrat)
    {
        $this->contrat = $contrat;
        $this->urlSignature = route('client.contrats.sign', $contrat->hash_verification);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Contrat de Location à Signer - ' . $this->contrat->reference,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.contrat_a_signer',
            with: [
                'contrat' => $this->contrat,
                'urlSignature' => $this->urlSignature,
                'urlVerification' => $this->contrat->verification_url,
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
        
        // Attacher le PDF du contrat s'il existe
        if ($this->contrat->chemin_pdf) {
            $attachments[] = \Illuminate\Mail\Mailables\Attachment::fromStorage($this->contrat->chemin_pdf)
                ->as('contrat_' . $this->contrat->reference . '.pdf')
                ->withMime('application/pdf');
        }
        
        return $attachments;
    }
}
