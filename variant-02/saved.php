<?php
require __DIR__ . '/config.php';
$saved = $_SESSION['saved'] ?? [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf($_POST['csrf'] ?? null);
    $id = toId(input($_POST, 'id'));
    if (input($_POST, 'action') === 'remove') unset($saved[$id]);
    elseif (findNews($id)) $saved[$id] = true;
    else fail(404, 'Новость не найдена');
    $_SESSION['saved'] = $saved;
    go('saved.php');
}
$items = [];
foreach (array_keys($saved) as $id) {
    if ($row = findNews($id)) $items[] = $row;
    else unset($_SESSION['saved'][$id]);
}
$title = 'Избранное';
$active = 'saved.php';
require __DIR__ . '/includes/header.php';
?>
<h1>Избранное</h1>
<?php if (!$items): ?><p>Пока пусто. <a href="catalog.php">Выбрать новости</a></p><?php endif; ?>
<div class="grid"><?php foreach ($items as $item): ?><div><?php require __DIR__ . '/includes/card.php'; ?>
<form method="post"><?= csrfField() ?><input type="hidden" name="id" value="<?= (int) $item['id'] ?>"><button name="action" value="remove">Убрать</button></form></div><?php endforeach; ?></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
