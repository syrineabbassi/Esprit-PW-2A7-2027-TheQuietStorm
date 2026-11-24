<?php
/**
 * controller/UserController.php?action=...
 *
 * Fichier partagé : un bloc par action, ne pas modifier le bloc d'un autre.
 *   unlock                              -> Sirine
 *   approve                             -> Khalil
 *   updateProfile, updatePhoto, edit    -> Molka
 *   add, delete, deleteAccount          -> Fatma
 *   toggle, export, changeRole, ...     -> Mahdi
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../model/User.php';

$action = $_GET['action'] ?? '';

// =====================================================================
// UNLOCK (Sirine) : l'admin déverrouille un compte
// =====================================================================
if ($action === 'unlock') {
    requireAdmin();
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('view/back/login_log.php');
    }
    checkCsrf();

    $id   = (int) ($_POST['id_user'] ?? 0);
    $user = User::findById($id);
    if (!$user) {
        flash('error', 'Utilisateur introuvable.');
    } else {
        User::unlock($id);
        flash('success', 'Le compte ' . $user['email'] . ' est déverrouillé.');
    }
    redirect('view/back/login_log.php');
}

http_response_code(404);
echo 'Action inconnue.';
