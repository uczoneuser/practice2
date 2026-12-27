<?php
require_once 'php/helpers.php';
$pageTitle = 'Заказ принят — лист'; $activePage = ''; include 'partials/header.php';
?>
<section class="section container"><div class="success-card"><div class="success-icon">✓</div><span class="eyebrow">Спасибо за заказ</span><h1>Всё получилось!</h1><p>Ваш заказ №<?= (int)($_SESSION['last_order_id'] ?? 0) ?> сохранён. Посмотреть его состав и текущий статус можно в личном кабинете.</p><a class="button button-dark" href="courses.php">Вернуться к книгам</a></div></section>
<?php include 'partials/footer.php'; ?>
