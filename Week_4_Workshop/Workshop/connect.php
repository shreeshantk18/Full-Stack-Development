<?php
$settings = require __DIR__ . '/config.php';
$pdo = new PDO(
    "mysql:host={$settings['host']};dbname={$settings['database']};charset=utf8mb4",
    $settings['username'],
    $settings['password'],
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
);
