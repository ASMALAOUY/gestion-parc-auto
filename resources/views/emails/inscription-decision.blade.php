<x-mail::message>
# Bonjour {{ $nom }},

@if ($approuvee)
Votre demande d'inscription a été **acceptée** par le responsable du parc. Vous pouvez dès maintenant vous connecter avec votre adresse e-mail et le mot de passe choisi.

<x-mail::button :url="$url">
Se connecter
</x-mail::button>
@else
Votre demande d'inscription a été **refusée** par le responsable du parc. Pour plus d'informations, contactez-le directement.
@endif
</x-mail::message>
