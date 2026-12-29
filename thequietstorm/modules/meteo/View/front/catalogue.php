<?php
require_once __DIR__ . "/../../helpers/app.php";
require_once __DIR__ . "/../../Controller/SentimentC.php";
require_once __DIR__ . "/../../Controller/MeteoC.php";
require_once __DIR__ . "/../../Controller/JournalC.php";
require_once __DIR__ . "/../../helpers/meteo_validation.php";
require_once __DIR__ . "/../../Controller/SentimentPersonnel.php";
requireModuleAccess('meteo');
$idUtilisateur = (int) currentUser()["id"];
$sentimentModel = new SentimentC();
$cardsModel = new MeteoC();
$action = $_GET["action"] ?? "sentiments";
$id = (int) ($_GET["id"] ?? 0);
$errors = [];
$data = [];
$detail = null;
$resume = null;
if (
    !in_array(
        $action,
        [
            "sentiments",
            "cartes",
            "detail",
            "addSentiment",
            "editSentiment",
            "deleteSentiment",
            "addCarte",
            "editCarte",
            "deleteCarte"
        ],
        true
    )
) {
    http_response_code(404);
    exit();
}
$sentimentActions = ["addSentiment", "editSentiment"];
$cardActions = ["addCarte", "editCarte"];
if ($action === "detail") {
    $detail = $sentimentModel->chercher($id);
    if (
        !$detail ||
        ($detail["owner_id"] !== null &&
            (int) $detail["owner_id"] !== $idUtilisateur) ||
        (!$detail["actif"] && $detail["owner_id"] === null)
    ) {
        http_response_code(404);
        exit("Sentiment indisponible.");
    }
    $resume = SentimentPersonnel::resume(
        $id,
        (new JournalC())->lister($idUtilisateur)
    );
}
if (in_array($action, $sentimentActions, true)) {
    $data = ["nom" => "", "description" => "", "actif" => 1];
}
if (in_array($action, $cardActions, true)) {
    $data = [
        "titre" => "",
        "situation" => "",
        "code_meteo" => "ensoleille",
        "id_sentiment" => (int) ($_GET["sentiment"] ?? 0),
        "actif" => 1,
        "image" => "assets/img/meteo/ensoleille.svg"
    ];
}
if (in_array($action, ["editSentiment", "editCarte"], true)) {
    $data =
        $action === "editSentiment"
            ? $sentimentModel->chercherPersonnel($id, $idUtilisateur)
            : $cardsModel->chercherPersonnel($id, $idUtilisateur);
    if (!$data) {
        http_response_code(404);
        exit("Élément introuvable dans votre catalogue.");
    }
}
if (in_array($action, ["deleteSentiment", "deleteCarte"], true)) {
    postOnly();
    $id = postId();
    $row =
        $action === "deleteSentiment"
            ? $sentimentModel->chercherPersonnel($id, $idUtilisateur)
            : $cardsModel->chercherPersonnel($id, $idUtilisateur);
    if (!$row) {
        http_response_code(404);
        exit("Élément introuvable dans votre catalogue.");
    }
    try {
        if ($action === "deleteSentiment") {
            $sentimentModel->supprimer($id);
        } else {
            $cardsModel->supprimer($id);
            removeMeteoImage($row["image"]);
        }
        flash("success", "Élément supprimé de votre catalogue.");
    } catch (DomainException $e) {
        flash("error", $e->getMessage());
    } catch (PDOException $e) {
        flash(
            "error",
            "Cet élément est utilisé. Désactivez ses cartes puis le sentiment pour le retirer sans effacer votre historique."
        );
    }
    moduleRedirect(
        url(
            "View/front/catalogue.php?action=" .
                ($action === "deleteCarte" ? "cartes" : "sentiments")
        )
    );
}
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    checkCsrf();
    if (in_array($action, $sentimentActions, true)) {
        $data = [
            "nom" => postText("nom"),
            "description" => postText("description"),
            "actif" => isset($_POST["actif"]) ? 1 : 0
        ];
        $errors = validateSentiment($data);
        if (!$errors) {
            try {
                $saved = $sentimentModel->enregistrer(
                    $action === "editSentiment" ? $id : 0,
                    new Sentiment(
                        null,
                        $data["nom"],
                        $data["description"],
                        (int) $data["actif"]
                    ),
                    $idUtilisateur
                );
                flash(
                    "success",
                    "Votre sentiment est enregistré. Associez-lui une image pour l’utiliser dans votre météo."
                );
                moduleRedirect(
                    url("View/front/catalogue.php?action=detail&id=" . $saved)
                );
            } catch (DomainException $e) {
                $errors[] = $e->getMessage();
            } catch (PDOException $e) {
                $errors[] =
                    $e->getCode() === "23000"
                        ? "Vous avez déjà un sentiment avec ce nom."
                        : "Enregistrement impossible.";
            }
        }
    } elseif (in_array($action, $cardActions, true)) {
        $oldImage = $data["image"];
        $data = array_merge($data, [
            "titre" => postText("titre"),
            "situation" => postText("situation"),
            "code_meteo" => postText("code_meteo"),
            "id_sentiment" => postId("id_sentiment"),
            "actif" => isset($_POST["actif"]) ? 1 : 0
        ]);
        $errors = validateScenario($data, $sentimentModel);
        if (
            !$sentimentModel->chercherPersonnel(
                $data["id_sentiment"],
                $idUtilisateur
            )
        ) {
            $errors[] =
                "Associez votre carte à un sentiment de votre catalogue personnel.";
        }
        if (!$errors) {
            $uploaded = null;
            try {
                $uploaded = storeMeteoImage($_FILES["image"] ?? null);
                $data["image"] =
                    $uploaded ?:
                    ($action === "editCarte" && !isset($_POST["default_image"])
                        ? $oldImage
                        : "assets/img/meteo/" . $data["code_meteo"] . ".svg");
                $cardsModel->enregistrer(
                    $action === "editCarte" ? $id : 0,
                    new Meteo(
                        null,
                        $data["titre"],
                        $data["code_meteo"],
                        $data["situation"],
                        $data["image"],
                        (int) $data["id_sentiment"],
                        (int) $data["actif"]
                    ),
                    $idUtilisateur
                );
                if ($oldImage !== $data["image"]) {
                    removeMeteoImage($oldImage);
                }
                flash("success", "Votre carte météo est enregistrée.");
                moduleRedirect(url("View/front/catalogue.php?action=cartes"));
            } catch (DomainException $e) {
                removeMeteoImage($uploaded);
                $errors[] = $e->getMessage();
            } catch (PDOException $e) {
                removeMeteoImage($uploaded);
                $errors[] =
                    "Enregistrement impossible. Vérifiez le sentiment choisi.";
            }
        }
    } else {
        http_response_code(405);
        exit();
    }
}
$sentiments = $sentimentModel->listerPourUtilisateur($idUtilisateur);
$personal = array_values(
    array_filter($sentiments, fn($s) => $s["owner_id"] !== null)
);
$common = array_values(
    array_filter($sentiments, fn($s) => $s["owner_id"] === null && $s["actif"])
);
$cards = $cardsModel->listerPourUtilisateur($idUtilisateur, false);
$detailCards = $detail
    ? array_values(
        array_filter($cards, fn($m) => (int) $m["id_sentiment"] === $id)
    )
    : [];
$todayId = 0;
foreach ((new JournalC())->lister($idUtilisateur) as $point) {
    if ($point["jour"] === date("Y-m-d")) {
        $todayId = (int) $point["id_meteo"];
        break;
    }
}
renderApp("front/meteo/mes_sentiments.php", [
    "title" =>
        in_array($action, $cardActions, true) || $action === "cartes"
            ? "Mes cartes météo"
            : "Mes sentiments",
    "action" => $action,
    "data" => $data,
    "id" => $id,
    "errors" => $errors,
    "personal" => $personal,
    "common" => $common,
    "cards" => array_values(
        array_filter($cards, fn($m) => $m["owner_id"] !== null)
    ),
    "detail" => $detail,
    "detailCards" => $detailCards,
    "resume" => $resume,
    "usage" =>
        $action === "editSentiment"
            ? $sentimentModel->compterUtilisations($id)
            : null,
    "uid" => $idUtilisateur,
    "todayId" => $todayId
]);
