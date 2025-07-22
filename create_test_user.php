<?php

require_once 'vendor/autoload.php';

use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Support\Facades\Hash;

// Initialize database connection
$capsule = new Capsule;
$capsule->addConnection([
    'driver' => 'sqlite',
    'database' => __DIR__ . '/database/database.sqlite',
    'prefix' => '',
]);
$capsule->setAsGlobal();
$capsule->bootEloquent();

try {
    // Create test user
    $pdo = new PDO("sqlite:" . __DIR__ . "/database/database.sqlite");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create users table if it doesn't exist
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        email TEXT UNIQUE NOT NULL,
        password TEXT NOT NULL,
        role TEXT NOT NULL,
        department_id INTEGER,
        profile_picture TEXT,
        email_verified_at DATETIME,
        remember_token TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Create departments table if it doesn't exist
    $pdo->exec("CREATE TABLE IF NOT EXISTS departments (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        code TEXT UNIQUE NOT NULL,
        description TEXT,
        head_of_department TEXT,
        is_active INTEGER DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Insert sample departments
    $pdo->exec("INSERT OR IGNORE INTO departments (name, code, description) VALUES 
        ('Computer Science & Engineering', 'CSE', 'Computer Science and Engineering Department'),
        ('Software Engineering', 'SWE', 'Software Engineering Department'),
        ('Business Administration', 'BBA', 'Business Administration Department'),
        ('English', 'ENG', 'English Department'),
        ('Multimedia & Creative Technology', 'MCT', 'Multimedia and Creative Technology Department')");
    
    // Insert test user
    $hashedPassword = password_hash('password123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT OR IGNORE INTO users (name, email, password, role, department_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute(['Test Student', 'test@diu.edu.bd', $hashedPassword, 'student', 1]);
    
    echo "Test user created successfully!\n";
    echo "Email: test@diu.edu.bd\n";
    echo "Password: password123\n";
    echo "Role: student\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
