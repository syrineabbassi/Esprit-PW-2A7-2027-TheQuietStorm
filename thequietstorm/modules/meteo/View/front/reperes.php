<?php
require_once __DIR__.'/../../helpers/app.php';
require_once __DIR__.'/../../Controller/RepereC.php';
requireModuleAccess('meteo');
$bilan=(new RepereC())->pourUtilisateur((int)currentUser()['id']);
renderApp('front/meteo/reperes.php',['title'=>'Mes repères de la semaine','bilan'=>$bilan]);
