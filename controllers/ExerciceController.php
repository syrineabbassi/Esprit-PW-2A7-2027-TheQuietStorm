<?php
// Controller Exercice
require_once __DIR__ . '/../models/Exercice.php';
require_once __DIR__ . '/../models/Categorie.php';

class ExerciceController
{
    // Front office : liste des exercices d'une catégorie
    public function liste()
    {
        $id = isset($_GET['id']) ? $_GET['id'] : 1;
        $categorieModel = new Categorie();
        $exerciceModel  = new Exercice();
        $categorie = $categorieModel->afficherUne($id);
        $exercices = $exerciceModel->afficherParCategorie($id);
        require __DIR__ . '/../views/front/exercices.php';
    }

    // Front office : page de la séance (cercle de respiration)
    public function seance()
    {
        $id = isset($_GET['id']) ? $_GET['id'] : 1;
        $exerciceModel = new Exercice();
        $exercice = $exerciceModel->afficherUn($id);
        require __DIR__ . '/../views/front/seance.php';
    }

    // Front office : page "Séance terminée"
    public function fin()
    {
        $id = isset($_GET['id']) ? $_GET['id'] : 1;
        $exerciceModel = new Exercice();
        $exercice = $exerciceModel->afficherUn($id);
        require __DIR__ . '/../views/front/fin_seance.php';
    }

    // Back office : liste des exercices
    public function admin()
    {
        $exerciceModel = new Exercice();
        $exercices = $exerciceModel->afficherTous();
        require __DIR__ . '/../views/back/exercices/liste.php';
    }

    // TODO semaine prochaine (CRUD) :
    // ajouter(), modifier(), supprimer()
}
