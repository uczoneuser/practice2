<?php
require_once 'php/helpers.php';
$id = (int)($_GET['id'] ?? 0);
$book = getBook($id);
if (!$book) { http_response_code(404); $pageTitle = 'Книга не найдена'; $activePage = 'catalog'; include 'partials/header.php'; echo '<section class="container section"><div class="empty-state"><h1>Книга не найдена</h1><a href="courses.php">Вернуться в каталог</a></div></section>'; include 'partials/footer.php'; exit; }
$pageTitle = $book['title'] . ' — лист'; $activePage = 'catalog'; include 'partials/header.php';
?>
<section class="section container product-detail"><div class="product-cover"><img src="<?= h($book['cover_image']) ?>" alt="Обложка: <?= h($book['title']) ?>"></div><div class="product-info"><div class="breadcrumbs"><a href="index.php">Главная</a> / <a href="courses.php">Каталог</a> / <?= h($book['title']) ?></div><span class="eyebrow"><?= h($book['genre']) ?></span><h1><?= h($book['title']) ?></h1><p class="product-author"><?= h($book['author']) ?></p><p class="product-description"><?= nl2br(h($book['description'])) ?></p><div class="product-price"><?= money($book['price']) ?></div><form method="post" action="cart.php" class="product-buy"><input type="hidden" name="action" value="add"><input type="hidden" name="book_id" value="<?= (int)$book['id'] ?>"><label>Количество <input type="number" name="quantity" value="1" min="1" max="10"></label><button class="button button-dark" type="submit">Добавить в корзину ↗</button></form><div class="product-notes"><span>✓ Удобное оформление заказа</span><span>✓ Состав покупки всегда доступен в личном кабинете</span></div></div></section>
<?php include 'partials/footer.php'; ?>
