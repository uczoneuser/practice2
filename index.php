<?php
require_once 'php/helpers.php';
$pageTitle = 'лист — книжный магазин';
$activePage = 'home';
$featured = db()->query('SELECT * FROM books ORDER BY featured DESC, id DESC LIMIT 4')->fetchAll();
include 'partials/header.php';
?>
<section class="hero-section">
    <div class="container hero-layout">
        <div class="hero-copy">
            <span class="eyebrow">Книжный магазин с внимательным выбором</span>
            <h1>Истории,<br><em>которые</em> остаются.</h1>
            <p>Собрали истории для тихих вечеров, больших открытий и новых мыслей. Возможно, следующая любимая книга уже здесь.</p>
            <div class="hero-buttons"><a class="button button-dark" href="courses.php">Выбрать книгу <span>↗</span></a><a class="text-link" href="about.php">Познакомиться с нами</a></div>
        </div>
        <div class="hero-art book-showcase" data-book-showcase aria-label="Подборка обложек книг">
            <div class="book-showcase__stage">
            <div class="book-showcase__track">
                <div class="book-showcase__slide is-active" aria-hidden="false">
                    <img src="images/covers/little-life.jpg" alt="Обложка книги «Маленькая жизнь»">
                </div>
                <div class="book-showcase__slide" aria-hidden="true">
                    <img src="images/covers/normal-people.jpg" alt="Обложка книги «Нормальные люди»">
                </div>
                <div class="book-showcase__slide" aria-hidden="true">
                    <img src="images/covers/habits.jpg" alt="Обложка книги «Атомные привычки»">
                </div>
                <div class="book-showcase__slide" aria-hidden="true">
                    <img src="images/covers/algernon.jpg" alt="Обложка книги «Цветы для Элджернона»">
                </div>
            </div>
            </div>
            <div class="book-showcase__controls">
                <button type="button" data-book-prev aria-label="Предыдущая обложка">←</button>
                <span data-book-count aria-live="polite">1 / 4</span>
                <button type="button" data-book-next aria-label="Следующая обложка">→</button>
            </div>
        </div>
    </div>
</section>
<section class="section container">
    <div class="section-heading"><div><span class="eyebrow">Выбор редакции</span><h2>Книги недели</h2></div><a class="text-link" href="courses.php">Весь каталог <span>→</span></a></div>
    <?php if (!$featured): ?><div class="empty-state">Каталог пока пуст. Добавьте первые книги через панель администратора.</div><?php else: ?>
    <div class="book-grid">
        <?php foreach ($featured as $book): ?>
            <article class="book-card">
                <a class="book-cover-wrap" href="book.php?id=<?= (int)$book['id'] ?>"><img class="book-cover" src="<?= h($book['cover_image']) ?>" alt="Обложка: <?= h($book['title']) ?>"><span class="cover-badge">Выбор «листа»</span></a>
                <div class="book-card-body"><span class="book-category"><?= h($book['genre']) ?></span><h3><a href="book.php?id=<?= (int)$book['id'] ?>"><?= h($book['title']) ?></a></h3><p><?= h($book['author']) ?></p><div class="book-card-bottom"><strong><?= money($book['price']) ?></strong><form method="post" action="cart.php"><input type="hidden" name="action" value="add"><input type="hidden" name="book_id" value="<?= (int)$book['id'] ?>"><button class="icon-add" type="submit" aria-label="Добавить в корзину">+</button></form></div></div>
            </article>
        <?php endforeach; ?>
    </div><?php endif; ?>
</section>
<?php include 'partials/footer.php'; ?>
