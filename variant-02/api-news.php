<?php
require __DIR__ . '/config.php';
header('Content-Type: application/json; charset=utf-8');
function send(int $code, array $data): void { http_response_code($code); echo json_encode($data, JSON_UNESCAPED_UNICODE); exit; }
try {
    $method = $_SERVER['REQUEST_METHOD'];
    if ($method === 'GET') send(200, ['ok' => true, 'items' => db()->query('SELECT * FROM news ORDER BY created_at DESC, id DESC')->fetchAll()]);
    if (!in_array($method, ['POST', 'DELETE'], true)) send(405, ['ok' => false, 'error' => 'Метод не поддерживается']);
    $me = user();
    if (!$me) send(401, ['ok' => false, 'error' => 'Войдите в систему']);
    if ($me['role'] !== 'admin') send(403, ['ok' => false, 'error' => 'Нет прав']);
    if (!hash_equals(token(), $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '')) send(403, ['ok' => false, 'error' => 'Неверный CSRF']);
    $data = json_decode(file_get_contents('php://input'), true);
    if (!is_array($data)) send(400, ['ok' => false, 'error' => 'Неверный JSON']);
    if ($method === 'DELETE') {
        $id = $data['id'] ?? null;
        if (!is_int($id) || $id < 1) send(400, ['ok' => false, 'error' => 'Неверный id']);
        if (!deleteNews($id)) send(404, ['ok' => false, 'error' => 'Записи нет']);
        send(200, ['ok' => true]);
    }
    [$v, $errors] = validateNews($data);
    if ($errors) send(422, ['ok' => false, 'error' => implode(' ', $errors)]);
    addNews($v);
    send(201, ['ok' => true]);
} catch (PDOException $ex) {
    send(500, ['ok' => false, 'error' => 'Ошибка базы данных']);
}
