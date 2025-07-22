<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3307;dbname=student_hub', 'root', '');
    echo "✅ Connected to student_hub database successfully\n";
    
    $stmt = $pdo->query('SHOW TABLES');
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "📊 Tables found: " . count($tables) . "\n";
    
    foreach($tables as $table) {
        echo "- $table\n";
    }
    
    // Check users table specifically
    $stmt = $pdo->query('SELECT COUNT(*) as count FROM users');
    $userCount = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "\n👥 Total users in database: " . $userCount['count'] . "\n";
    
    // Check if our new columns exist
    $stmt = $pdo->query('DESCRIBE users');
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "\n📋 Users table columns:\n";
    foreach($columns as $column) {
        echo "- $column\n";
    }
    
} catch(Exception $e) {
    echo "❌ Connection failed: " . $e->getMessage() . "\n";
}
