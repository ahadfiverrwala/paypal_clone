<?php
// Start output buffering to prevent header issues
ob_start();

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once "db.php";

// Check if user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// Get user data by ID
function get_user($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Get user by email
function get_user_by_email($email) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Create new user
function create_user($name, $email, $password) {
    global $conn;
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $hashed_password);
    return $stmt->execute();
}

// Verify user login
function verify_login($email, $password) {
    $user = get_user_by_email($email);
    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    return false;
}

// Update user balance
function update_balance($user_id, $amount) {
    global $conn;
    $stmt = $conn->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
    $stmt->bind_param("di", $amount, $user_id);
    return $stmt->execute();
}

// Get user balance
function get_balance($user_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT balance FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['balance'];
}

// Create transaction
function create_transaction($sender_id, $receiver_id, $amount) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO transactions (sender_id, receiver_id, amount) VALUES (?, ?, ?)");
    $stmt->bind_param("iid", $sender_id, $receiver_id, $amount);
    return $stmt->execute();
}

// Get user transactions
function get_user_transactions($user_id) {
    global $conn;
    $stmt = $conn->prepare("
        SELECT t.*, 
               u1.name as sender_name, u1.email as sender_email,
               u2.name as receiver_name, u2.email as receiver_email
        FROM transactions t
        JOIN users u1 ON t.sender_id = u1.id
        JOIN users u2 ON t.receiver_id = u2.id
        WHERE t.sender_id = ? OR t.receiver_id = ?
        ORDER BY t.created_at DESC
    ");
    $stmt->bind_param("ii", $user_id, $user_id);
    $stmt->execute();
    return $stmt->get_result();
}

// Redirect if not logged in
function require_login() {
    if (!is_logged_in()) {
        ob_end_clean(); // Clear any output
        header("Location: login.php");
        exit();
    }
}

// Redirect if already logged in
function redirect_if_logged_in() {
    if (is_logged_in()) {
        ob_end_clean(); // Clear any output
        header("Location: dashboard.php");
        exit();
    }
}
?> 