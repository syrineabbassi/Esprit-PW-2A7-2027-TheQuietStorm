<?php
// Validation CÔTÉ SERVEUR (PHP). Le JavaScript (assets/js/validation.js) donne un retour immédiat,
// mais c'est toujours PHP qui fait foi : ces fonctions sont appelées par les contrôleurs.

function validateSponsor(array $d, Sponsor $model, int $id = 0): array
{
    $errors = [];
    $nom = $d['nom'];
    if (mb_strlen($nom) < 2 || mb_strlen($nom) > 80) {
        $errors[] = 'Le nom du sponsor doit contenir entre 2 et 80 caractères.';
    } elseif ($model->nameExists($nom, $id)) {
        $errors[] = 'Un sponsor porte déjà ce nom.';
    }
    if (mb_strlen($d['description']) < 10 || mb_strlen($d['description']) > 500) {
        $errors[] = 'La description doit contenir entre 10 et 500 caractères.';
    }
    if ($d['site_web'] !== '') {
        $urlOk = mb_strlen($d['site_web']) <= 190
            && filter_var($d['site_web'], FILTER_VALIDATE_URL)
            && preg_match('~^https?://~i', $d['site_web']);
        if (!$urlOk) {
            $errors[] = 'Le site web doit commencer par http:// ou https://.';
        }
    }
    return $errors;
}

/**
 * $isNew : la règle « date dans le futur » ne s'applique qu'à la création.
 * $ownerId : en Front Office, le sponsor choisi doit appartenir à l'utilisateur (null = pas de contrôle, Back Office).
 */
function validateEvenement(array $d, Sponsor $sponsors, bool $isNew, ?int $ownerId = null): array
{
    $errors = [];
    if (mb_strlen($d['titre']) < 3 || mb_strlen($d['titre']) > 100) {
        $errors[] = 'Le titre doit contenir entre 3 et 100 caractères.';
    }
    if (!isset(Evenement::TYPES[$d['type_evenement']])) {
        $errors[] = 'Choisissez un type d’événement valide.';
    }
    if (mb_strlen($d['description']) < 10 || mb_strlen($d['description']) > 500) {
        $errors[] = 'La description doit contenir entre 10 et 500 caractères.';
    }
    if (mb_strlen($d['lieu']) < 3 || mb_strlen($d['lieu']) > 120) {
        $errors[] = 'Le lieu doit contenir entre 3 et 120 caractères.';
    }

    // Règle métier : un nouvel événement doit avoir lieu dans le futur.
    $date = DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $d['date_evenement']);
    if (!$date || $date->format('Y-m-d H:i:s') !== $d['date_evenement']) {
        $errors[] = 'Saisissez une date et une heure valides.';
    } elseif ($isNew && $d['date_evenement'] < date('Y-m-d H:i:s')) {
        $errors[] = 'La date d’un nouvel événement doit être dans le futur.';
    }

    if ($d['places'] < 1 || $d['places'] > 1000) {
        $errors[] = 'Le nombre de places doit être compris entre 1 et 1 000.';
    }
    if ($d['budget'] < 0 || $d['budget'] > 1000000) {
        $errors[] = 'Le budget doit être compris entre 0 et 1 000 000 DT.';
    }

    // Règle métier : l'événement doit être lié à un sponsor existant (et actif pour une création).
    $sponsor = $sponsors->find($d['id_sponsor']);
    if (!$sponsor) {
        $errors[] = 'Choisissez un sponsor existant.';
    } else {
        if ($isNew && !$sponsor['actif']) {
            $errors[] = 'Ce sponsor est désactivé : choisissez un sponsor actif.';
        }
        if ($ownerId !== null && (int) $sponsor['id_user'] !== $ownerId) {
            $errors[] = 'Vous ne pouvez utiliser que vos propres sponsors.';
        }
    }
    return $errors;
}
