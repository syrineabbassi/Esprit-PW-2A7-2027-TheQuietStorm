<?php
/**
 * session.php : LIAISON avec la session de The Quiet Storm.
 * À inclure en PREMIER dans chaque page de View/ (comme avant) :
 *     require_once __DIR__ . '/../../session.php';
 *
 * La session sécurisée, l'expiration après 30 min, les en-têtes HTTP et le jeton CSRF
 * viennent du projet (helpers/functions.php). Les fonctions du module gardent leur nom
 * et appellent celles du projet : les pages de View/ ne changent pas.
 * csrfToken() existe déjà dans le projet : elle n'est pas redéclarée ici.
 */
require_once __DIR__ . '/config.php';

// Contrôle d'accès
function estConnecte()
{
    return isLogged();
}

function exigerConnexion()
{
    requireModuleAccess('safespace');   // connecté + rôle autorisé pour le module
}

function exigerAdmin()
{
    requireAdmin();
}

// Message affiché une seule fois après une redirection
function setFlash($type, $msg)
{
    flash($type, $msg);
}

function getFlash()
{
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

// Jeton CSRF : les formulaires envoient le champ csrf_token, comparé au jeton du projet
function csrfValide()
{
    $token = $_POST['csrf_token'] ?? '';
    return !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], (string) $token);
}

/** À appeler au début de chaque traitement POST. */
function verifierCsrf()
{
    if (!csrfValide()) {
        http_response_code(400);
        die('Jeton de sécurité invalide. Rechargez la page et réessayez.');
    }
}
