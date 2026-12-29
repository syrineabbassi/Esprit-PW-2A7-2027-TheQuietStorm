# Intégration du module Forum (Fatma) dans The Quiet Storm

Le module `fatma_forum_mots_interdits` a été ajouté au projet `thequietstorm_avec_rendez_vous_simple`.
**Le code du projet n'a pas été modifié** (sauf les 4 squelettes vides du Forum, remplacés par les vrais fichiers de Fatma, et les 2 pages squelettes du module Événements pour leur fond d'écran, voir *Fonds d'écran*).

## Installation
1. Copier le dossier `thequietstorm` dans `htdocs` (ou fusionner son contenu dans le projet existant).
2. phpMyAdmin → base `thequietstorm` → **Importer** `sql/migration_v7_forum.sql` (crée `forum_post`, `forum_reply`, `forum_report`, `forum_soutien`). Rejouable. La table `user` du projet est utilisée telle quelle.
3. Rien à changer dans `config.php`. Ouvrir `http://localhost/thequietstorm/` : la carte **Forum** de l'accueil et le lien **Forum** du menu admin pointent déjà vers le module (ils viennent de `modules()`).
   - Front : `view/front/forum/index.php` · Back : `view/back/forum/index.php`

## Ce qui a été fait
| Action | Fichiers |
|---|---|
| **Remplacés** (squelettes vides du projet → fichiers de Fatma) | `model/Forum.php` · `controller/ForumController.php` · `view/front/forum/index.php` · `view/back/forum/index.php` |
| **Ajoutés** (module) | `helpers/forum_validation.php` (validation + mots interdits) · `view/front/forum/{post,form,_report,_urgence}.php` · `view/back/forum/form.php` · `assets/forum.css` · `assets/forum.js` |
| **Ajouté** (SQL) | `sql/migration_v7_forum.sql` (contenu identique à `migration_forum.sql` du module, numéroté comme les autres migrations) |
| **Ajouté** (liaison) | `view/back/forum/_nav.php` : une ligne qui renvoie vers le menu admin du projet (`view/back/_nav.php`), voir *Liaisons* |
| **Ajoutés** (documentation) | `docs/forum/` : `README_FORUM.md`, `CODE_STYLE.md`, `GITHUB_PROJECT_BOARD.md` (copies du module, sans changement ; le README décrit la version autonome) · ce fichier |

## Liaisons (les seuls points de contact entre les deux codes)
1. **Base de données** — le module appelait `(new Database())->getConnection()` (classe de sa config autonome), qui n'existe pas dans le projet. Dans `model/Forum.php`, **une seule ligne** a été changée :
   `$this->database = (new Database())->getConnection();` → `$this->database = config::getConnexion();`
   (la connexion PDO partagée du projet, comme `RendezVousController`).
   Seconde modification, demandée après essai : dans `view/back/forum/index.php`, le bouton « + Ajouter une réponse » de l'onglet *Réponses* a été retiré (il menait au formulaire sans publication choisie et affichait « Choisissez une publication valide »). Le bouton « + Ajouter une publication » de l'onglet *Publications* est conservé. Ce sont les deux seules modifications dans le code de Fatma.
2. **Menu admin** — `view/back/forum/form.php` inclut `forum/_nav.php`, qui n'existait ni dans le projet ni dans la version autonome (avertissement PHP sur cette page). Le fichier de liaison `view/back/forum/_nav.php` règle cela sans toucher à `form.php`.
3. **Session, droits, messages, CSRF** — le module utilise les fonctions du projet (`requireModuleAccess('forum')`, `requireAdmin()`, `currentUser()`, `flash()`, `checkCsrf()`, `csrfField()`, `e()`, `modules()`…), qui existent déjà avec les mêmes noms dans `helpers/functions.php`. L'en-tête front et le menu admin sont ceux du projet.
4. **Utilisateurs** — l'auteur d'une publication est lu dans la table `user` du projet (pseudo pour un utilisateur, « Dr Prénom Nom » + badge pour un médecin). Les clés étrangères sont en `ON DELETE SET NULL` : quand le projet supprime un compte (`users.php?action=delete` ou suppression de son propre compte), ses messages restent, signés « Utilisateur supprimé ».

## Mise à jour : dictée vocale (règle métier avancée)
Le Forum a été remplacé par sa dernière version (dictée vocale). **Aucune modification de base de données** : `sql/migration_v7_forum.sql` reste le même.
| Fichier | Changement |
|---|---|
| `assets/forum.js` | remplacé par la nouvelle version (ajout de `initDictee()`, le reste est identique) |
| `assets/forum.css` | bloc `.dictee-*` ajouté à la fin (les règles de fond du Forum sont conservées) |
| `view/front/forum/form.php`, `post.php` | attribut `data-dictee` sur le titre, le message et les réponses ; les liaisons du projet (`bodyClass('forum')`) sont conservées |
| `view/front/forum/*.php`, `view/back/forum/*.php` | `forum.css?v=2` et `forum.js?v=2` (le navigateur recharge les nouveaux fichiers) |
| `docs/forum/README_FORUM.md` | section « Règle métier avancée : dictée vocale » |
Pour la démo : navigateur **Chrome ou Edge**, connexion internet, micro autorisé. Le projet n'envoie pas d'en-tête `Permissions-Policy` et sa politique CSP (`script-src 'self'`) accepte `forum.js` : rien à changer.

## Fonds d'écran (demandé après l'intégration)
- **Forum** (front et back, toutes les pages du module) : `assets/img/forum-bg.jpg` (saule et banc). Règles dans `assets/forum.css` (`body.front.forum`, `body.admin.forum`) ; les 5 pages du forum portent la classe `forum` sur `<body>` (`bodyClass('forum')` au front, `class="admin forum"` au back).
- **Fonds d'écran** (`assets/style.css`, fin du fichier) : `modules-bg.jpg` = page d'accueil des modules (`bodyClass('home')`), `medecin-bg.jpg` = accueil du médecin connecté, `rendezvous-bg.jpg` = module Rendez-vous côté client et côté médecin (`bodyClass('rendezvous')`). Le module 06 Événements n'a plus de fond spécifique (`evenements-bg.jpg` supprimé) : il reprend le fond par défaut du front. Pour Mahdi : `assets/evenements.css` ne contient plus de règle de fond.
- `style.css` n'a pas été modifié : les autres modules gardent leur fond. Le fond du back est plus voilé (55 %) que celui du front (22 %) pour garder les tableaux lisibles.

## Volontairement NON copié (fichiers de la version autonome)
`config.php`, `model/User.php`, `controller/AuthController.php`, `index.php`, `view/front/{login,home,_header}.php`, `view/back/_nav.php`, `assets/{style.css,app.js,img/}`, `sql/forum_autonome.sql`, `sql/demo_data.sql`.
Le projet a les siens (certains appartiennent à d'autres membres). `style.css` du module diffère de celui du projet (images de fond `park-background.webp`) : il n'a pas été installé ; `forum.css` n'utilise que les variables de couleur déjà présentes dans `style.css` du projet. `demo_data.sql` référence les comptes de démo de la version autonome (id 2 à 5) : à ne pas importer dans la vraie base.

## Vérifications effectuées
- Aucun nom de fonction, constante ou classe en double entre le projet et le module ; tous les `require` / `include` du module résolvent vers des fichiers existants ; `php -l` sur tous les fichiers.
- 103 vérifications automatisées sur le projet intégré (droits d'auteur, CSRF, XSS, anonymat, mots interdits, masquage automatique à 3 signalements, modération, CRUD admin publications et réponses, recherche, pagination, anti-spam, suppression d'un compte via le code du projet, liens hub / menus) + contrôle du JavaScript et des écrans dans un navigateur : **0 erreur, 0 avertissement PHP**.
- ⚠ Ces tests ont tourné sur **SQLite** (pas de MySQL dans l'environnement de test). Après l'import MySQL, faire un parcours rapide : créer, répondre, soutenir, signaler 3 fois avec 3 comptes, modérer, ajouter / modifier / supprimer côté admin.

## Remarques
- Le module garde son architecture : les formulaires postent vers `controller/ForumController.php?action=…` (script procédural), alors que les contrôleurs du projet sont des classes. Cela fonctionne tel quel.
- Les formulaires du Forum portent des attributs HTML `required` ; `assets/forum.js` désactive la validation native du navigateur (`noValidate`) pour que seuls ses messages et le contrôle PHP s'appliquent. Sans JavaScript, le navigateur affichera ses propres messages.
- `FORUM_URGENCE_TEXT` (`helpers/forum_validation.php`) cite le SAMU (190) : à vérifier / compléter.
- `checkCsrf()` du projet est déjà correct (refus d'un POST sans jeton) ; le contrôleur Forum ajoute sa propre vérification par prudence.
