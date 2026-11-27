<?php require_once __DIR__ . '/../config.php'; ?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#3b2314">
<title><?= htmlspecialchars($siteName) ?> - <?= htmlspecialchars($projectName) ?></title>
<link rel="manifest" href="manifest.json">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
  <a class="brand" href="index.php"><?= htmlspecialchars($siteName) ?></a>
  <nav>
    <a href="index.php">Beranda</a>
    <a href="menu.php">Menu</a>
    <a href="order.php">Pesan</a>
    <a href="about.php">Tentang</a>
  </nav>
</header>
<main>
