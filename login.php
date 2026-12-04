<?php
require __DIR__ . '/app/bootstrap.php';
require_post();

// Read inputs
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? (string)$_POST['password'] : '';

// Basic validation
if ($username === '' || $password === '') {
    header('Location: login_form.php?error=1');
    exit;
}

// Fetch user
$stmt = $pdo->prepare('SELECT id, password_hash, role FROM users WHERE username = ? LIMIT 1');
$stmt->execute([$username]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password_hash'])) {
    // Regenerate session ID to prevent fixation
    session_regenerate_id(true);

    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['user'] = $username;
    $_SESSION['role'] = (int)$user['role'];

    header('Location: dashboard.php');
    exit;
}

// Generic error (do not reveal whether username exists)
header('Location: login_form.php?error=1');
exit;
