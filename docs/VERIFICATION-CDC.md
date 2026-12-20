# Vérification par rapport au cahier des charges

Chaque ligne est couverte par un test automatisé (`tests/Feature/SuiviTest.php`, `ParcTest.php`) et/ou par une vérification manuelle.

## Critères d'acceptabilité (I.4)

| Critère | Statut | Où / comment |
|---|---|---|
| Connexion sécurisée et séparation des autorisations selon le rôle | Fait | Page de connexion, middleware `role`, compte désactivé refusé (et déconnecté en cours de session), inscription publique supprimée |
| Gestion des véhicules, affectations, pannes, maintenances avec historique | Fait | Historique par véhicule, historique des affectations, intervention terminée non supprimable |
| Recherches, graphiques, notifications, exports Excel | Fait | Filtres sur véhicules / maintenances / signalements ; 4 graphiques ; cloche + page notifications ; 4 exports `.xlsx` |
| Interfaces utilisables sur ordinateur et téléphone, données validées côté serveur | Fait | Menu latéral/tiroir, onglets conducteur sur mobile ; `FormRequest` sur tous les formulaires |

## Espace administrateur (II.1.A)

| Besoin | Statut |
|---|---|
| Gestion des utilisateurs | Fait (existant, restylé) |
| Véhicules : CRUD, recherche multicritère (marque, état, disponibilité) | Fait (filtre marque ajouté) |
| Affectations : attribuer, modifier, annuler, historique | Fait (existant, restylé) |
| Maintenance : planifier, suivre, coûts, historique global | Ajouté |
| Signalements : consulter, traiter, clôturer, notifications | Ajouté |
| Tableau de bord : indicateurs, graphiques, personnalisation, export Excel | Ajouté |

## Espace conducteur (II.1.B)

| Besoin | Statut |
|---|---|
| Compte : s'authentifier, modifier ses informations autorisées | Fait (nom, e-mail, téléphone, mot de passe) |
| Consulter le véhicule affecté | Ajouté |
| Signaler une panne, suivre la prise en charge, historique | Ajouté |
| Maintenances programmées et notifications internes | Ajouté |

## Non couvert ou à décider

* Gestion multilingue (phase 5 de la planification) : interface en français uniquement.
* MySQL : SQLite par défaut dans `.env` ; le schéma fonctionne sur MySQL en changeant `DB_*`.
* E-mails (mot de passe oublié) : `MAIL_MAILER=log` par défaut.
* Rendu contrôlé sur captures (ordinateur et téléphone), pas sur tous les navigateurs.
