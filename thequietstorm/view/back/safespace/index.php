<?php
// Module 02 « 5 min de calme » (Sirine) : le back office est dans modules/safespace/View/BackOffice/
require_once __DIR__ . '/../../../config.php';
requireAdmin();
redirect('modules/safespace/View/BackOffice/categorieList.php');
