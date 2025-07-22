<?php
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Database Configuration:\n";
echo "Host: " . config('database.connections.mysql.host') . "\n";
echo "Port: " . config('database.connections.mysql.port') . "\n";
echo "Database: " . config('database.connections.mysql.database') . "\n";
echo "Username: " . config('database.connections.mysql.username') . "\n";

echo "\nTables in database:\n";
$tables = DB::select('SHOW TABLES');
foreach ($tables as $table) {
    $tableName = array_values((array)$table)[0];
    echo "- {$tableName}\n";
}

echo "\nChecking 'courses' table:\n";
try {
    $courseCount = DB::table('courses')->count();
    echo "Records in 'courses' table: {$courseCount}\n";
} catch (Exception $e) {
    echo "Error accessing 'courses' table: " . $e->getMessage() . "\n";
}

echo "\nChecking 'comprehensive_courses' table:\n";
try {
    $comprehensiveCount = DB::table('comprehensive_courses')->count();
    echo "Records in 'comprehensive_courses' table: {$comprehensiveCount}\n";
} catch (Exception $e) {
    echo "Error accessing 'comprehensive_courses' table: " . $e->getMessage() . "\n";
}

echo "\nTable structures:\n";
echo "Courses table structure:\n";
$coursesColumns = DB::select('DESCRIBE courses');
foreach ($coursesColumns as $column) {
    echo "- {$column->Field} ({$column->Type})\n";
}

echo "\nComprehensive_courses table structure:\n";
$comprehensiveColumns = DB::select('DESCRIBE comprehensive_courses');
foreach ($comprehensiveColumns as $column) {
    echo "- {$column->Field} ({$column->Type})\n";
}
