<?php
require_once __DIR__ . '/../../../config.php';
requireModuleAccess('evenements');
redirect('modules/sponsor/Controller/EvenementController.php');