<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Database Connection Test</h1>";

// Test database connection
require_once "includes/db.php";

if ($conn) {
    echo "<p style='color: green;'>✅ Database connection successful!</p>";
    
    // Check if tables exist
    $result = $conn->query("SHOW TABLES");
    if ($result) {
        echo "<h2>Tables in database:</h2>";
        echo "<ul>";
        while ($row = $result->fetch_array()) {
            echo "<li>" . $row[0] . "</li>";
        }
        echo "</ul>";
    }
    
    // Check users table structure
    $result = $conn->query("DESCRIBE users");
    if ($result) {
        echo "<h2>Users table structure:</h2>";
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['Field'] . "</td>";
            echo "<td>" . $row['Type'] . "</td>";
            echo "<td>" . $row['Null'] . "</td>";
            echo "<td>" . $row['Key'] . "</td>";
            echo "<td>" . $row['Default'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // Check if there are any users
    $result = $conn->query("SELECT COUNT(*) as count FROM users");
    if ($result) {
        $row = $result->fetch_assoc();
        echo "<h2>Users in database: " . $row['count'] . "</h2>";
        
        if ($row['count'] > 0) {
            $users = $conn->query("SELECT id, name, email, balance FROM users LIMIT 5");
            echo "<h3>Sample users:</h3>";
            echo "<table border='1' style='border-collapse: collapse;'>";
            echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Balance</th></tr>";
            while ($user = $users->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $user['id'] . "</td>";
                echo "<td>" . $user['name'] . "</td>";
                echo "<td>" . $user['email'] . "</td>";
                echo "<td>$" . $user['balance'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
    }
    
} else {
    echo "<p style='color: red;'>❌ Database connection failed!</p>";
}

echo "<hr>";
echo "<h2>PHP Info:</h2>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>Session Status: " . (session_status() == PHP_SESSION_ACTIVE ? "Active" : "Not Active") . "</p>";
?> 