<?php
$icBase = ADDICTION_BASE_URL . '/Controller/SuiviController.php';

$icAdmin = in_array($icAction, ['admin', 'statistiques'], true);

$icActive = in_array($icAction, ['ajouter', 'modifier'], true)
    ? 'index' : $icAction;

$icLinks = $icAdmin
    ? [
        'admin' => "Suivi d'addiction",
        'statistiques' => 'Statistiques'
    ]
    : [
        'index' => 'Mes suivis',
        'progression' => 'Ma progression',
        'historique' => 'Historique',
        'journal' => 'Mon journal',
        'weeklyBloom' => 'The Weekly Bloom'
    ];
?>

<header class="ic-navigation">

    <?php
    if ($icAdmin) {
        include __DIR__ . '/../../../view/back/_nav.php';
    } else {
        include __DIR__ . '/../../../view/front/_header.php';
    }
    ?>

    <nav class="ic-module-nav" aria-label="Invisible Cycle">

        <strong>Invisible Cycle</strong>

        <span>
            <?php foreach ($icLinks as $icKey => $icLabel): ?>
                <a href="<?= e($icBase) ?>?action=<?= e($icKey) ?>"
                    <?= $icActive === $icKey ? 'class="active" aria-current="page"' : '' ?>>
                    <?= e($icLabel) ?>
                </a>
            <?php endforeach; ?>
        </span>

    </nav>

</header>