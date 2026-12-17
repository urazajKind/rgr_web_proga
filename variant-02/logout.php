<?php
require __DIR__ . '/config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail(405, 'Только POST');
checkCsrf($_POST['csrf'] ?? null);
$_SESSION = [];
session_destroy();
go('login.php');
