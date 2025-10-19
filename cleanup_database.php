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
    
    echo "Connected to database successfully.\n";
    
    // Define fake user emails to remove
    $fakeEmails = [
        'john.smith@diu.edu.bd',
        'sarah.johnson@diu.edu.bd', 
        'michael.brown@diu.edu.bd'
    ];
    
    echo "Looking for fake faculty users to remove...\n";
    
    // First, check what users exist
    $stmt = $pdo->prepare("SELECT id, name, email, role FROM users WHERE email IN (?, ?, ?)");
    $stmt->execute($fakeEmails);
    $fakeUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($fakeUsers) > 0) {
        echo "Found " . count($fakeUsers) . " fake users:\n";
        
        foreach ($fakeUsers as $user) {
            echo "- " . $user['name'] . " (" . $user['email'] . ")\n";
        }
        
        // Delete fake users
        $stmt = $pdo->prepare("DELETE FROM users WHERE email IN (?, ?, ?)");
        $stmt->execute($fakeEmails);
        
        $deletedCount = $stmt->rowCount();
        echo "\nDeleted $deletedCount fake users.\n";
    } else {
        echo "No fake users found.\n";
    }
    
    // Show remaining faculty
    echo "\nRemaining faculty users:\n";
    $stmt = $pdo->prepare("SELECT id, name, email, role FROM users WHERE role = 'faculty'");
    $stmt->execute();
    $remainingFaculty = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($remainingFaculty as $faculty) {
        echo "- " . $faculty['name'] . " (" . $faculty['email'] . ")\n";
    }
    
    echo "\nTotal faculty count: " . count($remainingFaculty) . "\n";
    echo "Cleanup completed successfully!\n";
    
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage() . "\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

?>
