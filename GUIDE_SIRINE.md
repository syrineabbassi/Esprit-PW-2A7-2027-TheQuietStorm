# Guide de Sirine : The Quiet Storm

Mes deux parties :
1. **Connexion et déconnexion** (table user) : connexion, déconnexion, verrouillage après 5 échecs, session de 30 min, journal des connexions, déverrouillage par l'admin.
2. **Module 5 Minutes Safe Space** : CRUD des catégories et des exercices (back), catalogue, filtres, minuteur et bulle de respiration (front).

## Mes fichiers

| Fichier | Rôle |
|---|---|
| `config.php` (partie SESSIONS) | session sécurisée, expiration 30 min, en-têtes de sécurité |
| `model/User.php` | findByEmail(), isLocked(), recordFailure(), touchLogin(), unlock(), lockedAccounts() |
| `model/LoginLog.php` | add(), latest(), stats() |
| `controller/AuthController.php` | blocs `login` et `logout` |
| `controller/UserController.php` | bloc `unlock` |
| `view/front/login.php` | formulaire de connexion |
| `view/back/login_log.php` | journal + filtres + bouton Déverrouiller |
| `model/Categorie.php`, `model/Exercice.php` | requêtes SQL du module |
| `controller/CategorieController.php`, `controller/ExerciceController.php` | add / edit / delete |
| `view/back/safespace/` | categories.php, exercices.php, exercice_form.php |
| `view/front/safespace/` | index.php (catalogue), exercice.php (détail + minuteur) |
| `assets/js/validation.js`, `assets/js/safespace.js`, `assets/css/safespace.css` | contrôle de saisie JS, minuteur, style |
| `database/quiet_storm.sql` | tables user, login_log, categorie, exercice + données de test |

Fichiers de départ des autres (à remplacer par leur version) : `view/front/_header.php`, `view/front/home.php`, `view/back/_nav.php`, `view/back/dashboard.php` (Fatma), `assets/css/style.css` (Molka), `index.php` (Mahdi), gardes et CSRF dans `config.php` (Mahdi), `User::findById()` (Molka).

## Comptes de test

| Email | Mot de passe | Cas |
|---|---|---|
| admin@quietstorm.tn | Admin@1234 | admin, va au back office |
| user@quietstorm.tn | User@1234 | utilisateur normal |
| bloque@quietstorm.tn | User@1234 | refusé : compte bloqué |
| medecin@quietstorm.tn | User@1234 | refusé : médecin en attente |

## Scénario de test (pour la validation)

1. Connexion avec user@ → page d'accueil. Taper l'URL `view/back/dashboard.php` → **403**.
2. Se tromper 5 fois de mot de passe → « compte verrouillé 15 minutes ». Même le bon mot de passe est refusé.
3. Se connecter en admin → Journal des connexions → les 5 échecs apparaissent, le compte est dans « Comptes verrouillés » → **Déverrouiller** → user@ peut se reconnecter.
4. bloque@ et medecin@ sont refusés avec un message clair.
5. Session : mettre `SESSION_TIMEOUT = 60` dans config.php, attendre 1 min, recharger → renvoyé à la connexion. Remettre 1800.
6. Sécurité : email `' OR '1'='1` → refusé. Un nom d'exercice `<script>alert(1)</script>` s'affiche comme texte.
7. Safe Space (admin) : ajouter une catégorie, un exercice avec image, le modifier, filtrer, supprimer. Envoyer un faux fichier image → refusé.
8. Safe Space (utilisateur) : filtrer par catégorie / niveau / durée, ouvrir un exercice, lancer le minuteur.

## Questions possibles à la validation

- **Pourquoi `session_regenerate_id(true)` ?** Pour changer l'ID de session après la connexion et empêcher la fixation de session.
- **Pourquoi le même message pour « email inconnu » et « mauvais mot de passe » ?** Pour ne pas révéler quels emails existent.
- **Où est stockée la session ?** Les données côté serveur, et seulement l'ID dans le cookie PHPSESSID.
- **Comment est protégé le CSRF ?** Un jeton aléatoire en session, vérifié avec `hash_equals()` sur chaque POST (`checkCsrf()`).
- **Comment est protégé le XSS ?** `e()` = `htmlspecialchars()` sur chaque sortie + en-tête Content-Security-Policy.
- **Comment est protégé l'upload ?** Vrai type vérifié avec `getimagesize()`, 2 Mo max, nom aléatoire.
- **Que se passe-t-il quand on supprime une catégorie ?** Ses exercices sont supprimés aussi (`ON DELETE CASCADE`).
