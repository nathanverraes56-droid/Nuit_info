<?php
$pdo = new PDO(
    'mysql:host=database;dbname=les-defaillants;charset=utf8mb4',
    'les-defaillants',
    '7021FTTi3Vl4',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);