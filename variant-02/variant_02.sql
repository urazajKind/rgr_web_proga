-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Дек 17 2026 г., 07:03
-- Версия сервера: 5.7.29-log
-- Версия PHP: 8.0.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `variant_02`
--

-- --------------------------------------------------------

--
-- Структура таблицы `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(191) NOT NULL,
  `address` varchar(200) NOT NULL,
  `working_hours` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Дамп данных таблицы `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `address`, `working_hours`) VALUES
(1, 'Команда проекта', 'team@example.test', 'Кабинет 205', 'Пн–Пт, 09:00–16:00'),
(2, 'Редакция', 'news@example.test', 'Кабинет 210', 'Вт–Чт, 12:00–15:00');

-- --------------------------------------------------------

--
-- Структура таблицы `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `title` varchar(120) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `sport` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Дамп данных таблицы `news`
--

INSERT INTO `news` (`id`, `title`, `content`, `created_at`, `sport`) VALUES
(1, 'Победа первокурсников', 'Команда первого курса выиграла матч со счётом 3:2.', '2026-09-01 19:00:00', 'Футбол'),
(2, 'Набор в волейбол', 'Открыта запись в команду, тренировки по вторникам.', '2026-09-03 19:00:00', 'Волейбол'),
(3, 'Шахматный блиц', 'В библиотеке прошёл турнир из семи туров.', '2026-09-05 19:00:00', 'Шахматы'),
(4, 'Новое расписание', 'Футбольные тренировки перенесены на четверг.', '2026-09-07 19:00:00', 'Футбол'),
(5, 'Кубок общежитий', 'Волейболисты второго корпуса забрали кубок.', '2026-09-09 19:00:00', 'Волейбол'),
(6, 'Сеанс на десяти досках', 'Преподаватель сыграл против десяти студентов.', '2026-09-11 19:00:00', 'Шахматы'),
(7, 'Матч \"под дождём\"', 'Плохая погода не помешала доиграть встречу.', '2026-09-13 19:00:00', 'Футбол'),
(8, 'Тег <b> на табло', 'Проверяем, что <b>Тест</b> выводится обычным текстом.', '2026-09-15 19:00:00', 'Волейбол'),
(9, 'Решение задач', 'На кружке разбирали окончания с ладьями.', '2026-09-17 19:00:00', 'Шахматы'),
(10, 'Лучший вратарь', 'По итогам месяца отметили игру нашего вратаря.', '2026-09-19 19:00:00', 'Футбол'),
(11, 'Смешанные команды', 'В субботу сыграют студенты и преподаватели.', '2026-09-21 19:00:00', 'Волейбол'),
(12, 'Первенство колледжа', 'Начался приём заявок на осенний турнир.', '2026-09-21 19:00:00', 'Шахматы');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(80) NOT NULL,
  `email` varchar(191) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` varchar(10) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
