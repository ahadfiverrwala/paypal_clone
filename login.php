<?php
// Start output buffering
ob_start();

require_once "includes/auth.php";

// Redirect if already logged in
redirect_if_logged_in();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    
    // Validation
    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {
        // Verify login
        $user = verify_login($email, $password);
        if ($user) {
            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            
            // Redirect to dashboard
            ob_end_clean(); // Clear any output
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In - PayPal Clone</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <h2><a href="index.php" style="text-decoration: none; color: #003087;">PayPal Clone</a></h2>
            </div>
            <div class="nav-actions">
                <a href="signup.php" class="btn btn-outline">Sign Up</a>
            </div>
        </div>
    </nav>

    <div class="container" style="margin-top: 120px;">
        <form method="post" class="login-form">
            <h2>Welcome Back</h2>
            <p style="text-align: center; color: #6b7280; margin-bottom: 2rem;">Log in to your account</p>
            
            <?php if ($error): ?>
                <div class="message error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Log In</button>
            
            <p style="text-align: center; margin-top: 1rem;">
                Don't have an account? <a href="signup.php">Sign Up</a>
            </p>
        </form>
    </div>

    <style>
        .login-form {
            max-width: 400px;
            margin: 0 auto;
            background: #ffffff;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #2c2e35;
        }
        
        .login-form h2 {
            text-align: center;
            margin-bottom: 0.5rem;
            color: #2c2e35;
            font-weight: 600;
        }
    </style>
</body>
</html> 