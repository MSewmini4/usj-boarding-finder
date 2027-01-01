<?php
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));

function send($data, int $code = 200): never {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
set_exception_handler(function ($e) {
    error_log($e->getMessage());
    send(['error' => 'Server error. Check the database connection.'], 500);
});
require __DIR__ . '/../config/db.php';

function query(string $sql, array $args = []): PDOStatement {
    global $pdo;
    $s = $pdo->prepare($sql);
    $s->execute($args);
    return $s;
}
function user(): ?array { return $_SESSION['user'] ?? null; }
function need(string ...$roles): array {
    $u = user();
    if (!$u) send(['error' => 'Please log in first.'], 401);
    if (!in_array($u['role'], $roles)) send(['error' => 'You do not have permission.'], 403);
    return $u;
}
// Reads the JSON body and blocks forged (CSRF) requests
function body(): array {
    if (!hash_equals($_SESSION['csrf'], $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''))
        send(['error' => 'Session expired. Refresh the page.'], 419);
    $d = json_decode(file_get_contents('php://input'), true);
    return is_array($d) ? $d : [];
}
function text(array $d, string $key, int $max, int $min = 1): string {
    $v = is_string($d[$key] ?? null) ? trim($d[$key]) : '';
    if (mb_strlen($v) < $min || mb_strlen($v) > $max)
        send(['error' => ucfirst($key) . " must be $min to $max characters."], 422);
    return $v;
}
