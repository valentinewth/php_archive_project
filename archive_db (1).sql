-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Хост: MySQL-8.0:3306
-- Время создания: Дек 01 2026 г., 00:53
-- Версия сервера: 8.0.43
-- Версия PHP: 8.4.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `archive_db`
--

-- --------------------------------------------------------

--
-- Структура таблицы `issuance_history`
--

CREATE TABLE `issuance_history` (
  `id` int NOT NULL,
  `request_id` int NOT NULL,
  `admin_id` int NOT NULL,
  `reader_id` int NOT NULL,
  `action` enum('выдано','возвращено') COLLATE utf8mb4_unicode_ci NOT NULL,
  `action_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `issuance_history`
--

INSERT INTO `issuance_history` (`id`, `request_id`, `admin_id`, `reader_id`, `action`, `action_date`) VALUES
(1, 4, 4, 3, 'выдано', '2026-11-28 10:42:32'),
(2, 4, 4, 3, 'возвращено', '2026-11-28 10:43:01');

-- --------------------------------------------------------

--
-- Структура таблицы `requests`
--

CREATE TABLE `requests` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `status_id` int DEFAULT '1',
  `fund` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `inventory` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `case_number` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `requests`
--

INSERT INTO `requests` (`id`, `user_id`, `status_id`, `fund`, `inventory`, `case_number`, `created_at`) VALUES
(3, 4, 1, 'adminskaya shtuka', '123', '123', '2026-11-26 07:47:23'),
(4, 3, 3, 'крутой фонд', 'крутая опись', 'крутое дело', '2026-11-28 10:38:25'),
(24, 4, 1, '1', '2', '3', '2026-11-30 15:51:26'),
(25, 4, 1, '3', '2', '1', '2026-11-30 15:51:31'),
(26, 3, 1, '123', '123', '123', '2026-11-30 16:07:17');

-- --------------------------------------------------------

--
-- Структура таблицы `statuses`
--

CREATE TABLE `statuses` (
  `id` int NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `statuses`
--

INSERT INTO `statuses` (`id`, `name`) VALUES
(1, 'Ожидает'),
(2, 'Выдано'),
(3, 'Возвращено');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `login` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','user') COLLATE utf8mb4_unicode_ci DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `login`, `password_hash`, `role`) VALUES
(3, 'userok', '$2y$12$cVNLo9fovuzR.cSP6SVEY.6o9kcZLKLx0wPH7TBQNAbDxZCVcQy7W', 'user'),
(4, 'admin', '$2y$12$3A5Jp/H28s3RkDEk2XXEeu19nWWj1bnob20PU4mDDS1o/zUA04yG2', 'admin'),
(5, 'aboba', '$2y$12$0p4C0YOHhSOJxckRSLcr/.7NbEjbQDGHHhIWgf1gFJrzQhZYK1Raa', 'user');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `issuance_history`
--
ALTER TABLE `issuance_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `request_id` (`request_id`),
  ADD KEY `admin_id` (`admin_id`),
  ADD KEY `reader_id` (`reader_id`);

--
-- Индексы таблицы `requests`
--
ALTER TABLE `requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `status_id` (`status_id`);

--
-- Индексы таблицы `statuses`
--
ALTER TABLE `statuses`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `issuance_history`
--
ALTER TABLE `issuance_history`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT для таблицы `requests`
--
ALTER TABLE `requests`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT для таблицы `statuses`
--
ALTER TABLE `statuses`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `issuance_history`
--
ALTER TABLE `issuance_history`
  ADD CONSTRAINT `issuance_history_ibfk_1` FOREIGN KEY (`request_id`) REFERENCES `requests` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `issuance_history_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `issuance_history_ibfk_3` FOREIGN KEY (`reader_id`) REFERENCES `users` (`id`);

--
-- Ограничения внешнего ключа таблицы `requests`
--
ALTER TABLE `requests`
  ADD CONSTRAINT `requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `requests_ibfk_2` FOREIGN KEY (`status_id`) REFERENCES `statuses` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
