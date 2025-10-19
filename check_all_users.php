<?php

// Direct database connection
$databasePath = __DIR__ . '/database/database.sqlite';

if (!file_exists($databasePath)) {
    echo "Database file not found at: $databasePath\n";
    exit(1);
}

try {
    // Connect to SQLite database
    $pdo = new PDO('sqlite:' . $databasePath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Connected to database successfully.\n\n";
    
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
    
    // Check admin users
    echo "\nAdmin users:\n";
    echo "============\n";
    $stmt = $pdo->prepare("SELECT * FROM users WHERE role = 'admin'");
    $stmt->execute();
    $adminUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($adminUsers) > 0) {
        foreach ($adminUsers as $admin) {
            echo "- " . $admin['name'] . " (" . $admin['email'] . ")\n";
        }
    } else {
        echo "No admin users found.\n";
    }
    
    // Check students
    echo "\nStudent users:\n";
    echo "=============\n";
    $stmt = $pdo->prepare("SELECT * FROM users WHERE role = 'student'");
    $stmt->execute();
    $studentUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($studentUsers) > 0) {
        foreach ($studentUsers as $student) {
            echo "- " . $student['name'] . " (" . $student['email'] . ")\n";
        }
    } else {
        echo "No student users found.\n";
    }
    
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage() . "\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

?>
