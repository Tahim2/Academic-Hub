<?php

echo "Deep Database Check\n";
echo "==================\n\n";

// Check database file
$dbPath = __DIR__ . '/database/database.sqlite';
if (!file_exists($dbPath)) {
    echo "❌ Database file not found!\n";
    exit(1);
}

echo "✓ Database file exists: " . filesize($dbPath) . " bytes\n\n";

$pdo = new PDO("sqlite:$dbPath");

// Get all users with full details
echo "ALL USERS IN DATABASE:\n";
echo "=====================\n";
$users = $pdo->query("SELECT * FROM users")->fetchAll(PDO::FETCH_ASSOC);

foreach ($users as $user) {
    echo "User ID: {$user['id']}\n";
    echo "Name: {$user['name']}\n";
    echo "Email: {$user['email']}\n";
    echo "Role: " . ($user['role'] ?? 'NULL') . "\n";
    echo "Password hash: " . substr($user['password'], 0, 30) . "...\n";
    echo "Created: " . ($user['created_at'] ?? 'NULL') . "\n";
    echo "Updated: " . ($user['updated_at'] ?? 'NULL') . "\n";
    
    // Test password verification
    if (password_verify('student123', $user['password'])) {
        echo "✅ Password 'student123' WORKS for this user\n";
    } else {
        echo "❌ Password 'student123' does NOT work for this user\n";
    }
    echo "---\n";
}

echo "\nTesting specific credentials:\n";
$testUser = $pdo->query("SELECT * FROM users WHERE email = 'habiby15-4750@diu.edu.bd'")->fetch(PDO::FETCH_ASSOC);

if ($testUser) {
    echo "✓ Found user: habiby15-4750@diu.edu.bd\n";
    echo "Password hash: " . $testUser['password'] . "\n";
    
    // Multiple password tests
    $passwords = ['student123', 'Student123', 'password', '123456'];
    foreach ($passwords as $pass) {
        if (password_verify($pass, $testUser['password'])) {
            echo "✅ Password '{$pass}' works!\n";
        } else {
            echo "❌ Password '{$pass}' failed\n";
        }
    }
} else {
    echo "❌ User habiby15-4750@diu.edu.bd not found\n";
}

// Check Laravel configuration
echo "\nLaravel Auth Configuration:\n";
echo "==========================\n";

// Check if there's a config cache issue
if (file_exists('bootstrap/cache/config.php')) {
    echo "⚠️  Config cache exists - this might cause issues\n";
    echo "Run: php artisan config:clear\n";
} else {
    echo "✓ No config cache found\n";
}

?>
