# Guide de Sirine : The Quiet Storm (structure du cours)

Même structure que l'exemple du prof (gestionProduit) :

```
config.php                  classe config + getConnexion()
session.php                 sécurité : session, expiration 30 min, en-têtes, rôles, CSRF
index.php                   redirige vers la bonne page
Model/                      User, LoginLog, Categorie, Exercice
                            -> constructeur avec paramètres + getters/setters
Controller/                 UserC, CategorieC, ExerciceC
                            -> requêtes SQL (config::getConnexion() + try/catch)
View/FrontOffice/           login, logout, accueil, safespace (liste), exercice (détail + minuteur)
View/BackOffice/            dashboard, loginLog, categorieList, addCategorie, updateCategorie,
                            exerciceList, addExercice, updateExercice
database/quiet_storm.sql    tables user, login_log, categorie, exercice + données de test
```

## Comment ça marche (comme addCategorie.php du prof)

1. La page de la vue reçoit le formulaire (`$_POST`).
2. Elle vérifie le jeton CSRF et appelle `controleSaisie()` du contrôleur.
3. Si tout est bon : `new Categorie(null, $nom, $description, $icone)` puis `$categorieC->addCategorie($categorie)`.
4. Redirection vers la liste (`header('Location: categorieList.php')`).

## Les jointures utilisées

| Méthode | Jointure | Pourquoi |
|---|---|---|
| `CategorieC::listeCategories()` | LEFT JOIN | toutes les catégories, même sans exercice (nb = 0) |
| `ExerciceC::listeExercices()` | INNER JOIN | les exercices avec le nom de leur catégorie |
| `ExerciceC::statsParCategorie()` | RIGHT JOIN | nombre d'exercices par catégorie, 0 si vide |

## Comptes de test

| Email | Mot de passe | Cas |
|---|---|---|
| admin@quietstorm.tn | Admin@1234 | admin, va au back office |
| user@quietstorm.tn | User@1234 | utilisateur normal |
| bloque@quietstorm.tn | User@1234 | refusé : compte bloqué |
| medecin@quietstorm.tn | User@1234 | refusé : médecin en attente |

## Installation

1. XAMPP : démarrer **Apache** et **MySQL**.
2. phpMyAdmin → supprimer l'ancienne base `quiet_storm` si elle existe → **Importer** `database/quiet_storm.sql`.
3. Ouvrir `http://localhost/Esprit-PW-2A7-2027-TheQuietStorm/`.

## Scénario de test (pour la validation)

1. Connexion avec user@ → accueil. Taper `View/BackOffice/dashboard.php` dans l'URL → **403 Accès refusé**.
2. 5 mauvais mots de passe → « compte verrouillé 15 minutes ». Même le bon mot de passe est refusé.
3. Admin → Journal des connexions → **Déverrouiller** → user@ peut se reconnecter.
4. bloque@ et medecin@ sont refusés avec un message clair.
5. Session : dans `session.php`, mettre `$sessionLifetime = 60;`, attendre 1 min, recharger → « Session expirée ». Remettre 1800.
6. Sécurité : email `' OR '1'='1` → refusé. Un nom `<script>alert(1)</script>` s'affiche comme texte.
7. Cookie : F12 → Application → Cookies → `PHPSESSID` est **HttpOnly** et sa valeur change après reconnexion.
8. Safe Space (admin) : ajouter / modifier / supprimer catégories et exercices, avec image. Faux fichier image → refusé.
9. Safe Space (user) : filtrer par catégorie / niveau / durée, ouvrir un exercice, lancer le minuteur.

## Questions possibles

- **Pourquoi `session_regenerate_id(true)` ?** Contre la fixation de session : l'ID change après la connexion.
- **Pourquoi `ini_set()` avant `session_start()` ?** Les options du cookie sont fixées au démarrage de la session.
- **Pourquoi vérifier le rôle sur chaque page ?** Sinon on accède au back office en tapant l'URL. Chaque page du BackOffice appelle `exigerAdmin()`.
- **Pourquoi le même message pour email inconnu et mauvais mot de passe ?** Pour ne pas révéler quels emails existent.
- **Comment est protégé le CSRF ?** Jeton aléatoire en session, vérifié avec `hash_equals()` sur chaque POST.
- **Comment est protégé le XSS ?** `htmlspecialchars()` sur chaque affichage + en-tête Content-Security-Policy.
- **Comment est protégée l'injection SQL ?** Requêtes préparées (`prepare` + `execute` avec `:param`).
- **Comment est protégé l'upload ?** Vrai type vérifié avec `getimagesize()`, 2 Mo max, nom aléatoire.
