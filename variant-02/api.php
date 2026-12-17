<?php
require __DIR__ . '/config.php';
header('Content-Type: application/json; charset=utf-8');
try {
    $items = db()->query('SELECT * FROM news ORDER BY id')->fetchAll();
    echo json_encode(['ok' => true, 'items' => $items], JSON_UNESCAPED_UNICODE);
} catch (PDOException $ex) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Ошибка базы данных'], JSON_UNESCAPED_UNICODE);
}
