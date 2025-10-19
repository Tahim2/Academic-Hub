<?php

try {
    // Connect to MySQL database
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=student_hub', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Connected to MySQL database successfully.\n\n";
    
    // Define fake user emails to remove (keeping only Mir Faiyaz Hossain)
    $fakeEmails = [
        'john.smith@diu.edu.bd',
        'sarah.johnson@diu.edu.bd', 
        'michael.brown@diu.edu.bd'
    ];
    
    echo "Looking for fake faculty users to remove...\n";
    
    // First, show which users will be removed
    $stmt = $pdo->prepare("SELECT id, name, email, role FROM users WHERE email IN (?, ?, ?)");
    $stmt->execute($fakeEmails);
    $fakeUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($fakeUsers) > 0) {
        echo "Found " . count($fakeUsers) . " fake users to remove:\n";
        
        foreach ($fakeUsers as $user) {
            echo "- " . $user['name'] . " (" . $user['email'] . ")\n";
        }
        
        // Delete fake users
        $stmt = $pdo->prepare("DELETE FROM users WHERE email IN (?, ?, ?)");
        $stmt->execute($fakeEmails);
        
        $deletedCount = $stmt->rowCount();
        echo "\nDeleted $deletedCount fake faculty users.\n";
    } else {
        echo "No fake users found.\n";
    }
    
    // Show remaining faculty users
    echo "\nRemaining faculty users after cleanup:\n";
    echo "=====================================\n";
    $stmt = $pdo->prepare("SELECT id, name, email, role FROM users WHERE role = 'faculty'");
    $stmt->execute();
    $remainingFaculty = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($remainingFaculty) > 0) {
        foreach ($remainingFaculty as $faculty) {
            echo "- " . $faculty['name'] . " (" . $faculty['email'] . ")\n";
        }
    } else {
        echo "No faculty users remaining.\n";
    }
    
    echo "\nTotal faculty count: " . count($remainingFaculty) . "\n";
    echo "Cleanup completed successfully!\n";
    
    echo "\nNow only authentic faculty users remain in the database.\n";
    
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage() . "\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

?>
