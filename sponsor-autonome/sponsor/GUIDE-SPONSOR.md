# Module Sponsor — guide de présentation

**Idée** : un sponsor finance plusieurs événements de santé mentale (relation 1—N).
Deux entités : `sponsor` et `evenement`, avec CRUD complet en **Front Office** et en **Back Office**.

## Correspondance avec la grille d'évaluation

| Critère | Où le montrer |
|---|---|
| 1.1 CRUD 2 entités + jointures (Front & Back) | Back : `BackOffice/sponsor_liste.php`, `evenement_liste.php`. Front : `FrontOffice/sponsor_liste.php`, `evenement_liste.php`, `catalogue.php`. Jointures SQL dans `Model/Evenement.php` (`INNER JOIN`) et `Model/Sponsor.php` (`LEFT JOIN` + `GROUP BY`). |
| 1.2 Règles métier | Voir ci-dessous (5 règles simples). |
| 2.1 Validation PHP **et** JS | `helpers/validation.php` (serveur) et `assets/js/validation.js` (client). Les formulaires ont `novalidate` : pas de validation HTML5 seule. |
| 2.2 Template partagé | `View/partials/header.php` + `footer.php` + `assets/css/style.css` (commun à l'équipe). |
| 3.x Git / Project Board | À faire dans votre dépôt : une branche `feature/sponsor`, commits réguliers. |

## Règles métier (simples)

1. **Date future** : un nouvel événement doit avoir lieu dans le futur.
2. **Sponsor obligatoire** : un événement est lié à un sponsor existant ; à la création il doit être actif.
3. **Validation** : un événement proposé depuis le Front reste `en_attente` ; l'admin le **valide** ou le **refuse** (Back Office).
4. **Catalogue public** : seuls les événements `valide`, à venir, dont le sponsor est actif sont visibles.
5. **Protection** : un sponsor qui finance des événements ne peut pas être supprimé ; chaque utilisateur ne modifie que ses propres sponsors/événements.
6. **Niveau du sponsor** (calculé) : Bronze < 1 000 DT, Argent ≥ 1 000 DT, Or ≥ 5 000 DT (somme des budgets des événements validés).

## Architecture (MVC)

```
Model/        Sponsor.php, Evenement.php (requêtes PDO préparées), Account.php (connexion)
Controller/   BaseController.php (classe parente), SponsorController.php, EvenementController.php, AuthController.php (classes POO)
View/         FrontOffice/, BackOffice/, partials/ (header, footer, formulaires)
helpers/      app.php (outils), validation.php (validation PHP)
assets/       css/ (template), js/validation.js, img/
```

Chaque contrôleur reçoit `?space=front|back&action=...` :
`index` (Read) · `add` (Create) · `edit` (Update) · `delete` (Delete) · et pour les événements `show`, `mine`, `validate`, `refuse`.
Les suppressions et changements passent par POST avec jeton CSRF ; les vues échappent les données avec `e()`.

## Scénario de démonstration

1. Connexion **utilisateur** : `sponsor.user@quietstorm.test` / `SponsorDemo2026!`.
2. *Catalogue* : lecture des événements avec leur sponsor (jointure) → détail d'un événement.
3. *Mes sponsors* : créer « Mutuelle Esprit Clair » (tester une saisie invalide : messages JS puis PHP), modifier.
4. *+ Événement* : créer un événement (date passée refusée), il apparaît **En attente** ; le modifier ; en supprimer un autre.
5. Connexion **admin** : `sponsor.admin@quietstorm.test` / `SponsorDemo2026!` → *Back Office · Événements*.
6. **Valider** l'événement : il apparaît au catalogue. CRUD complet sur événements et sponsors, statistiques.
7. Tenter de supprimer un sponsor ayant des événements → refus. Voir le niveau Bronze/Argent/Or.

## Installation

- XAMPP : double-clic sur `DEMARRER-LE-MODULE.cmd` puis http://localhost:8003
- ou Apache : copier dans `htdocs`, démarrer MySQL, lancer `php install.php`, ouvrir `http://localhost/sponsor/`.

Base : `thequietstorm_sponsor` (tables `user`, `sponsor`, `evenement`).

## Métiers avancés
- Inscription avec places limitées et liste d'attente.
- Recherche, filtres et tri du catalogue.
- Statistiques graphiques dans le Back Office.
- Export CSV des participants (administrateur).

## Exécution avec Apache (XAMPP)
1. Copier le dossier `sponsor` dans `C:\xampp\htdocs\`.
2. Démarrer Apache et MySQL.
3. Une seule fois, dans un terminal : `cd C:\xampp\htdocs\sponsor` puis `C:\xampp\php\php.exe install.php`
4. Ouvrir `http://localhost/sponsor/`
