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
requireAdmin();
$me = currentUser();
$idUtilisateur = (int) $me["id"];
$journal = new JournalC();
$catalogue = new MeteoC();
$sentimentModel = new SentimentC();
$action = $_GET["action"] ?? "index";
$errors = [];
requireAdmin();
if (
    in_array(
        $action,
        ["admin", "addScenario", "editScenario", "deleteScenario"],
        true
    )
) {
    requireAdmin();
    $id = (int) ($_GET["id"] ?? 0);
    $data = [
        "titre" => "",
        "code_meteo" => "ensoleille",
        "situation" => "",
        "id_sentiment" => 0,
        "actif" => 1,
        "image" => "assets/img/meteo/ensoleille.svg"
    ];
    if ($action === "editScenario") {
        $data = $catalogue->chercher($id);
        if (!$data || $data["owner_id"] !== null) {
            http_response_code(404);
            exit("Carte introuvable.");
        }
    }
    if ($action === "deleteScenario") {
        postOnly();
        $old = $catalogue->chercher(postId());
        if (!$old || $old["owner_id"] !== null) { http_response_code(404); exit("Carte introuvable."); }
        try {
            $catalogue->supprimer(postId());
            if ($old) {
                removeMeteoImage($old["image"]);
            }
            flash("success", "Carte météo supprimée.");
        } catch (DomainException $e) {
            flash("error", $e->getMessage());
        } catch (PDOException $e) {
            flash(
                "error",
                "Cette carte est utilisée dans un historique privé. Désactivez-la pour la retirer des choix sans effacer cet historique."
            );
        }
        moduleRedirect(url("View/back/meteo.php?action=admin"));
    }
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        checkCsrf();
        if (!in_array($action, ["addScenario", "editScenario"], true)) {
            http_response_code(405);
            exit();
        }
        $oldImage = $data["image"];
        $data = array_merge($data, [
            "titre" => postText("titre"),
            "code_meteo" => postText("code_meteo"),
            "situation" => postText("situation"),
            "id_sentiment" => postId("id_sentiment"),
            "actif" => isset($_POST["actif"]) ? 1 : 0
        ]);
        $errors = validateScenario($data, $sentimentModel);
        if (!$errors) {
            $uploaded = null;
            try {
                $uploaded = storeMeteoImage($_FILES["image"] ?? null);
                $data["image"] =
                    $uploaded ?:
                    ($action === "editScenario" &&
                    !isset($_POST["default_image"])
                        ? $oldImage
                        : "assets/img/meteo/" . $data["code_meteo"] . ".svg");
                $catalogue->enregistrer(
                    $action === "editScenario" ? $id : 0,
                    new Meteo(
                        null,
                        $data["titre"],
                        $data["code_meteo"],
                        $data["situation"],
                        $data["image"],
                        (int) $data["id_sentiment"],
                        (int) $data["actif"]
                    )
                );
                if ($oldImage !== $data["image"]) {
                    removeMeteoImage($oldImage);
                }
                flash("success", "Carte météo enregistrée.");
                moduleRedirect(url("View/back/meteo.php?action=admin"));
            } catch (DomainException $e) {
                removeMeteoImage($uploaded);
                $errors[] = $e->getMessage();
            } catch (PDOException $e) {
                removeMeteoImage($uploaded);
                $errors[] =
                    "Enregistrement impossible : vérifiez le sentiment choisi.";
            }
        }
    }
    renderApp("back/meteo/catalogue.php", [
        "title" => "Module 1 · Cartes météo et situations",
        "admin" => true,
        "action" => $action,
        "data" => $data,
        "errors" => $errors,
        "rows" => array_values(array_filter($catalogue->lister(), fn($c) => $c["owner_id"] === null)),
        "sentiments" => array_values(
            array_filter(
                $sentimentModel->lister(),
                fn($s) => $s["owner_id"] === ($data["owner_id"] ?? null)
            )
        ),
        "stats" => $journal->statistiques()
    ]);
    exit();
}
http_response_code(404);
