<?php
require_once __DIR__ . '/helpers.php';
requireAdmin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ../admin.php'); exit; }
$title = trim($_POST['title'] ?? '');
$author = trim($_POST['author'] ?? '');
$genre = trim($_POST['genre'] ?? '');
$description = trim($_POST['description'] ?? '');
$price = (float)($_POST['price'] ?? 0);
if ($title === '' || $author === '' || $genre === '' || $description === '' || $price <= 0) { header('Location: ../admin.php?error=1'); exit; }
$coverPath = 'images/covers/cover-placeholder.svg';
if (isset($_FILES['cover']) && $_FILES['cover']['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['cover']['error'] !== UPLOAD_ERR_OK || $_FILES['cover']['size'] > 5 * 1024 * 1024) { header('Location: ../admin.php?error=upload'); exit; }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES['cover']['tmp_name']);
    $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($extensions[$mime])) { header('Location: ../admin.php?error=type'); exit; }
    $filename = bin2hex(random_bytes(12)) . '.' . $extensions[$mime];
    $directory = dirname(__DIR__) . '/uploads/covers/';
    if (!is_dir($directory)) mkdir($directory, 0755, true);
    if (!move_uploaded_file($_FILES['cover']['tmp_name'], $directory . $filename)) { header('Location: ../admin.php?error=upload'); exit; }
    $coverPath = 'uploads/covers/' . $filename;
}
$stmt = db()->prepare('INSERT INTO books (title, author, genre, description, price, cover_image, featured) VALUES (?, ?, ?, ?, ?, ?, ?)');
$stmt->execute([$title, $author, $genre, $description, $price, $coverPath, isset($_POST['featured']) ? 1 : 0]);
header('Location: ../admin.php?created=1'); exit;
