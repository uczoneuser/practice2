<?php
require_once 'php/helpers.php';
$pageTitle = 'Каталог книг — лист';
$activePage = 'catalog';
$search = trim($_GET['q'] ?? '');
$genre = trim($_GET['genre'] ?? '');
$genres = db()->query('SELECT DISTINCT genre FROM books ORDER BY genre')->fetchAll(PDO::FETCH_COLUMN);
$sql = 'SELECT * FROM books WHERE 1=1';
$params = [];
if ($search !== '') { $sql .= ' AND (title LIKE ? OR author LIKE ? OR description LIKE ?)'; $like = '%' . $search . '%'; array_push($params, $like, $like, $like); }
if ($genre !== '') { $sql .= ' AND genre = ?'; $params[] = $genre; }
$sql .= ' ORDER BY featured DESC, title ASC';
$stmt = db()->prepare($sql); $stmt->execute($params); $books = $stmt->fetchAll();
include 'partials/header.php';
?>
<section class="page-hero"><div class="container"><span class="eyebrow">Полка магазина</span><h1>Каталог книг</h1><p>Романы, нон-фикшн и истории, которые хочется подарить.</p></div></section>
<section class="section container catalog-section">
    <form class="catalog-tools" method="get"><label class="search-box"><span>⌕</span><input type="search" name="q" value="<?= h($search) ?>" placeholder="Название или автор"></label><select name="genre" aria-label="Жанр"><option value="">Все жанры</option><?php foreach ($genres as $item): ?><option value="<?= h($item) ?>" <?= $genre === $item ? 'selected' : '' ?>><?= h($item) ?></option><?php endforeach; ?></select><button class="button button-dark" type="submit">Найти</button><?php if ($search || $genre): ?><a class="reset-link" href="courses.php">Сбросить</a><?php endif; ?></form>
    <div class="catalog-result-line"><span><?= count($books) ?> <?= count($books) === 1 ? 'книга' : 'книг' ?></span><span>Подборка «листа»</span></div>
    <?php if (!$books): ?><div class="empty-state"><h2>Ничего не нашлось</h2><p>Попробуйте изменить запрос или выбрать другой жанр.</p><a class="button button-outline" href="courses.php">Показать весь каталог</a></div><?php else: ?>
    <div class="book-grid book-grid-catalog">
    <?php foreach ($books as $book): ?>
        <article class="book-card"><a class="book-cover-wrap" href="book.php?id=<?= (int)$book['id'] ?>"><img class="book-cover" src="<?= h($book['cover_image']) ?>" alt="Обложка: <?= h($book['title']) ?>"></a><div class="book-card-body"><span class="book-category"><?= h($book['genre']) ?></span><h3><a href="book.php?id=<?= (int)$book['id'] ?>"><?= h($book['title']) ?></a></h3><p><?= h($book['author']) ?></p><div class="book-card-bottom"><strong><?= money($book['price']) ?></strong><form method="post" action="cart.php"><input type="hidden" name="action" value="add"><input type="hidden" name="book_id" value="<?= (int)$book['id'] ?>"><button class="icon-add" type="submit" aria-label="Добавить в корзину">+</button></form></div></div></article>
    <?php endforeach; ?>
    </div><?php endif; ?>
</section>
<?php include 'partials/footer.php'; ?>
