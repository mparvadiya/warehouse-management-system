<?php
require_once __DIR__ . '/../config.php';
$pageTitle = $pageTitle ?? 'Warehouse Management System';
$active = basename($_SERVER['PHP_SELF']);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> — WMS</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <nav class="navbar">
    <a class="brand" href="index.php">📦 WMS Portal</a>
    <div class="nav-links">
      <a class="<?= $active==='index.php' ? 'active':'' ?>" href="index.php">Dashboard</a>
      <a class="<?= $active==='products.php' ? 'active':'' ?>" href="products.php">Inventory</a>
      <a class="<?= $active==='locations.php' ? 'active':'' ?>" href="locations.php">Storage Locations</a>
      <a class="<?= $active==='movements.php' ? 'active':'' ?>" href="movements.php">Product Movement</a>
    </div>
    <div class="nav-actions" style="display: flex; align-items: center; gap: 1rem;">
      <?php if (isLoggedIn()): ?>
        <span style="font-size: 0.9rem; color: var(--muted);">
          <?= e($_SESSION['user']['username']) ?> (<strong><?= e(strtoupper($_SESSION['user']['role'])) ?></strong>)
        </span>
        <a href="logout.php" class="btn secondary" style="padding: 0.4rem 0.8rem; font-size: 0.85rem;">Logout</a>
      <?php else: ?>
        <a href="login.php" class="btn primary" style="padding: 0.4rem 0.8rem; font-size: 0.85rem;">Login</a>
      <?php endif; ?>
      <button class="btn-theme" onclick="toggleTheme()" title="Toggle Theme">🌙</button>
    </div>
  </nav>
  <main class="container">