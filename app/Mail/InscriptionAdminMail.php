<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** E-mail envoyé aux administrateurs : un conducteur demande à s'inscrire. */
class InscriptionAdminMail extends Mailable
{
    public function __construct(public User $demandeur) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: "Nouvelle demande d'inscription : {$this->demandeur->name}");
    }

    public function content(): Content
    {
        return new Content(markdown: 'emails.inscription-admin', with: [
            'url' => route('notifications.index'),
        ]);
    }
}
