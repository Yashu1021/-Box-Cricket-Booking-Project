<?php
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405); exit('Method Not Allowed');
}

$name  = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$pass  = $_POST['password'] ?? '';

$errors = [];

// Basic validation
if ($name === '' || strlen($name) < 2) $errors[] = 'Enter a valid name.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email.';
if (strlen($pass) < 8) $errors[] = 'Password must be at least 8 characters.';

if ($errors) {
  $_SESSION['flash_error'] = implode(' ', $errors);
  header('Location: auth.php#signup'); exit;
}

// Check duplicate email
$stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
if ($stmt->fetch()) {
  $_SESSION['flash_error'] = 'Email already registered. Please sign in.';
  header('Location: auth.php#login'); exit;
}

// Hash + insert
$hash = password_hash($pass, PASSWORD_DEFAULT);
$ins = $pdo->prepare('INSERT INTO users (name,email,password_hash) VALUES (?,?,?)');
$ins->execute([$name, $email, $hash]);

// Auto-login
$userId = $pdo->lastInsertId();
session_regenerate_id(true);
$_SESSION['user_id'] = $userId;
$_SESSION['user_name'] = $name;
$_SESSION['user_email'] = $email;

$_SESSION['flash_success'] = 'Account created. Welcome!';
header('Location: index.php'); exit;