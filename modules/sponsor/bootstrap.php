<?php
require_once __DIR__ . '/config.php';

function getFlash(): ?array {
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}