<?php
require_once __DIR__ . '/../../../config.php';
requireModuleAccess('addiction');
redirect('modules/addiction/Controller/SuiviController.php?action=index');
