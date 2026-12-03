# Code style du Forum

Le code du module Forum suit un style simple proche de `projet_produit` :

- les modèles sont utilisés avec `new Forum()` et `new User()` ;
- les méthodes sont appelées avec `->` ;
- les requêtes SQL utilisent PDO et `prepare()` / `execute()` ;
- les contrôleurs vérifient les données puis appellent le modèle ;
- les vues affichent les formulaires et les résultats ;
- les validations sont faites côté JavaScript et côté PHP.

Les fonctions statiques ont été remplacées par des méthodes d'objets. Les commentaires ont été retirés du code.
