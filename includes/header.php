<?php
require __DIR__ . '/../api/helpers.php';
$u = user();
if (isset($roles) && (!$u || !in_array($u['role'], $roles))) { header('Location: login.php'); exit; }
?><!doctype html>
<html lang="en" data-bs-theme="dark"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf" content="<?= $_SESSION['csrf'] ?>">
<title>USJ Boarding Finder</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=Instrument+Sans:wght@400;600&display=swap" rel="stylesheet">
<link href="assets/style.css" rel="stylesheet">
<script src="assets/app.js"></script>
</head><body>
<nav class="navbar navbar-expand-md navbar-dark"><div class="container">
<a class="navbar-brand" href="index.php">USJ Boarding Finder</a>
<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="nav"><div class="navbar-nav ms-auto">
<a class="nav-link" href="index.php">Find a boarding</a>
<?php if ($u): ?>
  <?php if ($u['role'] === 'owner'): ?><a class="nav-link" href="owner.php">My listings</a><?php endif ?>
  <?php if ($u['role'] === 'admin'): ?><a class="nav-link" href="admin.php">Verify listings</a>
  <?php else: ?><a class="nav-link" href="inquiries.php">Inquiries</a><?php endif ?>
  <button class="nav-link btn btn-link text-start" onclick="logout()">Log out (<?= htmlspecialchars($u['name']) ?>)</button>
<?php else: ?><a class="nav-link" href="login.php">Log in</a><a class="nav-link" href="login.php?register">Register</a><?php endif ?>
</div></div></div></nav>
<div id="msg" role="status"></div>
<main class="container py-4">
