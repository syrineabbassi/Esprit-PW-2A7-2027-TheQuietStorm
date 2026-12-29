# Intégration du module Sponsor et Événements

Responsable : Mahdi. Code : `modules/sponsor/` (MVC).

## Installation
1. Base vierge : importer `sql/installation_test.sql`.
   PC où la base `quietstorm_9918` existe déjà : ne rien réimporter, ouvrir `installer.php`.
   Base existante : importer `sql/migration_v10_meteo_sponsor.sql`.
2. Données de démonstration (facultatif) : importer `sql/demo_sponsor.sql`.

Le module utilise la base, les comptes et la session du projet commun.
Les comptes `sponsor.*@quietstorm.test` de la version autonome ne sont pas repris.

## Accès
- Front : menu « Événements » (`view/front/evenements/index.php`).
- Back : menu admin « Événements » (`view/back/evenements/index.php`).

## Règles métier
1. Un nouvel événement doit avoir lieu dans le futur.
2. Un événement est lié à un sponsor existant, actif à la création.
3. Un événement proposé depuis le Front reste en attente jusqu'à la décision de l'admin.
4. Le catalogue montre seulement les événements validés, à venir, d'un sponsor actif.
5. Un sponsor lié à des événements ne peut pas être supprimé.
6. Niveau (budget des événements validés) : Bronze < 1 000 DT, Argent >= 1 000 DT, Or >= 5 000 DT.

## Scénario de démonstration
1. Utilisateur : consulter le catalogue, créer un sponsor puis un événement.
2. Admin : valider l'événement.
3. Utilisateur : le retrouver dans le catalogue.
4. Tenter de supprimer le sponsor : le site refuse.

## Métiers avancés
1. Inscription avec places limitées et liste d'attente (promotion automatique après une annulation).
2. Recherche, filtres par type et sponsor, tri du catalogue.
3. Statistiques graphiques dans le Back Office.
4. Export CSV des participants (administrateur seulement).

Base existante : ouvrir `installer.php`, ou importer `sql/migration_v11_inscriptions.sql`.
