# Вариант 2. Спортивные новости

PHP 8.0+, MySQL, pdo_mysql, mbstring.

1. Импортируйте data/database.sql (phpMyAdmin → Импорт).
2. Проверьте логин и пароль MySQL в config.php (образец без паролей — config.example.php).
3. Запустите `php -S localhost:8000` и откройте http://localhost:8000/index.php
4. Администратор: зарегистрируйтесь, затем в phpMyAdmin выполните
   `UPDATE users SET role='admin' WHERE email='ваш email';`
