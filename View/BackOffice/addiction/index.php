<?php

require_once __DIR__ . '/../../../membre3_bootstrap.php';

requireAdmin();

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Administration Invisible Cycle</title>

    <link rel="stylesheet"
          href="<?= e(BASE_URL) ?>/assets/css/addiction.css?v=3">

</head>

<body>

    <header class="navbar">

        <div class="brand">

            <h2>The Quiet Storm</h2>

            <p>Espace administration</p>

        </div>

        <nav>

            <a href="<?= e(BASE_URL) ?>/index.php">
                Accueil
            </a>

            <a href="<?= e(BASE_URL) ?>/Controller/UserController.php?action=users">
                Utilisateurs
            </a>

            <a href="<?= e($base) ?>?action=admin"
               class="active">
                Suivi d'addiction
            </a>

            <a href="<?= e($base) ?>?action=statistiques">
                Statistiques
            </a>

        </nav>

    </header>

    <main class="container">

        <section class="hero">

            <span class="subtitle">INVISIBLE CYCLE</span>

            <h1>Administration du suivi d'addiction</h1>

            <p>
                Consultez les indicateurs globaux
                du module Invisible Cycle.
            </p>

            <a class="btn-primary"
               href="<?= e($base) ?>?action=statistiques">

                Consulter les statistiques

            </a>

        </section>

        <section class="stats-grid">

            <div class="stat-card">

                <span>Utilisateurs ayant un suivi</span>

                <h2>
                    <?= (int) $stats['total_utilisateurs'] ?>
                </h2>

            </div>

            <div class="stat-card">

                <span>Nombre total de suivis</span>

                <h2>
                    <?= (int) $stats['total_suivis'] ?>
                </h2>

            </div>

            <div class="stat-card">

                <span>Objectifs avec un suivi</span>

                <h2>
                    <?= (int) $stats['total_progressions'] ?>
                </h2>

            </div>

        </section>

        <section class="content-card">

            <h2>Gestion du module Invisible Cycle</h2>

            <div class="information">

                Cet espace permet de consulter
                les statistiques générales du module,
                tout en respectant la confidentialité
                des données personnelles des utilisateurs.

            </div>

            <a class="btn-primary"
               href="<?= e($base) ?>?action=statistiques">

                Voir les statistiques détaillées

            </a>

            <a class="btn-secondary"
               href="<?= e(BASE_URL) ?>/index.php">

                Retour à l'accueil

            </a>

        </section>

        <!-- Gestion des progressions -->
        <section class="content-card">

            <h2>Gestion des progressions</h2>

<?php if ($message = flash('success')) { ?>
    <div class="information">
        <?= e($message) ?>
    </div>
<?php } ?>

<?php if ($message = flash('error')) { ?>
    <div class="information">
        <?= e($message) ?>
    </div>
<?php } ?>

<h3>Ajouter une progression</h3>

<form method="POST"
      action="<?= e($base) ?>?action=adminAjouterProgression">

    <?= csrfField() ?>

    <div class="form-group">
        <label for="date_debut">Date de début</label>

        <input type="date"
               id="date_debut"
               name="date_debut"
               max="<?= date('Y-m-d') ?>"
               required>
    </div>

    <div class="form-group">
        <label for="objectif_personnel">
            Objectif personnel
        </label>

        <textarea id="objectif_personnel"
                  name="objectif_personnel"
                  maxlength="1000"
                  placeholder="Saisissez votre objectif..."
                  required></textarea>
    </div>

    <button type="submit" class="btn-primary">
        Ajouter la progression
    </button>

</form>

<hr>

<h3>Modifier une progression</h3>

<?php foreach ($mesProgressions as $p) { ?>

    <details>

        <summary class="btn-secondary">
            Modifier la progression n°<?= (int) $p['id_progression'] ?>
        </summary>

        <form method="POST"
              action="<?= e($base) ?>?action=adminModifierProgression">

            <?= csrfField() ?>

            <input type="hidden"
                   name="id_progression"
                   value="<?= (int) $p['id_progression'] ?>">

            <div class="form-group">

                <label>Date de début</label>

                <input type="date"
                       name="date_debut"
                       value="<?= e($p['date_debut']) ?>"
                       max="<?= date('Y-m-d') ?>"
                       required>

            </div>

            <div class="form-group">

                <label>Objectif personnel</label>

                <textarea name="objectif_personnel"
                          maxlength="1000"
                          required><?= e($p['objectif_personnel']) ?></textarea>

            </div>

            <button type="submit" class="btn-primary">
                Enregistrer les modifications
            </button>

        </form>

<form method="POST"
      action="<?= e($base) ?>?action=adminSupprimerProgression"
      data-confirm="Supprimer cette progression et ses suivis associes ?">

    <?= csrfField() ?>

    <input type="hidden"
           name="id_progression"
           value="<?= (int) $p['id_progression'] ?>">

    <button type="submit"
            class="btn-primary"
            style="background-color: #A12636; margin-top: 10px;">
        Supprimer la progression
    </button>

</form>


    </details>

    <br>

<?php } ?>




            <table style="width:100%; text-align:center;">

                <thead>
                    <tr>
                        <th>ID Progression</th>
                        <th>ID Utilisateur</th>
                        <th>Date de debut</th>
                        <th>Nombre de suivis</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($progressions as $p) { ?>

                        <tr>
                            <td><?= (int) $p['id_progression'] ?></td>
                            <td><?= (int) $p['id_user'] ?></td>
                            <td><?= e($p['date_debut']) ?></td>
                            <td><?= (int) $p['nombre_suivis'] ?></td>
                        </tr>

                    <?php } ?>

                    <?php if (empty($progressions)) { ?>

                        <tr>
                            <td colspan="4">
                                Aucune progression disponible.
                            </td>
                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </section>


        <!-- Gestion des suivis -->
        <section class="content-card">

            <h2>Gestion des suivis</h2>

<h3>Ajouter un suivi</h3>

<?php if (empty($mesProgressions)) { ?>

    <div class="information">
        Vous devez ajouter une progression avant de creer un suivi.
    </div>

<?php } else { ?>

<form method="POST"
      action="<?= e($base) ?>?action=adminAjouterSuivi">

    <?= csrfField() ?>

    <div class="form-group">

        <label for="id_progression">
            Progression associee
        </label>

        <select id="id_progression"
                name="id_progression"
                required>

            <option value="">
                Choisir une progression
            </option>

            <?php foreach ($mesProgressions as $p) { ?>

                <option value="<?= (int) $p['id_progression'] ?>">
                    <?= e($p['objectif_personnel']) ?>
                </option>

            <?php } ?>

        </select>

    </div>

    <div class="form-group">

        <label for="date_activite">
            Date d'activite
        </label>

        <input type="date"
               id="date_activite"
               name="date_activite"
               max="<?= date('Y-m-d') ?>"
               required>

    </div>

    <div class="form-group">

        <label for="type_activite">
            Type d'activite
        </label>

        <select id="type_activite"
                name="type_activite"
                required>

            <option value="">Choisir une activite</option>
            <option value="Activité sportive">Activite sportive</option>
            <option value="Meditation">Meditation</option>
            <option value="Lecture">Lecture</option>
            <option value="Relaxation">Relaxation</option>
            <option value="Reduction du temps d'ecran">
                Reduction du temps d'ecran
            </option>
            <option value="Autre">Autre</option>

        </select>

    </div>

    <div class="form-group">

        <label for="description">Description</label>

        <textarea id="description"
                  name="description"
                  maxlength="2000"
                  placeholder="Decrivez votre activite..."></textarea>

    </div>

    <div class="form-group">

        <label for="ressenti">Ressenti</label>

        <select id="ressenti" name="ressenti">

            <option value="">Choisir un ressenti</option>
            <option value="Très bien">Tres bien</option>
            <option value="Bien">Bien</option>
            <option value="Moyen">Moyen</option>
            <option value="Mal">Mal</option>
            <option value="Très mal">Tres mal</option>

        </select>

    </div>

    <button type="submit" class="btn-primary">
        Ajouter le suivi
    </button>

</form>

<?php } ?>

<br>

<hr>

<h3>Modifier un suivi</h3>

<?php foreach ($mesSuivis as $s) { ?>

    <details>

        <summary class="btn-secondary">
            Modifier le suivi n°<?= (int) $s['id_suivi'] ?>
        </summary>

        <form method="POST"
              action="<?= e($base) ?>?action=adminModifierSuivi">

            <?= csrfField() ?>

            <input type="hidden"
                   name="id_suivi"
                   value="<?= (int) $s['id_suivi'] ?>">

            <div class="form-group">

                <label>Progression associee</label>

                <p><?= e($s['objectif_personnel']) ?></p>

            </div>

            <div class="form-group">

                <label>Date d'activite</label>

                <input type="date"
                       name="date_activite"
                       value="<?= e($s['date_activite']) ?>"
                       max="<?= date('Y-m-d') ?>"
                       required>

            </div>

            <div class="form-group">

                <label>Type d'activite</label>

                <input type="text"
                       name="type_activite"
                       value="<?= e($s['type_activite']) ?>"
                       maxlength="100"
                       required>

            </div>

            <div class="form-group">

                <label>Description</label>

                <textarea name="description"
                          maxlength="2000"><?= e($s['description']) ?></textarea>

            </div>

            <div class="form-group">

                <label>Ressenti</label>

                <input type="text"
                       name="ressenti"
                       value="<?= e($s['ressenti']) ?>"
                       maxlength="255">

            </div>
            <button type="submit" class="btn-primary">
                Enregistrer les modifications du suivi
            </button>
        </form>

        <form method="POST"
              action="<?= e($base) ?>?action=adminSupprimerSuivi"
              data-confirm="Voulez-vous vraiment supprimer ce suivi ?">

            <?= csrfField() ?>

            <input type="hidden"
                   name="id_suivi"
                   value="<?= (int) $s['id_suivi'] ?>">

            <button type="submit"
                    class="btn-primary"
                    style="background-color: #A12636; margin-top: 10px;">
                Supprimer le suivi
            </button>
        </form>
    </details>

    <br>

<?php } ?>



            <table style="width:100%; text-align:center;">

                <thead>
                    <tr>
                        <th>ID Suivi</th>
                        <th>ID Progression</th>
                        <th>ID Utilisateur</th>
                        <th>Date d'activite</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($suivis as $s) { ?>

                        <tr>
                            <td><?= (int) $s['id_suivi'] ?></td>
                            <td><?= (int) $s['id_progression'] ?></td>
                            <td><?= (int) $s['id_user'] ?></td>
                            <td><?= e($s['date_activite']) ?></td>
                        </tr>

                    <?php } ?>

                    <?php if (empty($suivis)) { ?>

                        <tr>
                            <td colspan="4">
                                Aucun suivi disponible.
                            </td>
                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </section>



    </main>

    <footer>

        <p>The Quiet Storm | ESPRIT — Administration</p>

    </footer>
    <script src="<?= e(BASE_URL) ?>/assets/js/addiction.js?v=4"></script>
<script src="<?= e(BASE_URL) ?>/assets/js/membre3-confirm.js"></script>
</body>
</html>