<?php

require_once __DIR__ . '/../../membre3_bootstrap.php';

requireAdmin();

$history = $history ?? [];

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Historique des réinitialisations</title>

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

        .admin-header {
            margin-bottom: 30px;
        }

        .admin-header p {
            text-align: center;
            color: #6B3A5B;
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

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .status-valid {
            background: #DFE9D7;
            color: #3B5226;
        }

        .status-invalid {
            background: #F4DADA;
            color: #6B2430;
        }

        .status-expired {
            background: #E5DFD5;
            color: #65584B;
        }

        .empty-message {
            padding: 30px;
            text-align: center;
            color: #6B3A5B;
        }

        .admin-button {
            display: inline-block;
            background: #350B1B;
            color: #F1EAD2;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            margin-top: 20px;
        }

        .admin-button:hover {
            background: #451437;
        }

    </style>

</head>

<body>

    <main class="admin-container">

        <?php require __DIR__ . '/_nav.php'; ?>

        <div class="admin-header">

            <h1>Historique des réinitialisations</h1>

            <p>
                Consultez les demandes de réinitialisation
                des mots de passe.
            </p>

        </div>

        <p>
            Nombre total de demandes :
            <strong><?= count($history) ?></strong>
        </p>

        <div class="table-container">

            <table>

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Date de demande</th>
                        <th>Date d'expiration</th>
                        <th>Statut</th>

                    </tr>

                </thead>

                <tbody>

                    <?php if (empty($history)): ?>

                        <tr>

                            <td colspan="7"
                                class="empty-message">

                                Aucune demande de
                                réinitialisation enregistrée.

                            </td>

                        </tr>

                    <?php else: ?>

                        <?php foreach ($history as $item): ?>

                            <tr>

                                <td>
                                    <?= e($item['id_reset']) ?>
                                </td>

                                <td>
                                    <?= e($item['nom']) ?>
                                </td>

                                <td>
                                    <?= e($item['prenom']) ?>
                                </td>

                                <td>
                                    <?= e($item['email']) ?>
                                </td>

                                <td>
                                    <?= e($item['date_demande']) ?>
                                </td>

                                <td>
                                    <?= e($item['date_expiration']) ?>
                                </td>

                                <td>

                                    <?php if ($item['statut'] === 'Valide'): ?>

                                        <span class="status status-valid">
                                            Valide
                                        </span>

                                    <?php elseif ($item['statut'] === 'Expire'): ?>

                                        <span class="status status-expired">
                                            Expiré
                                        </span>

                                    <?php else: ?>

                                        <span class="status status-invalid">
                                            Invalide
                                        </span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <a class="admin-button"
           href="<?= e(BASE_URL) ?>/Controller/UserController.php?action=users">

            &larr; Retour à la liste des utilisateurs

        </a>

    </main>

</body>

</html>