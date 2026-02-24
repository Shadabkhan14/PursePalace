<?php
session_start();
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$userName = $_SESSION['user'];
$userEmail = '';

// Fetch user email from DB to ensure we only show their orders
$stmt = $conn->prepare("SELECT email FROM users WHERE first_name = ? LIMIT 1");
$stmt->bind_param("s", $userName);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $userEmail = $row['email'];
}
$stmt->close();

// Fetch all orders for this user
$orders = [];
if ($userEmail) {
    $oStmt = $conn->prepare("SELECT * FROM orders WHERE email = ? ORDER BY created_at DESC");
    $oStmt->bind_param("s", $userEmail);
    $oStmt->execute();
    $oResult = $oStmt->get_result();
    while ($oRow = $oResult->fetch_assoc()) {
        $orders[] = $oRow;
    }
    $oStmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Your Orders - Purse Palace</title>
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--luxury-offwhite);
            color: var(--luxury-text);
            margin: 0;
        }

        .banner {
            background-color: var(--luxury-black);
            height: clamp(140px, 18vw, 220px);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #fff;
            flex-direction: column;
            padding: 0 20px;
        }

        .banner h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.8rem, 4vw, 3rem);
            margin: 0;
        }

        .banner p {
            margin-top: 10px;
            font-size: 0.9rem;
            letter-spacing: 1px;
        }

        .banner p a {
            color: #fff;
            text-decoration: none;
            transition: color 0.3s;
        }

        .banner p a:hover {
            color: var(--luxury-gold);
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .order-history-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            padding: 30px;
            border: 1px solid var(--luxury-border);
        }

        .order-history-card h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            margin-bottom: 25px;
            border-bottom: 2px solid var(--luxury-gold);
            display: inline-block;
            padding-bottom: 5px;
        }

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            text-align: left;
            padding: 15px;
            background: var(--luxury-beige);
            color: var(--luxury-black);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
        }

        td {
            padding: 20px 15px;
            border-bottom: 1px solid var(--luxury-border);
            font-size: 0.95rem;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-pending { background: #fff8e1; color: #f57c00; }
        .status-paid { background: #e8f5e9; color: #2e7d32; }
        .status-delivered { background: #e3f2fd; color: #1565c0; }
        .status-cancelled { background: #ffebee; color: #c62828; }

        .btn-view {
            padding: 8px 16px;
            background: var(--luxury-black);
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            font-size: 0.85rem;
            transition: 0.3s;
            border: 1px solid var(--luxury-black);
        }

        .btn-view:hover {
            background: transparent;
            color: var(--luxury-black);
        }

        .no-orders {
            text-align: center;
            padding: 60px 0;
        }

        .no-orders i {
            font-size: 4rem;
            color: var(--luxury-gold-muted);
            margin-bottom: 20px;
        }

        .no-orders p {
            font-size: 1.1rem;
            color: #777;
        }

        .btn-shop {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 30px;
            background: var(--luxury-gold);
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-shop:hover {
            background: var(--luxury-black);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .order-history-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<header class="banner">
    <h1>Track Orders</h1>
    <p><a href="index.php">HOME</a> / <a href="user-account.php">MY ACCOUNT</a> / TRACK ORDERS</p>
</header>

<div class="container">
    <div class="order-history-card">
        <h2>Your Order History</h2>

        <?php if (empty($orders)): ?>
            <div class="no-orders">
                <i class="fa-solid fa-box-open"></i>
                <p>You haven't placed any orders yet.</p>
                <a href="shop.php" class="btn-shop">Start Shopping</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Date</th>
                            <th>Total Amount</th>
                            <th>Payment Status</th>
                            <th>Order Status</th>
                            <!-- <th>Action</th> -->
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): 
                            $rawPStatus = strtolower($order['payment_status'] ?? 'pending');
                            $pStatusClass = ($rawPStatus === 'paid') ? 'status-paid' : (($rawPStatus === 'cancelled') ? 'status-cancelled' : 'status-pending');
                            
                            // For now, using payment_status as a proxy for order status if no separate column exists, or manually defining.
                            // In a real system, there would be a 'status' column (Processing, Shipped, Delivered etc)
                        ?>
                        <tr>
                            <td><strong>#<?php echo $order['id']; ?></strong></td>
                            <td><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                            <td>₹<?php echo number_format($order['total'], 2); ?></td>
                            <td><span class="status-badge <?php echo $pStatusClass; ?>"><?php echo ucfirst($rawPStatus); ?></span></td>
                            <td>
                                <span class="status-badge <?php echo ($rawPStatus === 'paid') ? 'status-delivered' : 'status-pending'; ?>">
                                    <?php echo ($rawPStatus === 'paid') ? 'Processing' : 'Awaiting Payment'; ?>
                                </span>
                            </td>
                            <!-- <td><a href="order-details.php?id=<?php echo $order['id']; ?>" class="btn-view">View Details</a></td> -->
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
