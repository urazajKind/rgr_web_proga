<?php
require __DIR__ . '/config.php';

$title = 'Новости без перезагрузки';
$active = 'api-app.php';
require __DIR__ . '/includes/header.php';
?>
<h1>Новости без перезагрузки</h1>
<p id="status" role="status"></p><button type="button" id="load">Загрузить записи</button><div id="list"></div>
<form class="form" id="add" data-csrf="<?= token() ?>">
<label>Заголовок<input name="title" required></label><label>Текст<textarea name="content" required></textarea></label>
<label>Вид спорта<select name="sport"><?php foreach (SPORTS as $s): ?><option><?= e($s) ?></option><?php endforeach; ?></select></label>
<button>Добавить</button></form>
<script src="api-app.js"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
