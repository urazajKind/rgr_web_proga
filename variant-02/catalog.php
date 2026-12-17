<?php
require __DIR__ . '/config.php';
$q = input($_GET, 'q');
$sport = input($_GET, 'sport');
$sort = input($_GET, 'sort', 'new');
$page = toId(input($_GET, 'page', '1'));
$orders = ['new' => 'created_at DESC, id DESC', 'old' => 'created_at ASC, id ASC', 'title' => 'title ASC, id ASC'];
if (mb_strlen($q) > 100 || !isset($orders[$sort]) || ($sport !== '' && !in_array($sport, SPORTS, true))) fail(400, 'Некорректный запрос');
$where = ' WHERE 1=1';
$params = [];
if ($q !== '') { $where .= ' AND title LIKE ?'; $params[] = '%' . addcslashes($q, '%_\\') . '%'; }
if ($sport !== '') { $where .= ' AND sport = ?'; $params[] = $sport; }
$st = db()->prepare('SELECT COUNT(*) FROM news' . $where);
$st->execute($params);
$total = (int) $st->fetchColumn();
$perPage = 4;
$pages = max(1, (int) ceil($total / $perPage));
$page = min($page, $pages);
$st = db()->prepare('SELECT * FROM news' . $where . ' ORDER BY ' . $orders[$sort] . ' LIMIT ? OFFSET ?');
foreach (array_merge($params, [$perPage, ($page - 1) * $perPage]) as $i => $v) $st->bindValue($i + 1, $v, is_int($v) ? PDO::PARAM_INT : PDO::PARAM_STR);
$st->execute();
$items = $st->fetchAll();
// Особенность варианта: все виды начинают с нуля, поэтому пустые тоже видны
$bySport = array_fill_keys(SPORTS, 0);
foreach (db()->query('SELECT sport, COUNT(*) AS n FROM news GROUP BY sport') as $r) $bySport[$r['sport']] = (int) $r['n'];
$summary = db()->query('SELECT COUNT(*) AS n, COALESCE(AVG(CHAR_LENGTH(title)), 0) AS a FROM news')->fetch();
$title = 'Новости';
$active = 'catalog.php';
require __DIR__ . '/includes/header.php';
?>
<h1>Новости</h1>
<p>Всего: <?= (int) $summary['n'] ?>. Средняя длина заголовка: <?= round((float) $summary['a'], 1) ?>.</p>
<ul><?php foreach ($bySport as $name => $n): ?><li><?= e($name) ?>: <?= $n ?></li><?php endforeach; ?></ul>
<form class="filters" method="get">
<label>Поиск<input type="search" name="q" maxlength="100" value="<?= e($q) ?>"></label>
<label>Вид спорта<select name="sport"><option value="">Все</option><?php foreach (SPORTS as $s): ?><option<?= $s === $sport ? ' selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?></select></label>
<label>Порядок<select name="sort"><?php foreach (['new' => 'Сначала новые', 'old' => 'Сначала старые', 'title' => 'По заголовку'] as $k => $label): ?><option value="<?= $k ?>"<?= $k === $sort ? ' selected' : '' ?>><?= $label ?></option><?php endforeach; ?></select></label>
<button>Найти</button>
</form>
<p>Видимых карточек: <span id="count"></span> <button type="button" id="toggle">Скрыть описания</button></p>
<div class="grid"><?php foreach ($items as $item) require __DIR__ . '/includes/card.php'; ?></div>
<?php if (!$items): ?><p>Ничего не найдено.</p><?php else: ?>
<nav aria-label="Пагинация"><?php for ($i = 1; $i <= $pages; $i++): ?>
<?php if ($i === $page): ?><span aria-current="page"><?= $i ?></span><?php else: ?><a href="?<?= e(http_build_query(['q' => $q, 'sport' => $sport, 'sort' => $sort, 'page' => $i])) ?>"><?= $i ?></a><?php endif; ?>
<?php endfor; ?></nav><?php endif; ?>
<script src="catalog.js"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
