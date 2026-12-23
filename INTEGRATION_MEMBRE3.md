# Intégration Invisible Cycle — Membre 3

## Sources et état
- Version collective : archive `thequietstorm_rendezvous___5min_metier_anvc_finale_forum_micro (4).zip`.
- Code Invisible Cycle : archive de la branche `feature/membre-3`, commit `69f5c6e`.
- Le dossier constitue une **copie de test**, pas une fusion Git déjà publiée.
- Les autres fichiers des modules Rendez-vous, Forum et Safe Space sont conservés.
- Météo émotionnelle et Événements/Sponsors sont toujours des squelettes de la version collective reçue ; leurs versions finales sont à récupérer et intégrer.
- Les utilisateurs, progressions, suivis et journaux de la base locale d'origine ne sont pas importés. Aucun identifiant de compte n'est réutilisé automatiquement.

## Architecture commune
Le dossier `modules/addiction` contient l'implémentation MVC de Membre 3. Les pages `view/front/addiction/index.php` et `view/back/addiction/index.php` mènent au contrôleur réel. La classe PDO, les rôles, les sessions, la fonction CSRF et la connexion restent ceux de l'application commune. L'identifiant de session `currentUser()['id']` correspond à `user.id_user`. Il n'existe pas de deuxième authentification dédiée à Invisible Cycle.

Les modèles, le catalogue d'activités, les six photos et les assets du membre sont conservés. Adaptations limitées : bootstrap, lecture des messages flash, URL du contrôleur et des assets, droits de module, liens vers le hub et le profil, protection des accès directs aux vues. Une ligne vide avant la balise PHP du catalogue a été retirée pour éviter des caractères parasites (notamment dans le CSV).

Les écrans de réinitialisation communs sont conservés. Les métiers avancés issus de Membre 3 sont raccordés à la structure SQL du projet collectif : trois demandes au maximum par compte et par heure (toutes origines), verrou transactionnel sur l'utilisateur, invalidation des anciens liens, consommation conditionnelle du jeton, règle de mot de passe renforcée sur la réinitialisation, confirmation après modification. Mode e-mail de développement : log.

## Installation locale ISOLÉE
1. Extraire le dossier `TheQuietStorm-collectif-test` directement dans `C:\xampp\htdocs`. Ne pas remplacer les dossiers déjà utilisés.
2. Vérifier la syntaxe PHP avec `C:\xampp\php\php.exe -l` sur tous les fichiers PHP.
3. Démarrer Apache et MySQL dans XAMPP.
4. Importer **une seule fois** `sql/installation_test.sql` à partir du client MySQL/MariaDB. Le script crée une nouvelle base `thequietstorm_integration`, sans DROP et sans écrire dans `quiet_storm` ou `thequietstorm`. Si cette base de test existe, arrêter avant l'import pour ne rien écraser.
5. Ouvrir `http://localhost/TheQuietStorm-collectif-test/`. Créer un compte utilisateur de test. Utiliser le compte administrateur de démonstration décrit dans le README collectif ; changer son mot de passe. Cette installation ne doit pas être exposée publiquement.
6. Configuration test : BASE_URL = /TheQuietStorm-collectif-test ; DB_NAME = thequietstorm_integration ; session PHP dédiée. Si le compte root de XAMPP a un mot de passe, adapter les paramètres localement sans les publier.

Pour l'intégration définitive dans une base commune déjà existante, sauvegarder celle-ci et exécuter seulement `sql/migration_v9_addiction.sql` sur la base sélectionnée, après avoir vérifié la structure. Les fichiers SQL du projet collectif sont conservés pour la future publication. Ne pas importer l'installation de test sur la base de production.

## Contrôles réalisés dans l'environnement de préparation
- Références statiques aux includes et ressources modifiées : contrôlées.
- Syntaxe de l'ensemble des fichiers JavaScript : contrôlée avec node --check.
- Comparaison octet à octet des modèles, images et assets membre 3 : OK ; seule la ligne vide initiale du catalogue a été supprimée.
- Vérification des cibles des instructions USE : base de test exclusivement ; aucun DROP TABLE/DATABASE.
- PHP et MySQL ne sont pas présents dans cet environnement de préparation. La syntaxe PHP, les migrations et les parcours HTTP/SQL doivent encore être vérifiés sur XAMPP.

## Recette à réaliser sur la machine de validation
- Connexion / inscription commune, accès au module Invisible Cycle depuis l'accueil et retour à l'accueil.
- CRUD Progression et Suivi ; deux comptes de test pour vérifier l'isolation des données ; médecin non autorisé à accéder au module ; admin uniquement pour administration/statistiques/export.
- Nouveau parcours numérique, sportif, stress et sommeil ; trois activités par chapitre ; déblocage du chapitre 02 ; passeport 6/6 ; choix d'une récompense ; rechargement.
- Weekly Bloom : changement de semaine, données du compte actif, export PDF.
- Back Office : compteurs, filtre, CSV avec accents ; refus de l'accès à un utilisateur standard.
- Mot de passe oublié, lien envoyé administrateur, expiration, demande excessive, invalidation du précédent lien et réutilisation interdite. Mailer en mode log pour les tests.
- Non-régression du Forum, Safe Space, Rendez-vous et gestion commune des utilisateurs.
- Récupérer les versions finales de Météo et Événements/Sponsors, puis effectuer la recette des six modules.

## Git
Ne pas remplacer la branche personnelle ni la branche principale. Après la recette, appliquer l'intégration sur la branche dédiée et garder les historiques des branches originales des membres ; les sources de l'archive collective doivent être rattachées aux commits de l'équipe. Ne pas publier les exports SQL contenant des données personnelles, les logs ou le contenu des sessions.
