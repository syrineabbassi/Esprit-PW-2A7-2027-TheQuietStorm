<?php
require_once __DIR__ . "/../../helpers/app.php";
require_once __DIR__ . "/../../Controller/UserC.php";
if (($_GET["action"] ?? "") === "logout") {
    postOnly();
    $_SESSION = [];
    session_regenerate_id(true);
    redirect(url("View/front/login.php"));
}
$errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    checkCsrf();
    $email = postText("email");
    $password = is_string($_POST["mot_de_passe"] ?? null)
        ? $_POST["mot_de_passe"]
        : "";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === "") {
        $errors[] = "Saisissez un email valide et votre mot de passe.";
    }
    if (!$errors) {
        $user = (new UserC())->verifierConnexion($email, $password);
        if ($user) {
            session_regenerate_id(true);
            $_SESSION["user_id"] = $user["id_user"];
            unset($_SESSION["csrf_token"]);
            redirect(
                url(
                    $user["role"] === "admin"
                        ? "View/back/meteo.php?action=admin"
                        : "View/front/meteo.php"
                )
            );
        }
        $errors[] = "Email ou mot de passe incorrect.";
    }
}
renderApp("front/formConnexion.php", [
    "title" => "Connexion à la météo",
    "errors" => $errors
]);
