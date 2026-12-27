<?php
require_once __DIR__ . '/helpers.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ../register.php'); exit; }
$username = trim($_POST['username'] ?? '');
$name = trim($_POST['full_name'] ?? '');
$email = mb_strtolower(trim($_POST['email'] ?? ''));
$phone = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';
$repeat = $_POST['repeat_password'] ?? '';
$validUsername = preg_match('/^[A-Za-z0-9_]{3,40}$/', $username);
if (!$validUsername || $name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8 || $password !== $repeat
    || !preg_match('/^\+?[0-9\s()\-]{10,20}$/', $phone)) {
    header('Location: ../register.php?error=1'); exit;
}
try {
    $check = db()->prepare('SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1');
    $check->execute([$username, $email]);
    if ($check->fetch()) { header('Location: ../register.php?error=1'); exit; }
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = db()->prepare('INSERT INTO users (role_id, username, full_name, email, phone, password_hash) VALUES (2, ?, ?, ?, ?, ?)');
    $stmt->execute([$username, $name, $email, $phone !== '' ? $phone : null, $hash]);
    header('Location: ../login.php?registered=1'); exit;
} catch (PDOException $e) {
    error_log('Registration error: ' . $e->getMessage());
    header('Location: ../register.php?error=1'); exit;
}
