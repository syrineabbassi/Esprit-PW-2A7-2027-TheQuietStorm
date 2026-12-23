<?php
require_once __DIR__ . '/../../../config.php';
requireModuleAccess('meteo');
redirect('modules/meteo/View/front/meteo.php');