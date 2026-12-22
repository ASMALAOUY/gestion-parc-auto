<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** E-mail envoyé au conducteur quand l'administrateur traite sa demande. */
class InscriptionDecisionMail extends Mailable
{
    public function __construct(public string $nom, public bool $approuvee) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->approuvee
            ? 'Votre compte Parc Auto est activé'
            : "Votre demande d'inscription a été refusée");
    }

    public function content(): Content
    {
        return new Content(markdown: 'emails.inscription-decision', with: [
            'url' => route('login'),
        ]);
    }
}
