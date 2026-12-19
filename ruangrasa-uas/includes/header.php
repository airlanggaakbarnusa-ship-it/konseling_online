<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$pageTitle = $pageTitle ?? "RuangRasa";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?> | RuangRasa</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="container nav-wrap">
    <a class="brand" href="index.php"><span class="brand-icon">♡</span> RuangRasa</a>
    <button class="menu-toggle" id="menuToggle" aria-label="Buka menu">☰</button>
    <nav class="nav-links" id="navLinks">
      <a href="index.php">Beranda</a>
      <a href="psikolog.php">Psikolog</a>
      <a href="booking.php">Konsultasi</a>
      <a href="admin/login.php" class="admin-link">Admin</a>
    </nav>
    <a class="btn btn-small nav-cta" href="booking.php">Buat Janji</a>
  </div>
</header>
