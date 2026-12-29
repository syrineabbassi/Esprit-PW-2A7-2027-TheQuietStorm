# Forum — The Quiet Storm (version autonome)

Le module Forum **seul**, dans son propre dossier, avec une connexion de démonstration et une mini base de données. Il tourne sans le reste du projet.

## Lancer (XAMPP)
1. Dézipper dans `C:\xampp\htdocs\` → on obtient `C:\xampp\htdocs\thequietstormforum\` (garder ce nom de dossier, voir *Réglages*).
2. Démarrer **Apache** et **MySQL** dans XAMPP.
3. phpMyAdmin → onglet **Importer** → `sql/forum_autonome.sql` (crée la base `thequietstormforum`, la table `user` minimale, 5 comptes de démo et les 4 tables du forum).
4. *Facultatif* : importer ensuite `sql/demo_data.sql` **une seule fois** (3 publications d'exemple avec réponses et soutiens).
5. Ouvrir **http://localhost/forum/**

Comptes de démo (mot de passe `Demo@1234`) : `admin@demo.tn` (modération) · `alice@demo.tn` · `bob@demo.tn` · `carol@demo.tn` (utilisateurs) · `medecin@demo.tn` (médecin).
Astuce : ouvrir 2 navigateurs (ou une fenêtre privée) pour jouer deux comptes en même temps.

## Réglages (`config.php`)
`BASE_URL` = nom du dossier (`/forum`) · `DB_HOST / DB_NAME / DB_USER / DB_PASS` (XAMPP par défaut : `root`, mot de passe vide).

## Fonctionnalités
**Front (utilisateur et médecin)** — liste avec recherche par mot-clé, filtre par catégorie, tri (récentes / actives / soutenues), pagination · créer, modifier, supprimer ses publications et ses réponses ·
« Je soutiens » · signaler un contenu · auteur affiché par **pseudo** (médecin : « Dr Nom » + badge « Professionnel vérifié ») · bandeau d'urgence.
**Back (admin)** — onglets *Publications*, *Réponses*, *Signalements*, *Statistiques* · masquer / rétablir / supprimer · signalements regroupés par contenu (accepter = masquer, rejeter = rétablir).

**Règles** : mots interdits remplacés par des étoiles, autant que de lettres (liste `motsInterdits()` dans `helpers/forum_validation.php`) · masquage plutôt que suppression (visible de l'auteur et de l'admin seulement) · masquage automatique à 3 signalements en attente ·
compte supprimé → ses messages restent, signés « Utilisateur supprimé » · anti-spam (5 publications / 10 réponses / 10 signalements par 10 minutes) ·
limites : titre 5–120, message 10–5000, réponse 2–2000 (constantes en tête de `helpers/forum_validation.php`).

## Sécurité
Requêtes préparées · `e()` sur toute sortie (aucun HTML saisi n'est interprété) · jeton CSRF obligatoire sur tous les POST (un POST sans jeton est refusé) ·
modification / suppression réservées à l'auteur (contrôleur **et** `WHERE id_user` dans le modèle) · actions admin sous `requireAdmin()` · session sécurisée (HttpOnly, SameSite, expiration 30 min) ·
en-têtes CSP / X-Frame-Options · un contenu masqué n'est jamais envoyé au navigateur d'un tiers.

## Structure
```
config.php                    ⚙ AUTONOME (config minimale)       index.php                 ⚙ AUTONOME (redirection)
model/Forum.php               ✔ MODULE                           model/User.php            ⚙ AUTONOME (minimal)
controller/ForumController.php ✔ MODULE                          controller/AuthController.php ⚙ AUTONOME (connexion démo)
helpers/forum_validation.php  ✔ MODULE
view/front/forum/*            ✔ MODULE (index, post, form, _report, _urgence)
view/back/forum/index.php     ✔ MODULE
assets/forum.css, forum.js    ✔ MODULE                           assets/style.css, app.js, img/  ⚙ copie du projet
view/front/login.php, home.php, _header.php · view/back/_nav.php   ⚙ AUTONOME
sql/forum_autonome.sql, demo_data.sql ⚙ AUTONOME                 sql/migration_forum.sql   ✔ MODULE (pour le projet complet)
```
✔ = fichiers du module, identiques dans le projet complet · ⚙ = fournis seulement pour que le forum tourne seul.

## Intégration plus tard dans le projet complet (`thequietstorm`)
1. Copier **uniquement** les fichiers ✔ : `model/Forum.php`, `controller/ForumController.php`, `helpers/forum_validation.php`, `view/front/forum/`, `view/back/forum/`, `assets/forum.css`, `assets/forum.js`.
   Ne **pas** copier `config.php`, `model/User.php`, `AuthController.php`, `index.php`, `login.php`, `home.php`, `_header.php`, `_nav.php`, `style.css`, `app.js` (le projet a les siens).
2. Importer `sql/migration_forum.sql` dans la base `thequietstorm` (la table `user` du projet est utilisée, rien d'autre à faire).
3. ⚠ `checkCsrf()` du `config.php` du projet accepte un POST **sans jeton** quand la session n'en a pas encore. Le forum s'en protège lui-même, mais corrigez la fonction :
   `if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) { http_response_code(403); die('Requête invalide (CSRF).'); }`

## À vérifier
- `FORUM_URGENCE_TEXT` (`helpers/forum_validation.php`) cite le SAMU (190) : vérifier / compléter avec les services d'aide à afficher.
- Testé par 82 vérifications automatisées + contrôle navigateur, sur SQLite (pas de MySQL dans l'environnement de test). Après l'import MySQL, faites le parcours de démo ci-dessous.

## Parcours de démo
1. `alice` : nouvelle publication → apparaît sous « alice_s ». 2. `bob` : répondre, soutenir. 3. `medecin` : répondre (badge).
4. Signaler la même publication depuis 3 comptes (bob, carol, medecin) → masquage automatique au 3ᵉ. 5. `admin` : *Signalements* → accepter ou rejeter ; *Statistiques*. 6. `alice` : modifier / supprimer sa publication.


## Suivi 2 — CRUD et règles métier

### CRUD attendu
- Publications : création, affichage, modification et suppression par leur auteur au Front Office ; création, affichage, modification et suppression par l'administrateur au Back Office.
- Réponses : création, affichage, modification et suppression par leur auteur au Front Office ; création, affichage, modification et suppression par l'administrateur au Back Office.
- Relation : `forum_reply.id_post` référence `forum_post.id_post` ; les listes et fiches affichent les réponses liées à leur publication. Les requêtes utilisent PDO et des requêtes préparées.

### Règles métier simples implémentées
- Titre d'une publication : 5 à 120 caractères ; contenu : 10 à 5000 caractères.
- Réponse : 2 à 2000 caractères ; catégorie obligatoirement choisie dans la liste autorisée.
- Seul l'auteur peut modifier ou supprimer son contenu au Front Office ; l'administrateur peut gérer les contenus au Back Office.
- Une réponse ne peut être ajoutée qu'à une publication existante et visible.
- Jeton CSRF obligatoire pour les opérations POST ; validations JavaScript et PHP ; requêtes SQL préparées.
- Limitation anti-spam : 5 publications et 10 réponses / signalements par fenêtre de 10 minutes ; signalement unique par personne et contenu.
- Après 3 signalements en attente, le contenu est masqué automatiquement ; l'administrateur peut le rétablir ou le supprimer.
- La suppression d'une publication supprime ses réponses et les signalements associés.

### Règle métier avancée : dictée vocale
Sur les champs marqués `data-dictee` (titre, message, réponses), le bouton « Dicter avec le micro » écoute la voix en français (`fr-FR`) et écrit le texte dans le champ : `initDictee()` dans `assets/forum.js`, avec l'API `SpeechRecognition` du navigateur (aucun serveur, aucune installation). Le texte dicté passe ensuite par les mêmes contrôles que le texte tapé (JS, PHP, mots interdits).
À savoir pour la démo : navigateur **Chrome ou Edge**, connexion internet, micro autorisé (sur `localhost`, c'est accepté sans HTTPS). Sur un navigateur non compatible (Firefox), le bouton n'apparaît pas et on tape normalement.

### Pistes de règles métier avancées à présenter au coaching
- Détecter les doublons ou le spam répétitif dans les publications et réponses.
- Ajouter une réponse « meilleure réponse » ou un statut de résolution pour les demandes d'entraide.
- Adapter les badges/rôles et les actions autorisées selon la qualité ou l'historique des contributions.

### Suivi Git / GitHub Projects
Créer/mettre à jour le Project Board avec les colonnes `À faire`, `En cours`, `À tester`, `Terminé`. Tâches conseillées : CRUD publication FO, CRUD réponse FO, CRUD publication BO, CRUD réponse BO, validations JS/PHP, tests de règles métier, vérification des jointures et documentation. Faire des commits courts et significatifs après chaque fonctionnalité validée.
