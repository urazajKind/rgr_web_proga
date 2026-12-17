<?php
require __DIR__ . '/config.php';
$title = 'Контакты';
$active = 'contacts.php';
require __DIR__ . '/includes/header.php';
?>
<h1>Контакты</h1>
<div class="grid">
<?php foreach (db()->query('SELECT * FROM contacts ORDER BY id') as $c): ?>
<section><h2><?= e($c['name']) ?></h2><p><a href="mailto:<?= e($c['email']) ?>"><?= e($c['email']) ?></a></p>
<p><?= e($c['address']) ?></p><p><?= e($c['working_hours']) ?></p></section>
<?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
