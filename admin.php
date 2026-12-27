<?php
require_once 'php/helpers.php';
requireAdmin();
$pageTitle = 'Панель администратора — лист'; $activePage = '';
$allowedStatuses = ['Новый', 'В обработке', 'Отправлен', 'Завершён', 'Отменён'];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $orderId = filter_var($_POST['order_id'], FILTER_VALIDATE_INT);
    $status = (string)$_POST['status'];
    if ($orderId && in_array($status, $allowedStatuses, true)) {
        $update = db()->prepare('UPDATE orders SET status = ? WHERE id = ?');
        $update->execute([$status, $orderId]);
    }
    header('Location: admin.php?updated=1'); exit;
}
$books = db()->query('SELECT id, title, author, price, created_at FROM books ORDER BY id DESC')->fetchAll();
$statusFilter = trim($_GET['status'] ?? '');
$search = trim($_GET['q'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1)); $perPage = 8;
$where = []; $params = [];
if ($statusFilter !== '' && in_array($statusFilter, $allowedStatuses, true)) { $where[] = 'o.status = ?'; $params[] = $statusFilter; }
if ($search !== '') { $where[] = '(CAST(o.id AS CHAR) LIKE ? OR o.customer_name LIKE ? OR u.email LIKE ?)'; array_push($params, "%$search%", "%$search%", "%$search%"); }
$sqlWhere = $where ? 'WHERE ' . implode(' AND ', $where) : '';
$count = db()->prepare("SELECT COUNT(*) FROM orders o JOIN users u ON u.id=o.user_id $sqlWhere"); $count->execute($params); $totalOrders = (int)$count->fetchColumn();
$totalPages = max(1, (int)ceil($totalOrders / $perPage)); $page = min($page, $totalPages); $offset = ($page - 1) * $perPage;
$list = db()->prepare("SELECT o.id,o.customer_name,o.phone,o.delivery_address,o.total,o.status,o.created_at,u.email FROM orders o JOIN users u ON u.id=o.user_id $sqlWhere ORDER BY o.id DESC LIMIT $perPage OFFSET $offset"); $list->execute($params); $orders = $list->fetchAll();
$orderItems = [];
if ($orders) {
    $orderIds = array_column($orders, 'id');
    $placeholders = implode(',', array_fill(0, count($orderIds), '?'));
    $detailStmt = db()->prepare("SELECT order_id, book_title, quantity, unit_price FROM order_items WHERE order_id IN ($placeholders) ORDER BY id");
    $detailStmt->execute($orderIds);
    foreach ($detailStmt->fetchAll() as $detail) $orderItems[$detail['order_id']][] = $detail;
}
include 'partials/header.php';
?>
<section class="page-hero"><div class="container"><span class="eyebrow">Управление магазином</span><h1>Панель администратора</h1><p>Каталог, заказы и контроль выполнения.</p></div></section>
<section class="section container admin-layout">
<div class="panel-form"><h2>Добавить книгу</h2><?php if (isset($_GET['created'])): ?><div class="notice success">Книга добавлена в каталог.</div><?php endif; ?><form action="php/createBook.php" method="post" enctype="multipart/form-data"><label>Название книги<input type="text" name="title" required></label><label>Автор<input type="text" name="author" required></label><label>Жанр<input type="text" name="genre" required></label><label>Цена, ₽<input type="number" name="price" min="1" step="0.01" required></label><label>Описание<textarea name="description" rows="5" required></textarea></label><label>Обложка (JPG, PNG, WEBP)<input type="file" name="cover" accept="image/jpeg,image/png,image/webp"></label><label class="checkbox-label"><input type="checkbox" name="featured" value="1"> Показывать на главной</label><button class="button button-dark" type="submit">Добавить книгу ↗</button></form></div>
<div class="admin-list"><h2>Каталог <span><?= count($books) ?></span></h2><?php foreach ($books as $book): ?><div class="admin-book"><div><strong><?= h($book['title']) ?></strong><span><?= h($book['author']) ?></span></div><b><?= money($book['price']) ?></b></div><?php endforeach; ?></div>
</section>
<section class="section container"><div class="section-heading"><div><span class="eyebrow">Обработка заявок</span><h2>Заказы <small>(<?= $totalOrders ?>)</small></h2></div></div>
<?php if (isset($_GET['updated'])): ?><div class="notice success" role="status">Статус заказа обновлён.</div><?php endif; ?>
<form class="admin-filters" method="get"><label>Поиск<input type="search" name="q" value="<?= h($search) ?>" placeholder="№, имя или e-mail"></label><label>Статус<select name="status"><option value="">Все статусы</option><?php foreach ($allowedStatuses as $st): ?><option value="<?= h($st) ?>" <?= $statusFilter === $st ? 'selected' : '' ?>><?= h($st) ?></option><?php endforeach; ?></select></label><button class="button button-dark" type="submit">Применить</button></form>
<?php if (!$orders): ?><p class="empty-state">Заказы не найдены.</p><?php else: ?><div class="table-wrap"><table class="orders-table"><thead><tr><th>Заказ</th><th>Покупатель</th><th>Доставка</th><th>Сумма</th><th>Статус</th><th>Изменить</th></tr></thead><tbody><?php foreach ($orders as $order): ?><tr><td>#<?= (int)$order['id'] ?><br><small><?= h($order['created_at']) ?></small></td><td><?= h($order['customer_name']) ?><br><small><?= h($order['email']) ?></small><br><small><?= h($order['phone']) ?></small></td><td><?= h($order['delivery_address']) ?></td><td><?= money($order['total']) ?></td><td><?= h($order['status']) ?></td><td><form method="post" class="status-form"><input type="hidden" name="order_id" value="<?= (int)$order['id'] ?>"><select name="status" aria-label="Статус заказа №<?= (int)$order['id'] ?>"><?php foreach ($allowedStatuses as $st): ?><option value="<?= h($st) ?>" <?= $order['status'] === $st ? 'selected' : '' ?>><?= h($st) ?></option><?php endforeach; ?></select><button class="button button-small" type="submit">Сохранить</button></form></td></tr><tr><td colspan="6"><strong>Состав заказа:</strong><ul class="order-items-list"><?php foreach (($orderItems[$order['id']] ?? []) as $detail): ?><li><?= h($detail['book_title']) ?> — <?= (int)$detail['quantity'] ?> шт. × <?= money($detail['unit_price']) ?> = <?= money($detail['quantity'] * $detail['unit_price']) ?></li><?php endforeach; ?><?php if (empty($orderItems[$order['id']])): ?><li>Состав заказа не сохранён.</li><?php endif; ?></ul></td></tr><?php endforeach; ?></tbody></table></div>
<?php if ($totalPages > 1): ?><nav class="pagination" aria-label="Страницы заказов"><?php for ($i=1; $i<=$totalPages; $i++): ?><a class="<?= $i === $page ? 'current' : '' ?>" href="?<?= h(http_build_query(['q'=>$search,'status'=>$statusFilter,'page'=>$i])) ?>"><?= $i ?></a><?php endfor; ?></nav><?php endif; ?><?php endif; ?></section>
<?php include 'partials/footer.php'; ?>
