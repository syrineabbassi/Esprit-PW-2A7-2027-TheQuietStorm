<?php
require_once __DIR__ . '/../../../config.php';
requireAdmin();
redirect('modules/addiction/Controller/SuiviController.php?action=admin');
