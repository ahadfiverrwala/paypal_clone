<?php
require_once "includes/auth.php";

// Require login
require_login();

// Get user data
$user = get_user($_SESSION['user_id']);

// Get all transactions
$transactions = get_user_transactions($_SESSION['user_id']);
$all_transactions = [];
while ($row = $transactions->fetch_assoc()) {
    $all_transactions[] = $row;
}

// Filter transactions if requested
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$filtered_transactions = [];

if ($filter === 'sent') {
    $filtered_transactions = array_filter($all_transactions, function($t) {
        return $t['sender_id'] == $_SESSION['user_id'];
    });
} elseif ($filter === 'received') {
    $filtered_transactions = array_filter($all_transactions, function($t) {
        return $t['receiver_id'] == $_SESSION['user_id'];
    });
} else {
    $filtered_transactions = $all_transactions;
}

// Calculate statistics
$total_sent = 0;
$total_received = 0;
foreach ($all_transactions as $transaction) {
    if ($transaction['sender_id'] == $_SESSION['user_id']) {
        $total_sent += $transaction['amount'];
    } else {
        $total_received += $transaction['amount'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction History - PayPal Clone</title>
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
                <a href="send_money.php">Send Money</a>
                <a href="transactions.php" class="active">Transactions</a>
            </div>
            <div class="nav-actions">
                <span style="color: #003087; font-weight: 500;">Welcome, <?php echo htmlspecialchars($user['name']); ?></span>
                <a href="logout.php" class="btn btn-outline">Logout</a>
            </div>
        </div>
    </nav>

    <div class="transactions-page">
        <div class="container">
            <!-- Page Header -->
            <div class="page-header">
                <h1>Transaction History</h1>
                <p>View all your money transfers and payments</p>
            </div>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">📤</div>
                    <div class="stat-content">
                        <h3>Total Sent</h3>
                        <div class="stat-amount sent">$<?php echo number_format($total_sent, 2); ?></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">📥</div>
                    <div class="stat-content">
                        <h3>Total Received</h3>
                        <div class="stat-amount received">$<?php echo number_format($total_received, 2); ?></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">📊</div>
                    <div class="stat-content">
                        <h3>Total Transactions</h3>
                        <div class="stat-amount"><?php echo count($all_transactions); ?></div>
                    </div>
                </div>
            </div>

            <!-- Filter Tabs -->
            <div class="filter-tabs">
                <a href="?filter=all" class="filter-tab <?php echo $filter === 'all' ? 'active' : ''; ?>">All Transactions</a>
                <a href="?filter=sent" class="filter-tab <?php echo $filter === 'sent' ? 'active' : ''; ?>">Sent</a>
                <a href="?filter=received" class="filter-tab <?php echo $filter === 'received' ? 'active' : ''; ?>">Received</a>
            </div>

            <!-- Transactions List -->
            <div class="transactions-container">
                <?php if (empty($filtered_transactions)): ?>
                    <div class="no-transactions">
                        <div class="no-transactions-icon">📭</div>
                        <h3>No transactions found</h3>
                        <p>
                            <?php if ($filter === 'sent'): ?>
                                You haven't sent any money yet.
                            <?php elseif ($filter === 'received'): ?>
                                You haven't received any money yet.
                            <?php else: ?>
                                You don't have any transactions yet.
                            <?php endif; ?>
                        </p>
                        <a href="send_money.php" class="btn btn-primary">Send Your First Payment</a>
                    </div>
                <?php else: ?>
                    <div class="transactions-list">
                        <?php foreach ($filtered_transactions as $transaction): ?>
                            <div class="transaction-card">
                                <div class="transaction-icon">
                                    <?php if ($transaction['sender_id'] == $_SESSION['user_id']): ?>
                                        <span class="icon-sent">📤</span>
                                    <?php else: ?>
                                        <span class="icon-received">📥</span>
                                    <?php endif; ?>
                                </div>
                                <div class="transaction-details">
                                    <div class="transaction-header">
                                        <h4>
                                            <?php if ($transaction['sender_id'] == $_SESSION['user_id']): ?>
                                                Sent to <?php echo htmlspecialchars($transaction['receiver_name']); ?>
                                            <?php else: ?>
                                                Received from <?php echo htmlspecialchars($transaction['sender_name']); ?>
                                            <?php endif; ?>
                                        </h4>
                                        <div class="transaction-amount">
                                            <?php if ($transaction['sender_id'] == $_SESSION['user_id']): ?>
                                                <span class="amount-sent">-$<?php echo number_format($transaction['amount'], 2); ?></span>
                                            <?php else: ?>
                                                <span class="amount-received">+$<?php echo number_format($transaction['amount'], 2); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="transaction-meta">
                                        <span class="transaction-date">
                                            <?php echo date('M j, Y \a\t g:i A', strtotime($transaction['created_at'])); ?>
                                        </span>
                                        <span class="transaction-id">ID: <?php echo $transaction['id']; ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Back to Dashboard -->
            <div class="back-link">
                <a href="dashboard.php" class="btn btn-outline">← Back to Dashboard</a>
            </div>
        </div>
    </div>

    <style>
        .transactions-page {
            padding: 120px 0 80px;
            background: #f8fafc;
            min-height: 100vh;
        }
        
        .page-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .page-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2c2e35;
            margin-bottom: 0.5rem;
        }
        
        .page-header p {
            color: #6b7280;
            font-size: 1.1rem;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: #ffffff;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .stat-icon {
            font-size: 2rem;
        }
        
        .stat-content h3 {
            font-size: 0.875rem;
            color: #6b7280;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }
        
        .stat-amount {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2c2e35;
        }
        
        .stat-amount.sent {
            color: #dc2626;
        }
        
        .stat-amount.received {
            color: #059669;
        }
        
        .filter-tabs {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .filter-tab {
            padding: 0.75rem 1.5rem;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            text-decoration: none;
            color: #6b7280;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .filter-tab:hover {
            border-color: #003087;
            color: #003087;
        }
        
        .filter-tab.active {
            background: #003087;
            border-color: #003087;
            color: #ffffff;
        }
        
        .transactions-container {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }
        
        .no-transactions {
            text-align: center;
            padding: 4rem 2rem;
        }
        
        .no-transactions-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
        
        .no-transactions h3 {
            font-size: 1.5rem;
            color: #2c2e35;
            margin-bottom: 0.5rem;
        }
        
        .no-transactions p {
            color: #6b7280;
            margin-bottom: 2rem;
        }
        
        .transactions-list {
            padding: 1rem;
        }
        
        .transaction-card {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            border-bottom: 1px solid #e5e7eb;
            transition: background-color 0.3s ease;
        }
        
        .transaction-card:hover {
            background: #f8fafc;
        }
        
        .transaction-card:last-child {
            border-bottom: none;
        }
        
        .transaction-icon {
            font-size: 1.5rem;
        }
        
        .icon-sent {
            color: #dc2626;
        }
        
        .icon-received {
            color: #059669;
        }
        
        .transaction-details {
            flex: 1;
        }
        
        .transaction-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        
        .transaction-header h4 {
            font-size: 1rem;
            font-weight: 600;
            color: #2c2e35;
            margin: 0;
        }
        
        .transaction-amount {
            font-weight: 700;
            font-size: 1.1rem;
        }
        
        .amount-sent {
            color: #dc2626;
        }
        
        .amount-received {
            color: #059669;
        }
        
        .transaction-meta {
            display: flex;
            gap: 1rem;
            font-size: 0.875rem;
            color: #9ca3af;
        }
        
        .back-link {
            text-align: center;
            margin-top: 2rem;
        }
        
        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .filter-tabs {
                flex-direction: column;
                align-items: center;
            }
            
            .transaction-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
            
            .transaction-meta {
                flex-direction: column;
                gap: 0.25rem;
            }
        }
    </style>
</body>
</html> 