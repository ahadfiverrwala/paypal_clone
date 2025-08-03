<?php
// Start output buffering
ob_start();

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "includes/auth.php";

// Require login
require_login();

// Get user data
$user = get_user($_SESSION['user_id']);
$balance = get_balance($_SESSION['user_id']);

// Get recent transactions (last 5)
$transactions = get_user_transactions($_SESSION['user_id']);
$recent_transactions = [];
$count = 0;
while ($row = $transactions->fetch_assoc() && $count < 5) {
    $recent_transactions[] = $row;
    $count++;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - PayPal Clone</title>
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
                <a href="dashboard.php" class="active">Dashboard</a>
                <a href="wallet.php">Wallet</a>
                <a href="send_money.php">Send Money</a>
                <a href="transactions.php">Transactions</a>
            </div>
            <div class="nav-actions">
                <span style="color: #003087; font-weight: 500;">Welcome, <?php echo htmlspecialchars($user['name']); ?></span>
                <a href="logout.php" class="btn btn-outline">Logout</a>
            </div>
        </div>
    </nav>

    <div class="dashboard">
        <div class="container">
            <!-- Balance Card -->
            <div class="dashboard-header">
                <h1>Your Balance</h1>
                <div class="balance">$<?php echo number_format($balance, 2); ?></div>
                <p>Available for sending and receiving money</p>
            </div>

            <!-- Quick Actions -->
            <div class="dashboard-actions">
                <a href="wallet.php" class="action-card">
                    <div class="action-icon">💰</div>
                    <h3>Add Money</h3>
                    <p>Add funds to your wallet</p>
                </a>
                <a href="send_money.php" class="action-card">
                    <div class="action-icon">📤</div>
                    <h3>Send Money</h3>
                    <p>Send money to friends</p>
                </a>
                <a href="transactions.php" class="action-card">
                    <div class="action-icon">📊</div>
                    <h3>Transaction History</h3>
                    <p>View all your transactions</p>
                </a>
            </div>

            <!-- Recent Transactions -->
            <div class="recent-transactions">
                <h2>Recent Transactions</h2>
                <?php if (empty($recent_transactions)): ?>
                    <div class="no-transactions">
                        <p>No transactions yet. Start by sending or receiving money!</p>
                    </div>
                <?php else: ?>
                    <div class="transactions-list">
                        <?php foreach ($recent_transactions as $transaction): ?>
                            <div class="transaction-item">
                                <div class="transaction-info">
                                    <div class="transaction-type">
                                        <?php if ($transaction['sender_id'] == $_SESSION['user_id']): ?>
                                            <span class="type-sent">Sent</span>
                                            <span class="recipient">to <?php echo htmlspecialchars($transaction['receiver_name']); ?></span>
                                        <?php else: ?>
                                            <span class="type-received">Received</span>
                                            <span class="sender">from <?php echo htmlspecialchars($transaction['sender_name']); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="transaction-date">
                                        <?php echo date('M j, Y', strtotime($transaction['created_at'])); ?>
                                    </div>
                                </div>
                                <div class="transaction-amount">
                                    <?php if ($transaction['sender_id'] == $_SESSION['user_id']): ?>
                                        <span class="amount-sent">-$<?php echo number_format($transaction['amount'], 2); ?></span>
                                    <?php else: ?>
                                        <span class="amount-received">+$<?php echo number_format($transaction['amount'], 2); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div style="text-align: center; margin-top: 2rem;">
                        <a href="transactions.php" class="btn btn-outline">View All Transactions</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <style>
        .dashboard {
            padding: 120px 0 80px;
            background: #f8fafc;
            min-height: 100vh;
        }
        
        .nav-menu a.active {
            color: #003087;
            font-weight: 600;
        }
        
        .action-card {
            background: #ffffff;
            padding: 2rem;
            border-radius: 12px;
            text-align: center;
            text-decoration: none;
            color: inherit;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .action-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }
        
        .action-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .action-card h3 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #2c2e35;
        }
        
        .action-card p {
            color: #6b7280;
            font-size: 0.875rem;
        }
        
        .recent-transactions {
            background: #ffffff;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-top: 2rem;
        }
        
        .recent-transactions h2 {
            margin-bottom: 1.5rem;
            color: #2c2e35;
            font-weight: 600;
        }
        
        .no-transactions {
            text-align: center;
            padding: 3rem;
            color: #6b7280;
        }
        
        .transaction-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .transaction-item:last-child {
            border-bottom: none;
        }
        
        .transaction-type {
            font-weight: 500;
            margin-bottom: 0.25rem;
        }
        
        .type-sent {
            color: #dc2626;
        }
        
        .type-received {
            color: #059669;
        }
        
        .recipient, .sender {
            color: #6b7280;
            font-weight: 400;
        }
        
        .transaction-date {
            font-size: 0.875rem;
            color: #9ca3af;
        }
        
        .amount-sent {
            color: #dc2626;
            font-weight: 600;
        }
        
        .amount-received {
            color: #059669;
            font-weight: 600;
        }
        
        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }
            
            .dashboard-actions {
                grid-template-columns: 1fr;
            }
        }
    </style>
</body>
</html> 