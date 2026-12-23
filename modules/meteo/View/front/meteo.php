<?php
require_once __DIR__ . "/../../helpers/app.php";
require_once __DIR__ . "/../../Controller/JournalC.php";
require_once __DIR__ . "/../../Controller/MeteoC.php";
require_once __DIR__ . "/../../Controller/SentimentC.php";
require_once __DIR__ . "/../../helpers/meteo_validation.php";
require_once __DIR__ . "/../../Controller/QuestionMeteo.php";
require_once __DIR__ . "/../../Controller/BilanMeteo.php";
require_once __DIR__ . "/../../Controller/EvolutionMeteo.php";
require_once __DIR__ . "/../../Controller/TransitionMeteo.php";
require_once __DIR__ . "/../../Controller/LectureSentiment.php";
requireModuleAccess('meteo');
$me = currentUser();
$idUtilisateur = (int) $me["id"];
$journal = new JournalC();
$catalogue = new MeteoC();
$sentimentModel = new SentimentC();
$action = $_GET["action"] ?? "index";
$errors = [];
if (
    !in_array(
        $action,
        ["index", "choose", "save", "result", "delete", "bilan", "sentiments"],
        true
    )
) {
    http_response_code(404);
    exit();
}
if ($action === "sentiments") {
    renderApp("front/meteo/sentiments.php", [
        "title" => "Les sentiments",
        "lignes" => LectureSentiment::annoter(
            $sentimentModel->pourUtilisateur($idUtilisateur)
        )
    ]);
    exit();
}
if ($action === "delete") {
    postOnly();
    if (!$journal->supprimer(postId(), $idUtilisateur)) {
        http_response_code(404);
        exit("Entrée introuvable.");
    }
    flash("success", "Votre point météo a été supprimé.");
    moduleRedirect(url("View/front/meteo.php"));
}
$id = (int) ($_GET["edit"] ?? 0);
$entry = $id ? $journal->chercher($id, $idUtilisateur) : null;
if ($id && !$entry) {
    http_response_code(404);
    exit("Entrée introuvable.");
}
$entries = $journal->lister($idUtilisateur);
$todayEntry = null;
foreach ($entries as $point) {
    if ($point["jour"] === date("Y-m-d")) {
        $todayEntry = $point;
        break;
    }
}
$sentiments = $sentimentModel->listerPourUtilisateur($idUtilisateur);
$bilan = BilanMeteo::calculer($entries, null, $sentiments);
$comparaison = BilanMeteo::comparer($entries, null, $sentiments);
$reprise = EvolutionMeteo::reprise($entries);
$transitions = TransitionMeteo::matrice($entries);
$data = $entry ?: [
    "jour" => date("Y-m-d"),
    "intensite" => 3,
    "note" => "",
    "id_sentiment" => 0
];
$scenario = null;
if ($action === "index" && $entry && !isset($_GET["reset"])) {
    $scenario = $catalogue->chercherDisponible(
        (int) $entry["id_scenario"],
        $idUtilisateur,
        false
    );
    if ($scenario) {
        $data["id_sentiment"] = $scenario["id_sentiment"];
        $data["intensite"] = 3;
    }
}
if ($action === "choose") {
    $scenario = $catalogue->chercherDisponible(
        (int) ($_GET["scenario"] ?? 0),
        $idUtilisateur,
        true
    );
    if (!$scenario) {
        http_response_code(404);
        exit("Carte indisponible.");
    }
    $data["id_sentiment"] = $scenario["id_sentiment"];
    $data["intensite"] = 3;
    $data["note"] = "";
}
if ($action === "save") {
    postOnly();
    $id = postId();
    $entry = $id ? $journal->chercher($id, $idUtilisateur) : null;
    if ($id && !$entry) {
        http_response_code(404);
        exit("Entrée introuvable.");
    }
    $keepHistory =
        $entry && (int) $entry["id_scenario"] === postId("id_scenario");
    $scenario = $catalogue->chercherDisponible(
        postId("id_scenario"),
        $idUtilisateur,
        !$keepHistory
    );
    // Ces valeurs sont décidées par le serveur, jamais par les champs envoyés.
    $data = [
        "jour" => $entry ? $entry["jour"] : date("Y-m-d"),
        "intensite" => 3,
        "note" => postText("note"),
        "id_sentiment" => $keepHistory
            ? (int) $entry["id_sentiment"]
            : ($scenario
                ? (int) $scenario["id_sentiment"]
                : 0)
    ];
    $errors = validateMeteoEntry($data);
    $selected = $sentimentModel->chercher($data["id_sentiment"]);
    if (!$scenario) {
        $errors[] =
            "Cette carte n’est plus disponible. Choisissez une autre météo.";
    }
    if (!$selected || (!$keepHistory && !$selected["actif"])) {
        $errors[] = "Choisissez un sentiment actif.";
    }

    if (!$errors) {
        try {
            $saved = $journal->enregistrer(
                $id,
                $idUtilisateur,
                new PointMeteo(
                    $data["jour"],
                    (int) $data["intensite"],
                    $data["note"],
                    (int) $data["id_sentiment"]
                ),
                $scenario
            );
            flash("success", "Votre point météo est enregistré.");
            moduleRedirect(url("View/front/meteo.php?action=result&id=" . $saved));
        } catch (DomainException $e) {
            $errors[] = $e->getMessage();
        } catch (PDOException $e) {
            $errors[] =
                $e->getCode() === "23000"
                    ? "Vous avez déjà un point météo à cette date. Modifiez-le depuis votre historique."
                    : "Enregistrement impossible. Réessayez.";
        }
    }
}
if ($action === "bilan") {
    moduleRedirect(url("View/front/meteo.php#ma-semaine"));
}
if ($action === "result") {
    $result = $journal->chercher((int) ($_GET["id"] ?? 0), $idUtilisateur);
    if (!$result) {
        http_response_code(404);
        exit("Entrée introuvable.");
    }
    renderApp("front/meteo/result.php", [
        "title" => "Mon point météo",
        "result" => $result,
        "action" => $action,
        "evolution" => EvolutionMeteo::describe($result, $entries),
        "bilan" => $bilan,
        "comparaison" => $comparaison,
        "transitions" => $transitions
    ]);
    exit();
}
if (
    $scenario &&
    $entry &&
    (int) $scenario["id_scenario"] === (int) $entry["id_scenario"]
) {
    $scenario["id_sentiment"] = $entry["id_sentiment"];
    $scenario["sentiment_nom"] = $entry["sentiment_nom"];
    $scenario["sentiment_description"] = $entry["sentiment_description"];
    $scenario["code_meteo"] = $entry["humeur"];
    $data["id_sentiment"] = $entry["id_sentiment"];
}
$evolution = $scenario
    ? EvolutionMeteo::describe(
        [
            "jour" => $data["jour"],
            "id_sentiment" => $scenario["id_sentiment"],
            "sentiment_nom" => $scenario["sentiment_nom"]
        ],
        $entries
    )
    : null;
renderApp("front/meteo/parcours.php", [
    "title" => "Mon carnet de météo émotionnelle",
    "action" => $action,
    "todayEntry" => $todayEntry,
    "bilan" => $bilan,
    "comparaison" => $comparaison,
    "reprise" => $reprise,
    "transitions" => $transitions,
    "evolution" => $evolution,
    "scenario" => $scenario,
    "data" => $data,
    "id" => $id,
    "errors" => $errors,
    "cards" => $catalogue->listerPourUtilisateur($idUtilisateur, true),
    "entries" => $entries
]);
