<?php

require_once __DIR__ . '/../../membre3_bootstrap.php';

requireAdmin();

$users = $users ?? [];

$success = flash('success');
$error = flash('error');

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Gestion des utilisateurs | The Quiet Storm</title>

    <link rel="stylesheet"
          href="<?= e(BASE_URL) ?>/assets/css/password.css">

    <style>

        .admin-container {
            max-width: 1400px;
            margin: 40px auto;
            padding: 30px;
            background: #F1EAD2;
            border-radius: 15px;
        }

        .description {
            margin-bottom: 30px;
        }

        .table-container {
            overflow-x: auto;
            margin-top: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th {
            background: #350B1B;
            color: #F1EAD2;
            padding: 15px;
            text-align: left;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #D8C79B;
            font-size: 14px;
        }

        tr:hover {
            background: #F5F1E7;
        }

        .btn-reset {
            background: #3B5226;
            color: #F1EAD2;
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-reset:hover {
            background: #12281F;
        }

        .btn-history {
            display: inline-block;
            background: #350B1B;
            color: #F1EAD2;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            margin-top: 20px;
        }

        .btn-history:hover {
            background: #451437;
        }

        .empty-message {
            text-align: center;
            padding: 30px;
            color: #6B3A5B;
        }

    </style>

</head>

<body>

    <main class="admin-container">

        <?php require __DIR__ . '/_nav.php'; ?>

        <h1>Gestion des utilisateurs</h1>

        <p class="description">

            Envoyez un lien de réinitialisation
            du mot de passe aux utilisateurs.

        </p>

        <?php if ($success): ?>

            <div class="alert-success" role="status">

                <?= e($success) ?>

            </div>

        <?php endif; ?>

        <?php if ($error): ?>

            <div class="alert-error" role="alert">

                <?= e($error) ?>

            </div>

        <?php endif; ?>

        <p>
            Nombre d'utilisateurs :
            <strong><?= count($users) ?></strong>
        </p>

        <div class="table-container">

            <table>

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if (empty($users)): ?>

                        <tr>
                            <td colspan="7"
                                class="empty-message">

                                Aucun utilisateur trouvé.

                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($users as $user): ?>

                            <tr>

                                <td>
                                    <?= e($user['id_user']) ?>
                                </td>

                                <td>
                                    <?= e($user['nom']) ?>
                                </td>

                                <td>
                                    <?= e($user['prenom']) ?>
                                </td>

                                <td>
                                    <?= e($user['email']) ?>
                                </td>

                                <td>
                                    <?= e($user['role']) ?>
                                </td>

                                <td>
                                    <?= e($user['statut']) ?>
                                </td>

                                <td>

                                    <form
                                        action="<?= e(BASE_URL) ?>/Controller/UserController.php?action=sendReset"
                                        method="POST"
                                        data-confirm="Voulez-vous envoyer un lien de réinitialisation à cet utilisateur ?">

                                        <?= csrfField() ?>

                                        <input
                                            type="hidden"
                                            name="id_user"
                                            value="<?= e($user['id_user']) ?>">

                                        <button
                                            type="submit"
                                            class="btn-reset">

                                            Envoyer un lien

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <a class="btn-history"
           href="<?= e(BASE_URL) ?>/Controller/UserController.php?action=resetHistory">

            Consulter l'historique des demandes

        </a>

    </main>

<script src="<?= e(BASE_URL) ?>/assets/js/membre3-confirm.js"></script>
</body>

</html>