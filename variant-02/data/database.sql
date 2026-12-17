CREATE DATABASE IF NOT EXISTS variant_02 CHARACTER SET utf8mb4;
USE variant_02;
CREATE TABLE news (id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(120) NOT NULL, content TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, sport VARCHAR(20) NOT NULL);
CREATE TABLE contacts (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(191) NOT NULL,
  address VARCHAR(200) NOT NULL, working_hours VARCHAR(100) NOT NULL);
CREATE TABLE users (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(80) NOT NULL, email VARCHAR(191) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL, role VARCHAR(10) NOT NULL DEFAULT 'user');
INSERT INTO contacts (name, email, address, working_hours) VALUES
 ('Команда проекта','team@example.test','Кабинет 205','Пн–Пт, 09:00–16:00'),
 ('Редакция','news@example.test','Кабинет 210','Вт–Чт, 12:00–15:00');
INSERT INTO news (title, content, created_at, sport) VALUES
 ('Победа первокурсников','Команда первого курса выиграла матч со счётом 3:2.','2026-09-02','Футбол'),
 ('Набор в волейбол','Открыта запись в команду, тренировки по вторникам.','2026-09-04','Волейбол'),
 ('Шахматный блиц','В библиотеке прошёл турнир из семи туров.','2026-09-06','Шахматы'),
 ('Новое расписание','Футбольные тренировки перенесены на четверг.','2026-09-08','Футбол'),
 ('Кубок общежитий','Волейболисты второго корпуса забрали кубок.','2026-09-10','Волейбол'),
 ('Сеанс на десяти досках','Преподаватель сыграл против десяти студентов.','2026-09-12','Шахматы'),
 ('Матч "под дождём"','Плохая погода не помешала доиграть встречу.','2026-09-14','Футбол'),
 ('Тег <b> на табло','Проверяем, что <b>Тест</b> выводится обычным текстом.','2026-09-16','Волейбол'),
 ('Решение задач','На кружке разбирали окончания с ладьями.','2026-09-18','Шахматы'),
 ('Лучший вратарь','По итогам месяца отметили игру нашего вратаря.','2026-09-20','Футбол'),
 ('Смешанные команды','В субботу сыграют студенты и преподаватели.','2026-09-22','Волейбол'),
 ('Первенство колледжа','Начался приём заявок на осенний турнир.','2026-09-22','Шахматы');
