<?php
require __DIR__ . '/config.php';
$error = '';
$name = $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf($_POST['csrf'] ?? null);
    $name = input($_POST, 'name');
    $email = mb_strtolower(input($_POST, 'email'));
    $pass = $_POST['password'] ?? null;
    if (mb_strlen($name) < 2 || mb_strlen($name) > 80) $error = 'Имя: 2–80 символов.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 191) $error = 'Неверный email.';
    elseif (!is_string($pass) || strlen($pass) < 12 || strlen($pass) > 72 || strpos($pass, "\0") !== false) $error = 'Пароль: 12–72 байта.';
    elseif ($pass !== ($_POST['confirmation'] ?? null)) $error = 'Пароли не совпадают.';
    else {
        try {
            db()->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, 'user')")->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT)]);
            go('login.php');
        } catch (PDOException $ex) {
            if ($ex->getCode() !== '23000') throw $ex;
            $error = 'Этот email уже занят.';
        }
    }
}
$title = 'Регистрация';
$active = 'register.php';
require __DIR__ . '/includes/header.php';
?>
<h1>Регистрация</h1><p role="alert"><?= e($error) ?></p>
<form class="form" method="post"><?= csrfField() ?>
<label>Имя<input name="name" value="<?= e($name) ?>" required></label>
<label>Email<input type="email" name="email" value="<?= e($email) ?>" required></label>
<label>Пароль (12–72 байта)<input type="password" name="password" required></label>
<label>Повтор пароля<input type="password" name="confirmation" required></label>
<button>Зарегистрироваться</button></form>
<?php require __DIR__ . '/includes/footer.php'; ?>
