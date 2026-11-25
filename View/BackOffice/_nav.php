<?php

require_once __DIR__ . '/../../membre3_bootstrap.php';

requireAdmin();

$activePage = $_GET['action'] ?? '';

?>

<style>

    .admin-nav {
        background: #350B1B;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
    }

    .nav-brand {
        color: #F1EAD2;
        font-family: Georgia, serif;
        font-size: 23px;
        font-weight: bold;
    }

    .nav-links {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .nav-links a {
        color: #F1EAD2;
        text-decoration: none;
        padding: 10px 15px;
        border-radius: 8px;
        font-size: 14px;
        transition: background 0.3s;
    }

    .nav-links a:hover {
        background: #6B3A5B;
    }

    .nav-links a.active {
        background: #F1EAD2;
        color: #350B1B;
        font-weight: bold;
    }

    .nav-links a:focus-visible {
        outline: 2px solid #D8C79B;
        outline-offset: 3px;
    }

    .admin-label {
        color: #D8C79B;
        font-size: 12px;
        margin-top: 5px;
    }

    @media screen and (max-width: 600px) {

        .admin-nav {
            flex-direction: column;
            align-items: flex-start;
        }

        .nav-links {
            flex-direction: column;
            width: 100%;
        }
    }

</style>

<nav class="admin-nav" aria-label="Administration">

    <div>

        <div class="nav-brand">
            The Quiet Storm
        </div>

        <div class="admin-label">
            Espace administration
        </div>

    </div>

    <div class="nav-links">

        <a href="<?= e(BASE_URL) ?>/index.php">

            Accueil

        </a>

        <a href="<?= e(BASE_URL) ?>/Controller/UserController.php?action=users"
           class="<?= $activePage === 'users' ? 'active' : '' ?>">

            Utilisateurs

        </a>

        <a href="<?= e(BASE_URL) ?>/Controller/UserController.php?action=resetHistory"
           class="<?= $activePage === 'resetHistory' ? 'active' : '' ?>">

            Historique des réinitialisations

        </a>

    </div>

</nav>