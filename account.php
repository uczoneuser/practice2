<?php require_once 'php/helpers.php'; requireLogin(); $pageTitle = 'Личный кабинет — лист'; $activePage = ''; include 'partials/header.php'; $stmt = db()->prepare('SELECT id, total, status, created_at FROM orders WHERE user_id = ? ORDER BY id DESC'); $stmt->execute([currentUser()['id']]); $orders = $stmt->fetchAll();
$orderItems = [];
if ($orders) {
    $orderIds = array_column($orders, 'id');
    $placeholders = implode(',', array_fill(0, count($orderIds), '?'));
    $detailStmt = db()->prepare("SELECT order_id, book_title, quantity, unit_price FROM order_items WHERE order_id IN ($placeholders) ORDER BY id");
    $detailStmt->execute($orderIds);
    foreach ($detailStmt->fetchAll() as $detail) $orderItems[$detail['order_id']][] = $detail;
}
?>
<section class="page-hero"><div class="container"><span class="eyebrow">Личный кабинет</span><h1>Здравствуйте, <?= h(currentUser()['name']) ?>.</h1><p>Здесь собрана информация о ваших заказах.</p></div></section><section class="section container"><h2>Мои заказы</h2><?php if (!$orders): ?><div class="empty-state"><p>Заказов пока нет.</p><a class="button button-dark" href="courses.php">Выбрать книгу</a></div><?php else: ?><div class="table-wrap"><table class="orders-table"><thead><tr><th>Заказ</th><th>Дата</th><th>Сумма</th><th>Статус</th></tr></thead><tbody><?php foreach ($orders as $order): ?><tr><td>№<?= (int)$order['id'] ?></td><td><?= h($order['created_at']) ?></td><td><?= money($order['total']) ?></td><td><?= h($order['status']) ?></td></tr><tr><td colspan="4"><strong>Состав заказа:</strong><ul class="order-items-list"><?php foreach (($orderItems[$order['id']] ?? []) as $detail): ?><li><?= h($detail['book_title']) ?> — <?= (int)$detail['quantity'] ?> шт. × <?= money($detail['unit_price']) ?> = <?= money($detail['quantity'] * $detail['unit_price']) ?></li><?php endforeach; ?><?php if (empty($orderItems[$order['id']])): ?><li>Состав заказа не сохранён.</li><?php endif; ?></ul></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></section>
<?php include 'partials/footer.php'; ?>
