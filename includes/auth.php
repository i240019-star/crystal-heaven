<?php
// Session + visitor token helpers.
// Each visitor (logged-in or not) gets a persistent visitor_token cookie so
// favorites and cart are scoped per visitor.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function visitor_token(): string {
    if (!empty($_COOKIE['ch_visitor'])) {
        return $_COOKIE['ch_visitor'];
    }
    $tok = bin2hex(random_bytes(16));
    setcookie('ch_visitor', $tok, [
    'expires'  => time() + 60 * 60 * 24 * 365,
    'path'     => '/',
    'samesite' => 'Lax',
    'httponly' => true,
    'secure'   => isset($_SERVER['HTTPS']),
]);
    $_COOKIE['ch_visitor'] = $tok;
    return $tok;
}

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function require_login(): void {
    if (!current_user()) {
        header('Location: login.php');
        exit;
    }
}

function require_role(string $role): void {
    $u = current_user();
    if (!$u || $u['role'] !== $role) {
        header('Location: index.php');
        exit;
    }
}

function pkr($n): string {
    return 'PKR ' . number_format((int)$n);
}

function e($s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}
