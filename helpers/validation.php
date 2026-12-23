<?php
require_once __DIR__ . '/../model/User.php';

// Les mêmes règles existent côté navigateur dans assets/app.js (contrôle client) :
// ici c'est le contrôle SERVEUR, celui qui fait foi.

function passwordStrong(string $p): bool {
    return strlen($p) >= 8 && strlen($p) <= 72 && preg_match('/[A-Z]/', $p) && preg_match('/[0-9]/', $p);
}
const PASSWORD_RULE_MSG = 'Mot de passe : 8 à 72 caractères, une majuscule et un chiffre.';

/** Lit les champs du formulaire utilisateur (trim) */
function postUserData(?array $post = null): array {
    $post = $post ?? $_POST;
    $d = [];
    foreach (User::FIELDS as $k) $d[$k] = trim((string)($post[$k] ?? ''));
    $d['mot_de_passe'] = (string)($post['mot_de_passe'] ?? '');
    $d['confirm']      = (string)($post['confirm'] ?? '');
    $d['role']         = (string)($post['role'] ?? 'utilisateur');
    return $d;
}

/** Garde les saisies pour ré-afficher le formulaire, SANS les mots de passe */
function rememberOld(array $d): void {
    unset($d['mot_de_passe'], $d['confirm']);
    $_SESSION['old'] = $d;
}

function validDate(string $s): bool {
    $dt = DateTime::createFromFormat('!Y-m-d', $s);          // « ! » : heure à 00:00
    if (!$dt || $dt->format('Y-m-d') !== $s) return false;
    $t = $dt->getTimestamp();
    return $t < strtotime('today') && $t >= strtotime('today -120 years');   // strictement avant aujourd'hui
}

/**
 * Validation commune : inscription, profil, ajout/modification admin.
 * $users : UserController (pour vérifier l'unicité de l'email et du pseudo).
 * Retourne un tableau d'erreurs.
 */
function validateUserData(array $d, int $exceptId = 0, bool $withPassword = true, $users = null): array {
    $err = [];
    if (!in_array($d['role'], roles(), true)) $err[] = 'Rôle invalide.';
    if (!preg_match('/^[\p{L} \-\']{2,50}$/u', $d['nom']))    $err[] = 'Nom invalide (2 à 50 lettres).';
    if (!preg_match('/^[\p{L} \-\']{2,50}$/u', $d['prenom'])) $err[] = 'Prénom invalide (2 à 50 lettres).';
    if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($d['email']) > 100) $err[] = 'Email invalide (100 caractères max).';
    elseif ($users && $users->emailExists($d['email'], $exceptId)) $err[] = 'Cet email est déjà utilisé.';

    // Pseudo (anonymat) : obligatoire pour un utilisateur, unique
    if ($d['role'] === 'utilisateur' && $d['pseudo'] === '') $err[] = 'Le pseudo est obligatoire.';
    if ($d['pseudo'] !== '') {
        if (!preg_match('/^[A-Za-z0-9_]{3,20}$/', $d['pseudo'])) $err[] = 'Pseudo : 3 à 20 caractères (lettres, chiffres, _).';
        elseif ($users && $users->pseudoExists($d['pseudo'], $exceptId)) $err[] = 'Ce pseudo est déjà pris.';
    }
    if ($d['telephone'] !== ''       && !preg_match('/^[0-9+ ]{8,15}$/', $d['telephone']))       $err[] = 'Téléphone invalide (8 à 15 chiffres).';
    if ($d['contact_urgence'] !== '' && !preg_match('/^[0-9+ ]{8,15}$/', $d['contact_urgence'])) $err[] = 'Contact d\'urgence invalide (8 à 15 chiffres).';
    if ($d['date_naissance'] !== '' && !validDate($d['date_naissance'])) $err[] = 'Date de naissance invalide (elle doit être antérieure à aujourd\'hui).';
    if (!in_array($d['sexe'], ['', 'homme', 'femme'], true)) $err[] = 'Sexe invalide.';
    if ($d['specialite'] !== '' && !preg_match('/^[\p{L}0-9 \-\'\/,.()]{2,100}$/u', $d['specialite'])) $err[] = 'Spécialité invalide (2 à 100 caractères).';
    if ($d['num_ordre'] !== ''  && !preg_match('/^[A-Za-z0-9\/\- ]{3,50}$/', $d['num_ordre']))         $err[] = 'N° d\'ordre invalide (3 à 50 caractères : lettres, chiffres, / -).';
    if ($withPassword) {
        if (!passwordStrong($d['mot_de_passe'])) $err[] = PASSWORD_RULE_MSG;
        if ($d['mot_de_passe'] !== $d['confirm']) $err[] = 'Les mots de passe ne correspondent pas.';
    }
    if ($d['role'] === 'medecin' && ($d['specialite'] === '' || $d['num_ordre'] === ''))
        $err[] = 'Spécialité et numéro d\'ordre obligatoires pour un médecin.';
    return $err;
}

/** Statut venant d'un formulaire admin : doit appartenir à la liste autorisée */
function validStatut(string $s): bool { return in_array($s, statuts(), true); }
