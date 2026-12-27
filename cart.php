<?php
require_once 'php/helpers.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['book_id'] ?? 0);
    if ($action === 'add' && $id > 0 && getBook($id)) {
        $quantity = max(1, min(10, (int)($_POST['quantity'] ?? 1)));
        $_SESSION['cart'][$id] = min(10, (int)($_SESSION['cart'][$id] ?? 0) + $quantity);
        header('Location: cart.php?added=1'); exit;
    }
    if ($action === 'update' && $id > 0) {
        $quantity = (int)($_POST['quantity'] ?? 1);
        if ($quantity <= 0) unset($_SESSION['cart'][$id]);
        else $_SESSION['cart'][$id] = min(10, $quantity);
    }
    if ($action === 'remove' && $id > 0) unset($_SESSION['cart'][$id]);
    if ($action === 'clear') $_SESSION['cart'] = [];
    header('Location: cart.php'); exit;
}
$pageTitle = 'Корзина — лист'; $activePage = 'catalog';
$items = []; $total = 0;
foreach (($_SESSION['cart'] ?? []) as $id => $quantity) {
    $book = getBook((int)$id);
    if (!$book) { unset($_SESSION['cart'][$id]); continue; }
    $book['quantity'] = max(1, (int)$quantity);
    $book['line_total'] = (float)$book['price'] * $book['quantity'];
    $total += $book['line_total']; $items[] = $book;
}
include 'partials/header.php';
?>
<section class="page-hero"><div class="container"><span class="eyebrow">Ваш выбор</span><h1>Корзина</h1><p>Проверьте книги и количество перед оформлением заказа.</p></div></section>
<section class="section container cart-section">
<?php if (!$items): ?><div class="empty-state"><h2>Пока здесь тихо</h2><p>Добавьте в корзину книгу, которая привлечёт ваше внимание.</p><a class="button button-dark" href="courses.php">Перейти в каталог</a></div>
<?php else: ?>
<?php if (isset($_GET['added'])): ?><div class="notice success">Книга добавлена в корзину.</div><?php endif; ?>
<div class="cart-layout"><div class="cart-items">
<?php foreach ($items as $item): ?><article class="cart-item"><a href="book.php?id=<?= (int)$item['id'] ?>"><img src="<?= h($item['cover_image']) ?>" alt=""></a><div class="cart-item-info"><span class="book-category"><?= h($item['genre']) ?></span><h3><a href="book.php?id=<?= (int)$item['id'] ?>"><?= h($item['title']) ?></a></h3><p><?= h($item['author']) ?></p><strong><?= money($item['price']) ?></strong></div><form method="post" class="quantity-form"><input type="hidden" name="action" value="update"><input type="hidden" name="book_id" value="<?= (int)$item['id'] ?>"><input type="number" name="quantity" value="<?= (int)$item['quantity'] ?>" min="0" max="10" aria-label="Количество" onchange="this.form.submit()"><noscript><button type="submit">Обновить</button></noscript></form><div class="cart-line-total"><?= money($item['line_total']) ?><form method="post"><input type="hidden" name="action" value="remove"><input type="hidden" name="book_id" value="<?= (int)$item['id'] ?>"><button class="remove-link" type="submit">Удалить</button></form></div></article><?php endforeach; ?>
<form method="post"><input type="hidden" name="action" value="clear"><button class="reset-link" type="submit">Очистить корзину</button></form></div>
<aside class="order-summary"><span class="eyebrow">Итого</span><div class="summary-row"><span>Товары, <?= cartCount() ?> шт.</span><strong><?= money($total) ?></strong></div><div class="summary-row"><span>Доставка</span><strong>Бесплатно</strong></div><div class="summary-total"><span>К оплате</span><strong><?= money($total) ?></strong></div><a class="button button-dark button-full" href="checkout.php">Оформить заказ ↗</a><p>Онлайн-оплата не предусмотрена. После оформления заказ появится в личном кабинете со статусом «Новый».</p></aside></div>
<?php endif; ?></section>
<?php include 'partials/footer.php'; ?>
