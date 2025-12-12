<?php
// config.php
session_start();

$DB_HOST = '127.0.0.1';
$DB_NAME = 'booknplay';
$DB_USER = 'root';     // XAMPP default
$DB_PASS = '';         // XAMPP default empty

$dsn = "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4";
$options = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES => false,
];

try {
  $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
  exit('DB Connection failed: ' . $e->getMessage());
}