<?php
require __DIR__ . '/config.php';
$item = findNews(toId(input($_GET, 'id')));
if (!$item) fail(404, 'Новость не найдена');
$title = 'Новость';
$active = 'detail.php';
require __DIR__ . '/includes/header.php';
?>
<p><a href="catalog.php">К новостям</a></p>
<article class="prose"><h1><?= e($item['title']) ?></h1>
<p class="meta"><?= e(substr($item['created_at'], 0, 10)) ?> · <?= e($item['sport']) ?></p>
<p><?= nl2br(e($item['content'])) ?></p></article>
<form action="saved.php" method="post"><?= csrfField() ?><input type="hidden" name="id" value="<?= (int) $item['id'] ?>"><button name="action" value="add">Сохранить на потом</button></form>
<?php require __DIR__ . '/includes/footer.php'; ?>
