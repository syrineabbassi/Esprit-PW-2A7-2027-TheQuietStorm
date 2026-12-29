# The Quiet Storm — Répartition des tâches (équipe de 6)

Chacun travaille sur le **front office ET le back office**, deux fois :
- **A.** une tranche de la **table `user`** (partie front + partie back) ;
- **B.** un **module du site** (partie front + partie back).

Le détail complet de chaque tâche est dans le fichier Word `TheQuietStorm_Taches_User_FR.docx`.

## A. Table `user` : 6 tranches

| # | Personne | Tranche | Front (ce que fait l'utilisateur) | Back (ce que fait l'admin) |
|---|---|---|---|---|
| 1 | Khalil | **Inscription** | Formulaire d'inscription avec 2 profils (utilisateur normal, médecin) et contrôle de saisie | Voir les médecins en attente, les valider ou les refuser avec un motif |
| 2 | Sirine | **Connexion et déconnexion** | Formulaire de connexion, déconnexion, verrouillage après 5 échecs, expiration de session | Historique des connexions (succès, échecs, IP), déverrouiller un compte |
| 3 | Membre 3 | **Mot de passe oublié** | Page « mot de passe oublié » et page « nouveau mot de passe » avec un lien qui expire | Envoyer un lien de réinitialisation à un utilisateur, historique des demandes |
| 4 | Molka | **Profil** | Modifier mes informations, changer mon mot de passe, photo de profil | Voir la fiche complète d'un utilisateur et la modifier |
| 5 | Fatma | **Liste des utilisateurs et suppression** | Supprimer mon propre compte (confirmation par mot de passe) | Liste avec recherche, filtre par rôle, pagination, ajouter et supprimer un utilisateur |
| 6 | Mahdi | **Statut des comptes et rôles** | Désactiver mon compte temporairement, télécharger mes données personnelles | Bloquer / débloquer, changer un rôle (utilisateur, médecin, admin), exporter en CSV |

Rôles : `utilisateur` (pseudo anonyme) · `medecin` (compte validé par l'admin) · `admin`.

## B. Les 6 modules (front + back)

| Module | Responsable |
|---|---|
| 1. Météo émotionnelle | Khalil |
| 2. 5 min de calme | Sirine |
| 3. Suivi d'addiction | Membre 3 |
| 4. Rendez-vous / Consultation | Molka |
| 5. Forum | Fatma |
| 6. Événements | Mahdi |

Pour chaque module : `controller/<Module>Controller.php`, `model/<Module>.php`, `view/front/<module>/` et `view/back/<module>/`. Le détail des fonctionnalités est dans les pages `index.php` de chaque module.
Le module **Rendez-vous** est complet et sert d'exemple : `model/RendezVous.php` est l'entité, `controller/RendezVousController.php` contient les requêtes SQL et les actions patient/médecin/admin, et les deux pages `rendezvous/index.php` postent directement vers elles-mêmes.

## Organisation du code (MVC)
```
config.php                          paramètres + class config { getConnexion() } (PDO)
helpers/functions.php               sessions, CSRF, flash, gardes, modules()
model/<Nom>.php                     classe d'entité : attributs privés + getters/setters (aucun SQL)
controller/<Nom>Controller.php      classe : méthodes qui font les requêtes SQL et redirigent
view/front/                         pages de l'utilisateur (le formulaire poste vers sa propre page)
view/back/                          pages de l'admin
helpers/                            validation.php, Mailer.php
sql/thequietstorm.sql               tables de la base
```

## Qui est responsable de quel fichier
Voir la section 4 du fichier Word. En résumé :

| Responsable | Fichiers (table `user`) |
|---|---|
| Khalil | `register.php`, `helpers/validation.php`, méthode `register`, action `approve` |
| Sirine | `login.php`, méthodes `login` et `logout`, `LoginLog.php`, `login_log.php`, sessions dans `helpers/functions.php` |
| Membre 3 | `forgot_password.php`, `reset_password.php`, `PasswordReset.php`, `Mailer.php`, méthodes `forgot` et `reset` |
| Molka | `profile.php`, `user_form.php`, méthodes `updateProfile`, `updatePhoto`, `save`, `style.css`, `assets/uploads/` |
| Fatma | `users.php`, méthodes `add`, `delete`, `deleteAccount`, `home.php`, `_header.php`, `dashboard.php`, `_nav.php` |
| Mahdi | méthodes `toggle`, `exportCsv`, gardes d'accès et `modules()` dans `helpers/functions.php`, `sql/thequietstorm.sql`, `index.php` |

`model/User.php` est la classe d'entité partagée (attributs + getters/setters). Les 6 modules : voir la partie B.

## Fichiers partagés
| Fichier | Qui | Règle |
|---|---|---|
| `controller/AuthController.php` | Khalil, Sirine, Membre 3 | une méthode par personne (`login`, `register`, `logout`, `forgot`, `reset`) |
| `controller/UserController.php` | Molka, Fatma, Mahdi (+ Khalil, Sirine, Membre 3 pour leurs boutons admin) | une méthode par action, ne pas modifier la méthode d'un autre |
| `controller/RendezVousController.php` + `model/RendezVous.php` | Molka | module Rendez-vous (patient, médecin, admin) |
| `model/User.php` | tout le monde | ajouter les nouveaux attributs/getters/setters à la fin |
| `view/back/users.php` | Khalil, Membre 3, Fatma, Mahdi | Fatma garde le tableau, les autres ajoutent seulement leur bouton |
| `view/back/user_form.php` et la méthode `save` | Molka | Mahdi ajoute le changement de rôle avec sa propre action `changeRole` |
| `sql/thequietstorm.sql` | Mahdi (`statut`), responsables de module (leurs tables) | toute modification est annoncée à l'équipe |

## Règles communes
- Une branche Git par personne (`feature/<nom>-<sujet>`), merge sur `develop` après relecture par un autre membre.
- Chaque table de module a une clé étrangère `id_user` vers `user(id_user)` ; l'utilisateur connecté s'obtient avec `currentUser()['id']`.
- Requêtes préparées, `e()` sur toute sortie, `checkCsrf()` sur tout POST, aucun SQL dans les vues.
- Les données de santé sont privées : un utilisateur ne doit jamais lire ou modifier les données d'un autre.

## Planning conseillé
| Étape | Contenu |
|---|---|
| 1 | Installation du projet par tous, lecture du code, création des tables de chaque module |
| 2 | Front et back de sa tranche de la table `user` (en parallèle) |
| 3 | Front et back de son module |
| 4 | Intégration : liens entre modules (ex. sentiment → exercice conseillé), tests croisés |
| 5 | Corrections, jeu de données de démo, répétition de la soutenance |


## C. Module Sponsor (partie du module 6. Événements, responsable : Mahdi)

Dossier : `modules/sponsor/`. Guide détaillé : `INTEGRATION_SPONSOR.md`.

| # | Tâche | Front | Back | État |
|---|---|---|---|---|
| S1 | CRUD sponsor | Gérer mes sponsors | Gérer tous les sponsors | Intégré |
| S2 | CRUD événement | Proposer et gérer mes événements | Gérer tous les événements, statistiques | Intégré |
| S3 | Jointure sponsor / événement | Catalogue et détail avec le sponsor | Listes avec nombre d'événements et budget | Intégré |
| S4 | Validation des événements | Statut « en attente » après proposition | Valider ou refuser | Intégré |
| S5 | Règles métier | Date future, sponsor obligatoire | Suppression d'un sponsor lié bloquée, niveau Bronze / Argent / Or | Intégré |
| S6 | Contrôle de saisie PHP et JavaScript | Formulaires | Formulaires | Intégré |
