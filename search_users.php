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
    
    // Search for users with names containing "mir", "faiyaz", "hossen" (case insensitive)
    echo "Searching for users with names containing 'mir', 'faiyaz', or 'hossen':\n";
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
    
    // Check if there are any users with null or empty roles that should be faculty
    echo "\nUsers with null or empty roles:\n";
    echo "==============================\n";
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE role IS NULL OR role = ''");
    $stmt->execute();
    $nullRoleUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($nullRoleUsers) > 0) {
        foreach ($nullRoleUsers as $user) {
            echo "- " . $user['name'] . " (" . $user['email'] . ")\n";
        }
    } else {
        echo "No users with null/empty roles found.\n";
    }
    
    // Show table structure to understand the schema
    echo "\nUsers table structure:\n";
    echo "=====================\n";
    
    $stmt = $pdo->prepare("PRAGMA table_info(users)");
    $stmt->execute();
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($columns as $column) {
        echo "- " . $column['name'] . " (" . $column['type'] . ")" . 
             ($column['notnull'] ? " NOT NULL" : "") . 
             ($column['dflt_value'] ? " DEFAULT " . $column['dflt_value'] : "") . "\n";
    }
    
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage() . "\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

?>
