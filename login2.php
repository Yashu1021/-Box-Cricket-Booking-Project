<?php
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405); exit('Method Not Allowed');
}

$email = trim($_POST['email'] ?? '');
$pass  = $_POST['password'] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $pass === '') {
  $_SESSION['flash_error'] = 'Invalid credentials.';
  header('Location: auth.php#login'); exit;
}

$stmt = $pdo->prepare('SELECT id, name, email, password_hash, status FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || $user['status'] !== 'active' || !password_verify($pass, $user['password_hash'])) {
  $_SESSION['flash_error'] = 'Email or password is incorrect.';
  header('Location: auth.php#login'); exit;
}

// Good to go
session_regenerate_id(true);
$_SESSION['user_id'] = $user['id'];
$_SESSION['user_name'] = $user['name'];
$_SESSION['user_email'] = $user['email'];

$_SESSION['flash_success'] = 'Signed in successfully.';
header('Location: index.php'); exit;