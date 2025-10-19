<?php

$pdo = new PDO('sqlite:database/database.sqlite');
$newHash = password_hash('student123', PASSWORD_DEFAULT);
$stmt = $pdo->prepare('UPDATE users SET password = ? WHERE email = ?');
$result = $stmt->execute([$newHash, 'fayaz15-5089@diu.edu.bd']);
echo 'Updated second user password: ' . ($result ? 'SUCCESS' : 'FAILED') . PHP_EOL;

echo "\nBoth test users now have correct passwords:\n";
echo "1. habiby15-4750@diu.edu.bd / student123\n";
echo "2. fayaz15-5089@diu.edu.bd / student123\n";

?>
