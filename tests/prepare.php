<?php
if (PHP_SAPI !== "cli") {
    exit();
}
$name = getenv("METEO_INSTALL_DB");
if (!preg_match('/^meteo_autonome_test_[a-z0-9]+$/', $name ?: "")) {
    exit(1);
}
$pdo = new PDO(
    "mysql:host=127.0.0.1;dbname=" . $name . ";charset=utf8mb4",
    "root",
    "",
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
$requete = $pdo->prepare(
    "INSERT INTO user(nom,prenom,email,mot_de_passe,role) VALUES(?,?,?,?,?)"
);
foreach (
    ["admin" => "admin", "alice" => "utilisateur", "bob" => "utilisateur"]
    as $who => $role
) {
    $requete->execute([
        "Test",
        $who,
        $who . "@meteo.test",
        password_hash("MeteoTest12345!", PASSWORD_DEFAULT),
        $role
    ]);
}
