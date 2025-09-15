-- phpMyAdmin SQL Dump
-- version 5.2.2-1.el8.remi
-- https://www.phpmyadmin.net/
--
-- Хост: localhost
-- Время создания: Сен 15 2025 г., 16:58
-- Версия сервера: 8.0.41
-- Версия PHP: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `h182898_gr`
--
CREATE DATABASE IF NOT EXISTS `h182898_gr` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `h182898_gr`;

-- --------------------------------------------------------

--
-- Структура таблицы `ad_time_records`
--

CREATE TABLE `ad_time_records` (
  `id` int NOT NULL,
  `employee_id` int DEFAULT NULL,
  `date` date DEFAULT NULL,
  `hours_worked` decimal(4,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `chat_messages`
--

CREATE TABLE `chat_messages` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `employee_id` int DEFAULT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) DEFAULT NULL,
  `message_type` enum('text','image','system') DEFAULT 'text',
  `reply_to` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `edited_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `chat_messages`
--

INSERT INTO `chat_messages` (`id`, `user_id`, `employee_id`, `message`, `image`, `message_type`, `reply_to`, `created_at`, `edited_at`, `updated_at`) VALUES
(22, 9, NULL, 'Проверка чата ????', NULL, 'text', NULL, '2025-09-10 10:12:57', NULL, '2025-09-10 10:12:57'),
(23, 9, NULL, 'Я на работе????', NULL, 'text', NULL, '2025-09-10 10:38:15', NULL, '2025-09-10 10:38:15'),
(24, 9, NULL, 'привет', NULL, 'text', NULL, '2025-09-10 10:47:24', NULL, '2025-09-10 10:47:24'),
(25, 9, NULL, 'Привет????', NULL, 'text', NULL, '2025-09-10 10:48:13', NULL, '2025-09-10 10:48:13'),
(26, 9, NULL, 'фывфыв', NULL, 'text', NULL, '2025-09-10 10:48:40', NULL, '2025-09-10 10:48:40'),
(27, 9, NULL, '????', NULL, 'text', NULL, '2025-09-10 10:48:45', NULL, '2025-09-10 10:48:45'),
(28, 9, NULL, '????', NULL, 'text', NULL, '2025-09-10 10:50:13', NULL, '2025-09-10 10:50:13'),
(29, 9, NULL, '????', NULL, 'text', NULL, '2025-09-10 10:50:39', NULL, '2025-09-10 10:50:39'),
(30, 1, NULL, 'Тест смайлов 😊👍🎉', NULL, 'text', NULL, '2025-09-10 10:54:39', NULL, '2025-09-10 10:54:39'),
(31, 9, NULL, 'ывыфв????', NULL, 'text', NULL, '2025-09-10 10:58:21', NULL, '2025-09-10 10:58:21'),
(32, 9, NULL, '????', NULL, 'text', NULL, '2025-09-10 10:58:57', NULL, '2025-09-10 10:58:57'),
(47, 9, NULL, '🤓', NULL, 'text', NULL, '2025-09-10 11:41:52', NULL, '2025-09-10 11:41:52'),
(48, 9, NULL, '🙁', NULL, 'text', NULL, '2025-09-10 11:41:57', NULL, '2025-09-10 11:41:57'),
(49, 9, NULL, '🥳', NULL, 'text', NULL, '2025-09-10 11:42:00', NULL, '2025-09-10 11:42:00'),
(50, 9, NULL, 'sdfasdfasfd😌', NULL, 'text', NULL, '2025-09-10 11:43:10', NULL, '2025-09-10 11:43:10'),
(51, 9, NULL, '> Алексей Б: sdfasdfasfd😌', '/uploads/chat/51_1757504671.png', 'image', NULL, '2025-09-10 11:44:31', NULL, '2025-09-10 11:44:31'),
(52, 9, NULL, '> Алексей Б: sdfasdfasfd😌', '/uploads/chat/52_1757504672.png', 'image', NULL, '2025-09-10 11:44:32', NULL, '2025-09-10 11:44:32'),
(53, 9, NULL, '', '/uploads/chat/53_1757504676.png', 'image', NULL, '2025-09-10 11:44:36', NULL, '2025-09-10 11:44:36'),
(59, 4, NULL, '', '/uploads/chat/59_1757589699.png', 'image', NULL, '2025-09-11 11:21:39', NULL, '2025-09-11 11:21:39'),
(60, 4, NULL, '😎🥳', NULL, 'text', NULL, '2025-09-11 11:21:49', NULL, '2025-09-11 11:21:49'),
(61, 4, NULL, '12321231', NULL, 'text', NULL, '2025-09-12 15:57:26', NULL, '2025-09-12 15:57:26'),
(62, 4, NULL, 'енгнгннгп', NULL, 'text', NULL, '2025-09-12 15:58:14', NULL, '2025-09-12 15:58:14'),
(63, 4, NULL, 'спмпмопрмор', '/uploads/chat/63_1757692710.jpeg', 'image', NULL, '2025-09-12 15:58:30', NULL, '2025-09-12 15:58:30'),
(64, 4, NULL, 'привет', NULL, 'text', NULL, '2025-09-14 06:45:23', NULL, '2025-09-14 06:45:23'),
(65, 4, NULL, 'привет', NULL, 'text', NULL, '2025-09-14 06:45:23', NULL, '2025-09-14 06:45:23'),
(66, 4, NULL, 'привет', NULL, 'text', NULL, '2025-09-14 06:45:23', NULL, '2025-09-14 06:45:23'),
(67, 4, NULL, 'привет', NULL, 'text', NULL, '2025-09-14 06:45:23', NULL, '2025-09-14 06:45:23'),
(68, 4, NULL, 'привет', NULL, 'text', NULL, '2025-09-14 06:45:56', NULL, '2025-09-14 06:45:56'),
(69, 4, NULL, 'привет', NULL, 'text', NULL, '2025-09-14 06:45:56', NULL, '2025-09-14 06:45:56'),
(70, 4, NULL, 'привет', NULL, 'text', NULL, '2025-09-14 06:45:56', NULL, '2025-09-14 06:45:56'),
(71, 4, NULL, 'привет', NULL, 'text', NULL, '2025-09-14 06:45:56', NULL, '2025-09-14 06:45:56'),
(72, 4, NULL, 'привет', NULL, 'text', NULL, '2025-09-14 06:50:31', NULL, '2025-09-14 06:50:31'),
(73, 4, NULL, 'привет', NULL, 'text', NULL, '2025-09-14 06:50:31', NULL, '2025-09-14 06:50:31'),
(74, 4, NULL, 'привет', NULL, 'text', NULL, '2025-09-14 06:50:31', NULL, '2025-09-14 06:50:31'),
(75, 4, NULL, 'привет', NULL, 'text', NULL, '2025-09-14 06:50:31', NULL, '2025-09-14 06:50:31'),
(76, 4, NULL, 'привет', NULL, 'text', NULL, '2025-09-14 06:50:58', NULL, '2025-09-14 06:50:58'),
(77, 4, NULL, 'привет', NULL, 'text', NULL, '2025-09-14 06:50:58', NULL, '2025-09-14 06:50:58'),
(78, 4, NULL, 'привет', NULL, 'text', NULL, '2025-09-14 06:50:58', NULL, '2025-09-14 06:50:58'),
(79, 4, NULL, 'привет', NULL, 'text', NULL, '2025-09-14 06:50:58', NULL, '2025-09-14 06:50:58'),
(80, 4, NULL, 'привет', NULL, 'text', NULL, '2025-09-14 06:57:00', NULL, '2025-09-14 06:57:00'),
(81, 4, NULL, 'привет', NULL, 'text', NULL, '2025-09-14 06:57:00', NULL, '2025-09-14 06:57:00'),
(82, 4, NULL, 'привет', NULL, 'text', NULL, '2025-09-14 06:57:15', NULL, '2025-09-14 06:57:15'),
(83, 4, NULL, 'привет', NULL, 'text', NULL, '2025-09-14 06:57:15', NULL, '2025-09-14 06:57:15'),
(84, 4, NULL, 'привет', NULL, 'text', NULL, '2025-09-14 06:59:17', NULL, '2025-09-14 06:59:17'),
(85, 4, NULL, 'привет', NULL, 'text', NULL, '2025-09-14 06:59:17', NULL, '2025-09-14 06:59:17');

-- --------------------------------------------------------

--
-- Структура таблицы `employees`
--

CREATE TABLE `employees` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `position` varchar(50) DEFAULT NULL,
  `status` enum('working','remote','vacation','sick') DEFAULT 'working',
  `hours_worked` float DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `department` varchar(100) DEFAULT 'Общий',
  `hired_date` date DEFAULT NULL COMMENT 'Дата приема на работу',
  `fired_date` date DEFAULT NULL COMMENT 'Дата увольнения'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `employees`
--

INSERT INTO `employees` (`id`, `user_id`, `full_name`, `email`, `position`, `status`, `hours_worked`, `created_at`, `department`, `hired_date`, `fired_date`) VALUES
(14, 1, 'Александр Б', 'baskakovalex82@yandex.ru', 'завхоз', 'working', 0, '2025-08-17 22:48:15', 'Общий', '2017-01-12', '2025-08-31'),
(19, NULL, 'Настя К', 'iiyanch@yandex.ru', 'оператор', 'working', 0, '2025-08-21 10:43:55', 'Общий', NULL, NULL),
(20, NULL, 'Лиза П', 'lizap@hpc48.ru', 'оператор', 'working', 0, '2025-08-21 10:51:21', 'Общий', NULL, NULL),
(21, NULL, 'Лера', '3234567@yandex.ru', 'оператор', 'working', 0, '2025-08-21 12:42:05', 'Общий', '2025-06-20', '2025-08-31'),
(23, NULL, 'Таня', '4234567@yandex.ru', 'оператор', 'working', 0, '2025-08-21 12:58:16', 'Общий', '2025-06-20', '2025-08-31'),
(24, NULL, 'Ксюша', '44234567@yandex.ru', 'оператор', 'working', 0, '2025-08-21 13:04:26', 'Общий', '2025-06-20', '2025-08-31'),
(25, NULL, 'Ангелина', '8234567@yandex.ru', 'ученик оператора', 'working', 0, '2025-08-21 13:16:22', 'Общий', NULL, NULL),
(26, NULL, 'Настя 16', '6534567@yandex.ru', 'оператор', 'working', 0, '2025-08-21 13:21:45', 'Общий', '2025-06-20', '2025-08-31'),
(27, NULL, 'Настя М', '4324567@yandex.ru', 'оператор', 'working', 0, '2025-08-21 13:29:33', 'Общий', NULL, NULL),
(28, NULL, 'Саша 16', '7734567@yandex.ru', 'оператор', 'working', 0, '2025-08-21 14:51:36', 'Общий', '2025-06-20', '2025-08-31'),
(29, NULL, 'Дарина', '266634567@yandex.ru', 'оператор', 'working', 0, '2025-08-21 14:51:58', 'Общий', '2025-06-20', '2025-08-31'),
(30, NULL, 'Настя 15', '666644444@gmail.com', 'оператор', 'working', 0, '2025-08-21 14:52:48', 'Общий', '2025-06-20', '2025-08-31'),
(32, NULL, 'Ирина Б', 'baskakova_ira_86@mail.ru', 'управляющий', 'working', 0, '2025-08-21 23:17:02', 'Общий', NULL, NULL),
(37, NULL, 'Алексей Б', 'alexeib@us48.ru', 'оператор', 'working', 0, '2025-08-29 21:54:38', 'Общий', '2025-01-09', NULL),
(45, NULL, 'Катя Б', 'katyab@hpc48.ru', 'Оператор', 'working', 0, '2025-09-04 17:15:44', 'Общий', NULL, NULL),
(46, NULL, 'Василина С', 'vasilinas@hpc48.ru', 'Оператор', 'working', 0, '2025-09-10 23:49:19', 'Общий', NULL, NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `messages`
--

CREATE TABLE `messages` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `messages`
--

INSERT INTO `messages` (`id`, `user_id`, `message`, `created_at`) VALUES
(1, 4, 'Привет! Это тестовое сообщение.', '2025-09-14 10:26:18'),
(2, 4, 'Второе тестовое сообщение.', '2025-09-14 10:26:18'),
(3, 4, 'Чат WB Time работает!', '2025-09-14 10:26:18');

-- --------------------------------------------------------

--
-- Структура таблицы `message_reactions`
--

CREATE TABLE `message_reactions` (
  `id` int NOT NULL,
  `message_id` int NOT NULL,
  `user_id` int NOT NULL,
  `reaction` varchar(10) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `message_reactions`
--

INSERT INTO `message_reactions` (`id`, `message_id`, `user_id`, `reaction`, `created_at`) VALUES
(4, 52, 4, '👎', '2025-09-10 21:02:08'),
(7, 59, 4, '❤️', '2025-09-11 11:31:32'),
(11, 60, 4, '👍', '2025-09-12 15:57:54');

-- --------------------------------------------------------

--
-- Структура таблицы `settings`
--

CREATE TABLE `settings` (
  `setting_key` varchar(50) NOT NULL,
  `setting_value` text NOT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `settings`
--

INSERT INTO `settings` (`setting_key`, `setting_value`, `updated_at`) VALUES
('legend_settings', '{\"work_place_colors\":{\"lenina_wb\":\"#1cfd94\",\"lenina_ozon\":\"#92c992\",\"marksa\":\"#dfabf8\",\"shmidta\":\"#f5dc61\",\"ispatova\":\"#ff85e4\",\"other\":\"#e8e8e8\"},\"work_place_names\":{\"lenina_wb\":\"\\u041b\\u0435\\u043d\\u0438\\u043d\\u0430 WB\",\"lenina_ozon\":\"\\u041b\\u0435\\u043d\\u0438\\u043d\\u0430 Ozon\",\"marksa\":\"\\u041c\\u0430\\u0440\\u043a\\u0441\\u0430\",\"shmidta\":\"\\u0428\\u043c\\u0438\\u0434\\u0442\\u0430\",\"ispatova\":\"\\u0418\\u0441\\u043f\\u043e\\u043b\\u0430\\u0442\\u043e\\u0432\\u0430\",\"other\":\"\\u0414\\u0440\\u0443\\u0433\\u043e\\u0435\"},\"system_status_colors\":{\"vacation\":\"#fefbfb\",\"sick\":\"#fbf9f9\",\"weekend\":\"#fcfcfc\"},\"system_status_names\":{\"vacation\":\"\\u041e\\u0442\\u043f\\u0443\\u0441\\u043a\",\"sick\":\"\\u0411\\u043e\\u043b\\u044c\\u043d\\u0438\\u0447\\u043d\\u044b\\u0439\",\"weekend\":\"\\u0412\\u044b\\u0445\\u043e\\u0434\\u043d\\u043e\\u0439\"}}', '2025-09-08 12:08:01');

-- --------------------------------------------------------

--
-- Структура таблицы `time_records`
--

CREATE TABLE `time_records` (
  `id` int NOT NULL,
  `employee_id` int NOT NULL,
  `date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time DEFAULT NULL,
  `break_minutes` int DEFAULT '0',
  `hours_worked` float DEFAULT NULL,
  `earned_points` int DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `work_place` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `time_records`
--

INSERT INTO `time_records` (`id`, `employee_id`, `date`, `start_time`, `end_time`, `break_minutes`, `hours_worked`, `earned_points`, `status`, `work_place`) VALUES
(23, 14, '2025-08-17', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(24, 14, '2025-08-16', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(27, 14, '2025-08-13', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(28, 14, '2025-08-12', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(31, 14, '2025-08-09', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(32, 14, '2025-08-08', '00:00:00', NULL, 0, NULL, NULL, 'sick', NULL),
(65, 37, '2025-08-02', '00:00:00', NULL, 0, 3, 474, NULL, 'shmidta'),
(66, 37, '2025-08-03', '00:00:00', NULL, 0, 7, 1232, NULL, 'lenina_wb'),
(68, 37, '2025-08-10', '00:00:00', NULL, 0, 8, 1264, NULL, 'shmidta'),
(69, 37, '2025-08-11', '00:00:00', NULL, 0, 12, 1896, NULL, 'shmidta'),
(70, 37, '2025-08-18', '00:00:00', NULL, 0, 9, 1422, NULL, 'shmidta'),
(71, 37, '2025-08-19', '00:00:00', NULL, 0, 12, 2112, NULL, 'lenina_wb'),
(72, 37, '2025-08-21', '00:00:00', NULL, 0, 12, 1896, NULL, 'shmidta'),
(77, 37, '2025-08-22', '00:00:00', NULL, 0, 12, 2112, NULL, 'lenina_wb'),
(78, 37, '2025-08-25', '00:00:00', NULL, 0, 12, 1896, NULL, 'shmidta'),
(79, 37, '2025-08-26', '00:00:00', NULL, 0, 12, 1896, NULL, 'shmidta'),
(80, 37, '2025-08-29', '00:00:00', NULL, 0, 12, 1896, NULL, 'shmidta'),
(81, 37, '2025-08-30', '00:00:00', NULL, 0, 12, 1896, NULL, 'shmidta'),
(86, 20, '2025-09-01', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(87, 20, '2025-09-04', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(88, 20, '2025-04-21', '00:00:00', NULL, 0, 12, 2112, NULL, 'lenina_wb'),
(89, 20, '2025-04-22', '00:00:00', NULL, 0, 12, 2112, NULL, 'lenina_wb'),
(90, 20, '2025-04-24', '00:00:00', NULL, 0, 12, 1404, NULL, 'ispatova'),
(91, 20, '2025-04-25', '00:00:00', NULL, 0, 12, 2112, NULL, 'lenina_wb'),
(92, 20, '2025-04-26', '00:00:00', NULL, 0, 12, 2112, NULL, 'lenina_wb'),
(93, 20, '2025-04-29', '00:00:00', NULL, 0, 12, 2112, NULL, 'lenina_wb'),
(94, 20, '2025-04-30', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(95, 20, '2025-05-03', '00:00:00', NULL, 0, 12, 2112, NULL, 'lenina_wb'),
(96, 20, '2025-05-04', '00:00:00', NULL, 0, 12, 2112, NULL, 'lenina_wb'),
(97, 20, '2025-05-07', '00:00:00', NULL, 0, 12, 2112, NULL, 'lenina_wb'),
(98, 20, '2025-05-08', '00:00:00', NULL, 0, 12, 2112, NULL, 'lenina_wb'),
(99, 20, '2025-08-28', '00:00:00', NULL, 0, 9, 1422, NULL, 'marksa'),
(100, 20, '2025-08-27', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(101, 20, '2025-08-24', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(102, 20, '2025-08-23', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(103, 20, '2025-08-20', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(104, 20, '2025-08-19', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(105, 20, '2025-08-16', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(106, 20, '2025-08-15', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(107, 20, '2025-08-12', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(108, 20, '2025-08-11', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(109, 20, '2025-08-08', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(110, 20, '2025-08-07', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(111, 20, '2025-08-04', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(112, 20, '2025-08-03', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(113, 20, '2025-07-31', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(114, 20, '2025-07-30', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(115, 20, '2025-09-02', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(116, 20, '2025-09-03', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(117, 20, '2025-08-29', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(118, 20, '2025-08-30', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(119, 20, '2025-08-31', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(120, 20, '2025-08-26', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(121, 20, '2025-08-25', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(122, 20, '2025-08-22', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(123, 20, '2025-08-21', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(124, 20, '2025-08-18', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(125, 20, '2025-08-17', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(126, 20, '2025-08-14', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(127, 20, '2025-08-13', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(128, 20, '2025-08-10', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(129, 20, '2025-08-09', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(130, 20, '2025-08-06', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(131, 20, '2025-08-05', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(132, 20, '2025-08-02', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(133, 20, '2025-08-01', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(134, 20, '2025-07-27', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(135, 20, '2025-07-26', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(136, 20, '2025-07-29', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(137, 20, '2025-07-28', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(138, 32, '2025-09-05', '00:00:00', NULL, 0, 12, 2112, NULL, 'lenina_wb'),
(139, 32, '2025-09-04', '00:00:00', NULL, 0, 12, 2112, NULL, 'lenina_wb'),
(140, 32, '2025-09-03', '00:00:00', NULL, 0, 12, 2112, NULL, 'lenina_wb'),
(141, 32, '2025-09-02', '00:00:00', NULL, 0, 12, 2112, NULL, 'lenina_wb'),
(142, 32, '2025-09-01', '00:00:00', NULL, 0, 12, 2112, NULL, 'lenina_wb'),
(143, 20, '2025-09-05', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(144, 20, '2025-09-06', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(145, 20, '2025-09-07', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(146, 37, '2025-09-06', '00:00:00', NULL, 0, 12, 2112, NULL, 'lenina_wb'),
(147, 37, '2025-09-05', '00:00:00', NULL, 0, 12, 1896, NULL, 'shmidta'),
(148, 37, '2025-09-04', '00:00:00', NULL, 0, 12, 1896, NULL, 'shmidta'),
(149, 19, '2025-09-01', '00:00:00', NULL, 0, 12, 1404, NULL, 'ispatova'),
(150, 19, '2025-09-05', '00:00:00', NULL, 0, 12, 1404, NULL, 'ispatova'),
(151, 19, '2025-09-02', '00:00:00', NULL, 0, 12, 2112, NULL, 'lenina_wb'),
(152, 19, '2025-09-03', '00:00:00', NULL, 0, 12, 2112, NULL, 'lenina_wb'),
(153, 19, '2025-09-06', '00:00:00', NULL, 0, 7, 1232, NULL, 'lenina_wb'),
(154, 19, '2025-09-07', '00:00:00', NULL, 0, 12, 2112, NULL, 'lenina_wb'),
(155, 45, '2025-09-02', '00:00:00', NULL, 0, 12, 1404, NULL, 'ispatova'),
(156, 45, '2025-09-03', '00:00:00', NULL, 0, 12, 1404, NULL, 'ispatova'),
(157, 45, '2025-09-04', '00:00:00', NULL, 0, 12, 1404, NULL, 'ispatova'),
(158, 45, '2025-09-06', '00:00:00', NULL, 0, 12, 1404, NULL, 'ispatova'),
(159, 45, '2025-09-07', '00:00:00', NULL, 0, 12, 1404, NULL, 'ispatova'),
(160, 45, '2025-09-08', '00:00:00', NULL, 0, 12, 1404, NULL, 'ispatova'),
(161, 27, '2025-09-02', '00:00:00', NULL, 0, 7, 1106, NULL, 'marksa'),
(162, 27, '2025-09-03', '00:00:00', NULL, 0, 5, 790, NULL, 'marksa'),
(163, 27, '2025-09-06', '00:00:00', NULL, 0, 7, 1106, NULL, 'marksa'),
(164, 27, '2025-09-07', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(165, 27, '2025-09-01', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(166, 27, '2025-09-04', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(167, 27, '2025-09-05', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(191, 27, '2025-08-01', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(192, 27, '2025-08-02', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(193, 27, '2025-08-05', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(194, 27, '2025-08-06', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(195, 27, '2025-08-09', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(196, 27, '2025-08-10', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(197, 27, '2025-08-13', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(198, 27, '2025-08-14', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(199, 27, '2025-08-17', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(200, 27, '2025-08-18', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(201, 27, '2025-08-21', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(202, 27, '2025-08-22', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(203, 27, '2025-08-25', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(204, 27, '2025-08-26', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(205, 27, '2025-08-29', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(206, 27, '2025-08-30', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(207, 27, '2025-08-31', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(208, 27, '2025-08-03', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(209, 27, '2025-08-04', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(210, 27, '2025-08-07', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(211, 27, '2025-08-08', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(212, 27, '2025-08-11', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(213, 27, '2025-08-12', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(214, 27, '2025-08-15', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(215, 27, '2025-08-16', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(216, 27, '2025-08-19', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(217, 27, '2025-08-20', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(218, 27, '2025-08-23', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(219, 27, '2025-08-24', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(220, 27, '2025-08-27', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(221, 27, '2025-08-28', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(226, 14, '2025-08-18', '00:00:00', NULL, 0, 8, 1408, NULL, 'lenina_wb'),
(227, 14, '2025-08-18', '00:00:00', NULL, 0, 5, 790, NULL, 'shmidta'),
(228, 37, '2025-09-01', '00:00:00', NULL, 0, 6, 1056, NULL, 'lenina_wb'),
(229, 37, '2025-09-01', '00:00:00', NULL, 0, 6, 948, NULL, 'marksa'),
(230, 37, '2025-09-02', '00:00:00', NULL, 0, 6, 948, NULL, 'shmidta'),
(231, 37, '2025-09-02', '00:00:00', NULL, 0, 6, 702, NULL, 'ispatova'),
(232, 37, '2025-09-06', '00:00:00', NULL, 0, 6, 948, NULL, 'marksa'),
(233, 19, '2025-09-06', '00:00:00', NULL, 0, 5, 790, NULL, 'marksa'),
(234, 19, '2025-09-09', '00:00:00', NULL, 0, 12, 1404, NULL, 'ispatova'),
(235, 20, '2025-09-08', '00:00:00', NULL, 0, 12, 1896, NULL, 'marksa'),
(236, 20, '2025-05-01', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(237, 20, '2025-05-02', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(238, 20, '2025-05-05', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(239, 20, '2025-05-06', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(240, 20, '2025-05-09', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(241, 20, '2025-05-10', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(242, 20, '2025-05-11', '00:00:00', NULL, 0, 12, 2112, NULL, 'lenina_wb'),
(243, 20, '2025-05-12', '00:00:00', NULL, 0, 12, 2112, NULL, 'lenina_wb'),
(244, 20, '2025-05-13', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(245, 20, '2025-05-14', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(246, 20, '2025-05-15', '00:00:00', NULL, 0, 12, 2112, NULL, 'lenina_wb'),
(247, 20, '2025-05-16', '00:00:00', NULL, 0, 12, 2112, NULL, 'lenina_wb'),
(248, 20, '2025-05-17', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(249, 20, '2025-05-18', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(250, 20, '2025-05-19', '00:00:00', NULL, 0, 12, 2112, NULL, 'lenina_wb'),
(251, 20, '2025-05-20', '00:00:00', NULL, 0, 12, 2112, NULL, 'lenina_wb'),
(252, 20, '2025-05-21', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(253, 20, '2025-05-22', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(254, 20, '2025-05-23', '00:00:00', NULL, 0, 4, 632, NULL, 'marksa'),
(255, 20, '2025-05-23', '00:00:00', NULL, 0, 8, 1408, NULL, 'lenina_wb'),
(256, 37, '2025-09-08', '00:00:00', NULL, 0, 12, NULL, NULL, 'shmidta'),
(257, 37, '2025-09-07', '00:00:00', NULL, 0, 12, NULL, NULL, 'lenina_wb'),
(258, 32, '2025-09-08', '00:00:00', NULL, 0, 12, NULL, NULL, 'lenina_wb'),
(259, 20, '2025-09-09', '00:00:00', NULL, 0, 12, NULL, NULL, 'marksa'),
(260, 20, '2025-09-10', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(261, 20, '2025-09-11', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(262, 20, '2025-09-12', '00:00:00', NULL, 0, 12, NULL, NULL, 'marksa'),
(263, 20, '2025-09-13', '00:00:00', NULL, 0, 12, NULL, NULL, 'marksa'),
(264, 20, '2025-09-14', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(265, 20, '2025-09-15', '00:00:00', NULL, 0, NULL, NULL, 'weekend', NULL),
(266, 19, '2025-09-10', '00:00:00', NULL, 0, 12, NULL, NULL, 'lenina_wb'),
(267, 19, '2025-09-11', '00:00:00', NULL, 0, 12, NULL, NULL, 'lenina_wb'),
(268, 19, '2025-09-14', '00:00:00', NULL, 0, 12, NULL, NULL, 'lenina_wb'),
(269, 19, '2025-09-15', '00:00:00', NULL, 0, 6, NULL, NULL, 'lenina_wb'),
(270, 19, '2025-09-15', '00:00:00', NULL, 0, 6, NULL, NULL, 'marksa');

-- --------------------------------------------------------

--
-- Структура таблицы `time_records_dashboard`
--

CREATE TABLE `time_records_dashboard` (
  `id` int NOT NULL,
  `employee_id` int NOT NULL,
  `date` date NOT NULL,
  `hours_worked` decimal(4,2) DEFAULT NULL,
  `status` enum('vacation','sick','weekend') DEFAULT NULL,
  `work_place` enum('lenina_wb','lenina_ozon','marksa','shmidta','ispatova','other') DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `time_records_dashboard`
--

INSERT INTO `time_records_dashboard` (`id`, `employee_id`, `date`, `hours_worked`, `status`, `work_place`, `start_time`, `end_time`, `created_at`, `updated_at`) VALUES
(2, 16, '2025-08-03', 14.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-20 19:51:09', '2025-08-20 19:51:09'),
(11, 18, '2025-08-19', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-20 20:24:52', '2025-08-20 20:24:52'),
(20, 19, '2025-08-01', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 07:44:50', '2025-08-21 07:44:50'),
(21, 19, '2025-08-02', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 07:44:58', '2025-08-21 07:44:58'),
(22, 19, '2025-08-03', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-21 07:45:09', '2025-08-21 07:45:09'),
(23, 19, '2025-08-04', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 07:45:13', '2025-08-21 07:45:13'),
(24, 19, '2025-08-05', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 07:45:18', '2025-08-21 07:45:18'),
(25, 19, '2025-08-06', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 07:45:25', '2025-08-21 07:45:25'),
(26, 19, '2025-08-07', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-21 07:45:37', '2025-08-21 07:45:37'),
(27, 19, '2025-08-08', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 07:46:24', '2025-08-21 07:46:24'),
(28, 19, '2025-08-09', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 07:46:30', '2025-08-21 07:46:30'),
(29, 19, '2025-08-10', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 07:46:34', '2025-08-21 07:46:34'),
(30, 19, '2025-08-11', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 07:46:37', '2025-08-21 07:46:37'),
(31, 19, '2025-08-12', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 07:46:40', '2025-08-21 07:46:40'),
(32, 19, '2025-08-13', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 07:46:53', '2025-08-21 07:46:53'),
(33, 19, '2025-08-14', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 07:46:59', '2025-08-21 07:46:59'),
(34, 19, '2025-08-15', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 07:47:09', '2025-08-21 07:47:09'),
(35, 19, '2025-08-16', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 07:47:12', '2025-08-21 07:47:12'),
(36, 19, '2025-08-17', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 07:47:20', '2025-08-21 07:47:20'),
(37, 19, '2025-08-18', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 07:47:25', '2025-08-21 07:47:25'),
(38, 19, '2025-08-19', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 07:47:40', '2025-08-21 07:47:40'),
(39, 19, '2025-08-20', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 07:47:43', '2025-08-21 07:47:43'),
(40, 19, '2025-08-21', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 07:47:48', '2025-08-21 07:47:48'),
(41, 19, '2025-08-22', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 07:47:52', '2025-08-21 07:47:52'),
(42, 19, '2025-08-23', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 07:48:04', '2025-08-21 07:48:07'),
(43, 19, '2025-08-24', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 07:49:42', '2025-08-21 07:49:42'),
(44, 19, '2025-08-27', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 07:49:45', '2025-08-21 07:49:45'),
(45, 19, '2025-08-28', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 07:49:48', '2025-08-21 07:49:48'),
(46, 19, '2025-08-31', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 07:50:00', '2025-08-21 07:50:00'),
(47, 19, '2025-08-25', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 07:50:09', '2025-08-21 07:50:09'),
(48, 19, '2025-08-26', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 07:50:13', '2025-08-21 07:50:13'),
(49, 19, '2025-08-29', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 07:50:17', '2025-08-21 07:50:17'),
(50, 19, '2025-08-30', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 07:50:21', '2025-08-21 07:50:21'),
(51, 20, '2025-08-01', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 07:53:28', '2025-08-21 07:53:28'),
(52, 20, '2025-08-02', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 07:53:32', '2025-08-21 07:53:32'),
(53, 20, '2025-08-05', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 07:53:35', '2025-08-21 07:53:35'),
(54, 20, '2025-08-06', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 07:53:37', '2025-08-21 07:53:37'),
(55, 20, '2025-08-09', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 07:53:40', '2025-08-21 07:53:40'),
(56, 20, '2025-08-10', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 07:53:43', '2025-08-21 07:53:43'),
(57, 20, '2025-08-13', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 07:53:47', '2025-08-21 07:53:47'),
(58, 20, '2025-08-14', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 07:53:50', '2025-08-21 07:53:50'),
(59, 20, '2025-08-17', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 07:53:53', '2025-08-21 07:53:53'),
(60, 20, '2025-08-18', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 07:53:56', '2025-08-21 07:53:56'),
(61, 20, '2025-08-20', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-21 07:54:00', '2025-08-21 07:54:17'),
(62, 20, '2025-08-21', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 07:54:04', '2025-08-21 07:54:04'),
(63, 20, '2025-08-03', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-21 07:54:32', '2025-08-21 07:54:32'),
(64, 20, '2025-08-04', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-21 07:54:47', '2025-08-21 07:54:47'),
(65, 20, '2025-08-07', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-21 07:55:02', '2025-08-21 07:55:02'),
(66, 20, '2025-08-08', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-21 07:55:08', '2025-08-21 07:55:08'),
(67, 20, '2025-08-11', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-21 07:55:15', '2025-08-21 07:55:15'),
(68, 20, '2025-08-12', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-21 07:55:20', '2025-08-21 07:55:20'),
(69, 20, '2025-08-15', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-21 07:55:26', '2025-08-21 07:55:26'),
(70, 20, '2025-08-16', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-21 07:55:31', '2025-08-21 07:55:31'),
(71, 20, '2025-08-19', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-21 07:55:36', '2025-08-21 07:55:36'),
(72, 20, '2025-08-22', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 07:55:40', '2025-08-21 07:55:40'),
(73, 20, '2025-08-25', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 07:55:43', '2025-08-21 07:55:43'),
(74, 20, '2025-08-26', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 07:55:46', '2025-08-21 07:55:46'),
(75, 20, '2025-08-29', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 07:55:49', '2025-08-21 07:55:49'),
(76, 20, '2025-08-30', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 07:55:51', '2025-08-21 07:55:51'),
(78, 20, '2025-08-28', 9.00, NULL, 'marksa', NULL, NULL, '2025-08-21 07:56:07', '2025-09-10 17:44:16'),
(79, 20, '2025-08-27', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-21 07:56:12', '2025-08-21 07:56:12'),
(80, 20, '2025-08-24', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-21 07:56:26', '2025-08-21 07:56:26'),
(81, 20, '2025-08-23', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-21 07:56:37', '2025-08-21 07:56:37'),
(82, 18, '2025-08-01', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 08:04:08', '2025-08-21 08:04:08'),
(83, 18, '2025-08-02', 3.00, NULL, 'shmidta', NULL, NULL, '2025-08-21 08:04:29', '2025-08-21 08:04:29'),
(84, 18, '2025-08-03', 7.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 08:04:50', '2025-08-21 08:04:50'),
(85, 18, '2025-08-10', 8.00, NULL, 'shmidta', NULL, NULL, '2025-08-21 08:10:05', '2025-08-21 08:10:05'),
(86, 18, '2025-08-11', 12.00, NULL, 'shmidta', NULL, NULL, '2025-08-21 08:10:19', '2025-08-21 08:10:19'),
(87, 18, '2025-08-18', 9.00, NULL, 'shmidta', NULL, NULL, '2025-08-21 09:33:00', '2025-08-21 09:33:00'),
(88, 18, '2025-08-20', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 09:33:16', '2025-08-21 09:33:16'),
(89, 18, '2025-08-21', 12.00, NULL, 'shmidta', NULL, NULL, '2025-08-21 09:33:46', '2025-08-21 20:18:53'),
(90, 18, '2025-08-22', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 09:33:55', '2025-08-21 09:33:55'),
(91, 18, '2025-08-23', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 09:34:00', '2025-08-21 09:34:00'),
(92, 18, '2025-08-24', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 09:34:03', '2025-08-21 09:34:03'),
(93, 18, '2025-08-25', 12.00, NULL, 'lenina_ozon', NULL, NULL, '2025-08-21 09:34:13', '2025-08-21 20:14:39'),
(94, 18, '2025-08-26', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 09:34:17', '2025-08-21 09:34:17'),
(95, 18, '2025-08-27', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 09:34:21', '2025-08-21 09:34:21'),
(96, 18, '2025-08-28', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 09:34:23', '2025-08-21 09:34:23'),
(97, 18, '2025-08-29', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 09:34:44', '2025-08-21 09:34:44'),
(98, 18, '2025-08-30', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 09:34:49', '2025-08-21 09:34:49'),
(99, 18, '2025-08-31', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 09:34:52', '2025-08-21 09:34:52'),
(100, 18, '2025-08-04', NULL, 'vacation', NULL, NULL, NULL, '2025-08-21 09:35:04', '2025-08-21 09:35:04'),
(101, 18, '2025-08-05', NULL, 'vacation', NULL, NULL, NULL, '2025-08-21 09:35:07', '2025-08-21 09:35:07'),
(102, 18, '2025-08-06', NULL, 'vacation', NULL, NULL, NULL, '2025-08-21 09:35:09', '2025-08-21 09:35:09'),
(103, 18, '2025-08-07', NULL, 'vacation', NULL, NULL, NULL, '2025-08-21 09:35:13', '2025-08-21 09:35:13'),
(104, 18, '2025-08-08', NULL, 'vacation', NULL, NULL, NULL, '2025-08-21 09:35:16', '2025-08-21 09:35:16'),
(105, 18, '2025-08-09', NULL, 'vacation', NULL, NULL, NULL, '2025-08-21 09:35:19', '2025-08-21 09:35:19'),
(106, 18, '2025-08-12', NULL, 'vacation', NULL, NULL, NULL, '2025-08-21 09:35:22', '2025-08-21 09:35:22'),
(107, 18, '2025-08-13', NULL, 'vacation', NULL, NULL, NULL, '2025-08-21 09:35:25', '2025-08-21 09:35:25'),
(108, 18, '2025-08-14', NULL, 'vacation', NULL, NULL, NULL, '2025-08-21 09:35:28', '2025-08-21 09:35:28'),
(109, 18, '2025-08-15', NULL, 'vacation', NULL, NULL, NULL, '2025-08-21 09:35:31', '2025-08-21 09:35:31'),
(110, 18, '2025-08-16', NULL, 'vacation', NULL, NULL, NULL, '2025-08-21 09:35:33', '2025-08-21 09:35:33'),
(111, 18, '2025-08-17', NULL, 'vacation', NULL, NULL, NULL, '2025-08-21 09:35:36', '2025-08-21 09:35:36'),
(112, 21, '2025-08-02', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-21 09:42:34', '2025-08-21 09:42:34'),
(113, 21, '2025-08-03', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 09:42:39', '2025-08-21 09:42:39'),
(114, 21, '2025-08-04', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 09:42:44', '2025-08-21 09:42:44'),
(115, 21, '2025-08-07', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 09:42:51', '2025-08-21 09:42:51'),
(116, 21, '2025-08-08', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 09:42:55', '2025-08-21 09:42:55'),
(117, 21, '2025-08-11', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 09:42:59', '2025-08-21 09:42:59'),
(118, 21, '2025-08-06', 0.00, NULL, 'ispatova', NULL, NULL, '2025-08-21 09:43:06', '2025-08-21 09:43:06'),
(119, 21, '2025-08-01', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 09:43:09', '2025-08-21 09:43:09'),
(120, 21, '2025-08-05', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 09:43:12', '2025-08-21 09:43:12'),
(121, 21, '2025-08-10', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-21 09:43:37', '2025-08-21 09:43:37'),
(122, 21, '2025-08-09', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 09:43:40', '2025-08-21 09:43:40'),
(123, 21, '2025-08-12', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 09:45:06', '2025-08-21 09:45:06'),
(124, 21, '2025-08-15', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 09:45:28', '2025-08-21 09:45:28'),
(125, 21, '2025-08-16', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 09:45:32', '2025-08-21 09:45:32'),
(126, 21, '2025-08-20', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 09:45:56', '2025-08-21 09:45:56'),
(127, 21, '2025-08-23', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 09:46:15', '2025-08-21 09:46:15'),
(128, 21, '2025-08-24', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 09:46:19', '2025-08-21 09:46:19'),
(129, 21, '2025-08-27', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 09:46:25', '2025-08-21 09:46:25'),
(130, 21, '2025-08-28', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 09:46:29', '2025-08-21 09:46:29'),
(131, 21, '2025-08-31', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 09:46:37', '2025-08-21 09:46:37'),
(132, 21, '2025-08-13', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 09:46:42', '2025-08-21 09:46:42'),
(133, 21, '2025-08-14', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 09:46:45', '2025-08-21 09:46:45'),
(134, 21, '2025-08-17', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 09:47:36', '2025-08-21 09:47:36'),
(135, 21, '2025-08-18', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 09:47:40', '2025-08-21 09:47:40'),
(136, 21, '2025-08-19', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 09:47:44', '2025-08-21 09:47:44'),
(137, 21, '2025-08-21', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 09:47:46', '2025-08-21 09:47:46'),
(138, 21, '2025-08-22', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 09:47:49', '2025-08-21 09:47:49'),
(139, 21, '2025-08-25', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 09:47:52', '2025-08-21 09:47:52'),
(140, 21, '2025-08-26', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 09:47:55', '2025-08-21 09:47:55'),
(141, 21, '2025-08-29', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 09:47:57', '2025-08-21 09:47:57'),
(142, 21, '2025-08-30', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 09:48:01', '2025-08-21 09:48:01'),
(143, 23, '2025-08-18', 5.00, NULL, 'shmidta', NULL, NULL, '2025-08-21 09:58:57', '2025-08-21 09:58:57'),
(144, 23, '2025-08-17', 12.00, NULL, 'shmidta', NULL, NULL, '2025-08-21 09:59:04', '2025-08-21 09:59:04'),
(145, 23, '2025-08-10', 4.00, NULL, 'shmidta', NULL, NULL, '2025-08-21 09:59:23', '2025-08-21 09:59:35'),
(146, 23, '2025-08-07', 12.00, NULL, 'shmidta', NULL, NULL, '2025-08-21 10:00:49', '2025-08-21 10:00:49'),
(147, 23, '2025-08-06', 12.00, NULL, 'shmidta', NULL, NULL, '2025-08-21 10:00:58', '2025-08-21 10:00:58'),
(148, 23, '2025-08-03', 12.00, NULL, 'shmidta', NULL, NULL, '2025-08-21 10:01:14', '2025-08-21 10:01:14'),
(149, 24, '2025-08-01', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:09:24', '2025-08-21 10:09:24'),
(150, 24, '2025-08-02', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:09:29', '2025-08-21 10:09:29'),
(151, 24, '2025-08-05', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:09:35', '2025-08-21 10:09:35'),
(152, 24, '2025-08-06', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:09:41', '2025-08-21 10:09:41'),
(153, 24, '2025-08-09', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:09:50', '2025-08-21 10:09:50'),
(154, 24, '2025-08-10', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:09:58', '2025-08-21 10:09:58'),
(155, 24, '2025-08-17', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:10:15', '2025-08-21 10:10:15'),
(156, 24, '2025-08-18', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:10:19', '2025-08-21 10:10:19'),
(157, 24, '2025-08-03', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:11:03', '2025-08-21 10:11:03'),
(158, 24, '2025-08-04', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:11:06', '2025-08-21 10:11:06'),
(159, 24, '2025-08-07', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:11:09', '2025-08-21 10:11:09'),
(160, 24, '2025-08-08', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:11:12', '2025-08-21 10:11:12'),
(161, 24, '2025-08-11', NULL, 'vacation', NULL, NULL, NULL, '2025-08-21 10:14:06', '2025-08-21 10:14:06'),
(162, 24, '2025-08-12', NULL, 'vacation', NULL, NULL, NULL, '2025-08-21 10:14:14', '2025-08-21 10:14:14'),
(163, 24, '2025-08-13', NULL, 'vacation', NULL, NULL, NULL, '2025-08-21 10:14:17', '2025-08-21 10:14:17'),
(164, 24, '2025-08-14', NULL, 'vacation', NULL, NULL, NULL, '2025-08-21 10:14:21', '2025-08-21 10:14:21'),
(165, 24, '2025-08-15', NULL, 'vacation', NULL, NULL, NULL, '2025-08-21 10:14:24', '2025-08-21 10:14:24'),
(166, 24, '2025-08-16', NULL, 'vacation', NULL, NULL, NULL, '2025-08-21 10:14:28', '2025-08-21 10:14:28'),
(167, 23, '2025-08-01', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:14:41', '2025-08-21 10:14:41'),
(168, 23, '2025-08-02', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:14:45', '2025-08-21 10:14:45'),
(169, 23, '2025-08-04', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:14:48', '2025-08-21 10:14:48'),
(170, 23, '2025-08-05', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:14:51', '2025-08-21 10:14:51'),
(171, 23, '2025-08-08', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:14:54', '2025-08-21 10:14:54'),
(172, 23, '2025-08-09', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:14:58', '2025-08-21 10:14:58'),
(173, 23, '2025-08-11', NULL, 'sick', NULL, NULL, NULL, '2025-08-21 10:15:03', '2025-08-21 10:15:03'),
(174, 23, '2025-08-12', NULL, 'sick', NULL, NULL, NULL, '2025-08-21 10:15:06', '2025-08-21 10:15:06'),
(175, 23, '2025-08-13', NULL, 'sick', NULL, NULL, NULL, '2025-08-21 10:15:09', '2025-08-21 10:15:09'),
(176, 23, '2025-08-14', NULL, 'sick', NULL, NULL, NULL, '2025-08-21 10:15:12', '2025-08-21 10:15:12'),
(177, 23, '2025-08-15', NULL, 'sick', NULL, NULL, NULL, '2025-08-21 10:15:15', '2025-08-21 10:15:15'),
(178, 23, '2025-08-16', NULL, 'sick', NULL, NULL, NULL, '2025-08-21 10:15:17', '2025-08-21 10:15:17'),
(179, 25, '2025-08-07', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:17:16', '2025-08-21 10:17:16'),
(180, 25, '2025-08-08', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:17:19', '2025-08-21 10:17:19'),
(181, 25, '2025-08-11', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:17:24', '2025-08-21 10:17:24'),
(182, 25, '2025-08-12', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:17:31', '2025-08-21 10:17:31'),
(183, 25, '2025-08-15', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:18:09', '2025-08-21 10:18:09'),
(184, 25, '2025-08-16', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:18:15', '2025-08-21 10:18:15'),
(185, 25, '2025-08-19', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:18:20', '2025-08-21 10:18:20'),
(186, 25, '2025-08-20', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:18:25', '2025-08-21 10:18:25'),
(187, 25, '2025-08-23', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:18:29', '2025-08-21 10:18:29'),
(188, 25, '2025-08-24', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:18:34', '2025-08-21 10:18:34'),
(189, 25, '2025-08-27', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:18:38', '2025-08-21 10:18:38'),
(190, 25, '2025-08-28', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:18:42', '2025-08-21 10:18:42'),
(192, 25, '2025-08-09', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:19:06', '2025-08-21 10:19:06'),
(193, 25, '2025-08-10', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:19:10', '2025-08-21 10:19:10'),
(194, 25, '2025-08-13', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:19:13', '2025-08-21 10:19:13'),
(195, 25, '2025-08-14', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:19:16', '2025-08-21 10:19:16'),
(196, 25, '2025-08-17', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:19:19', '2025-08-21 10:19:19'),
(197, 25, '2025-08-18', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:19:22', '2025-08-21 10:19:22'),
(198, 25, '2025-08-21', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:19:25', '2025-08-21 10:19:25'),
(199, 25, '2025-08-22', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:19:28', '2025-08-21 10:19:28'),
(200, 25, '2025-08-25', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:19:31', '2025-08-21 10:19:31'),
(201, 25, '2025-08-26', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:19:34', '2025-08-21 10:19:34'),
(202, 25, '2025-08-29', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:19:37', '2025-08-21 10:19:37'),
(203, 25, '2025-08-30', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:19:40', '2025-08-21 10:19:40'),
(204, 26, '2025-08-03', 4.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:23:40', '2025-08-21 10:23:40'),
(205, 26, '2025-08-04', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:23:46', '2025-08-21 10:23:46'),
(206, 26, '2025-08-07', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:23:53', '2025-08-21 10:23:53'),
(207, 26, '2025-08-08', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:23:57', '2025-08-21 10:23:57'),
(208, 26, '2025-08-11', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:24:01', '2025-08-21 10:24:01'),
(209, 26, '2025-08-12', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:24:05', '2025-08-21 10:24:05'),
(210, 26, '2025-08-15', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:24:09', '2025-08-21 10:24:09'),
(211, 26, '2025-08-16', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:24:14', '2025-08-21 10:24:14'),
(212, 26, '2025-08-19', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:24:17', '2025-08-21 10:24:17'),
(213, 26, '2025-08-20', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:24:22', '2025-08-21 10:24:22'),
(214, 26, '2025-08-23', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:24:26', '2025-08-21 10:24:26'),
(215, 26, '2025-08-24', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:24:30', '2025-08-21 10:24:30'),
(216, 26, '2025-08-27', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:24:34', '2025-08-21 10:24:34'),
(217, 26, '2025-08-28', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:24:37', '2025-08-21 10:24:37'),
(218, 26, '2025-08-31', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-21 10:24:41', '2025-08-21 10:24:41'),
(219, 26, '2025-08-14', 12.00, NULL, 'shmidta', NULL, NULL, '2025-08-21 10:25:18', '2025-08-21 10:25:18'),
(220, 26, '2025-08-01', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:26:14', '2025-08-21 10:26:14'),
(221, 26, '2025-08-02', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:26:17', '2025-08-21 10:26:17'),
(222, 26, '2025-08-05', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:26:19', '2025-08-21 10:26:19'),
(223, 26, '2025-08-06', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:26:22', '2025-08-21 10:26:22'),
(224, 26, '2025-08-09', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:26:26', '2025-08-21 10:26:26'),
(225, 26, '2025-08-10', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:26:29', '2025-08-21 10:26:29'),
(226, 26, '2025-08-13', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:26:32', '2025-08-21 10:26:32'),
(227, 26, '2025-08-17', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:26:34', '2025-08-21 10:26:34'),
(228, 26, '2025-08-18', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:26:37', '2025-08-21 10:26:37'),
(229, 26, '2025-08-21', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:26:40', '2025-08-21 10:26:40'),
(230, 26, '2025-08-22', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:26:45', '2025-08-21 10:26:45'),
(231, 26, '2025-08-25', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:26:48', '2025-08-21 10:26:48'),
(232, 26, '2025-08-26', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:26:51', '2025-08-21 10:26:51'),
(233, 26, '2025-08-29', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:26:54', '2025-08-21 10:26:54'),
(234, 26, '2025-08-30', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:26:57', '2025-08-21 10:26:57'),
(235, 27, '2025-08-01', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-21 10:30:21', '2025-08-21 10:30:21'),
(236, 27, '2025-08-02', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-21 10:30:27', '2025-08-21 10:30:27'),
(237, 27, '2025-08-05', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-21 10:30:36', '2025-08-21 10:30:36'),
(238, 27, '2025-08-06', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-21 10:30:43', '2025-08-21 10:30:43'),
(239, 27, '2025-08-09', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-21 10:30:52', '2025-08-21 10:30:52'),
(240, 27, '2025-08-10', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-21 10:30:57', '2025-08-21 10:30:57'),
(241, 27, '2025-08-13', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-21 10:31:03', '2025-08-21 10:31:03'),
(242, 27, '2025-08-14', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-21 10:31:09', '2025-08-21 10:31:09'),
(243, 27, '2025-08-17', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-21 10:31:16', '2025-08-21 10:31:16'),
(244, 27, '2025-08-18', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-21 10:31:23', '2025-08-21 10:31:23'),
(245, 27, '2025-08-21', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-21 10:31:30', '2025-08-21 10:31:30'),
(246, 27, '2025-08-22', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-21 10:31:37', '2025-08-21 10:31:37'),
(247, 27, '2025-08-25', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-21 10:31:43', '2025-08-21 10:31:43'),
(248, 27, '2025-08-26', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-21 10:31:51', '2025-08-21 10:31:51'),
(249, 27, '2025-08-29', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-21 10:32:01', '2025-08-21 10:32:01'),
(250, 27, '2025-08-30', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-21 10:32:08', '2025-08-21 10:32:08'),
(251, 27, '2025-08-03', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:32:43', '2025-08-21 10:32:43'),
(252, 27, '2025-08-04', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:32:46', '2025-08-21 10:32:46'),
(253, 27, '2025-08-07', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:32:48', '2025-08-21 10:32:48'),
(254, 27, '2025-08-08', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:32:50', '2025-08-21 10:32:50'),
(255, 27, '2025-08-11', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:32:53', '2025-08-21 10:32:53'),
(256, 27, '2025-08-12', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:32:55', '2025-08-21 10:32:55'),
(257, 27, '2025-08-15', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:32:58', '2025-08-21 10:32:58'),
(258, 27, '2025-08-16', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:33:01', '2025-08-21 10:33:01'),
(259, 27, '2025-08-19', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:33:04', '2025-08-21 10:33:04'),
(260, 27, '2025-08-20', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:33:06', '2025-08-21 10:33:06'),
(261, 27, '2025-08-23', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:33:09', '2025-08-21 10:33:09'),
(262, 27, '2025-08-24', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:33:11', '2025-08-21 10:33:11'),
(263, 27, '2025-08-27', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:33:14', '2025-08-21 10:33:14'),
(264, 27, '2025-08-28', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 10:33:17', '2025-08-21 10:33:17'),
(266, 28, '2025-08-01', 12.00, NULL, 'shmidta', NULL, NULL, '2025-08-21 11:55:10', '2025-08-21 11:55:10'),
(267, 28, '2025-08-02', 9.00, NULL, 'shmidta', NULL, NULL, '2025-08-21 11:55:17', '2025-08-21 11:55:17'),
(268, 28, '2025-08-05', 12.00, NULL, 'shmidta', NULL, NULL, '2025-08-21 11:55:32', '2025-08-21 11:55:32'),
(269, 28, '2025-08-06', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 11:55:37', '2025-08-21 12:00:35'),
(270, 28, '2025-08-09', 12.00, NULL, 'shmidta', NULL, NULL, '2025-08-21 11:55:44', '2025-08-21 11:55:44'),
(271, 28, '2025-08-10', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 11:55:50', '2025-08-21 12:00:55'),
(272, 28, '2025-08-13', 12.00, NULL, 'shmidta', NULL, NULL, '2025-08-21 11:55:58', '2025-08-21 11:58:22'),
(273, 28, '2025-08-11', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 11:56:42', '2025-08-21 11:58:08'),
(274, 28, '2025-08-12', 12.00, NULL, 'shmidta', NULL, NULL, '2025-08-21 11:57:02', '2025-08-21 12:01:08'),
(275, 28, '2025-08-04', 12.00, NULL, 'shmidta', NULL, NULL, '2025-08-21 12:00:26', '2025-08-21 12:00:26'),
(276, 28, '2025-08-08', 12.00, NULL, 'shmidta', NULL, NULL, '2025-08-21 12:00:49', '2025-08-21 12:00:49'),
(277, 28, '2025-08-15', 12.00, NULL, 'shmidta', NULL, NULL, '2025-08-21 12:02:53', '2025-08-21 12:02:53'),
(278, 28, '2025-08-16', 12.00, NULL, 'shmidta', NULL, NULL, '2025-08-21 12:03:00', '2025-08-21 12:03:00'),
(279, 28, '2025-08-19', 12.00, NULL, 'shmidta', NULL, NULL, '2025-08-21 12:03:06', '2025-08-21 12:03:06'),
(280, 28, '2025-08-20', 12.00, NULL, 'shmidta', NULL, NULL, '2025-08-21 12:03:13', '2025-08-21 12:03:13'),
(281, 28, '2025-08-23', 12.00, NULL, 'shmidta', NULL, NULL, '2025-08-21 12:05:54', '2025-08-21 12:05:54'),
(282, 28, '2025-08-24', 12.00, NULL, 'shmidta', NULL, NULL, '2025-08-21 12:06:01', '2025-08-21 12:06:01'),
(283, 28, '2025-08-27', 12.00, NULL, 'shmidta', NULL, NULL, '2025-08-21 12:06:07', '2025-08-21 12:06:13'),
(284, 28, '2025-08-28', 12.00, NULL, 'shmidta', NULL, NULL, '2025-08-21 12:06:20', '2025-08-21 12:06:20'),
(285, 28, '2025-08-31', 12.00, NULL, 'shmidta', NULL, NULL, '2025-08-21 12:06:30', '2025-08-21 12:06:36'),
(286, 28, '2025-08-03', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 12:06:53', '2025-08-21 12:06:53'),
(287, 28, '2025-08-07', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 12:06:58', '2025-08-21 12:06:58'),
(288, 28, '2025-08-14', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 12:07:03', '2025-08-21 12:07:03'),
(289, 28, '2025-08-17', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 12:08:00', '2025-08-21 12:08:00'),
(290, 28, '2025-08-18', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 12:08:04', '2025-08-21 12:08:04'),
(291, 28, '2025-08-21', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 12:08:06', '2025-08-21 12:08:06'),
(292, 28, '2025-08-22', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 12:08:09', '2025-08-21 12:08:09'),
(293, 28, '2025-08-25', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 12:08:12', '2025-08-21 12:08:12'),
(294, 28, '2025-08-26', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 12:08:26', '2025-08-21 12:08:26'),
(295, 28, '2025-08-29', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 12:08:30', '2025-08-21 12:08:30'),
(296, 28, '2025-08-30', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 12:08:34', '2025-08-21 12:08:34'),
(297, 29, '2025-08-04', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-21 18:56:59', '2025-08-21 18:56:59'),
(298, 29, '2025-08-05', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-21 18:57:10', '2025-08-21 18:57:10'),
(299, 29, '2025-08-08', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-21 18:57:21', '2025-08-21 18:57:21'),
(300, 29, '2025-08-09', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-21 18:57:33', '2025-08-21 18:57:33'),
(301, 29, '2025-08-11', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-21 18:58:19', '2025-08-21 18:58:19'),
(302, 29, '2025-08-12', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-21 18:58:38', '2025-08-21 18:58:38'),
(303, 29, '2025-08-14', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-21 18:58:50', '2025-08-21 18:58:50'),
(304, 29, '2025-08-17', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-21 18:59:28', '2025-08-21 18:59:28'),
(305, 29, '2025-08-18', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-21 18:59:42', '2025-08-21 18:59:42'),
(306, 29, '2025-08-21', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-21 19:01:49', '2025-08-21 19:01:49'),
(307, 29, '2025-08-22', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-21 19:02:01', '2025-08-21 19:02:01'),
(308, 29, '2025-08-25', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-21 19:02:25', '2025-08-21 19:02:25'),
(309, 29, '2025-08-26', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-21 19:04:45', '2025-08-21 19:04:45'),
(310, 29, '2025-08-29', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-21 19:05:11', '2025-08-21 19:05:11'),
(311, 29, '2025-08-30', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-21 19:05:47', '2025-08-21 19:05:47'),
(312, 29, '2025-08-01', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 19:48:41', '2025-08-21 19:48:41'),
(313, 29, '2025-08-02', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 19:48:59', '2025-08-21 19:48:59'),
(314, 30, '2025-08-01', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-21 20:04:05', '2025-08-21 20:04:05'),
(315, 30, '2025-08-13', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-21 20:04:53', '2025-08-21 20:04:53'),
(316, 30, '2025-08-15', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-21 20:05:08', '2025-08-21 20:05:08'),
(317, 30, '2025-08-16', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-21 20:05:19', '2025-08-21 20:05:19'),
(318, 30, '2025-08-19', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-21 20:05:36', '2025-08-21 20:05:36'),
(319, 30, '2025-08-20', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-21 20:05:47', '2025-08-21 20:05:47'),
(320, 30, '2025-08-23', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-21 20:06:03', '2025-08-21 20:06:03'),
(321, 30, '2025-08-24', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-21 20:06:21', '2025-08-21 20:06:21'),
(322, 30, '2025-08-27', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-21 20:06:36', '2025-08-21 20:06:36'),
(323, 30, '2025-08-28', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-21 20:06:49', '2025-08-21 20:06:49'),
(324, 30, '2025-08-31', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-21 20:07:08', '2025-08-21 20:07:08'),
(325, 29, '2025-08-03', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 20:07:25', '2025-08-21 20:07:25'),
(326, 29, '2025-08-06', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 20:07:29', '2025-08-21 20:07:29'),
(327, 29, '2025-08-07', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 20:07:34', '2025-08-21 20:07:34'),
(328, 29, '2025-08-10', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 20:07:38', '2025-08-21 20:07:38'),
(329, 29, '2025-08-13', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 20:07:42', '2025-08-21 20:07:42'),
(330, 29, '2025-08-15', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 20:07:46', '2025-08-21 20:07:46'),
(331, 29, '2025-08-16', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 20:07:50', '2025-08-21 20:07:50'),
(332, 29, '2025-08-19', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 20:07:55', '2025-08-21 20:07:55'),
(333, 29, '2025-08-20', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 20:07:59', '2025-08-21 20:07:59'),
(334, 29, '2025-08-23', NULL, 'weekend', NULL, NULL, NULL, '2025-08-21 20:08:05', '2025-08-21 20:08:05'),
(335, 31, '2025-08-19', 12.00, NULL, 'lenina_ozon', NULL, NULL, '2025-08-21 20:10:40', '2025-08-21 20:10:40'),
(336, 31, '2025-08-21', 12.00, NULL, 'lenina_ozon', NULL, NULL, '2025-08-21 20:10:59', '2025-08-21 20:10:59'),
(337, 31, '2025-08-22', 12.00, NULL, 'lenina_ozon', NULL, NULL, '2025-08-21 20:11:13', '2025-08-21 20:11:13'),
(338, 31, '2025-08-25', 12.00, NULL, 'lenina_ozon', NULL, NULL, '2025-08-21 20:12:05', '2025-08-21 20:12:05'),
(339, 31, '2025-08-26', 12.00, NULL, 'lenina_ozon', NULL, NULL, '2025-08-21 20:12:30', '2025-08-21 20:12:30'),
(340, 31, '2025-08-29', 12.00, NULL, 'lenina_ozon', NULL, NULL, '2025-08-21 20:12:44', '2025-08-21 20:12:44'),
(341, 31, '2025-08-30', 12.00, NULL, 'lenina_ozon', NULL, NULL, '2025-08-21 20:12:57', '2025-08-21 20:12:57'),
(342, 32, '2025-08-21', 12.00, NULL, 'lenina_ozon', NULL, NULL, '2025-08-21 20:18:07', '2025-08-21 20:18:07'),
(343, 32, '2025-08-20', 2.00, NULL, 'lenina_ozon', NULL, NULL, '2025-08-21 20:18:18', '2025-08-21 20:18:18'),
(344, 19, '2025-07-03', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-22 09:37:21', '2025-08-22 09:37:21'),
(345, 19, '2025-07-04', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-22 09:37:31', '2025-08-22 09:37:31'),
(346, 19, '2025-07-05', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-22 09:37:42', '2025-08-22 09:37:42'),
(347, 19, '2025-07-08', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-22 09:38:33', '2025-08-22 09:38:33'),
(348, 19, '2025-07-09', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-22 09:38:37', '2025-08-22 09:38:37'),
(349, 19, '2025-07-10', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-22 09:38:42', '2025-08-22 09:38:48'),
(350, 19, '2025-07-12', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-22 09:39:15', '2025-08-22 09:39:15'),
(351, 19, '2025-07-13', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-22 09:39:21', '2025-08-22 09:39:21'),
(352, 19, '2025-07-14', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-22 09:39:32', '2025-08-22 09:39:32'),
(353, 19, '2025-07-16', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-22 09:40:07', '2025-08-22 09:40:07'),
(354, 19, '2025-07-17', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-22 09:40:11', '2025-08-22 09:40:11'),
(355, 19, '2025-07-18', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-22 09:40:19', '2025-08-22 09:40:25'),
(356, 19, '2025-07-20', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-22 09:40:38', '2025-08-22 09:40:38'),
(357, 19, '2025-07-21', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-22 09:40:43', '2025-08-22 09:40:43'),
(358, 19, '2025-07-24', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-22 09:41:07', '2025-08-22 09:41:07'),
(359, 19, '2025-07-25', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-22 09:41:13', '2025-08-22 09:41:13'),
(360, 19, '2025-07-26', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-22 09:41:20', '2025-08-22 09:41:20'),
(361, 19, '2025-07-28', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-22 09:41:35', '2025-08-22 09:41:35'),
(362, 19, '2025-07-29', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-22 09:41:40', '2025-08-22 09:41:40'),
(363, 19, '2025-07-30', 12.00, NULL, 'ispatova', NULL, NULL, '2025-08-22 09:41:53', '2025-08-22 09:41:53'),
(364, 20, '2025-07-02', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-22 09:42:52', '2025-08-22 09:42:52'),
(365, 20, '2025-07-03', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-22 09:42:59', '2025-08-22 09:42:59'),
(366, 20, '2025-07-04', NULL, 'sick', NULL, NULL, NULL, '2025-08-22 09:43:04', '2025-08-22 09:43:04'),
(367, 20, '2025-07-05', NULL, 'sick', NULL, NULL, NULL, '2025-08-22 09:43:07', '2025-08-22 09:43:07'),
(368, 20, '2025-07-06', NULL, 'sick', NULL, NULL, NULL, '2025-08-22 09:43:10', '2025-08-22 09:43:10'),
(369, 20, '2025-07-07', NULL, 'sick', NULL, NULL, NULL, '2025-08-22 09:43:14', '2025-08-22 09:43:14'),
(370, 20, '2025-07-01', NULL, 'weekend', NULL, NULL, NULL, '2025-08-22 09:43:17', '2025-08-22 09:43:17'),
(371, 20, '2025-07-08', NULL, 'sick', NULL, NULL, NULL, '2025-08-22 09:43:40', '2025-08-22 09:43:40'),
(372, 20, '2025-07-09', NULL, 'sick', NULL, NULL, NULL, '2025-08-22 09:43:44', '2025-08-22 09:43:44'),
(373, 20, '2025-07-10', NULL, 'sick', NULL, NULL, NULL, '2025-08-22 09:43:48', '2025-08-22 09:43:48'),
(374, 20, '2025-07-11', NULL, 'sick', NULL, NULL, NULL, '2025-08-22 09:43:51', '2025-08-22 09:43:51'),
(375, 20, '2025-07-12', NULL, 'sick', NULL, NULL, NULL, '2025-08-22 09:43:55', '2025-08-22 09:43:55'),
(376, 20, '2025-07-13', NULL, 'sick', NULL, NULL, NULL, '2025-08-22 09:43:59', '2025-08-22 09:43:59'),
(377, 20, '2025-07-14', NULL, 'sick', NULL, NULL, NULL, '2025-08-22 09:44:04', '2025-08-22 09:44:04'),
(378, 20, '2025-07-15', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-22 09:44:26', '2025-08-22 09:44:26'),
(379, 20, '2025-07-18', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-22 09:44:35', '2025-08-22 09:44:35'),
(380, 20, '2025-07-19', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-22 09:45:28', '2025-08-22 09:45:28'),
(381, 20, '2025-07-22', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-22 09:45:36', '2025-08-22 09:45:36'),
(382, 20, '2025-07-23', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-22 09:45:42', '2025-08-22 09:45:42'),
(383, 20, '2025-07-26', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-22 09:45:48', '2025-08-22 09:45:48'),
(384, 20, '2025-07-27', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-22 09:45:52', '2025-08-22 09:45:52'),
(385, 20, '2025-07-30', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-22 09:45:58', '2025-08-22 09:45:58'),
(386, 20, '2025-07-31', 12.00, NULL, 'marksa', NULL, NULL, '2025-08-22 09:46:05', '2025-08-22 09:46:05'),
(387, 20, '2025-07-16', NULL, 'weekend', NULL, NULL, NULL, '2025-08-22 09:46:55', '2025-08-22 09:46:55'),
(388, 20, '2025-07-17', NULL, 'weekend', NULL, NULL, NULL, '2025-08-22 09:46:58', '2025-08-22 09:46:58'),
(389, 20, '2025-07-20', NULL, 'weekend', NULL, NULL, NULL, '2025-08-22 09:47:01', '2025-08-22 09:47:01'),
(390, 20, '2025-07-21', NULL, 'weekend', NULL, NULL, NULL, '2025-08-22 09:47:04', '2025-08-22 09:47:04'),
(391, 29, '2025-07-07', NULL, 'vacation', NULL, NULL, NULL, '2025-08-22 10:32:12', '2025-08-22 10:32:12'),
(392, 29, '2025-07-09', 8.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-22 10:32:37', '2025-08-22 10:32:37'),
(393, 20, '2025-07-24', NULL, 'weekend', NULL, NULL, NULL, '2025-08-22 10:44:26', '2025-08-22 10:44:26'),
(394, 20, '2025-07-28', NULL, 'weekend', NULL, NULL, NULL, '2025-08-22 10:44:42', '2025-08-22 10:44:42'),
(395, 29, '2025-07-08', 8.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-22 10:47:22', '2025-08-22 10:47:22'),
(414, 25, '2025-08-17', NULL, 'weekend', NULL, NULL, NULL, '2025-08-23 19:36:43', '2025-08-23 19:37:03'),
(451, 25, '2025-08-05', 0.00, NULL, 'other', NULL, NULL, '2025-08-23 20:36:07', '2025-08-23 20:36:07'),
(452, 25, '2025-08-05', 0.00, NULL, 'other', NULL, NULL, '2025-08-23 20:36:07', '2025-08-23 20:36:07'),
(453, 25, '2025-08-08', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-23 20:36:35', '2025-08-23 20:36:35'),
(468, 0, '0000-00-00', 12.00, NULL, 'shmidta', NULL, NULL, '2025-08-23 21:04:46', '2025-08-23 21:04:46'),
(469, 0, '0000-00-00', NULL, 'vacation', NULL, NULL, NULL, '2025-08-23 21:05:19', '2025-08-23 21:05:19'),
(470, 0, '0000-00-00', NULL, 'vacation', NULL, NULL, NULL, '2025-08-23 21:05:40', '2025-08-23 21:05:40'),
(471, 0, '0000-00-00', 11.00, NULL, 'shmidta', NULL, NULL, '2025-08-23 21:06:13', '2025-08-23 21:06:13'),
(472, 0, '0000-00-00', 15.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-23 21:06:40', '2025-08-23 21:06:40'),
(473, 0, '0000-00-00', 13.00, NULL, 'marksa', NULL, NULL, '2025-08-23 21:07:17', '2025-08-23 21:07:17'),
(476, 0, '0000-00-00', NULL, 'vacation', NULL, NULL, NULL, '2025-08-23 21:28:40', '2025-08-23 21:28:40'),
(477, 0, '0000-00-00', NULL, 'sick', NULL, NULL, NULL, '2025-08-23 21:29:00', '2025-08-23 21:29:00'),
(483, 0, '0000-00-00', 0.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-23 21:37:30', '2025-08-23 21:37:30'),
(639, 37, '2025-08-02', 3.00, NULL, 'shmidta', NULL, NULL, '2025-08-29 19:11:50', '2025-08-29 19:11:50'),
(640, 37, '2025-08-03', 7.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-29 19:11:56', '2025-08-29 19:11:56'),
(641, 37, '2025-08-10', 8.00, NULL, 'shmidta', NULL, NULL, '2025-08-29 19:12:04', '2025-08-29 19:12:04'),
(642, 37, '2025-08-11', 12.00, NULL, 'shmidta', NULL, NULL, '2025-08-29 19:12:10', '2025-08-29 19:12:10'),
(643, 37, '2025-08-18', 9.00, NULL, 'shmidta', NULL, NULL, '2025-08-29 19:12:17', '2025-08-29 19:12:17'),
(644, 37, '2025-08-19', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-29 19:12:24', '2025-08-29 19:12:24'),
(645, 37, '2025-08-21', 12.00, NULL, 'shmidta', NULL, NULL, '2025-08-29 19:12:32', '2025-08-29 19:12:32'),
(646, 37, '2025-08-22', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-29 19:12:37', '2025-08-29 19:12:37'),
(647, 37, '2025-08-25', 12.00, NULL, 'lenina_ozon', NULL, NULL, '2025-08-29 19:12:42', '2025-08-29 19:12:42'),
(648, 37, '2025-08-26', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-29 19:12:49', '2025-08-29 19:12:49'),
(649, 37, '2025-08-29', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-29 19:13:04', '2025-08-29 19:13:04'),
(650, 37, '2025-08-30', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-08-29 19:13:14', '2025-08-29 19:13:14'),
(657, 37, '2025-09-06', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-09-06 09:21:18', '2025-09-06 09:21:18'),
(658, 37, '2025-09-05', 12.00, NULL, 'shmidta', NULL, NULL, '2025-09-06 09:21:43', '2025-09-06 09:21:43'),
(659, 37, '2025-09-04', 12.00, NULL, 'shmidta', NULL, NULL, '2025-09-06 09:21:57', '2025-09-06 09:21:57'),
(660, 32, '2025-09-05', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-09-06 09:22:20', '2025-09-06 09:22:20'),
(661, 32, '2025-09-04', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-09-06 09:22:27', '2025-09-06 09:22:27'),
(662, 32, '2025-09-03', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-09-06 09:22:33', '2025-09-06 09:22:33'),
(663, 32, '2025-09-02', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-09-06 09:22:38', '2025-09-06 09:22:38'),
(664, 32, '2025-09-01', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-09-06 09:22:43', '2025-09-06 09:22:43'),
(665, 19, '2025-09-01', 12.00, NULL, 'ispatova', NULL, NULL, '2025-09-06 11:39:40', '2025-09-06 11:39:40'),
(666, 19, '2025-09-05', 12.00, NULL, 'ispatova', NULL, NULL, '2025-09-06 11:39:47', '2025-09-06 11:39:47'),
(667, 19, '2025-09-02', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-09-06 17:56:52', '2025-09-06 17:56:52'),
(668, 19, '2025-09-03', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-09-06 17:57:05', '2025-09-06 17:57:05'),
(669, 19, '2025-09-06', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-09-06 17:57:13', '2025-09-06 17:57:13'),
(670, 19, '2025-09-07', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-09-06 17:57:22', '2025-09-06 17:57:22'),
(671, 20, '2025-09-01', 12.00, NULL, 'marksa', NULL, NULL, '2025-09-06 18:07:49', '2025-09-06 18:07:49'),
(672, 20, '2025-09-04', 12.00, NULL, 'marksa', NULL, NULL, '2025-09-06 18:08:00', '2025-09-06 18:08:00'),
(673, 20, '2025-09-05', 12.00, NULL, 'marksa', NULL, NULL, '2025-09-06 18:08:12', '2025-09-06 18:08:12'),
(674, 25, '2025-09-06', 12.00, NULL, 'shmidta', NULL, NULL, '2025-09-06 19:22:24', '2025-09-06 19:22:24'),
(675, 25, '2025-09-07', 12.00, NULL, 'shmidta', NULL, NULL, '2025-09-06 19:22:36', '2025-09-06 19:22:36'),
(676, 20, '2025-09-02', NULL, 'weekend', NULL, NULL, NULL, '2025-09-06 20:31:30', '2025-09-06 20:31:30'),
(677, 20, '2025-09-03', NULL, 'weekend', NULL, NULL, NULL, '2025-09-06 20:31:40', '2025-09-06 20:31:40'),
(678, 20, '2025-09-06', NULL, 'weekend', NULL, NULL, NULL, '2025-09-06 20:31:43', '2025-09-07 12:19:33'),
(679, 20, '2025-09-07', NULL, 'weekend', NULL, NULL, NULL, '2025-09-06 20:31:46', '2025-09-07 12:19:28'),
(680, 32, '2025-09-06', NULL, 'sick', NULL, NULL, NULL, '2025-09-07 12:18:48', '2025-09-07 12:18:48'),
(681, 32, '2025-09-07', NULL, 'sick', NULL, NULL, NULL, '2025-09-07 12:19:39', '2025-09-07 12:19:39'),
(682, 37, '2025-09-06', 6.00, NULL, 'marksa', NULL, NULL, '2025-09-07 21:48:54', '2025-09-07 21:48:54'),
(683, 20, '2025-09-08', 12.00, NULL, 'marksa', NULL, NULL, '2025-09-08 21:36:38', '2025-09-08 21:36:38'),
(684, 19, '2025-09-09', 12.00, NULL, 'ispatova', NULL, NULL, '2025-09-08 21:42:56', '2025-09-08 21:42:56'),
(685, 20, '2025-09-09', 12.00, NULL, 'marksa', NULL, NULL, '2025-09-08 21:43:19', '2025-09-08 21:43:19'),
(686, 32, '2025-09-08', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-09-08 21:43:51', '2025-09-08 21:43:51'),
(687, 32, '2025-09-09', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-09-08 21:44:06', '2025-09-08 21:44:06'),
(688, 37, '2025-09-09', 12.00, NULL, 'shmidta', NULL, NULL, '2025-09-08 21:44:33', '2025-09-08 21:44:33'),
(689, 37, '2025-09-08', 12.00, NULL, 'shmidta', NULL, NULL, '2025-09-08 21:44:52', '2025-09-08 21:44:52'),
(690, 45, '2025-09-06', 12.00, NULL, 'ispatova', NULL, NULL, '2025-09-08 21:45:40', '2025-09-08 21:45:40'),
(691, 45, '2025-09-07', 12.00, NULL, 'ispatova', NULL, NULL, '2025-09-08 21:46:00', '2025-09-08 21:46:00'),
(692, 45, '2025-09-08', 12.00, NULL, 'ispatova', NULL, NULL, '2025-09-08 21:46:37', '2025-09-08 21:46:37'),
(693, 20, '2025-08-31', NULL, 'weekend', NULL, NULL, NULL, '2025-09-10 17:44:36', '2025-09-10 17:44:36'),
(694, 27, '2025-08-31', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-09-10 17:44:53', '2025-09-10 17:44:53'),
(695, 25, '2025-08-31', NULL, 'weekend', NULL, NULL, NULL, '2025-09-10 17:45:30', '2025-09-10 17:45:30'),
(696, 19, '2025-09-10', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-09-10 20:38:46', '2025-09-10 20:38:46'),
(697, 20, '2025-09-10', NULL, 'weekend', NULL, NULL, NULL, '2025-09-10 20:40:07', '2025-09-10 20:40:07'),
(698, 25, '2025-09-10', 12.00, NULL, 'shmidta', NULL, NULL, '2025-09-10 20:40:26', '2025-09-10 20:40:26'),
(699, 27, '2025-09-10', 6.00, NULL, 'lenina_wb', NULL, NULL, '2025-09-10 20:41:17', '2025-09-10 20:41:17'),
(700, 32, '2025-09-10', 6.00, NULL, 'lenina_wb', NULL, NULL, '2025-09-10 20:41:56', '2025-09-10 20:41:56'),
(701, 37, '2025-09-10', NULL, 'weekend', NULL, NULL, NULL, '2025-09-10 20:42:06', '2025-09-10 20:42:06'),
(702, 45, '2025-09-10', 12.00, NULL, 'ispatova', NULL, NULL, '2025-09-10 20:42:43', '2025-09-10 20:42:43'),
(703, 19, '2025-09-11', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-09-10 20:43:08', '2025-09-10 20:43:08'),
(704, 25, '2025-09-11', 12.00, NULL, 'shmidta', NULL, NULL, '2025-09-10 20:43:56', '2025-09-10 20:43:56'),
(705, 27, '2025-09-11', 6.00, NULL, 'marksa', NULL, NULL, '2025-09-10 20:44:56', '2025-09-10 20:44:56'),
(706, 32, '2025-09-11', 6.00, NULL, 'marksa', NULL, NULL, '2025-09-10 20:46:17', '2025-09-10 20:46:17'),
(707, 32, '2025-09-11', 6.00, NULL, 'lenina_wb', NULL, NULL, '2025-09-10 20:46:17', '2025-09-10 20:46:17'),
(708, 45, '2025-09-11', 12.00, NULL, 'ispatova', NULL, NULL, '2025-09-10 20:47:27', '2025-09-10 20:47:27'),
(709, 46, '2025-09-10', 12.00, NULL, 'marksa', NULL, NULL, '2025-09-10 20:49:45', '2025-09-10 20:49:45'),
(710, 46, '2025-09-12', 12.00, NULL, 'ispatova', NULL, NULL, '2025-09-10 20:50:38', '2025-09-10 20:50:38'),
(711, 46, '2025-09-13', 12.00, NULL, 'ispatova', NULL, NULL, '2025-09-10 20:50:55', '2025-09-10 20:50:55'),
(712, 45, '2025-09-14', 12.00, NULL, 'ispatova', NULL, NULL, '2025-09-10 20:51:06', '2025-09-10 20:51:06'),
(713, 45, '2025-09-15', 12.00, NULL, 'ispatova', NULL, NULL, '2025-09-10 20:51:12', '2025-09-10 20:51:22'),
(714, 46, '2025-09-16', 12.00, NULL, 'ispatova', NULL, NULL, '2025-09-10 20:51:32', '2025-09-10 20:51:32'),
(715, 46, '2025-09-17', 12.00, NULL, 'ispatova', NULL, NULL, '2025-09-10 20:51:47', '2025-09-10 20:51:47'),
(716, 37, '2025-09-12', 12.00, NULL, 'shmidta', NULL, NULL, '2025-09-10 20:52:18', '2025-09-10 20:52:18'),
(717, 37, '2025-09-13', 12.00, NULL, 'shmidta', NULL, NULL, '2025-09-10 20:52:28', '2025-09-10 20:52:28'),
(718, 37, '2025-09-16', 12.00, NULL, 'shmidta', NULL, NULL, '2025-09-10 20:52:46', '2025-09-10 20:52:46'),
(719, 37, '2025-09-17', 12.00, NULL, 'shmidta', NULL, NULL, '2025-09-10 20:52:55', '2025-09-10 20:52:55'),
(720, 20, '2025-09-12', 12.00, NULL, 'marksa', NULL, NULL, '2025-09-10 20:53:19', '2025-09-10 20:53:19'),
(721, 20, '2025-09-13', 12.00, NULL, 'marksa', NULL, NULL, '2025-09-10 20:53:28', '2025-09-10 20:53:28'),
(722, 25, '2025-09-14', 12.00, NULL, 'shmidta', NULL, NULL, '2025-09-10 20:54:03', '2025-09-10 20:54:03'),
(723, 25, '2025-09-15', 12.00, NULL, 'shmidta', NULL, NULL, '2025-09-10 20:54:14', '2025-09-10 20:54:14'),
(724, 19, '2025-09-14', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-09-10 20:56:02', '2025-09-10 20:56:02'),
(725, 19, '2025-09-15', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-09-10 20:56:09', '2025-09-10 20:56:09'),
(726, 19, '2025-09-18', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-09-10 20:56:20', '2025-09-10 20:56:20'),
(727, 19, '2025-09-19', 12.00, NULL, 'lenina_wb', NULL, NULL, '2025-09-10 20:56:30', '2025-09-10 20:56:30'),
(728, 20, '2025-09-16', 12.00, NULL, 'marksa', NULL, NULL, '2025-09-10 20:56:45', '2025-09-10 20:56:45'),
(729, 20, '2025-09-17', 12.00, NULL, 'marksa', NULL, NULL, '2025-09-10 20:56:53', '2025-09-10 20:56:53'),
(730, 25, '2025-09-18', 12.00, NULL, 'shmidta', NULL, NULL, '2025-09-10 20:57:08', '2025-09-10 20:57:08'),
(731, 25, '2025-09-19', 12.00, NULL, 'shmidta', NULL, NULL, '2025-09-10 20:57:18', '2025-09-10 20:57:18');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','manager','employee') DEFAULT 'employee',
  `is_verified` tinyint(1) DEFAULT '0',
  `verification_token` varchar(64) DEFAULT NULL,
  `employee_id` int DEFAULT NULL,
  `reset_token` varchar(64) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password_hash`, `role`, `is_verified`, `verification_token`, `employee_id`, `reset_token`, `reset_expires`) VALUES
(1, 'Александр Б', 'baskakov_alex_82@mail.ru', '111111', 'admin', 0, NULL, NULL, '0b0e4e5a331378ce87cff5745ecf95c94cf78ace40948f34ad047e18ceb227f4', '2025-08-19 17:17:08'),
(4, 'Александр Б', 'baskakovalex82@yandex.ru', '$2y$10$ZmsbxCGAm53UbEq3kxJ5c.22lrtiF1xl/hL3ZP0t75VdB0E4PecvG', 'admin', 1, NULL, 14, 'bbc08459a749d6776f5e0745bbd5b7c511aa8b8164cba5e5854677dabb8903b7', '2025-09-07 12:37:56'),
(9, 'Алексей Б', 'alexeib@hpc48.ru', '$2y$10$TE4tx7dyx6ZazEVY8IBHj.FTA74zu8kKJtsnLI1L8Dd9In3ijtiMW', 'employee', 0, '570e6284944b63b59a8f537aa36199b348deca6e1f5efde327b1f9f4c9cc6434', 37, '2f71244aebf4d18d712454e0ffae4ca20dfc8efb65ba22ec3c25f8d6b5bc01aa', '2025-08-29 23:01:06'),
(12, 'Лиза П', 'lizap@hpc48.ru', '$2y$10$TE4tx7dyx6ZazEVY8IBHj.FTA74zu8kKJtsnLI1L8Dd9In3ijtiMW', 'employee', 0, '570e6284944b63b59a8f537aa36199b348deca6e1f5efde327b1f9f4c9cc6434', 20, '2f71244aebf4d18d712454e0ffae4ca20dfc8efb65ba22ec3c25f8d6b5bc01aa', '2025-08-29 23:01:06'),
(14, 'Ирина Б', 'baskakova_ira_86@mail.ru', '$2y$10$TE4tx7dyx6ZazEVY8IBHj.FTA74zu8kKJtsnLI1L8Dd9In3ijtiMW', 'admin', 0, '570e6284944b63b59a8f537aa36199b348deca6e1f5efde327b1f9f4c9cc6434', 32, '2f71244aebf4d18d712454e0ffae4ca20dfc8efb65ba22ec3c25f8d6b5bc01aa', '2025-08-29 23:01:06'),
(15, 'Настя К', 'iiyanch@yandex.ru', '$2y$10$TE4tx7dyx6ZazEVY8IBHj.FTA74zu8kKJtsnLI1L8Dd9In3ijtiMW', 'employee', 0, '570e6284944b63b59a8f537aa36199b348deca6e1f5efde327b1f9f4c9cc6434', 19, 'd5805835c922a1902e94f34c60841969d41464b87d1658e2e8915bf208c53fd3', '2025-09-06 15:35:09'),
(16, 'Катя Б', 'grafinsteinmann89@gmail.com', '$2y$10$TE4tx7dyx6ZazEVY8IBHj.FTA74zu8kKJtsnLI1L8Dd9In3ijtiMW', 'employee', 0, '570e6284944b63b59a8f537aa36199b348deca6e1f5efde327b1f9f4c9cc6434', 45, '8306b81276407e46d1c49b9f6c01e572b11eefdef3c125b6a52a2dceb69ee7c4', '2025-09-07 11:57:26'),
(17, 'Настя М', 'masenko.anastasia@mail.ru', '$2y$10$TE4tx7dyx6ZazEVY8IBHj.FTA74zu8kKJtsnLI1L8Dd9In3ijtiMW', 'employee', 0, '570e6284944b63b59a8f537aa36199b348deca6e1f5efde327b1f9f4c9cc6434', 27, '2f71244aebf4d18d712454e0ffae4ca20dfc8efb65ba22ec3c25f8d6b5bc01aa', '2025-08-29 23:01:06');

-- --------------------------------------------------------

--
-- Структура таблицы `user_online_status`
--

CREATE TABLE `user_online_status` (
  `user_id` int NOT NULL,
  `is_online` tinyint(1) DEFAULT '0',
  `last_seen` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `user_online_status`
--

INSERT INTO `user_online_status` (`user_id`, `is_online`, `last_seen`) VALUES
(1, 1, '2025-09-09 20:00:08'),
(4, 1, '2025-09-13 18:23:26'),
(9, 1, '2025-09-10 11:46:43'),
(12, 1, '2025-09-13 16:10:40'),
(14, 1, '2025-09-11 16:51:35'),
(15, 1, '2025-09-10 15:11:27');

-- --------------------------------------------------------

--
-- Структура таблицы `work_place_points`
--

CREATE TABLE `work_place_points` (
  `work_place_key` varchar(50) NOT NULL,
  `effective_month` date NOT NULL DEFAULT '2025-01-01',
  `points_per_hour` int NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `work_place_points`
--

INSERT INTO `work_place_points` (`work_place_key`, `effective_month`, `points_per_hour`, `created_at`, `updated_at`) VALUES
('ispatova', '2025-01-01', 117, '2025-08-31 20:07:29', '2025-08-31 20:07:29'),
('lenina_ozon', '2025-01-01', 158, '2025-08-31 20:07:29', '2025-08-31 20:07:29'),
('lenina_wb', '2025-01-01', 176, '2025-08-31 20:07:29', '2025-09-08 12:09:00'),
('marksa', '2025-01-01', 158, '2025-08-31 20:07:29', '2025-08-31 20:07:29'),
('other', '2025-01-01', 0, '2025-08-31 20:07:29', '2025-08-31 20:07:29'),
('shmidta', '2025-01-01', 158, '2025-08-31 20:07:29', '2025-08-31 20:07:29'),
('sick', '2025-01-01', 0, '2025-08-31 20:07:29', '2025-08-31 20:07:29'),
('vacation', '2025-01-01', 0, '2025-08-31 20:07:29', '2025-08-31 20:07:29'),
('weekend', '2025-01-01', 0, '2025-08-31 20:07:29', '2025-08-31 20:07:29');

-- --------------------------------------------------------

--
-- Структура таблицы `work_place_points_old`
--

CREATE TABLE `work_place_points_old` (
  `id` int NOT NULL,
  `work_place_key` varchar(50) NOT NULL,
  `points_per_hour` int NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `work_place_points_old`
--

INSERT INTO `work_place_points_old` (`id`, `work_place_key`, `points_per_hour`, `created_at`, `updated_at`) VALUES
(1, 'lenina_wb', 175, '2025-08-30 21:11:22', '2025-08-30 21:49:05'),
(2, 'lenina_ozon', 158, '2025-08-30 21:11:22', '2025-08-30 21:49:05'),
(3, 'marksa', 158, '2025-08-30 21:11:22', '2025-08-30 21:49:05'),
(4, 'shmidta', 158, '2025-08-30 21:11:22', '2025-08-30 21:49:05'),
(5, 'ispatova', 117, '2025-08-30 21:11:22', '2025-08-30 21:49:05'),
(6, 'other', 0, '2025-08-30 21:11:22', '2025-08-30 21:18:42'),
(7, 'vacation', 0, '2025-08-30 21:11:22', '2025-08-30 21:11:22'),
(8, 'sick', 0, '2025-08-30 21:11:22', '2025-08-30 21:11:22'),
(9, 'weekend', 0, '2025-08-30 21:11:22', '2025-08-30 21:11:22');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `ad_time_records`
--
ALTER TABLE `ad_time_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `employee_id` (`employee_id`);

--
-- Индексы таблицы `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `employee_id` (`employee_id`),
  ADD KEY `created_at` (`created_at`),
  ADD KEY `fk_chat_messages_reply` (`reply_to`);
ALTER TABLE `chat_messages` ADD FULLTEXT KEY `ft_message` (`message`);

--
-- Индексы таблицы `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `email_2` (`email`);

--
-- Индексы таблицы `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `message_reactions`
--
ALTER TABLE `message_reactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_reaction` (`message_id`,`user_id`),
  ADD KEY `idx_message_reactions_message` (`message_id`),
  ADD KEY `idx_message_reactions_user` (`user_id`);

--
-- Индексы таблицы `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`setting_key`);

--
-- Индексы таблицы `time_records`
--
ALTER TABLE `time_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_employee_date` (`employee_id`,`hours_worked`) USING BTREE;

--
-- Индексы таблицы `time_records_dashboard`
--
ALTER TABLE `time_records_dashboard`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_date` (`date`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `employee_id` (`employee_id`);

--
-- Индексы таблицы `user_online_status`
--
ALTER TABLE `user_online_status`
  ADD PRIMARY KEY (`user_id`),
  ADD KEY `idx_online_status_last_seen` (`last_seen`);

--
-- Индексы таблицы `work_place_points`
--
ALTER TABLE `work_place_points`
  ADD PRIMARY KEY (`work_place_key`,`effective_month`);

--
-- Индексы таблицы `work_place_points_old`
--
ALTER TABLE `work_place_points_old`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `work_place_key` (`work_place_key`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `ad_time_records`
--
ALTER TABLE `ad_time_records`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `chat_messages`
--
ALTER TABLE `chat_messages`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- AUTO_INCREMENT для таблицы `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT для таблицы `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `message_reactions`
--
ALTER TABLE `message_reactions`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT для таблицы `time_records`
--
ALTER TABLE `time_records`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=271;

--
-- AUTO_INCREMENT для таблицы `time_records_dashboard`
--
ALTER TABLE `time_records_dashboard`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=732;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT для таблицы `work_place_points_old`
--
ALTER TABLE `work_place_points_old`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `ad_time_records`
--
ALTER TABLE `ad_time_records`
  ADD CONSTRAINT `ad_time_records_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD CONSTRAINT `chat_messages_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `chat_messages_ibfk_2` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_chat_messages_reply` FOREIGN KEY (`reply_to`) REFERENCES `chat_messages` (`id`) ON DELETE SET NULL;

--
-- Ограничения внешнего ключа таблицы `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `message_reactions`
--
ALTER TABLE `message_reactions`
  ADD CONSTRAINT `message_reactions_ibfk_1` FOREIGN KEY (`message_id`) REFERENCES `chat_messages` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `message_reactions_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `time_records`
--
ALTER TABLE `time_records`
  ADD CONSTRAINT `fk_time_records_employee` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`);

--
-- Ограничения внешнего ключа таблицы `user_online_status`
--
ALTER TABLE `user_online_status`
  ADD CONSTRAINT `user_online_status_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
