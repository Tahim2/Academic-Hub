<?php
// Test file to check Laravel loading through XAMPP
echo "<h1>Laravel Site Test</h1>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>Testing Laravel loading...</p>";

try {
    // Try loading Laravel
    require_once 'vendor/autoload.php';
    echo "<p style='color: green;'>✓ Composer autoload successful</p>";
    
    $app = require_once 'bootstrap/app.php';
    echo "<p style='color: green;'>✓ Laravel bootstrap successful</p>";
    
    // Try to get Laravel version
    $kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
    echo "<p style='color: green;'>✓ Laravel kernel loaded</p>";
    
    echo "<h2>Your site should work!</h2>";
    echo "<p><a href='public/index.php'>Try your Laravel site here</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
    echo "<p>This is the same PHP version issue we saw before.</p>";
    
    echo "<h2>Alternative: Your project files are safe!</h2>";
    echo "<p>All your work from the past month is here:</p>";
    echo "<ul>";
    echo "<li>Admin Dashboard: resources/views/dashboards/admin.blade.php</li>";
    echo "<li>Faculty Dashboard: resources/views/dashboards/faculty.blade.php</li>";
    echo "<li>Course Assignments: resources/views/admin/course-assignments/</li>";
    echo "<li>All Controllers: app/Http/Controllers/</li>";
    echo "<li>All Models: app/Models/</li>";
    echo "</ul>";
    
    echo "<h3>To fix the PHP version issue:</h3>";
    echo "<ol>";
    echo "<li>Download latest XAMPP (with PHP 8.2+) from <a href='https://www.apachefriends.org/'>Apache Friends</a></li>";
    echo "<li>Or use Laragon which includes PHP 8.2+</li>";
    echo "<li>Or use WAMP with PHP 8.2+</li>";
    echo "</ol>";
}
?>
