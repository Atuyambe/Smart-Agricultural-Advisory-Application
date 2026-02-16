<?php
// includes/db.php

// In a real production environment, these would be in a .env file or similar
define('DB_TYPE', 'sqlite');

if (DB_TYPE === 'sqlite') {
    $db_path = __DIR__ . '/../kyera_farm.db';
    $dsn = "sqlite:" . $db_path;
    $user = null;
    $pass = null;
} else {
    // MySQL configuration example
    $dsn = "mysql:host=localhost;dbname=kyera_farm;charset=utf8mb4";
    $user = "root";
    $pass = "";
}

try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // In production, don't show the full error
    die("Database connection failed: " . $e->getMessage());
}
