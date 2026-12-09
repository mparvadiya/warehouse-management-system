<?php
$pageTitle = 'Warehouse Inventory';
require 'includes/header.php';

// Handle Product Add Request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isAdmin()) {
    $sku = trim($_POST['sku'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $stock = (int)($_POST['stock'] ?? 0);

    if ($sku && $title && $category) {
        $stmt = $pdo->prepare("INSERT INTO products (sku, title, category, stock) VALUES (?, ?, ?, ?)");
        $stmt->execute([$sku, $title, $category, $stock]);
        header('Location: products.php');
        exit;
    }
}

// Fetch Filtered Products
$selectedCat = $_GET['category'] ?? 'all';
if ($selectedCat !== 'all') {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE category = ? ORDER BY id DESC");
    $stmt->execute([$selectedCat]);
} else {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
}
$products = $stmt->fetchAll();
?>

<section class="section-header">
  <h2>Warehouse Inventory</h2>
  <p>Manage and track stock quantities across categories.</p>
</section>

<div class="filter-bar">
  <a href="products.php?category=all" class="filter-btn <?= $selectedCat === 'all' ? 'active' : '' ?>">All</a>
  <a href="products.php?category=Perishable Goods" class="filter-btn <?= $selectedCat === 'Perishable Goods' ? 'active' : '' ?>">Perishable Goods</a>
  <a href="products.php?category=Heavy Goods" class="filter-btn <?= $selectedCat === 'Heavy Goods' ? 'active' : '' ?>">Heavy Goods</a>
  <a href="products.php?category=Light Weight Goods" class="filter-btn <?= $selectedCat === 'Light Weight Goods' ? 'active' : '' ?>">Light Weight Goods</a>
</div>

<div class="grid-3">
  <?php foreach ($products as $item): ?>
    <div class="card">
      <h3><?= e($item['title']) ?></h3>
      <p>SKU: <strong><?= e($item['sku']) ?></strong></p>
      <p>Stock Qty: <strong><?= e($item['stock']) ?></strong> units</p>
      <span class="card-tag"><?= e($item['category']) ?></span>
    </div>
  <?php endforeach; ?>
</div>

<?php if (isAdmin()): ?>
<section class="form-section">
  <h3>Add New Inventory Product</h3>
  <form method="POST" action="products.php">
    <div class="form-group">
      <input type="text" name="title" placeholder="Product Name" required>
      <select name="category" required>
        <option value="Perishable Goods">Perishable Goods</option>
        <option value="Heavy Goods">Heavy Goods</option>
        <option value="Light Weight Goods">Light Weight Goods</option>
      </select>
      <input type="number" name="stock" placeholder="Stock Qty" min="0" required>
    </div>
    <div class="form-group">
      <input type="text" name="sku" placeholder="SKU / Code (e.g. WMS-101)" required>
      <button class="btn primary" type="submit">Add Product</button>
    </div>
  </form>
</section>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>