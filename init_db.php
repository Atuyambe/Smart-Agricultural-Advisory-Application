<?php
/**
 * init_db.php - Database Initialization Script
 */
require_once 'includes/db.php';

try {
    // Read schema
    $sql = file_get_contents('schema.sql');

    // Simple adaptation for MySQL if needed
    if (DB_TYPE === 'mysql') {
        $sql = str_replace('INTEGER PRIMARY KEY', 'INTEGER PRIMARY KEY AUTO_INCREMENT', $sql);
    } else {
        $sql = str_replace('INTEGER PRIMARY KEY', 'INTEGER PRIMARY KEY AUTOINCREMENT', $sql);
    }

    // In most PDO drivers, exec() can run multiple statements separated by ;
    $pdo->exec($sql);
    echo "Tables created successfully.\n";

    // Seed initial data
    $farmers = [
        ['John Mugisha', '+256700000001', 'Bananas'],
        ['Alice Keza', '+256700000002', 'Maize'],
        ['Bob Tumwine', '+256700000003', 'Beans'],
        ['Kyera Farm Central', '+256700000000', 'All']
    ];

    $stmt = $pdo->prepare("INSERT INTO farmers (name, phone, crop_type) VALUES (?, ?, ?)");
    foreach ($farmers as $farmer) {
        $stmt->execute($farmer);
    }
    echo "Initial farmer data seeded successfully.\n";

} catch (Exception $e) {
    die("Initialization failed: " . $e->getMessage() . "\n");
}
