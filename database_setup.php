<?php

// Direct database setup script
try {
    // Connect to SQLite database
    $dbPath = __DIR__ . '/database/database.sqlite';
    $pdo = new PDO("sqlite:$dbPath");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create departments table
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
        ('Electrical & Electronic Engineering', 'EEE', 'Electrical and Electronic Engineering Department'),
        ('Business Administration', 'BBA', 'Business Administration Department'),
        ('English', 'ENG', 'English Department'),
        ('Law', 'LAW', 'Law Department')");
    
    // Create users table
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
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (department_id) REFERENCES departments(id)
    )");
    
    echo "Database setup completed successfully!\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
