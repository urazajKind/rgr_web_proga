<?php
require __DIR__ . '/includes/functions.php';

function db(): PDO
{
    static $pdo;
    // Укажите свои параметры MySQL
    return $pdo ??= new PDO('mysql:host=127.0.0.1;dbname=variant_02;charset=utf8mb4', 'root', 'root', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}
