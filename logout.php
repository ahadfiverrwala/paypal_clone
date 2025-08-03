<?php
// Start output buffering
ob_start();

session_start();

// Destroy all session data
session_destroy();

// Redirect to login page
ob_end_clean(); // Clear any output
header("Location: login.php");
exit();
?> 