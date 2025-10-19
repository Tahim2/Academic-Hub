<?php
echo "PHP is working!\n";
echo "Current directory: " . getcwd() . "\n";
echo "PHP version: " . phpversion() . "\n";

// Test if Laravel bootstrap works
try {
    require_once 'vendor/autoload.php';
    echo "Composer autoload: OK\n";
    
    $app = require_once 'bootstrap/app.php';
    echo "Laravel bootstrap: OK\n";
    
    // Test database connection
    $app->make('Illuminate\Contracts\Http\Kernel')->bootstrap();
    $pdo = DB::connection()->getPdo();
    echo "Database connection: OK\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
