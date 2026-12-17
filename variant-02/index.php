<?php
require __DIR__ . '/config.php';
$title = 'Что происходит в колледже';
$active = 'index.php';
require __DIR__ . '/includes/header.php';
?>
<section class="hero"><h1>Что происходит в колледже</h1>
<p>Учебные проекты, встречи и достижения студентов.</p><a class="button" href="catalog.php">Открыть каталог</a></section>
<h2>Последние обновления</h2>
<div class="grid">
<?php foreach (db()->query('SELECT * FROM news ORDER BY created_at DESC, id DESC LIMIT 3') as $item) require __DIR__ . '/includes/card.php'; ?>
</div>
<h2>О проекте</h2>
<p>Пульс колледжа — небольшой учебный сайт. Все имена и записи вымышлены.</p>
<?php require __DIR__ . '/includes/footer.php'; ?>
