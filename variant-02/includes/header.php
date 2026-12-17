<!doctype html>
<html lang="ru">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title><?= e($title) ?></title>
        <link rel="stylesheet" href="styles.css" />
    </head>
    <body>
        <a class="skip" href="#main">К содержимому</a>
        <header>
            <!-- PHP: header.php --><a class="brand" href="index.php"><?= e($siteName) ?></a>
            <nav aria-label="Основная навигация">
                <a href="index.php"<?= $active === "index.php" ? " aria-current=\"page\"" : "" ?>>Главная</a>
                <a href="catalog.php"<?= $active === "catalog.php" ? " aria-current=\"page\"" : "" ?>>Новости</a>
                <a href="contacts.php"<?= $active === "contacts.php" ? " aria-current=\"page\"" : "" ?>>Контакты</a>
                <a href="saved.php"<?= $active === "saved.php" ? " aria-current=\"page\"" : "" ?>>Избранное</a>
                <a href="login.php"<?= $active === "login.php" ? " aria-current=\"page\"" : "" ?>>Вход</a>
                <a href="admin.php"<?= $active === "admin.php" ? " aria-current=\"page\"" : "" ?>>Управление</a>
            </nav>
        </header>
        <main class="guide" id="main">
