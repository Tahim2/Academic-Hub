<?php
// Simple PHP router for testing without Laravel dependencies
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get the requested URI
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = rtrim($uri, '/');

// Simple routing
switch($uri) {
    case '':
    case '/':
        echo "<h1>Student Hub - Simple Server</h1>";
        echo "<p>PHP Version: " . phpversion() . "</p>";
        echo "<p>Current Directory: " . getcwd() . "</p>";
        echo "<h2>Available Test Pages:</h2>";
        echo "<ul>";
        echo "<li><a href='/admin/dashboard'>Admin Dashboard Test</a></li>";
        echo "<li><a href='/admin/course-assignments'>Course Assignments Test</a></li>";
        echo "<li><a href='/faculty/dashboard'>Faculty Dashboard Test</a></li>";
        echo "<li><a href='/test-database'>Database Connection Test</a></li>";
        echo "</ul>";
        break;
        
    case '/admin/dashboard':
        echo "<h1>Admin Dashboard</h1>";
        echo "<p>This would be your admin dashboard page.</p>";
        echo "<p>The sidebar consistency issue was related to the admin layout not showing the sidebar by default.</p>";
        echo "<a href='/'>← Back to Home</a>";
        break;
        
    case '/admin/course-assignments':
        echo "<h1>Course Assignments</h1>";
        echo "<p>This would be your course assignments management page.</p>";
        echo "<a href='/'>← Back to Home</a>";
        break;
        
    case '/faculty/dashboard':
        echo "<h1>Faculty Dashboard</h1>";
        echo "<p>This would be your faculty dashboard with proper sidebar.</p>";
        echo "<a href='/'>← Back to Home</a>";
        break;
        
    case '/test-database':
        echo "<h1>Database Connection Test</h1>";
        try {
            // Try to connect to database without Laravel
            $host = 'localhost';
            $dbname = 'student_hub'; // Adjust if different
            $username = 'root';
            $password = ''; // Adjust if different
            
            $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
            echo "<p style='color: green;'>✓ Database connection successful!</p>";
            
            // Test query
            $stmt = $pdo->query("SHOW TABLES");
            $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
            echo "<p>Found " . count($tables) . " tables in database.</p>";
            echo "<ul>";
            foreach($tables as $table) {
                echo "<li>$table</li>";
            }
            echo "</ul>";
            
        } catch(PDOException $e) {
            echo "<p style='color: red;'>✗ Database connection failed: " . $e->getMessage() . "</p>";
        }
        echo "<a href='/'>← Back to Home</a>";
        break;
        
    default:
        http_response_code(404);
        echo "<h1>404 - Page Not Found</h1>";
        echo "<p>The page '$uri' was not found.</p>";
        echo "<a href='/'>← Back to Home</a>";
        break;
}
?>
