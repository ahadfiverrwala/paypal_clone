<?php
// Database configuration
$host = "localhost";
$username = "ux7p426rgegze";
$password = "d14cdc)L61_$";
$database = "dbtkhelfxpfcep";

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8
$conn->set_charset("utf8");
?> 