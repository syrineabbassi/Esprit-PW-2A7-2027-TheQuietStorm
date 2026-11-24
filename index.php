<?php
// index.php : point d'entrée unique (front controller)
// Exemples d'URL :
//   index.php                                      -> liste des catégories
//   index.php?controller=exercice&action=liste&id=1 -> exercices d'une catégorie
//   index.php?controller=exercice&action=seance&id=1
//   index.php?controller=exercice&action=fin&id=1
//   index.php?controller=categorie&action=admin     -> back office

$controller = isset($_GET['controller']) ? $_GET['controller'] : 'categorie';
$action     = isset($_GET['action'])     ? $_GET['action']     : 'index';

if ($controller == 'categorie') {
    require_once 'controllers/CategorieController.php';
    $c = new CategorieController();
} elseif ($controller == 'exercice') {
    require_once 'controllers/ExerciceController.php';
    $c = new ExerciceController();
} else {
    die('Controller introuvable');
}

if (method_exists($c, $action)) {
    $c->$action();
} else {
    die('Action introuvable');
}
