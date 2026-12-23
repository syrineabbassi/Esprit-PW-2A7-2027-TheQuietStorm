# Intégration du module 02 « 5 min de calme » (Sirine) dans The Quiet Storm

Le module 5 Minutes Safe Space est copié **avec sa structure d'origine** (structure du cours : `Model/`, `Controller/` avec les classes `XxxC`, `View/FrontOffice`, `View/BackOffice`) dans `modules/safespace/`.
Les modèles, les contrôleurs et les pages de View/ **ne sont pas modifiés** : mêmes classes, mêmes noms de fonctions, mêmes `require` relatifs.

## Installation
1. phpMyAdmin → base `thequietstorm` → **Importer** `sql/migration_v8_safespace.sql` (tables `categorie`, `exercice` + données de test). Rejouable.
2. Ouvrir `http://localhost/thequietstorm/` : la carte **5 min de calme** de l'accueil et le lien du menu admin mènent au module.
   - Front : `modules/safespace/View/FrontOffice/safespace.php` · Back : `modules/safespace/View/BackOffice/categorieList.php`

## Liaisons (les seuls fichiers qui changent par rapport au module autonome)
| Fichier | Rôle |
|---|---|
| `modules/safespace/config.php` | charge `config.php` du projet : même classe `config`, même `getConnexion()` → base `thequietstorm` |
| `modules/safespace/session.php` | garde les fonctions du module (`estConnecte`, `exigerConnexion`, `exigerAdmin`, `setFlash`, `getFlash`, `csrfValide`, `verifierCsrf`) et les branche sur la session du projet (`requireModuleAccess('safespace')`, `requireAdmin()`, `flash()`, jeton `csrfToken()`) |
| `View/FrontOffice/header.php`, `footer.php` | style et menu du projet (`assets/style.css`, `view/front/_header.php`) |
| `View/BackOffice/header.php`, `footer.php` | style et menu admin du projet (`view/back/_nav.php`) + onglets Catégories / Exercices |
| `assets/css/integration.css` (ajouté) | donne la palette du projet aux variables de couleur du module et le style du projet aux classes du module |
| `view/front/safespace/index.php`, `view/back/safespace/index.php` | squelettes du projet remplacés par une redirection vers le module |

`Controller/ExerciceC.php` : la méthode `supprimerImage()` (supprimée par erreur dans la copie de travail, mais encore appelée par `updateExercice.php` et `deleteExercice()`) est remise telle qu'elle était dans le dernier commit du module.

## Volontairement NON copié
`index.php`, `View/FrontOffice/{login,logout,accueil}.php`, `View/BackOffice/{dashboard,loginLog}.php`, `Controller/UserC.php`, `Model/{User,LoginLog}.php`, `assets/css/style.css`, `database/quiet_storm.sql` (table `user` et comptes de test) : le projet a déjà la connexion, les utilisateurs et le journal des connexions.
`model/Exercice.php` et `controller/ExerciceController.php` du projet sont des squelettes vides jamais chargés : aucun conflit avec la classe `Exercice` du module.

## Vérifications effectuées
`php -l` sur tous les fichiers ; toutes les pages en 200 sans avertissement ; ajout / modification / suppression de catégorie et d'exercice ; export CSV et PDF ; jeton CSRF faux → 400 ; non connecté → redirection vers la connexion.
