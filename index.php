<?php
$pageTitle = 'Dashboard';
require 'includes/header.php';

// Fetch stats directly from MySQL
$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalLocations = $pdo->query("SELECT COUNT(*) FROM locations")->fetchColumn();
$totalMovements = $pdo->query("SELECT COUNT(*) FROM movements")->fetchColumn();
$recentMovements = $pdo->query("SELECT * FROM movements ORDER BY id DESC LIMIT 5")->fetchAll();
?>

<section class="hero">
  <span class="badge">Warehouse Management System</span>
  <h1>Inventory & Logistics Overview</h1>
  <p>Track warehouse inventory, manage storage locations, and monitor real-time product movement.</p>
</section>

<section class="grid-3">
  <div class="card">
    <div class="icon">📦</div>
    <h3>Total Products</h3>
    <div class="stat-number"><?= $totalProducts ?></div>
  </div>
  <div class="card">
    <div class="icon">🏭</div>
    <h3>Storage Locations</h3>
    <div class="stat-number"><?= $totalLocations ?></div>
  </div>
  <div class="card">
    <div class="icon">⇄</div>
    <h3>Total Movement Logs</h3>
    <div class="stat-number"><?= $totalMovements ?></div>
  </div>
</section>

<section class="grid-2">
  <div class="card">
    <h3>Quick Navigation</h3>
    <p>Jump to warehouse management modules:</p>
    <div style="margin-top: 1rem; display: flex; gap: 0.5rem; flex-wrap: wrap;">
      <a href="products.php" class="btn primary">Manage Inventory</a>
      <a href="locations.php" class="btn secondary">View Locations</a>
      <a href="movements.php" class="btn secondary">Log Movement</a>
    </div>
  </div>
  <div class="card">
    <h3>Recent Movement Activity</h3>
    <ul class="msg-list">
      <?php if (empty($recentMovements)): ?>
        <li class="msg-item">No movement logs recorded yet.</li>
      <?php else: ?>
        <?php foreach ($recentMovements as $m): ?>
          <li class="msg-item">
            <strong><?= e($m['movement_type']) ?></strong>: <?= e($m['quantity']) ?>x <?= e($m['product_name']) ?> @ <?= e($m['location_code']) ?> <br>
            <small style="color:var(--muted);"><?= e($m['created_at']) ?></small>
          </li>
        <?php endforeach; ?>
      <?php endif; ?>
    </ul>
  </div>
</section>

<?php require 'includes/footer.php'; ?>