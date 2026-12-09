
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


$host = "sql211.infinityfree.com";
$username = "if0_43259684";
$password = "Menthen7874";
$dbname = "if0_43259684_XXX";
$port = 3306;


$conn = new mysqli(
    $host,
    $username,
    $password,
    $dbname,
    $port
);

if ($conn->connect_error) {
    die("MySQLi Connection Error: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    die("PDO Connection Error: " . $e->getMessage());
}

// Escape output safely
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Authentication helpers
function isLoggedIn() {
    return isset($_SESSION['user']);
}

function isAdmin() {
    return isLoggedIn()
        && isset($_SESSION['user']['role'])
        && $_SESSION['user']['role'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function requireAdmin() {
    requireLogin();

    if (!isAdmin()) {
        header('Location: index.php');
        exit;
    }
}
?>
