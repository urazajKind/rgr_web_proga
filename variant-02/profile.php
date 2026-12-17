<?php
require __DIR__ . '/config.php';
header('Cache-Control: no-store');
$me = user();
if (!$me) go('login.php');
$title = 'Профиль';
$active = 'profile.php';
require __DIR__ . '/includes/header.php';
?>
<h1>Профиль</h1><dl><dt>Имя</dt><dd><?= e($me['name']) ?></dd><dt>Email</dt><dd><?= e($me['email']) ?></dd><dt>Роль</dt><dd><?= e($me['role']) ?></dd></dl>
<form method="post" action="logout.php"><?= csrfField() ?><button>Выйти</button></form>
<?php require __DIR__ . '/includes/footer.php'; ?>
