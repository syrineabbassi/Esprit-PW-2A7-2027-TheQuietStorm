<?php
// Installation en ligne de commande : crée la base, les tables et des données d'exemple (une seule fois).
//   php install.php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$name = getenv('SPONSOR_INSTALL_DB') ?: 'thequietstorm_sponsor';
if ($name !== 'thequietstorm_sponsor' && !preg_match('/^sponsor_test_[a-z0-9]+$/', $name)) {
    fwrite(STDERR, "Nom de base refusé.\n");
    exit(1);
}
try {
    $pdo = new PDO('mysql:host=127.0.0.1;charset=utf8mb4', getenv('DB_USER') ?: 'root', getenv('DB_PASSWORD') ?: '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $pdo->exec('CREATE DATABASE IF NOT EXISTS ' . $name . ' CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $pdo->exec('USE ' . $name);
    $pdo->exec(file_get_contents(__DIR__ . '/database/install.sql'));

    // Données d'exemple seulement si la base est vide.
    if ((int) $pdo->query('SELECT COUNT(*) FROM user')->fetchColumn() === 0) {
        $q = $pdo->prepare('INSERT INTO user (nom, prenom, email, mot_de_passe, role) VALUES (?, ?, ?, ?, ?)');
        $q->execute(['Demo', 'Admin', 'sponsor.admin@quietstorm.test', password_hash('SponsorDemo2026!', PASSWORD_DEFAULT), 'admin']);
        $admin = (int) $pdo->lastInsertId();
        $q->execute(['Demo', 'Utilisateur', 'sponsor.user@quietstorm.test', password_hash('SponsorDemo2026!', PASSWORD_DEFAULT), 'utilisateur']);
        $user = (int) $pdo->lastInsertId();

        // [nom, description, site, propriétaire]
        $sponsors = [
            ['Fondation Équilibre', 'Fondation fictive qui finance des ateliers de gestion du stress et de soutien psychologique.', 'https://example.org/equilibre', $admin],
            ['Association Respire', 'Association fictive pour la méditation, la respiration et la prévention de l’épuisement.', 'https://example.org/respire', $admin],
            ['Café Solidaire Parenthèse', 'Café fictif qui accueille des groupes de parole et des rencontres bienveillantes.', null, $user],
        ];
        $ids = [];
        $q = $pdo->prepare('INSERT INTO sponsor (nom, description, site_web, id_user) VALUES (?, ?, ?, ?)');
        foreach ($sponsors as $i => $s) { $q->execute($s); $ids[$i] = (int) $pdo->lastInsertId(); }

        // [titre, type, description, jours à venir, heure, lieu, places, budget, statut, index sponsor, propriétaire]
        $events = [
            ['Atelier anti-stress', 'atelier', 'Techniques simples de respiration et de relaxation pour apaiser la pression du quotidien.', 10, '18:00', 'Salle Sérénité, Tunis', 20, 1500, 'valide', 0, $admin],
            ['Conférence : parler de santé mentale', 'conference', 'Des professionnels expliquent comment reconnaître les signes de mal-être et où trouver de l’aide.', 17, '17:30', 'Amphithéâtre principal', 80, 4000, 'valide', 0, $admin],
            ['Webinaire : mieux dormir', 'webinaire', 'Comprendre le lien entre sommeil et santé mentale, avec des habitudes faciles à adopter.', 8, '20:00', 'En ligne', 150, 500, 'valide', 1, $admin],
            ['Marche solidaire pour le bien-être', 'marche_solidaire', 'Une marche douce en groupe pour s’aérer et soutenir les associations de santé mentale.', 24, '09:30', 'Parc du Belvédère, Tunis', 60, 800, 'valide', 1, $admin],
            ['Groupe de parole : se sentir moins seul', 'groupe_parole', 'Un cercle d’échange bienveillant, animé par une personne formée, sans jugement.', 12, '19:00', 'Café Solidaire Parenthèse', 12, 300, 'en_attente', 2, $user],
        ];
        $q = $pdo->prepare('INSERT INTO evenement (titre, type_evenement, description, date_evenement, lieu, places, budget, statut, id_sponsor, id_user) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        foreach ($events as [$titre, $type, $desc, $jours, $heure, $lieu, $places, $budget, $statut, $sp, $owner]) {
            $date = (new DateTimeImmutable('today'))->modify('+' . $jours . ' days ' . $heure)->format('Y-m-d H:i:s');
            $q->execute([$titre, $type, $desc, $date, $lieu, $places, $budget, $statut, $ids[$sp], $owner]);
        }
    }
    echo "Base prête : $name\n";
} catch (Throwable $e) {
    fwrite(STDERR, $e->getMessage() . "\n");
    exit(1);
}
