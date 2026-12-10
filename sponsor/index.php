<?php
require_once __DIR__ . '/bootstrap.php';
$user = currentUser();
if (!$user) {
    redirect(url('View/FrontOffice/login.php'));
}
redirect(url('Controller/EvenementController.php' . ($user['role'] === 'admin' ? '?space=back' : '')));
