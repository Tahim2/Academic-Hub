<?php

echo "Checking Login System\n";
echo "====================\n\n";

// Check if database file exists
$dbPath = __DIR__ . '/database/database.sqlite';
if (!file_exists($dbPath)) {
    echo "❌ Database file not found at: $dbPath\n";
    exit(1);
}

// Open database
$pdo = new PDO("sqlite:$dbPath");

// Check if users table exists
$tables = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' ORDER BY name")->fetchAll(PDO::FETCH_COLUMN);

echo "Database tables:\n";
foreach ($tables as $table) {
    echo "- $table\n";
}
echo "\n";

if (in_array('users', $tables)) {
    echo "✓ users table exists\n";
    
    // Count users
    $userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    echo "- Total users: $userCount\n\n";
    
    if ($userCount > 0) {
        echo "User accounts:\n";
        $users = $pdo->query("SELECT id, name, email, role, created_at FROM users ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($users as $user) {
            echo "- ID: {$user['id']}, Name: {$user['name']}, Email: {$user['email']}, Role: {$user['role']}\n";
        }
        echo "\n";
        
        echo "Test Login Credentials:\n";
        echo "Email: habiby15-4750@diu.edu.bd\n";
        echo "Password: student123\n\n";
        
        // Check if this specific user exists
        $testUser = $pdo->query("SELECT * FROM users WHERE email = 'habiby15-4750@diu.edu.bd'")->fetch(PDO::FETCH_ASSOC);
        if ($testUser) {
            echo "✓ Test user exists:\n";
            echo "  - Name: {$testUser['name']}\n";
            echo "  - Email: {$testUser['email']}\n";
            echo "  - Role: {$testUser['role']}\n";
            echo "  - Password hash exists: " . (empty($testUser['password']) ? '❌ NO' : '✓ YES') . "\n";
        } else {
            echo "❌ Test user 'habiby15-4750@diu.edu.bd' not found\n";
        }
    } else {
        echo "❌ No users found in database\n";
        echo "\nRun this to create test users:\n";
        echo "php create_test_users.php\n";
    }
} else {
    echo "❌ users table does NOT exist\n";
    echo "\nDatabase needs to be migrated properly.\n";
}

?>
