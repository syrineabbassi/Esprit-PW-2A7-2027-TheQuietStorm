<?php
require_once __DIR__ . "/../../helpers/app.php";
require_once __DIR__ . "/../../Controller/SentimentC.php";
require_once __DIR__ . "/../../helpers/meteo_validation.php";
requireAdmin();
$model = new SentimentC();
$action = $_GET["action"] ?? "index";
$errors = [];
$data = ["nom" => "", "description" => "", "actif" => 1];
$id = (int) ($_GET["id"] ?? 0);
$target = 0;
if (!in_array($action, ["index", "add", "edit", "delete", "replace"], true)) {
    http_response_code(404);
    exit();
}
if (in_array($action, ["edit", "replace"], true)) {
    $data = $model->chercher($id);
    if (!$data) {
        http_response_code(404);
        exit("Sentiment introuvable.");
    }
}
if ($action === "delete") {
    postOnly();
    try {
        $model->supprimer(postId());
        flash("success", "Sentiment supprimé.");
    } catch (PDOException $e) {
        flash(
            "error",
            "Ce sentiment est utilisé : remplacez-le dans ses cartes pour le retirer, tout en gardant les anciens historiques."
        );
    }
    redirect(url("View/back/sentiments.php"));
}
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    checkCsrf();
    if ($action === "replace") {
        $target = postId("target");
        if (($_POST["confirm_replace"] ?? "") !== "1") {
            $errors[] =
                "Confirmez le remplacement après avoir vérifié son impact.";
        }
        if (!$errors) {
            try {
                $count = $model->remplacer($id, $target);
                flash(
                    "success",
                    $count .
                        " carte(s) transférée(s). Ancien sentiment retiré ; historiques conservés."
                );
                redirect(url("View/back/sentiments.php"));
            } catch (DomainException $e) {
                $errors[] = $e->getMessage();
            } catch (PDOException $e) {
                $errors[] = "Le remplacement n’a pas été effectué. Réessayez.";
            }
        }
    } elseif (in_array($action, ["add", "edit"], true)) {
        $data = [
            "nom" => postText("nom"),
            "description" => postText("description"),
            "actif" => isset($_POST["actif"]) ? 1 : 0
        ];
        $errors = validateSentiment($data);
        if (!$errors) {
            try {
                $model->enregistrer(
                    $action === "edit" ? $id : 0,
                    new Sentiment(
                        null,
                        $data["nom"],
                        $data["description"],
                        (int) $data["actif"]
                    )
                );
                flash("success", "Sentiment enregistré.");
                redirect(url("View/back/sentiments.php"));
            } catch (DomainException $e) {
                $errors[] = $e->getMessage();
            } catch (PDOException $e) {
                $errors[] =
                    $e->getCode() === "23000"
                        ? "Un sentiment porte déjà ce nom."
                        : "Enregistrement impossible. Réessayez.";
            }
        }
    } else {
        http_response_code(405);
        exit();
    }
}
renderApp("back/meteo/sentiments.php", [
    "title" => "Les sentiments et leur place dans le catalogue",
    "admin" => true,
    "action" => $action,
    "data" => $data,
    "id" => $id,
    "target" => $target,
    "usage" => $id ? $model->compterUtilisations($id) : null,
    "errors" => $errors,
    "sentiments" => $model->lister()
]);
