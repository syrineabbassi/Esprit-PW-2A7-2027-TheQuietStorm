# Guide de Sirine : The Quiet Storm (structure du workshop)

Mes deux parties :
1. **Connexion et déconnexion** : connexion, déconnexion, verrouillage après 5 échecs, session de 30 min, journal des connexions, déverrouillage par l'admin.
2. **Module 5 Minutes Safe Space** : CRUD des catégories et des exercices (back), catalogue, filtres, minuteur (front).

## L'architecture MVC (comme le workshop)

Circuit d'une requête : **navigateur → index.php?action=... → Contrôleur → Vue**

| Couche | Fichiers | Contenu |
|---|---|---|
| **Model** | `model/UserModel.php`, `LoginLogModel.php`, `CategorieModel.php`, `ExerciceModel.php` | UNIQUEMENT attributs privés + getters/setters + `fromArray()`. Aucune requête SQL. |
| **Controller** | `controller/AuthController.php`, `CategorieController.php`, `ExerciceController.php` | TOUTE la logique : requêtes SQL préparées, `password_verify()`, sessions, verrouillage, validation, upload, rôles, CSRF. |
| **View** | `view/front/...`, `view/back/...` | UNIQUEMENT du HTML : `ob_start()` → `$content` → layout. `htmlspecialchars()` sur chaque sortie. Aucune requête SQL. |
| **Point d'entrée** | `index.php` | Configuration de la session, expiration 30 min, en-têtes de sécurité, puis `switch ($action)`. |
| **Connexion BD** | `config/database.php` | Classe `Database` (Singleton) + `getConnexion()` en PDO. |

## Les actions (index.php?action=...)

| Action | Qui | Rôle |
|---|---|---|
| `login`, `logout` | tous | connexion / déconnexion |
| `dashboard` | connecté | accueil du front office |
| `admin` | admin | tableau de bord du back office |
| `login_log`, `unlock` | admin | journal des connexions, déverrouiller un compte |
| `safespace`, `exercice&id=` | connecté | catalogue et détail + minuteur |
| `admin_categories`, `categorie_add/edit/delete` | admin | CRUD catégories |
| `admin_exercices`, `exercice_form`, `exercice_add/edit/delete` | admin | CRUD exercices |

## Comptes de test

| Email | Mot de passe | Cas |
|---|---|---|
| admin@quietstorm.tn | Admin@1234 | admin, va au back office |
| user@quietstorm.tn | User@1234 | utilisateur normal |
| bloque@quietstorm.tn | User@1234 | refusé : compte bloqué |
| medecin@quietstorm.tn | User@1234 | refusé : médecin en attente |

## Installation

1. XAMPP : démarrer **Apache** et **MySQL**.
2. phpMyAdmin → **Importer** → `database/quiet_storm.sql`.
3. Ouvrir `http://localhost/Esprit-PW-2A7-2027-TheQuietStorm/`.

## Scénario de test (pour la validation)

1. Connexion avec user@ → accueil. Taper `index.php?action=admin` → **403 Accès refusé**.
2. 5 mauvais mots de passe → « compte verrouillé 15 minutes ». Même le bon mot de passe est refusé.
3. Admin → Journal des connexions → les échecs apparaissent → **Déverrouiller** → user@ peut se reconnecter.
4. bloque@ et medecin@ sont refusés avec un message clair.
5. Session : dans `index.php`, mettre `$sessionLifetime = 60;`, attendre 1 min, recharger → « Session expirée ». Remettre 1800.
6. Sécurité : email `' OR '1'='1` → refusé. Un nom `<script>alert(1)</script>` s'affiche comme texte.
7. Cookie : F12 → Application → Cookies → `PHPSESSID` est **HttpOnly** et sa valeur change après une reconnexion.
8. Safe Space (admin) : ajouter / modifier / supprimer une catégorie et un exercice avec image. Faux fichier image → refusé.
9. Safe Space (user) : filtrer par catégorie / niveau / durée, ouvrir un exercice, lancer le minuteur.

## Questions de réflexion du workshop (réponses)

- **Pourquoi vérifier le rôle à chaque page et pas seulement à la connexion ?** Sinon un utilisateur peut taper directement l'URL du back office. `requireRole('admin')` est appelé dans chaque `case` sensible.
- **Que se passe-t-il sans `session_regenerate_id(true)` ?** Fixation de session : un attaquant qui a imposé un ID de session avant la connexion se retrouve connecté avec le compte de la victime.
- **Pourquoi les `ini_set()` avant `session_start()` ?** Les options du cookie sont fixées au démarrage de la session. Après, il est trop tard.
- **Si un attaquant copie le cookie PHPSESSID ?** Il prend la session de la victime. D'où HttpOnly (pas lisible en JS), SameSite, l'expiration après 30 min et la régénération de l'ID.
- **Si on cache le lien admin mais qu'on enlève `requireRole()` ?** Un utilisateur normal accède quand même au back office en tapant `index.php?action=admin`.
- **Quel fichier est tenté de mélanger logique et affichage ?** Les vues. C'est pour ça qu'elles ne reçoivent que des objets (getters) préparés par le contrôleur.
- **Pourquoi le même message pour email inconnu et mauvais mot de passe ?** Pour ne pas révéler quels emails existent.
- **Comment est protégé l'upload ?** Vrai type vérifié avec `getimagesize()`, 2 Mo max, nom de fichier aléatoire.
