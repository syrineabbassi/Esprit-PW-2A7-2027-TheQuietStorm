# The Quiet Storm (MVC PHP / PDO / sessions)

Plateforme de soutien en santé mentale — projet Web 2A (module **gestion des utilisateurs**, sécurité & sessions, validation des saisies).

## Prérequis
PHP 8.1+ (extensions `pdo_mysql`, `mbstring`, `fileinfo`, `openssl`), MySQL / MariaDB, XAMPP ou équivalent. Aucune dépendance Composer.

## Installation (XAMPP)
1. Copier le dossier dans `htdocs/thequietstorm`.
2. Dans phpMyAdmin, importer `sql/thequietstorm.sql` (crée la base, les tables **et le compte admin**).
   *Base déjà créée avant la v2 ?* exécuter `sql/migration_v2.sql`, puis `sql/migration_v5_rendezvous.sql` (et `sql/migration_v6_rendezvous_affectation.sql` si la colonne `id_medecin` doit devenir nullable).
3. Adapter `config.php` si besoin : `BASE_URL` (nom du dossier), `DB_HOST / DB_NAME / DB_USER / DB_PASS`.
4. Ouvrir `http://localhost/thequietstorm/`.

Compte administrateur : `admin@thequietstorm.tn` / `Admin@123` → **à changer dès la première connexion** (Mon profil).
Le dossier `assets/uploads/` et `storage/` doivent être accessibles en écriture.

## E-mails (lien « mot de passe oublié » / lien envoyé par l'admin)
- **Développement (par défaut)** : `MAIL_MODE = 'log'`. Aucun mail n'est envoyé : le lien s'affiche directement à l'écran et est écrit dans `storage/mail.log`.
- **Envoi réel** (Gmail) : activer la validation en 2 étapes du compte Google, créer un *mot de passe d'application*, puis dans `config.php` :
  `MAIL_MODE = 'smtp'`, `SMTP_USER` = votre adresse Gmail, `SMTP_PASS` = le mot de passe d'application (16 caractères), `MAIL_FROM` = la même adresse.
  (smtp.gmail.com, port 587, `SMTP_SECURE = 'tls'` : déjà réglés.) Si l'envoi échoue, la cause est écrite dans `storage/mail.log`.
- Derrière un nom de domaine, renseigner `APP_URL` (ex. `https://monsite.tn`) pour que les liens envoyés soient fiables.

## Fonctionnalités « utilisateurs »
| Domaine | Détail |
|---|---|
| CRUD (admin) | liste avec recherche / filtre par rôle / pagination, fiche détaillée, ajout, modification, suppression, export CSV |
| Rôles | `utilisateur`, `medecin` (validé par l'admin), `admin` ; le rôle est relu en base à chaque requête |
| Comptes | valider / **refuser avec motif** un médecin, bloquer / débloquer, **déverrouiller** après 5 échecs, **désactiver** son compte (réactivé à la reconnexion), supprimer son compte |
| Mot de passe | « oublié » par e-mail (lien à usage unique, 30 min, hash SHA-256 en base), lien envoyé par l'admin, historique des demandes, changement depuis le profil |
| Données perso | téléchargement JSON de ses données (profil + connexions) |
| Journal | historique des connexions (succès / échecs / IP) |

## Module Rendez-vous (Molka)
- **Patient** : choisit une spécialité, puis un médecin actif dans la liste dynamique, renseigne ses coordonnées, le motif, la date/heure et le questionnaire pré-consultation. Il ne voit que ses propres demandes et leur statut.
- **Médecin** : voit uniquement les rendez-vous qui lui sont affectés, consulte les informations de pré-consultation, accepte ou refuse une demande, reporte un créneau et remplit le compte-rendu après confirmation. Ses statistiques ne comptent que ses propres consultations.
- **Administrateur** : voit tous les rendez-vous, filtre par médecin / spécialité / statut, affecte un médecin, annule une demande et consulte les statistiques globales (taux d'annulation, totaux par médecin et par spécialité).
- Les accès médecin sont filtrés côté SQL par son identifiant de session ; les formulaires POST utilisent le jeton CSRF et toutes les données sont revalidées côté PHP.

## Sécurité (workshop sessions & sécurité)
`password_hash` / `password_verify` · requêtes préparées PDO (`EMULATE_PREPARES = false`) · échappement `e()` en sortie · jeton CSRF sur tous les POST ·
`session_regenerate_id(true)` à la connexion · cookie HttpOnly + SameSite=Lax (+ Secure en HTTPS) · `session.use_strict_mode` · expiration après 30 min d'inactivité ·
en-têtes `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Content-Security-Policy` · contrôle du rôle sur chaque page sensible ·
verrouillage 15 min après 5 échecs · messages d'erreur génériques · téléversement d'image contrôlé (type MIME réel, 2 Mo, nom aléatoire).

## Contrôle de saisie
- **Serveur (PHP)** : `helpers/validation.php` (inscription, profil, ajout / modification admin, mot de passe, motif de refus, upload) et la validation intégrée à `RendezVousController` (coordonnées, spécialité, médecin, date future, motif, questionnaire, compte-rendu).
  C'est **le seul contrôle qui fait foi**.
- **Aucun attribut HTML de validation** (`required`, `pattern`, `minlength`, `type="email"`…) dans les formulaires : ils ne bloquent jamais l'envoi.
- **Confort (JavaScript, facultatif)** : `assets/app.js` applique les règles communes (`data-rule`, `data-match`, `data-req-role`) et `assets/rendezvous.js` gère la liste dynamique des médecins et la date minimale.
  Si le JavaScript est désactivé, le formulaire part quand même et le PHP affiche les erreurs.

## Architecture MVC
```
config.php              paramètres + class config { getConnexion() } (PDO singleton)
helpers/functions.php   session, en-têtes, CSRF, messages flash, gardes d'accès, modules()
helpers/validation.php  règles de validation serveur
helpers/Mailer.php      envoi SMTP natif (ou journal dans storage/mail.log)
model/                  classes d'entités : User, LoginLog, PasswordReset, RendezVous
                        + un modèle vide par module restant (Meteo, Exercice, Suivi, Forum, Evenement)
controller/             classes : UserController, AuthController, LoginLogController, PasswordResetController,
                        RendezVousController + un contrôleur vide par module restant
view/front/             pages de l'utilisateur + un dossier par module (dont rendezvous)
view/back/              pages de l'admin + un dossier par module (dont rendezvous)
assets/                 style.css · app.js · rendezvous.js · img/ · uploads/
sql/                    thequietstorm.sql · migrations v2 à v6
TASKS.md                répartition des tâches (6 personnes)
```

### Répartition des rôles (comme le projet d'exemple)
- **Modèle** : une classe = une ligne de table. Attributs privés, constructeur, getters/setters. **Aucune requête SQL.**
- **Contrôleur** : une classe = les actions de la table. Chaque méthode fait ses requêtes avec `config::getConnexion()` (PDO préparé), valide, met un message flash et redirige.
- **Vue** : la page HTML. En haut de page, elle inclut le contrôleur, et si le formulaire est soumis (`POST`), elle appelle la méthode du contrôleur ; le contrôleur redirige ensuite vers la page.
  Les formulaires postent vers **leur propre page** (`login.php`, `profile.php`, `users.php`…), pas vers un fichier contrôleur séparé.

Exemple (inscription) :
```php
// view/front/register.php
require_once __DIR__ . '/../../controller/AuthController.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') (new AuthController())->register($_POST);
```
```php
// controller/AuthController.php
$err = validateUserData($d, 0, true, $this->users);
if ($err) { rememberOld($d); flashErrors($err); redirect('view/front/register.php'); }
$this->users->add(User::fromArray($d));
```

## Répartition
Voir `TASKS.md`.
