<?php
function validateSentiment(array $donnees): array
{
    $errors = [];
    if (!preg_match("/\p{L}/u", $donnees["nom"])) {
        $errors[] = "Le nom du sentiment doit contenir au moins une lettre.";
    }
    if (mb_strlen($donnees["nom"]) < 2 || mb_strlen($donnees["nom"]) > 60) {
        $errors[] = "Le nom du sentiment doit contenir 2 à 60 caractères.";
    }
    if (
        mb_strlen($donnees["description"]) < 5 ||
        mb_strlen($donnees["description"]) > 500
    ) {
        $errors[] = "La description doit contenir 5 à 500 caractères.";
    }
    return $errors;
}
function validateScenario(array $donnees, SentimentC $sentiments): array
{
    $errors = [];
    if (
        mb_strlen($donnees["titre"]) < 3 ||
        mb_strlen($donnees["titre"]) > 100
    ) {
        $errors[] = "Le titre doit contenir 3 à 100 caractères.";
    }
    if (
        mb_strlen($donnees["situation"]) < 10 ||
        mb_strlen($donnees["situation"]) > 500
    ) {
        $errors[] = "La situation doit contenir 10 à 500 caractères.";
    }
    if (!isset(MeteoC::TYPES[$donnees["code_meteo"]])) {
        $errors[] = "Choisissez une météo valide.";
    }
    $sentiment = $sentiments->chercher($donnees["id_sentiment"]);
    if (!$sentiment) {
        $errors[] = "Choisissez un sentiment existant.";
    } elseif (!empty($donnees["actif"]) && !$sentiment["actif"]) {
        $errors[] =
            "Une carte publiée doit être liée à un sentiment actif. Activez ce sentiment ou gardez la carte désactivée.";
    }
    return $errors;
}
function validateMeteoEntry(array $donnees): array
{
    $errors = [];
    $date = DateTimeImmutable::createFromFormat("!Y-m-d", $donnees["jour"]);
    if (
        !$date ||
        $date->format("Y-m-d") !== $donnees["jour"] ||
        $donnees["jour"] > date("Y-m-d")
    ) {
        $errors[] = "Choisissez une date réelle, aujourd’hui ou dans le passé.";
    }
    if ($donnees["intensite"] < 1 || $donnees["intensite"] > 5) {
        $errors[] = "L’intensité doit être comprise entre 1 et 5.";
    }
    if ($donnees["note"] !== "" && mb_strlen(trim($donnees["note"])) < 10) {
        $errors[] =
            "Une note renseignée doit contenir au moins 10 caractères ; vous pouvez aussi la laisser vide.";
    }
    if (mb_strlen($donnees["note"]) > 2000) {
        $errors[] = "La note ne doit pas dépasser 2 000 caractères.";
    }
    return $errors;
}
function storeMeteoImage(?array $file): ?string
{
    if (!$file || $file["error"] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file["error"] !== UPLOAD_ERR_OK || $file["size"] > 2 * 1024 * 1024) {
        throw new DomainException("Photo : 2 Mo maximum.");
    }
    $info = @getimagesize($file["tmp_name"]);
    $types = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/webp" => "webp"
    ];
    $extension = $types[$info["mime"] ?? ""] ?? null;
    if (!$extension || $info[0] > 6000 || $info[1] > 6000) {
        throw new DomainException(
            "Photo JPG, PNG ou WEBP uniquement, 6 000 pixels maximum."
        );
    }
    $folder = __DIR__ . "/../assets/uploads/meteo";
    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }
    $name = bin2hex(random_bytes(16)) . "." . $extension;
    if (!move_uploaded_file($file["tmp_name"], $folder . "/" . $name)) {
        throw new DomainException("Impossible d’enregistrer la photo.");
    }
    return "assets/uploads/meteo/" . $name;
}
function removeMeteoImage(?string $path): void
{
    if (
        $path &&
        preg_match(
            '~^assets/uploads/meteo/[a-f0-9]{32}\.(jpg|png|webp)$~',
            $path
        ) &&
        is_file(__DIR__ . "/../" . $path)
    ) {
        unlink(__DIR__ . "/../" . $path);
    }
}
