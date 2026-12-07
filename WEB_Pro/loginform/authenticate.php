<?php
session_start();
require 'config.php';

// Decision 1: Block direct GET access to this script
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// Decision 2: Check for empty fields
if (empty($username) || empty($password)) {
    header("Location: login.php?error=empty");
    exit;
}

// Fetch user record from database
$stmt = $pdo->prepare("SELECT id, username, password, role, account_status FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Decision 3: Verify user exists and password hash matches
if (!$user || !password_verify($password, $user['password'])) {
    header("Location: login.php?error=invalid");
    exit;
}

// Decision 4: Check if the account is active or suspended
if ($user['account_status'] !== 'active') {
    header("Location: login.php?error=suspended");
    exit;
}

// Decision 5: Authentication successful -> Regenerate session ID & redirect
session_regenerate_id(true);
$_SESSION['user_id'] = $user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['role'] = $user['role'];

// Optional Role-Based Decision
if ($user['role'] === 'admin') {
    header("Location: admin_dashboard.php");
} else {
    header("Location: dashboard.php");
}
exit;
?>
