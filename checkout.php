<?php
require_once 'php/helpers.php';
requireLogin();

function checkoutCartItems(PDO $pdo, array $cart): array {
    $items = [];
    $total = 0.0;
    $stmt = $pdo->prepare('SELECT id, title, price FROM books WHERE id = ?');
    foreach ($cart as $id => $quantity) {
        $id = (int)$id;
        $quantity = filter_var($quantity, FILTER_VALIDATE_INT);
        if ($id <= 0 || $quantity === false || $quantity < 1 || $quantity > 10) {
            continue;
        }
        $stmt->execute([$id]);
        $book = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$book) continue;
        $lineTotal = (float)$book['price'] * $quantity;
        $items[] = ['book' => $book, 'quantity' => $quantity, 'line_total' => $lineTotal];
        $total += $lineTotal;
    }
    return [$items, $total];
}

$pdo = db();
[$items, $total] = checkoutCartItems($pdo, $_SESSION['cart'] ?? []);
if (!$items) { header('Location: cart.php'); exit; }

$error = '';
$name = trim($_POST['customer_name'] ?? currentUser()['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $normalizedPhone = preg_replace('/[\s().-]+/u', '', $phone);
    $phoneDigits = preg_replace('/\D+/', '', $phone);
    $validName = preg_match("/^[\p{L}][\p{L} .’'\-]{1,79}$/u", $name);
    $validPhone = preg_match('/^\+?[0-9]{7,15}$/', $normalizedPhone) && strlen($phoneDigits) >= 7 && strlen($phoneDigits) <= 15;
    // формат: город, улица, дом (квартира по желанию)
    $validAddress = mb_strlen($address) <= 300
        && preg_match('/^(г\.?\s*)?\p{L}[\p{L} .\-]+,\s*[^,]*\p{L}{3,}[^,]*,\s*(д(ом)?\.?\s*)?\d+[^,]{0,10}(,.*)?$/us', $address);

    if (!$validName) {
        $error = 'Укажите имя и фамилию: от 2 до 80 символов, без цифр.';
    } elseif (!$validPhone) {
        $error = 'Укажите корректный номер телефона (от 7 до 15 цифр).';
    } elseif (!$validAddress) {
        $error = 'Укажите адрес через запятую: город, улица, дом. Например: Казань, ул. Баумана, 12, кв. 5.';
    } else {
        try {
            $pdo->beginTransaction();
            // Повторно читаем актуальные цены из БД непосредственно перед записью заказа.
            [$items, $total] = checkoutCartItems($pdo, $_SESSION['cart'] ?? []);
            if (!$items) throw new RuntimeException('Корзина пуста или книги больше недоступны.');

            $stmt = $pdo->prepare("INSERT INTO orders (user_id, customer_name, phone, delivery_address, total, status) VALUES (?, ?, ?, ?, ?, 'Новый')");
            $stmt->execute([currentUser()['id'], $name, $phone, $address, $total]);
            $orderId = (int)$pdo->lastInsertId();
            $line = $pdo->prepare('INSERT INTO order_items (order_id, book_id, book_title, quantity, unit_price) VALUES (?, ?, ?, ?, ?)');
            foreach ($items as $item) {
                $line->execute([$orderId, $item['book']['id'], $item['book']['title'], $item['quantity'], $item['book']['price']]);
            }
            $pdo->commit();
            $_SESSION['cart'] = [];
            $_SESSION['last_order_id'] = $orderId;
            header('Location: order-success.php'); exit;
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $error = $exception instanceof RuntimeException
                ? $exception->getMessage()
                : 'Не удалось сохранить заказ. Проверьте подключение к базе данных.';
        }
    }
}

$pageTitle = 'Оформление заказа — лист'; $activePage = 'catalog'; include 'partials/header.php';
?>
<section class="page-hero"><div class="container"><span class="eyebrow">Последний шаг</span><h1>Оформление заказа</h1><p>Оставьте контактные данные — заказ появится в системе.</p></div></section>
<section class="section container checkout-layout"><form class="panel-form" method="post"><h2>Данные покупателя</h2><?php if ($error): ?><div class="notice error" role="alert"><?= h($error) ?></div><?php endif; ?><label>Имя и фамилия<input type="text" name="customer_name" value="<?= h($name) ?>" required minlength="2" maxlength="80" autocomplete="name"></label><label>Телефон<input type="tel" name="phone" value="<?= h($phone) ?>" placeholder="+7 900 000-00-00" required minlength="7" maxlength="24" autocomplete="tel"></label><label>Адрес доставки<textarea name="address" rows="3" placeholder="Город, улица, дом, квартира" required minlength="8" maxlength="300" autocomplete="street-address"><?= h($address) ?></textarea></label><button class="button button-dark" type="submit">Подтвердить заказ ↗</button></form><aside class="order-summary"><span class="eyebrow">Ваш заказ</span><?php foreach ($items as $item): ?><div class="summary-row"><span><?= h($item['book']['title']) ?> × <?= (int)$item['quantity'] ?></span><strong><?= money($item['line_total']) ?></strong></div><?php endforeach; ?><div class="summary-total"><span>Итого</span><strong><?= money($total) ?></strong></div><p>Онлайн-оплата не предусмотрена. После оформления вы сможете посмотреть заказ и его состав в личном кабинете.</p></aside></section>
<?php include 'partials/footer.php'; ?>
