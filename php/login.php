<?php
require_once __DIR__ . '/helpers.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ../login.php'); exit; }
$identity = trim($_POST['identity'] ?? '');
$password = $_POST['password'] ?? '';
$stmt = db()->prepare('SELECT id, role_id, full_name, password_hash FROM users WHERE username = ? OR email = ? LIMIT 1');
$stmt->execute([$identity, $identity]);
$user = $stmt->fetch();
if (!$user || !password_verify($password, $user['password_hash'])) { header('Location: ../login.php?error=1'); exit; }
session_regenerate_id(true);
$_SESSION['user_id'] = (int)$user['id'];
$_SESSION['user_name'] = $user['full_name'];
$_SESSION['user_role'] = (int)$user['role_id'];
header('Location: ' . ((int)$user['role_id'] === 1 ? '../admin.php' : '../account.php')); exit;
