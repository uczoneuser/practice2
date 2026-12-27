CREATE DATABASE IF NOT EXISTS bookshelf CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bookshelf;
-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Дек 27 2026 г., 15:30
-- Версия сервера: 10.11.20-MariaDB
-- Версия PHP: 8.6.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `bookshelf`
--

-- --------------------------------------------------------

--
-- Структура таблицы `access_rights`
--

CREATE TABLE `access_rights` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `access_rights`
--

INSERT INTO `access_rights` (`id`, `name`) VALUES
(1, 'Administrator'),
(2, 'User');

-- --------------------------------------------------------

--
-- Структура таблицы `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(180) NOT NULL,
  `author` varchar(150) NOT NULL,
  `genre` varchar(80) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `cover_image` varchar(255) NOT NULL DEFAULT 'images/covers/cover-placeholder.svg',
  `featured` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `genre`, `description`, `price`, `cover_image`, `featured`, `created_at`) VALUES
(1, 'Маленькая жизнь', 'Ханья Янагихара', 'Современная проза', 'Большой роман о дружбе, памяти и попытке найти своё место в мире. История, которая остаётся с читателем надолго.', 890.00, 'images/covers/little-life.jpg', 1, '2026-12-27 11:58:16'),
(2, 'Нормальные люди', 'Салли Руни', 'Современная проза', 'Тонкий роман о близости, взрослении и сложностях человеческих отношений.', 590.00, 'images/covers/normal-people.jpg', 1, '2026-12-27 11:58:16'),
(3, 'Атомные привычки', 'Джеймс Клир', 'Нон-фикшн', 'Практичный взгляд на то, как небольшие ежедневные действия постепенно меняют жизнь.', 720.00, 'images/covers/habits.jpg', 1, '2026-12-27 11:58:16'),
(4, 'Цветы для Элджернона', 'Дэниел Киз', 'Фантастика', 'Пронзительная история о человеческом достоинстве, интеллекте и сочувствии.', 540.00, 'images/covers/algernon.jpg', 1, '2026-12-27 11:58:16'),
(5, 'Тонкое искусство пофигизма', 'Марк Мэнсон', 'Нон-фикшн', 'Книга о выборе приоритетов и честном разговоре с самим собой.', 650.00, 'images/covers/subtle.jpg', 0, '2026-12-27 11:58:16'),
(6, 'Портрет Дориана Грея', 'Оскар Уайльд', 'Классика', 'Классический роман о красоте, совести и цене вечной молодости.', 460.00, 'images/covers/dorian.jpg', 0, '2026-12-27 11:58:16'),
(7, 'Дом, в котором...', 'Мариам Петросян', 'Фэнтези', 'Необычный мир со своими правилами, тайнами и героями, к которым привязываешься.', 990.00, 'images/covers/house.jpg', 0, '2026-12-27 11:58:16'),
(8, 'Sapiens. Краткая история человечества', 'Юваль Ной Харари', 'История', 'Масштабный рассказ о том, как люди стали теми, кем являются сегодня.', 850.00, 'images/covers/sapiens.jpg', 0, '2026-12-27 11:58:16'),
(9, 'Убить пересмешника', 'Харпер Ли', 'Современная проза', 'Взросление и борьба за справедливость в маленьком американском городе.', 560.00, 'images/covers/mockingbird.jpg', 0, '2026-12-27 11:58:16'),
(10, 'Три товарища', 'Эрих Мария Ремарк', 'Классика', 'Роман о дружбе и любви в Германии между двумя войнами.', 520.00, 'images/covers/comrades.jpg', 0, '2026-12-27 11:58:16'),
(11, 'Маленький принц', 'Антуан де Сент-Экзюпери', 'Классика', 'Притча о дружбе, ответственности и умении видеть сердцем.', 390.00, 'images/covers/prince.jpg', 0, '2026-12-27 11:58:16'),
(12, 'Мастер и Маргарита', 'Михаил Булгаков', 'Классика', 'Роман о визите дьявола в Москву, о любви, творчестве и свободе.', 620.00, 'images/covers/master.jpg', 0, '2026-12-27 11:58:30'),
(13, 'Преступление и наказание', 'Фёдор Достоевский', 'Классика', 'История преступления студента Раскольникова и его пути к раскаянию.', 480.00, 'images/covers/crime.jpg', 0, '2026-12-27 11:58:30'),
(14, 'Дюна', 'Фрэнк Герберт', 'Фантастика', 'Эпос о пустынной планете, власти и судьбе юного Пола Атрейдеса.', 950.00, 'images/covers/dune.jpg', 0, '2026-12-27 11:58:30'),
(15, 'Гордость и предубеждение', 'Джейн Остин', 'Классика', 'Роман о первых впечатлениях, характерах и любви.', 430.00, 'images/covers/pride.jpg', 0, '2026-12-27 11:58:30');

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `customer_name` varchar(120) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `delivery_address` text NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `status` enum('Новый','В обработке','Отправлен','Завершён','Отменён') NOT NULL DEFAULT 'Новый',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `book_id` int(11) DEFAULT NULL,
  `book_title` varchar(180) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL DEFAULT 2,
  `username` varchar(40) NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `role_id`, `username`, `full_name`, `email`, `phone`, `password_hash`, `created_at`) VALUES
(1, 1, 'admin', 'Администратор', 'admin@list-books.local', '+7 900 000-00-00', '$2y$12$RW1QQZ0xW7For4I8HCwu9.nREUxcLiU06MCeS0NT5PzG5OSAEXulK', '2026-12-27 11:58:16');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `access_rights`
--
ALTER TABLE `access_rights`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Индексы таблицы `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_orders_user_created` (`user_id`,`created_at`),
  ADD KEY `idx_orders_status_created` (`status`,`created_at`);

--
-- Индексы таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_order_items_book` (`book_id`),
  ADD KEY `fk_order_items_order` (`order_id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_users_role` (`role_id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `access_rights`
--
ALTER TABLE `access_rights`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ограничения внешнего ключа таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `access_rights` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
