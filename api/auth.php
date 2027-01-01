<?php
require 'helpers.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') send(['error' => 'Method not allowed'], 405);
$d = body();
$action = $_GET['action'] ?? '';

if ($action === 'logout') {
    $_SESSION = [];
    session_destroy();
    send(['ok' => true]);
}
$email = strtolower(text($d, 'email', 120));
$password = text($d, 'password', 72, 8);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) send(['error' => 'Enter a valid email.'], 422);

if ($action === 'register') {
    $name = text($d, 'name', 80, 2);
    $role = ($d['role'] ?? '') === 'owner' ? 'owner' : 'student'; // nobody can self-register as admin
    if (query('SELECT 1 FROM users WHERE email=?', [$email])->fetch())
        send(['error' => 'This email is already registered.'], 409);
    query('INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)',
        [$name, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
}
$u = query('SELECT * FROM users WHERE email=?', [$email])->fetch();
if (!$u || !password_verify($password, $u['password'])) send(['error' => 'Wrong email or password.'], 401);
session_regenerate_id(true);
$_SESSION['user'] = ['id' => $u['id'], 'name' => $u['name'], 'role' => $u['role']];
send(['ok' => true]);
