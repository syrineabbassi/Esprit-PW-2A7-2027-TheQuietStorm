<?php
// Controller Categorie : reçoit la demande, appelle le Model, choisit la View
require_once __DIR__ . '/../models/Categorie.php';

class CategorieController
{
    // Front office : page "Espace de 5 minutes" (liste des catégories)
    public function index()
    {
        $categorieModel = new Categorie();
        $categories = $categorieModel->afficherToutes();
        require __DIR__ . '/../views/front/categories.php';
    }

    // Back office : liste des catégories
    public function admin()
    {
        $categorieModel = new Categorie();
        $categories = $categorieModel->afficherToutes();
        require __DIR__ . '/../views/back/categories/liste.php';
    }

    // TODO semaine prochaine (CRUD) :
    // ajouter(), modifier(), supprimer()
}
