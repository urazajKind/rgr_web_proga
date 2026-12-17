<?php
require __DIR__ . '/config.php';
$me = user();
if (!$me) go('login.php');
if ($me['role'] !== 'admin') fail(403, 'Нет доступа');
$errors = [];
$old = ['title' => '', 'content' => '', 'sport' => ''];
$editId = isset($_GET['edit']) ? toId(input($_GET, 'edit')) : null;
if ($editId) $old = findNews($editId) ?? fail(404, 'Новость не найдена');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf($_POST['csrf'] ?? null);
    if (input($_POST, 'action') === 'delete') {
        if (!deleteNews(toId(input($_POST, 'id')))) fail(404, 'Записи уже нет');
        go('admin.php');
    }
    [$old, $errors] = validateNews($_POST);
    if (!$errors) {
        if ($editId) db()->prepare('UPDATE news SET title = ?, content = ?, sport = ? WHERE id = ?')->execute([$old['title'], $old['content'], $old['sport'], $editId]);
        else addNews($old);
        go('admin.php');
    }
}
$title = 'Управление записями';
$active = 'admin.php';
require __DIR__ . '/includes/header.php';
?>
<h1><?= $editId ? 'Редактирование' : 'Новая новость' ?></h1>
<?php foreach ($errors as $x): ?><p role="alert"><?= e($x) ?></p><?php endforeach; ?>
<form class="form" method="post"><?= csrfField() ?>
<label>Заголовок<input name="title" value="<?= e($old['title']) ?>" required minlength="3" maxlength="120"></label>
<label>Текст<textarea name="content" required minlength="20" maxlength="3000"><?= e($old['content']) ?></textarea></label>
<label>Вид спорта<select name="sport"><?php foreach (SPORTS as $s): ?><option<?= $s === $old['sport'] ? ' selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?></select></label>
<button>Сохранить</button></form>
<div class="table-wrap"><table><?php foreach (db()->query('SELECT id, title FROM news ORDER BY id') as $r): ?>
<tr><td><?= (int) $r['id'] ?></td><td><?= e($r['title']) ?></td><td><a href="admin.php?edit=<?= (int) $r['id'] ?>">Редактировать</a>
<form method="post" action="admin.php" onsubmit="return confirm('Удалить новость?')"><?= csrfField() ?><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><button name="action" value="delete">Удалить</button></form></td></tr>
<?php endforeach; ?></table></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
