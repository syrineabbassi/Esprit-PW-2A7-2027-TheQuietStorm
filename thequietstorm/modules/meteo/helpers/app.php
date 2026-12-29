<?php
require_once __DIR__ . "/../bootstrap.php";
function postText(string $name): string
{
    return is_string($_POST[$name] ?? null) ? trim($_POST[$name]) : "";
}
function postId(string $name = "id"): int
{
    return max(0, (int) filter_var($_POST[$name] ?? 0, FILTER_VALIDATE_INT));
}
function postOnly(): void
{
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        http_response_code(405);
        header("Allow: POST");
        exit("POST requis.");
    }
    checkCsrf();
}
function renderApp(string $view, array $viewParams = []): void
{
    extract($viewParams, EXTR_SKIP);
    define('TEAM_MODULE_RENDER', true);
    require __DIR__ . "/../View/app/header.php";
    require __DIR__ . "/../View/" . $view;
    require __DIR__ . "/../View/app/footer.php";
}
function fieldInput(
    string $name,
    string $label,
    $value = "",
    string $type = "text",
    bool $required = true,
    int $max = 190
): void {
    ?>
<label for="<?= e($name) ?>"><?= e($label) ?></label><input id="<?= e(
    $name
) ?>" name="<?= e($name) ?>" type="<?= e($type) ?>" value="<?= e(
    $value
) ?>" maxlength="<?= $max ?>" <?= $required ? "required" : "" ?>>
<?php
}
function areaInput(
    string $name,
    string $label,
    $value = "",
    int $max = 2000,
    bool $required = true
): void {
    ?>
<label for="<?= e($name) ?>"><?= e($label) ?></label><textarea id="<?= e(
    $name
) ?>" name="<?= e($name) ?>" maxlength="<?= $max ?>" rows="4" <?= $required
    ? "required"
    : "" ?>><?= e($value) ?></textarea>
<?php
}
