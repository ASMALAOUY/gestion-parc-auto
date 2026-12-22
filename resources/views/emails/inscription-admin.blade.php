<x-mail::message>
# Nouvelle demande d'inscription

**{{ $demandeur->name }}** souhaite accéder à l'application.

- E-mail : {{ $demandeur->email }}
- Téléphone : {{ $demandeur->telephone ?: 'non renseigné' }}

Connectez-vous puis ouvrez la page Notifications pour approuver ou refuser cette demande.

<x-mail::button :url="$url">
Ouvrir les notifications
</x-mail::button>
</x-mail::message>
