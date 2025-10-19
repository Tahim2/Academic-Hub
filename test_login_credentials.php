<?php

require_once 'vendor/autoload.php';

// Test login credentials directly
use Illuminate\Support\Facades\Hash;

echo "Testing Login Credentials\n";
echo "========================\n\n";

// Check if database file exists
$dbPath = __DIR__ . '/database/database.sqlite';
$pdo = new PDO("sqlite:$dbPath");

// Get the test user
$testUser = $pdo->query("SELECT * FROM users WHERE email = 'habiby15-4750@diu.edu.bd'")->fetch(PDO::FETCH_ASSOC);

if ($testUser) {
    echo "Test user found:\n";
    echo "- Name: {$testUser['name']}\n";
    echo "- Email: {$testUser['email']}\n";
    echo "- Password hash: " . substr($testUser['password'], 0, 20) . "...\n\n";
    
    // Test password verification
    $testPassword = 'student123';
    
    // Laravel uses bcrypt, let's check if the hash verifies
    if (password_verify($testPassword, $testUser['password'])) {
        echo "✅ Password verification SUCCESSFUL\n";
        echo "The password 'student123' matches the stored hash.\n\n";
        
        echo "Login should work with:\n";
        echo "Email: habiby15-4750@diu.edu.bd\n";
        echo "Password: student123\n\n";
        
        echo "If login still fails, check:\n";
        echo "1. Browser console for JavaScript errors\n";
        echo "2. Laravel logs: storage/logs/laravel.log\n";
        echo "3. Network tab to see the actual login request\n";
        echo "4. CSRF token issues\n";
        
    } else {
        echo "❌ Password verification FAILED\n";
        echo "The stored password hash doesn't match 'student123'\n\n";
        
        // Let's create a new hash for testing
        $newHash = password_hash($testPassword, PASSWORD_DEFAULT);
        echo "New hash would be: " . substr($newHash, 0, 30) . "...\n\n";
        
        echo "Updating password hash in database...\n";
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
        $result = $stmt->execute([$newHash, 'habiby15-4750@diu.edu.bd']);
        
        if ($result) {
            echo "✅ Password hash updated successfully!\n";
            echo "Try logging in again with:\n";
            echo "Email: habiby15-4750@diu.edu.bd\n";
            echo "Password: student123\n";
        } else {
            echo "❌ Failed to update password hash\n";
        }
    }
} else {
    echo "❌ Test user not found\n";
}

?>
