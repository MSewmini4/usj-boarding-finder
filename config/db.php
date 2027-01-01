<?php
// XAMPP defaults. Change these for your hosting server.
$pdo = new PDO('mysql:host=localhost;dbname=usj_boarding_new;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
