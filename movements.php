<?php
$pageTitle = 'Product Movement';
require 'includes/header.php';

// Handle New Movement Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isAdmin()) {
    $product_name = trim($_POST['product_name'] ?? '');
    $type = trim($_POST['type'] ?? '');
    $qty = (int)($_POST['quantity'] ?? 0);
    $location_code = trim($_POST['location_code'] ?? '');

    if ($product_name && $type && $qty > 0 && $location_code) {
        // Record Movement
        $stmt = $pdo->prepare("INSERT INTO movements (product_name, movement_type, quantity, location_code) VALUES (?, ?, ?, ?)");
        $stmt->execute([$product_name, $type, $qty, $location_code]);

        // Adjust Stock in Database
        if ($type === 'Stock IN') {
            $update = $pdo->prepare("UPDATE products SET stock = stock + ? WHERE title = ?");
            $update->execute([$qty, $product_name]);
        } elseif ($type === 'Stock OUT') {
            $update = $pdo->prepare("UPDATE products SET stock = GREATEST(0, stock - ?) WHERE title = ?");
            $update->execute([$qty, $product_name]);
        }

        header('Location: movements.php');
        exit;
    }
}

// Fetch Records
$products = $pdo->query("SELECT title, stock FROM products")->fetchAll();
// Fetch ONLY active locations for movements
$locations = $pdo->query("SELECT code FROM locations WHERE is_active = 1")->fetchAll();
$movements = $pdo->query("SELECT * FROM movements ORDER BY id DESC")->fetchAll();
?>

<section class="section-header">
  <h2>Product Movement Log</h2>
  <p>Track inbound stock, outbound dispatch, and transfers across active hubs.</p>
</section>

<div class="<?= isAdmin() ? 'grid-2' : '' ?>">
  <?php if (isAdmin()): ?>
  <section class="form-section" style="margin-top:0;">
    <h3>Record Stock Movement</h3>
    <form method="POST" action="movements.php">
      <div class="form-field">
        <label for="product_name">Product Name</label>
        <select name="product_name" id="product_name" required>
          <?php foreach ($products as $p): ?>
            <option value="<?= e($p['title']) ?>"><?= e($p['title']) ?> (Stock: <?= $p['stock'] ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-field">
        <label for="type">Movement Type</label>
        <select name="type" id="type" required>
          <option value="Stock IN">Stock IN (Receiving)</option>
          <option value="Stock OUT">Stock OUT (Dispatch)</option>
          <option value="Transfer">Internal Transfer</option>
        </select>
      </div>
      <div class="form-field">
        <label for="quantity">Quantity</label>
        <input type="number" name="quantity" id="quantity" min="1" required placeholder="e.g. 50">
      </div>
      <div class="form-field">
        <label for="location_code">Storage Location</label>
        <select name="location_code" id="location_code" required>
          <?php foreach ($locations as $l): ?>
            <option value="<?= e($l['code']) ?>"><?= e($l['code']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button type="submit" class="btn primary">Record Movement</button>
    </form>
  </section>
  <?php endif; ?>

  <div class="messages-box">
    <h3>Movement History</h3>
    <ul class="msg-list">
      <?php if (empty($movements)): ?>
        <li class="msg-item">No stock movements recorded yet.</li>
      <?php else: ?>
        <?php foreach ($movements as $m): ?>
          <li class="msg-item">
            <strong><?= e($m['movement_type']) ?></strong>: <?= e($m['quantity']) ?>x <?= e($m['product_name']) ?><br>
            Location: <em><?= e($m['location_code']) ?></em> | <small><?= e($m['created_at']) ?></small>
          </li>
        <?php endforeach; ?>
      <?php endif; ?>
    </ul>
  </div>
</div>

<?php require 'includes/footer.php'; ?>