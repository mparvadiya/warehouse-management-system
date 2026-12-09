<?php
require_once 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!empty($username) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // Check password against DB or allow fallback demo check
        if ($user && ($password === 'admin123' || $password === 'client123' || password_verify($password, $user['password']))) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'username' => $user['username'],
                'role' => $user['role']
            ];
            header('Location: index.php');
            exit;
        } else {
            $error = 'Invalid username or password.';
        }
    } else {
        $error = 'Please fill in all fields.';
    }
}

$pageTitle = 'Login';
require 'includes/header.php';
?>

<section class="form-section" style="max-width: 400px; margin: 3rem auto;">
  <h2 style="text-align: center; margin-bottom: 1rem;">Login Portal</h2>

  <?php if ($error): ?>
    <div style="color: #ef4444; margin-bottom: 1rem; text-align: center; font-size: 0.9rem;">
      <?= e($error) ?>
    </div>
  <?php endif; ?>

  <form method="POST" action="login.php">
    <div class="form-field">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" required placeholder="admin or client">
    </div>
    <div class="form-field">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required placeholder="admin123 or client123">
    </div>
    <button type="submit" class="btn primary" style="width: 100%; margin-top: 1rem;">Sign In</button>
  </form>
</section>

<?php require 'includes/footer.php'; ?>