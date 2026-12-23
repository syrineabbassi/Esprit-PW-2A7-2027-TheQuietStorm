<?php
// Module 02 « 5 min de calme » (Sirine) : le module est dans modules/safespace/ (structure Model / Controller / View)
require_once __DIR__ . '/../../../config.php';
requireModuleAccess('safespace');
redirect('modules/safespace/View/FrontOffice/safespace.php');
