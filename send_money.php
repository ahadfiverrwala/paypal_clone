<?php
require_once "includes/auth.php";

// Require login
require_login();

// Get user data
$user = get_user($_SESSION['user_id']);
$balance = get_balance($_SESSION['user_id']);

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $recipient_email = trim($_POST["recipient_email"]);
    $amount = floatval($_POST["amount"]);
    $message = trim($_POST["message"]);
    
    // Validation
    if (empty($recipient_email) || empty($amount)) {
        $error = "Please fill in all required fields.";
    } elseif (!filter_var($recipient_email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif ($amount <= 0) {
        $error = "Please enter a valid amount greater than $0.";
    } elseif ($amount > $balance) {
        $error = "Insufficient funds. Your balance is $" . number_format($balance, 2) . ".";
    } elseif ($recipient_email === $user['email']) {
        $error = "You cannot send money to yourself.";
    } else {
        // Check if recipient exists
        $recipient = get_user_by_email($recipient_email);
        if (!$recipient) {
            $error = "Recipient not found. Please check the email address.";
        } else {
            // Start transaction
            global $conn;
            $conn->begin_transaction();
            
            try {
                // Deduct from sender
                $stmt = $conn->prepare("UPDATE users SET balance = balance - ? WHERE id = ?");
                $stmt->bind_param("di", $amount, $_SESSION['user_id']);
                $stmt->execute();
                
                // Add to recipient
                $stmt = $conn->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
                $stmt->bind_param("di", $amount, $recipient['id']);
                $stmt->execute();
                
                // Create transaction record
                create_transaction($_SESSION['user_id'], $recipient['id'], $amount);
                
                // Commit transaction
                $conn->commit();
                
                $success = "Successfully sent $" . number_format($amount, 2) . " to " . htmlspecialchars($recipient['name']) . "!";
                
                // Refresh balance
                $balance = get_balance($_SESSION['user_id']);
                
            } catch (Exception $e) {
                // Rollback transaction
                $conn->rollback();
                $error = "Transaction failed. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Money - PayPal Clone</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <h2>PayPal Clone</h2>
            </div>
            <div class="nav-menu">
                <a href="dashboard.php">Dashboard</a>
                <a href="wallet.php">Wallet</a>
                <a href="send_money.php" class="active">Send Money</a>
                <a href="transactions.php">Transactions</a>
            </div>
            <div class="nav-actions">
                <span style="color: #003087; font-weight: 500;">Welcome, <?php echo htmlspecialchars($user['name']); ?></span>
                <a href="logout.php" class="btn btn-outline">Logout</a>
            </div>
        </div>
    </nav>

    <div class="send-money-page">
        <div class="container">
            <!-- Current Balance -->
            <div class="balance-info">
                <h1>Send Money</h1>
                <div class="balance-display">
                    <span class="balance-label">Available Balance:</span>
                    <span class="balance-amount">$<?php echo number_format($balance, 2); ?></span>
                </div>
            </div>

            <!-- Send Money Form -->
            <div class="send-money-card">
                <h2>Send Money to Friends</h2>
                
                <?php if ($error): ?>
                    <div class="message error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="message success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                
                <form method="post" class="send-money-form">
                    <div class="form-group">
                        <label for="recipient_email">Recipient Email *</label>
                        <input type="email" id="recipient_email" name="recipient_email" value="<?php echo isset($_POST['recipient_email']) ? htmlspecialchars($_POST['recipient_email']) : ''; ?>" placeholder="friend@example.com" required>
                        <small>Enter the email address of the person you want to send money to</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="amount">Amount *</label>
                        <div class="amount-input">
                            <span class="currency-symbol">$</span>
                            <input type="number" id="amount" name="amount" step="0.01" min="0.01" max="<?php echo $balance; ?>" placeholder="0.00" value="<?php echo isset($_POST['amount']) ? htmlspecialchars($_POST['amount']) : ''; ?>" required>
                        </div>
                        <small>Maximum amount: $<?php echo number_format($balance, 2); ?></small>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message (Optional)</label>
                        <textarea id="message" name="message" placeholder="Add a personal message..." rows="3"><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" <?php echo $balance <= 0 ? 'disabled' : ''; ?>>
                        <?php echo $balance <= 0 ? 'Insufficient Funds' : 'Send Money'; ?>
                    </button>
                </form>
            </div>

            <!-- Quick Amount Buttons -->
            <div class="quick-amounts">
                <h3>Quick Amount</h3>
                <div class="amount-buttons">
                    <button class="amount-btn" data-amount="5">$5</button>
                    <button class="amount-btn" data-amount="10">$10</button>
                    <button class="amount-btn" data-amount="25">$25</button>
                    <button class="amount-btn" data-amount="50">$50</button>
                    <button class="amount-btn" data-amount="100">$100</button>
                </div>
            </div>

            <!-- Back to Dashboard -->
            <div class="back-link">
                <a href="dashboard.php" class="btn btn-outline">← Back to Dashboard</a>
            </div>
        </div>
    </div>

    <style>
        .send-money-page {
            padding: 120px 0 80px;
            background: #f8fafc;
            min-height: 100vh;
        }
        
        .balance-info {
            background: linear-gradient(135deg, #003087 0%, #005ea6 100%);
            color: #ffffff;
            padding: 2rem;
            border-radius: 16px;
            text-align: center;
            margin-bottom: 2rem;
            box-shadow: 0 8px 30px rgba(0, 48, 135, 0.3);
        }
        
        .balance-info h1 {
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }
        
        .balance-display {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .balance-label {
            font-size: 1rem;
            opacity: 0.9;
            margin-bottom: 0.5rem;
        }
        
        .balance-amount {
            font-size: 2rem;
            font-weight: 700;
        }
        
        .send-money-card {
            background: #ffffff;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .send-money-card h2 {
            text-align: center;
            margin-bottom: 2rem;
            color: #2c2e35;
            font-weight: 600;
        }
        
        .amount-input {
            position: relative;
            display: flex;
            align-items: center;
        }
        
        .currency-symbol {
            position: absolute;
            left: 16px;
            color: #6b7280;
            font-weight: 500;
            z-index: 1;
        }
        
        .amount-input input {
            padding-left: 2.5rem;
            font-size: 1.25rem;
            font-weight: 500;
        }
        
        textarea {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 16px;
            font-family: inherit;
            resize: vertical;
            transition: border-color 0.3s ease;
        }
        
        textarea:focus {
            outline: none;
            border-color: #003087;
        }
        
        .quick-amounts {
            background: #ffffff;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .quick-amounts h3 {
            text-align: center;
            margin-bottom: 1.5rem;
            color: #2c2e35;
            font-weight: 600;
        }
        
        .amount-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(80px, 1fr));
            gap: 1rem;
        }
        
        .amount-btn {
            padding: 1rem;
            border: 2px solid #e5e7eb;
            background: #ffffff;
            border-radius: 8px;
            font-weight: 600;
            color: #2c2e35;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .amount-btn:hover {
            border-color: #003087;
            background: #f8fafc;
        }
        
        .back-link {
            text-align: center;
            margin-top: 2rem;
        }
        
        button:disabled {
            background: #9ca3af !important;
            cursor: not-allowed;
            opacity: 0.6;
        }
        
        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }
            
            .balance-amount {
                font-size: 1.75rem;
            }
            
            .amount-buttons {
                grid-template-columns: repeat(3, 1fr);
            }
        }
    </style>

    <script>
        // Quick amount buttons functionality
        document.querySelectorAll('.amount-btn').forEach(button => {
            button.addEventListener('click', function() {
                const amount = this.getAttribute('data-amount');
                document.getElementById('amount').value = amount;
            });
        });
    </script>
</body>
</html> 