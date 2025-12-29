<?php
$pdo = new PDO(
    'mysql:host=db;dbname=haysaf;charset=utf8mb4',
    getenv('DB_USER'),
    getenv('DB_PASSWORD'),
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]
);

echo 'DB OK';
