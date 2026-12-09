GESTION DU PROFIL - MOLKA

1) Importer gestion_molka.sql dans phpMyAdmin.
2) Vérifier les paramètres MySQL dans config.php.
3) Placer le dossier tachemolka dans htdocs (XAMPP), puis ouvrir :
   http://localhost/tachemolka/
   Cette page ouvre le profil front de démonstration (utilisateur ID 1).
4) Back-office : http://localhost/tachemolka/View/back/users.php

IMPORTANT - ACCÈS ADMIN
La page back-office est protégée. Elle exige une session avec :
   $_SESSION['role'] = 'admin';
Cette variable doit être définie par le système de connexion du projet après
avoir vérifié le rôle de l'utilisateur dans la base de données. Le ZIP fourni
ne contient pas de page de connexion, donc cette intégration doit être faite
dans le login déjà présent dans votre projet. Ne retirez pas cette protection.

CONTRÔLE DE SAISIE
Les vérifications sont effectuées côté serveur en PHP dans Controller/UserC.php
et dans le traitement des formulaires. Les formulaires utilisent novalidate et
n'utilisent pas required, minlength ou type=email comme mécanisme de validation.

COMPTE DE DÉMONSTRATION
La base SQL insère un utilisateur ID 1. Le mot de passe indiqué dans le SQL est
demo1234, si le hash fourni correspond bien à cette valeur.

NOTE
Le mot de passe n'est jamais affiché dans la fiche administrateur. Le changement
de mot de passe reste dans le profil front et stocke un hash sécurisé.
