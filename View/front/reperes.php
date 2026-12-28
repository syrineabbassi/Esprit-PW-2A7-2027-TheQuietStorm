<?php
require_once __DIR__.'/../../helpers/app.php';
require_once __DIR__.'/../../Controller/RepereC.php';
requireLogin();
$bilan=(new RepereC())->pourUtilisateur((int)currentUser()['id_user']);
renderApp('front/meteo/reperes.php',['title'=>'Mes repères de la semaine','bilan'=>$bilan]);
