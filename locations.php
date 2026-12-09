<?php 
$pageTitle = 'Storage Locations'; 
require 'includes/header.php'; 

// 1. Handle Admin Actions (Add, Toggle Active Status, Delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isAdmin()) {
    $action = $_POST['action'] ?? '';
    $location_id = (int)($_POST['location_id'] ?? 0);

    if ($action === 'add') {
        $code = trim($_POST['code'] ?? '');
        $type = trim($_POST['type'] ?? '');
        $capacity = (int)($_POST['capacity'] ?? 0);

        if ($code && $type && $capacity > 0) {
            $stmt = $pdo->prepare("INSERT INTO locations (code, type, capacity, is_active) VALUES (?, ?, ?, 1)");
            $stmt->execute([$code, $type, $capacity]);
        }
    } elseif ($action === 'toggle' && $location_id > 0) {
        $stmt = $pdo->prepare("UPDATE locations SET is_active = NOT is_active WHERE id = ?");
        $stmt->execute([$location_id]);
    } elseif ($action === 'delete' && $location_id > 0) {
        $stmt = $pdo->prepare("DELETE FROM locations WHERE id = ?");
        $stmt->execute([$location_id]);
    }

    header('Location: locations.php');
    exit;
}

// 2. Fetch Locations (Admins see all; Clients only see Active locations)
if (isAdmin()) {
    $stmt = $pdo->query("SELECT * FROM locations ORDER BY id DESC");
} else {
    $stmt = $pdo->query("SELECT * FROM locations WHERE is_active = 1 ORDER BY id DESC");
}
$locations = $stmt->fetchAll();
?>

<section class="section-header">
  <h2>Storage Locations</h2>
  <p>Organize warehouse zones, hubs, and bin capacities across Surat, Ahmedabad, and Rajkot.</p>
</section>

<div class="grid-3">
  <?php if (empty($locations)): ?>
    <p style="grid-column: 1 / -1; text-align: center; color: var(--muted);">No storage locations available.</p>
  <?php else: ?>
    <?php foreach ($locations as $loc): ?>
      <div class="card" style="position: relative; <?= !$loc['is_active'] ? 'opacity: 0.6;' : '' ?>">
        <h3><?= e($loc['code']) ?></h3>
        <p>Type: <strong><?= e($loc['type']) ?></strong></p>
        <p>Capacity: <strong><?= e($loc['capacity']) ?> units</strong></p>
        
        <div style="margin-top: 0.8rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem;">
          <!-- Status Badge -->
          <?php if ($loc['is_active']): ?>
            <span class="card-tag" style="background: var(--success); color: #fff;">Active Zone</span>
          <?php else: ?>
            <span class="card-tag" style="background: var(--warning); color: #fff;">Inactive Zone</span>
          <?php endif; ?>

          <!-- Admin Control Actions -->
          <?php if (isAdmin()): ?>
            <div style="display: flex; gap: 0.3rem;">
              <!-- Toggle Active/Inactive Button -->
              <form method="POST" action="locations.php" style="display: inline;">
                <input type="hidden" name="action" value="toggle">
                <input type="hidden" name="location_id" value="<?= $loc['id'] ?>">
                <button type="submit" class="btn secondary" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">
                  <?= $loc['is_active'] ? 'Deactivate' : 'Activate' ?>
                </button>
              </form>

              <!-- Delete Location Button -->
              <form method="POST" action="locations.php" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this location?');">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="location_id" value="<?= $loc['id'] ?>">
                <button type="submit" class="btn secondary" style="padding: 0.25rem 0.5rem; font-size: 0.75rem; color: #ef4444; border-color: #ef4444;">
                  Delete
                </button>
              </form>
            </div>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<?php if (isAdmin()): ?>
<section class="form-section">
  <h3>Add New Storage Location</h3>
  <form method="POST" action="locations.php">
    <input type="hidden" name="action" value="add">
    <div class="form-group">
      <input type="text" name="code" placeholder="Location Code (e.g. Surat - Hub 1)" required>
      <select name="type" required>
        <option value="High Rack">High Rack</option>
        <option value="Cold Storage">Cold Storage</option>
        <option value="Bulk Storage">Bulk Storage</option>
        <option value="Standard Shelf">Standard Shelf</option>
      </select>
    </div>
    <div class="form-group">
      <input type="number" name="capacity" placeholder="Capacity Units" min="1" required>
      <button class="btn primary" type="submit">Add Location</button>
    </div>
  </form>
</section>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>