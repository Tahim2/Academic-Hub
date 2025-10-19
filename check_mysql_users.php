<?php

try {
    // Connect to MySQL database using settings from .env
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=student_hub', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Connected to MySQL database successfully.\n\n";
    
    // Check all users in database
    $stmt = $pdo->prepare("SELECT id, name, email, role, created_at FROM users ORDER BY role, name");
    $stmt->execute();
    $allUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "All users in database (" . count($allUsers) . " total):\n";
    echo "========================================\n";
    
    if (count($allUsers) > 0) {
        foreach ($allUsers as $user) {
            echo "ID: " . $user['id'] . "\n";
            echo "Name: " . $user['name'] . "\n";
            echo "Email: " . $user['email'] . "\n";
            echo "Role: " . ($user['role'] ?? 'null') . "\n";
            echo "Created: " . $user['created_at'] . "\n";
            echo "----------------------------------------\n";
        }
    } else {
        echo "No users found in database.\n";
    }
    
    // Check specific faculty role
    echo "\nFaculty users only:\n";
    echo "==================\n";
    $stmt = $pdo->prepare("SELECT * FROM users WHERE role = 'faculty'");
    $stmt->execute();
    $facultyUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($facultyUsers) > 0) {
        foreach ($facultyUsers as $faculty) {
            echo "- " . $faculty['name'] . " (" . $faculty['email'] . ")\n";
        }
    } else {
        echo "No faculty users found.\n";
    }
    
    // Look for the authentic user you want to keep
    echo "\nSearching for users with names containing 'mir', 'faiyaz', or 'hossen':\n";
    echo "====================================================================\n";
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE LOWER(name) LIKE '%mir%' OR LOWER(name) LIKE '%faiyaz%' OR LOWER(name) LIKE '%hossen%'");
    $stmt->execute();
    $matchingUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($matchingUsers) > 0) {
        foreach ($matchingUsers as $user) {
            echo "- " . $user['name'] . " (" . $user['email'] . ") - Role: " . ($user['role'] ?? 'null') . "\n";
        }
    } else {
        echo "No users found matching those names.\n";
    }
    
} catch (PDOException $e) {
    echo "Database connection failed: " . $e->getMessage() . "\n";
    echo "Make sure XAMPP MySQL is running and the 'student_hub' database exists.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

?>
