<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once __DIR__ . '/db.php';

function db(): PDO
{
    static $connection = null;
    if (!$connection) {
        $connection = (new Database())->getConnection();
    }
    return $connection;
}

function h($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function money($value): string
{
    return number_format((float)$value, 2, ',', ' ') . ' ₽';
}

function currentUser(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    return [
        'id' => (int)$_SESSION['user_id'],
        'name' => $_SESSION['user_name'] ?? 'Пользователь',
        'role' => (int)($_SESSION['user_role'] ?? 2),
    ];
}

function requireLogin(): void
{
    if (!currentUser()) {
        header('Location: login.php?login=required');
        exit;
    }
}

function requireAdmin(): void
{
    $user = currentUser();
    if (!$user || $user['role'] !== 1) {
        http_response_code(403);
        exit('Доступ разрешён только администратору.');
    }
}

function cartCount(): int
{
    $count = 0;
    foreach (($_SESSION['cart'] ?? []) as $quantity) {
        $count += max(0, (int)$quantity);
    }
    return $count;
}

function getBook(int $id): ?array
{
    $statement = db()->prepare('SELECT * FROM books WHERE id = ?');
    $statement->execute([$id]);
    $book = $statement->fetch();
    return $book ?: null;
}
