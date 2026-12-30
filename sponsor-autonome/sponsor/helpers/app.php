<?php

require_once __DIR__ . '/../bootstrap.php';

function postText(string $name): string
{
    return is_string($_POST[$name] ?? null) ? trim($_POST[$name]) : '';
}

function postId(string $name = 'id'): int
{
    return max(0, (int) filter_var($_POST[$name] ?? 0, FILTER_VALIDATE_INT));
}

function postOnly(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('POST requis.');
    }
    checkCsrf();
}

function renderApp(string $view, array $data = []): void
{
    extract($data);
    require __DIR__ . '/../View/partials/header.php';
    require __DIR__ . '/../View/' . $view;
    require __DIR__ . '/../View/partials/footer.php';
}

function fail(int $code, string $message): void
{
    http_response_code($code);
    exit($message);
}

function fromInputDate(string $v): string
{
    return preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/', $v) ? str_replace('T', ' ', $v) . ':00' : '';
}

function toInputDate(string $v): string
{
    $t = strtotime($v);
    return $t ? date('Y-m-d\TH:i', $t) : '';
}
