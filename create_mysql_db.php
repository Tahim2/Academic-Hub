<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306', 'root', '');
    $pdo->exec('CREATE DATABASE IF NOT EXISTS student_hub');
    echo 'Database "student_hub" created successfully!' . PHP_EOL;
} catch (Exception $e) {
    echo 'Error creating database: ' . $e->getMessage() . PHP_EOL;
    echo 'Make sure MySQL/XAMPP is running!' . PHP_EOL;
}
?>
