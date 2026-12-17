<?php
require __DIR__ . '/config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf($_POST['csrf'] ?? null);
    $st = db()->prepare('SELECT id, password_hash FROM users WHERE email = ?');
    $st->execute([mb_strtolower(input($_POST, 'email'))]);
    $row = $st->fetch();
    $pass = $_POST['password'] ?? null;
    if ($row && is_string($pass) && password_verify($pass, $row['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $row['id'];
        go('profile.php');
    }
    $error = 'Неверный email или пароль.';
}
$title = 'Вход';
$active = 'login.php';
require __DIR__ . '/includes/header.php';
?>
<h1>Вход</h1><p role="alert"><?= e($error) ?></p>
<form class="form" method="post"><?= csrfField() ?>
<label>Email<input type="email" name="email" required></label>
<label>Пароль<input type="password" name="password" required></label>
<button>Войти</button></form><p><a href="register.php">Создать учётную запись</a></p>
<?php require __DIR__ . '/includes/footer.php'; ?>
