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
    $amount = floatval($_POST["amount"]);
    
    // Validation
    if ($amount <= 0) {
        $error = "Please enter a valid amount greater than $0.";
    } elseif ($amount > 10000) {
        $error = "Maximum amount allowed is $10,000 per transaction.";
    } else {
        // Add funds to wallet
        if (update_balance($_SESSION['user_id'], $amount)) {
            $success = "Successfully added $" . number_format($amount, 2) . " to your wallet!";
            // Refresh balance
            $balance = get_balance($_SESSION['user_id']);
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wallet - PayPal Clone</title>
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
                <a href="wallet.php" class="active">Wallet</a>
                <a href="send_money.php">Send Money</a>
                <a href="transactions.php">Transactions</a>
            </div>
            <div class="nav-actions">
                <span style="color: #003087; font-weight: 500;">Welcome, <?php echo htmlspecialchars($user['name']); ?></span>
                <a href="logout.php" class="btn btn-outline">Logout</a>
            </div>
        </div>
    </nav>

    <div class="wallet-page">
        <div class="container">
            <!-- Current Balance -->
            <div class="balance-card">
                <h1>Your Wallet</h1>
                <div class="current-balance">
                    <span class="balance-label">Current Balance</span>
                    <span class="balance-amount">$<?php echo number_format($balance, 2); ?></span>
                </div>
            </div>

            <!-- Add Funds Form -->
            <div class="add-funds-card">
                <h2>Add Money to Your Wallet</h2>
                
                <?php if ($error): ?>
                    <div class="message error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="message success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                
                <form method="post" class="add-funds-form">
                    <div class="form-group">
                        <label for="amount">Amount to Add</label>
                        <div class="amount-input">
                            <span class="currency-symbol">$</span>
                            <input type="number" id="amount" name="amount" step="0.01" min="0.01" max="10000" placeholder="0.00" required>
                        </div>
                        <small>Enter an amount between $0.01 and $10,000</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Add Funds</button>
                </form>
            </div>

            <!-- Quick Amount Buttons -->
            <div class="quick-amounts">
                <h3>Quick Add</h3>
                <div class="amount-buttons">
                    <button class="amount-btn" data-amount="10">$10</button>
                    <button class="amount-btn" data-amount="25">$25</button>
                    <button class="amount-btn" data-amount="50">$50</button>
                    <button class="amount-btn" data-amount="100">$100</button>
                    <button class="amount-btn" data-amount="250">$250</button>
                    <button class="amount-btn" data-amount="500">$500</button>
                </div>
            </div>

            <!-- Back to Dashboard -->
            <div class="back-link">
                <a href="dashboard.php" class="btn btn-outline">← Back to Dashboard</a>
            </div>
        </div>
    </div>

    <style>
        .wallet-page {
            padding: 120px 0 80px;
            background: #f8fafc;
            min-height: 100vh;
        }
        
        .balance-card {
            background: linear-gradient(135deg, #003087 0%, #005ea6 100%);
            color: #ffffff;
            padding: 3rem 2rem;
            border-radius: 16px;
            text-align: center;
            margin-bottom: 2rem;
            box-shadow: 0 8px 30px rgba(0, 48, 135, 0.3);
        }
        
        .balance-card h1 {
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }
        
        .current-balance {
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
            font-size: 3rem;
            font-weight: 700;
        }
        
        .add-funds-card {
            background: #ffffff;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .add-funds-card h2 {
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
        
        .quick-amounts {
            background: #ffffff;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
            max-width: 500px;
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
        
        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }
            
            .balance-amount {
                font-size: 2.5rem;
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