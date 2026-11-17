# THE QUIET STORM - Module 5 Minutes Safe Space
Guide pas à pas pour débutant (VS Code + XAMPP + phpMyAdmin)

## 1. Ce que tu as appris et ce qu'on utilise
HTML, CSS, PHP (variables, tableaux, boucles, fonctions, POO), PDO + MySQL, MVC, JavaScript de base, Git/GitHub.
Rien d'autre (pas de framework, pas de Composer).

## 2. Installer et démarrer
1. Installe **XAMPP** (guide du cours) et **VS Code**.
2. Ouvre XAMPP Control Panel et clique **Start** sur **Apache** et **MySQL**.
3. Copie le dossier `quietstorm` dans `C:\xampp\htdocs\`.
4. Ouvre ce dossier dans VS Code : *File > Open Folder > htdocs/quietstorm*.

## 3. Créer la base de données (phpMyAdmin)
1. Ouvre `http://localhost/phpmyadmin`.
2. Clique sur l'onglet **Importer**.
3. Clique **Choisir un fichier** et sélectionne `database/quietstorm.sql`.
4. Clique **Importer** (en bas).
5. À gauche, tu vois la base `quietstorm` avec les tables `categorie` et `exercice`.

> Option manuelle : onglet **SQL**, colle le contenu de `quietstorm.sql`, puis **Exécuter**.

## 4. Tester
- Front office : `http://localhost/quietstorm/index.php`
- Séance : clique "Commencer" sur un exercice
- Back office : `http://localhost/quietstorm/index.php?controller=categorie&action=admin`
  et `...?controller=exercice&action=admin`

Si tu vois "Erreur de connexion" : MySQL n'est pas démarré, ou le nom de la base / mot de passe dans `config.php` est faux.

## 4 bis. Comment fonctionne le MVC dans ton projet
| Partie | Dossier | Rôle |
|---|---|---|
| Model | `models/` | Parle à la base de données (PDO) |
| View | `views/` | HTML + CSS, affiche les données |
| Controller | `controllers/` | Reçoit l'URL, appelle le model, choisit la view |

Chemin d'une page : URL -> `index.php` -> Controller -> Model -> Controller -> View.

## 5. Les fichiers à connaître
```
quietstorm/
├── index.php                      point d'entrée
├── config.php                     connexion PDO
├── database/quietstorm.sql        base de données
├── models/        Categorie.php, Exercice.php
├── controllers/   CategorieController.php, ExerciceController.php
├── views/
│   ├── front/     header, footer, categories, exercices, seance, fin_seance
│   └── back/      header, footer, categories/(liste, formulaire), exercices/(liste, formulaire)
└── public/
    ├── css/       style.css (front), admin.css (back)
    ├── js/        filtres.js, seance.js
    └── images/    (pour tes images/icônes)
```

## 6. Git / GitHub (tu l'as vu dans le cours)
```
git init
git add .
git commit -m "Structure MVC module 5 Minutes Safe Space"
git branch -M main
git remote add origin <lien-de-ton-depot>
git push -u origin main
```
Crée une branche à toi (`git checkout -b syrine-safe-space`) pour ne pas gêner tes camarades.

## 7. Semaine prochaine : CRUD
Dans chaque model, tu ajouteras : `ajouter()`, `modifier()`, `supprimer()` (avec `prepare` + `execute`).
Dans chaque controller : les actions correspondantes.
Les formulaires `formulaire.php` sont déjà prêts.
Les endroits à compléter sont marqués `TODO`.
