<?php
// includes/db.php

// Database Configuration
// If using DDEV, it automatically sets the IS_DDEV_PROJECT environment variable.
$is_ddev = getenv('IS_DDEV_PROJECT') === 'true';

if ($is_ddev) {
    define('DB_TYPE', 'mysql');
    $dsn = "mysql:host=db;dbname=db;charset=utf8mb4";
    $user = "db";
    $pass = "db";
} else {
    // Default to SQLite for standalone testing, or switch to 'mysql'
    define('DB_TYPE', 'sqlite');

    if (DB_TYPE === 'sqlite') {
        $db_path = __DIR__ . '/../kyera_farm.db';
        $dsn = "sqlite:" . $db_path;
        $user = null;
        $pass = null;
    } else {
        // Standard MySQL configuration example
        $dsn = "mysql:host=localhost;dbname=kyera_farm;charset=utf8mb4";
        $user = "root";
        $pass = "";
    }
}

try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // In production, don't show the full error
    die("Database connection failed: " . $e->getMessage());
}
