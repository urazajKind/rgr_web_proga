<?php
session_start();
$siteName = 'Спортивные новости колледжа';
const SPORTS = ['Футбол', 'Волейбол', 'Шахматы'];

function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
function fail(int $code, string $text): void { http_response_code($code); exit(e($text)); }
function go(string $url): void { header('Location: ' . $url, true, 303); exit; }
function input(array $a, string $k, string $default = ''): string {
    $v = $a[$k] ?? $default;
    if (!is_string($v)) fail(400, 'Некорректный параметр');
    return trim($v);
}
function toId(string $v): int {
    if (!ctype_digit($v) || (int) $v < 1) fail(400, 'Некорректный id');
    return (int) $v;
}
function token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function csrfField(): string { return '<input type="hidden" name="csrf" value="' . token() . '">'; }
function checkCsrf($v): void { if (!is_string($v) || !hash_equals(token(), $v)) fail(403, 'Неверный CSRF-токен'); }
function user(): ?array {
    if (empty($_SESSION['user_id'])) return null;
    $st = db()->prepare('SELECT id, name, email, role FROM users WHERE id = ?');
    $st->execute([$_SESSION['user_id']]);
    return $st->fetch() ?: null;
}
function findNews(int $id): ?array {
    $st = db()->prepare('SELECT * FROM news WHERE id = ?');
    $st->execute([$id]);
    return $st->fetch() ?: null;
}
function validateNews(array $d): array {
    $err = [];
    $v = [];
    foreach (['title', 'content', 'sport'] as $k) $v[$k] = is_string($d[$k] ?? null) ? trim($d[$k]) : '';
    if (mb_strlen($v['title']) < 3 || mb_strlen($v['title']) > 120) $err[] = 'Заголовок: 3–120 символов.';
    if (mb_strlen($v['content']) < 20 || mb_strlen($v['content']) > 3000) $err[] = 'Текст: 20–3000 символов.';
    if (!in_array($v['sport'], SPORTS, true)) $err[] = 'Выберите вид спорта из списка.';
    return [$v, $err];
}
function addNews(array $v): void {
    db()->prepare('INSERT INTO news (title, content, sport) VALUES (?, ?, ?)')->execute([$v['title'], $v['content'], $v['sport']]);
}
function deleteNews(int $id): bool {
    $st = db()->prepare('DELETE FROM news WHERE id = ?');
    $st->execute([$id]);
    return $st->rowCount() > 0;
}
