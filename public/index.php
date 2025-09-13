<?php

// Simple test page to verify Docker is working
echo "<h1>🚀 Vector Search Application</h1>";
echo "<h2>Docker is working! 🐳</h2>";
echo "<p>Your Laravel application is now running on Docker!</p>";
echo "<p>Time: " . date('Y-m-d H:i:s') . "</p>";
echo "<p>PHP Version: " . phpversion() . "</p>";

// Test database connection
try {
    $pdo = new PDO('mysql:host=mysql;dbname=vector_search', 'vector_search', 'root');
    echo "<p>✅ Database connection successful!</p>";
} catch (PDOException $e) {
    echo "<p>❌ Database connection failed: " . $e->getMessage() . "</p>";
}

// Test Redis connection
try {
    $redis = new Redis();
    $redis->connect('redis', 6379);
    echo "<p>✅ Redis connection successful!</p>";
} catch (Exception $e) {
    echo "<p>❌ Redis connection failed: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h3>Available Services:</h3>";
echo "<ul>";
echo "<li>Web Server: <a href='http://localhost:8080'>http://localhost:8080</a></li>";
echo "<li>MySQL: localhost:3306</li>";
echo "<li>Redis: localhost:6379</li>";
echo "</ul>";
?>
