<?php
/**
 * Staff login helpers: session, current user, CSRF token.
 * Include at the very top of a page, before any output.
 */
require_once dirname(__DIR__) . '/db.php';

session_set_cookie_params([
    'path'     => '/harbour-health-hub/',
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => !empty($_SERVER['HTTPS']),
]);
session_start();

function currentUser(): ?array {
    return $_SESSION['user'] ?? null;
}

function requireLogin(): void {
    if (!currentUser()) {
        header('Location: /harbour-health-hub/login.php');
        exit;
    }
    header('Cache-Control: no-store'); // don't keep private data in the browser cache
}

function csrfToken(): string {
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function checkCsrf(): bool {
    return is_string($_POST['csrf'] ?? null) && hash_equals(csrfToken(), $_POST['csrf']);
}
