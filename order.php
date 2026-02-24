<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: myaccount.php");
    exit;
}
include 'db.php';

// Initialize filters
$where_clauses = [];
$filter_name = isset($_GET['filter_name']) ? trim($_GET['filter_name']) : '';
$filter_email = isset($_GET['filter_email']) ? trim($_GET['filter_email']) : '';
$filter_phone = isset($_GET['filter_phone']) ? trim($_GET['filter_phone']) : '';
$filter_date = isset($_GET['filter_date']) ? $_GET['filter_date'] : '';
$filter_payment = isset($_GET['filter_payment']) ? $_GET['filter_payment'] : '';
$filter_status = isset($_GET['filter_status']) ? $_GET['filter_status'] : '';

if ($filter_name !== '') {
    $where_clauses[] = "name LIKE '%" . $conn->real_escape_string($filter_name) . "%'";
}
if ($filter_email !== '') {
    $where_clauses[] = "email LIKE '%" . $conn->real_escape_string($filter_email) . "%'";
}
if ($filter_phone !== '') {
    $where_clauses[] = "phone LIKE '%" . $conn->real_escape_string($filter_phone) . "%'";
}
if ($filter_date !== '') {
    $where_clauses[] = "DATE(created_at) = '" . $conn->real_escape_string($filter_date) . "'";
}
if ($filter_payment !== '') {
    $where_clauses[] = "payment_method = '" . $conn->real_escape_string($filter_payment) . "'";
}
if ($filter_status !== '') {
    $where_clauses[] = "payment_status = '" . $conn->real_escape_string($filter_status) . "'";
}

$where_sql = "";
if (count($where_clauses) > 0) {
    $where_sql = " WHERE " . implode(" AND ", $where_clauses);
}

// Fetch all orders with filters
$query = "SELECT * FROM orders $where_sql ORDER BY created_at DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Page - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin_style.css">
    <style>
        /* Maintain page-specific styles not in admin_style.css */
        .main h2 {
            font-family: 'Playfair Display', serif;
            margin-bottom: 30px;
            color: var(--secondary);
            font-size: 2rem;
            border-bottom: 2px solid var(--primary);
            display: inline-block;
            padding-bottom: 5px;
        }

        /* Filters Section */
        .filter-section {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }

        .filter-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            align-items: end;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .filter-group label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #555;
        }

        .filter-group input, .filter-group select {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
            transition: 0.3s;
            background: #fff;
            font-family: inherit;
        }

        .filter-group input:focus, .filter-group select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.1);
        }

        .filter-buttons {
            display: flex;
            gap: 10px;
        }

        /* Maintain order card styles */
        .order-card {
            background: #fff;
            padding: 25px;
            margin-bottom: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border-left: 5px solid var(--primary);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .order-id {
            font-weight: 700;
            color: var(--secondary);
            font-size: 1.1rem;
        }

        .order-date {
            font-size: 0.9rem;
            color: #888;
        }

        .order-body {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
        }

        .items-list {
            flex: 1;
            min-width: 300px;
        }

        .item-row {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
            padding: 10px;
            background: #fafafa;
            border-radius: 10px;
        }

        .item-row img {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
        }

        .customer-info {
            flex: 1;
            min-width: 250px;
            background: #fdfdfd;
            padding: 20px;
            border-radius: 12px;
            border: 1px solid #f0f0f0;
        }

        .order-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }

        .total-price {
            font-size: 1.1rem;
            font-weight: 700;
            color: #333;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-paid { background: #e3fcef; color: #155724; }
        .status-pending { background: #fff4e5; color: #856404; }

        .btn-search {
            background: var(--primary);
            color: var(--secondary);
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-search:hover {
            background: var(--primary-dark);
        }

        .btn-clear {
            background: #f1f1f1;
            color: #333;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
            transition: 0.3s;
        }
    </style>
</head>

<body>
    
    <?php include 'admin_sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main">
        <h2>Manage Orders</h2>

        <!-- Filters Section -->
        <div class="filter-section">
            <form class="filter-form" method="GET">
                <div class="filter-group">
                    <label>By Date</label>
                    <input type="date" name="filter_date" value="<?php echo $filter_date; ?>">
                </div>
                <div class="filter-group">
                    <label>By Name</label>
                    <input type="text" name="filter_name" placeholder="Customer Name" value="<?php echo htmlspecialchars($filter_name); ?>">
                </div>
                <div class="filter-group">
                    <label>Payment Method</label>
                    <select name="filter_payment">
                        <option value="">All Methods</option>
                        <option value="cod" <?php echo ($filter_payment == 'cod') ? 'selected' : ''; ?>>COD</option>
                        <option value="card" <?php echo ($filter_payment == 'card') ? 'selected' : ''; ?>>Card</option>
                        <option value="upi" <?php echo ($filter_payment == 'upi') ? 'selected' : ''; ?>>UPI</option>
                        <option value="paypal" <?php echo ($filter_payment == 'paypal') ? 'selected' : ''; ?>>PayPal</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Order Status</label>
                    <select name="filter_status">
                        <option value="">All Statuses</option>
                        <option value="Pending" <?php echo ($filter_status == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                        <option value="Paid" <?php echo ($filter_status == 'Paid') ? 'selected' : ''; ?>>Paid</option>
                        <option value="Delivered" <?php echo ($filter_status == 'Delivered') ? 'selected' : ''; ?>>Delivered</option>
                        <option value="Cancelled" <?php echo ($filter_status == 'Cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>By Email</label>
                    <input type="email" name="filter_email" placeholder="Email Address" value="<?php echo htmlspecialchars($filter_email); ?>">
                </div>
                <div class="filter-group">
                    <label>By Phone</label>
                    <input type="text" name="filter_phone" placeholder="Phone Number" value="<?php echo htmlspecialchars($filter_phone); ?>">
                </div>
                <div class="filter-buttons">
                    <button type="submit" class="btn-search"><i class="fas fa-search"></i> Filter</button>
                    <a href="order.php" class="btn-clear">Clear</a>
                </div>
            </form>
        </div>

        <?php if ($result->num_rows > 0): ?>
            <?php while ($order = $result->fetch_assoc()): ?>
                <div class="order-card">
                    <div class="order-header">
                        <div>
                            <span class="order-id">Order #<?php echo $order['id']; ?></span>
                            <a href="edit_order.php?id=<?php echo $order['id']; ?>" style="margin-left: 10px; color: #888; text-decoration: none;" title="Edit Order">
                                <i class="fas fa-edit"></i>
                            </a>
                        </div>
                        <span class="order-date"><i class="far fa-calendar-alt"></i> <?php echo date('M d, Y h:i A', strtotime($order['created_at'])); ?></span>
                    </div>

                    <div class="order-body">
                        <!-- Order Items -->
                        <div class="items-list">
                            <?php
                            $order_id = $order['id'];
                            $items_query = "SELECT oi.*, p.name, p.image FROM order_items oi 
                                            JOIN products p ON oi.product_id = p.id 
                                            WHERE oi.order_id = $order_id";
                            $items_result = $conn->query($items_query);
                            while ($item = $items_result->fetch_assoc()):
                            ?>
                                <div class="item-row">
                                    <img src="uploads/<?php echo $item['image']; ?>" alt="">
                                    <div class="item-info">
                                        <h4><?php echo $item['name']; ?></h4>
                                        <p>Qty: <?php echo $item['quantity']; ?> | Price: ₹<?php echo number_format($item['price'], 2); ?></p>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>

                        <!-- Customer & Delivery -->
                        <div class="customer-info">
                            <h4><i class="fas fa-user-circle"></i> Customer Details</h4>
                            <p><strong><?php echo $order['name']; ?></strong></p>
                            <p><i class="fas fa-envelope"></i> <?php echo $order['email']; ?></p>
                            <p><i class="fas fa-phone"></i> <?php echo $order['phone']; ?></p>
                            <div style="margin-top: 15px;">
                                <h4><i class="fas fa-map-marker-alt"></i> Shipping Address</h4>
                                <p><?php echo nl2br($order['address']); ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="order-footer">
                        <div class="total-price">
                            Total: ₹<?php echo number_format($order['total'], 2); ?>
                            <span style="color: #888; font-size: 0.85rem; margin-left: 10px;">
                                (Shipping: ₹<?php echo number_format($order['shipping_fee'], 2); ?>)
                            </span>
                            <?php if (!empty($order['coupon_code'])): ?>
                                <span style="color: #27ae60; font-size: 0.85rem; margin-left: 10px;">
                                    <i class="fas fa-ticket-alt"></i> Coupon: <strong><?php echo $order['coupon_code']; ?></strong> (-₹<?php echo number_format($order['discount_amount'], 2); ?>)
                                </span>
                            <?php endif; ?>
                            <span style="color: #888; font-weight: 400; font-size: 0.85rem; margin-left: 10px;">| Payment Method: <?php echo strtoupper($order['payment_method']); ?></span>
                        </div>
                        <div class="status-badge <?php echo ($order['payment_status'] == 'Paid' || $order['payment_status'] == 'Delivered') ? 'status-paid' : 'status-pending'; ?>">
                            <?php echo $order['payment_status']; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="text-align: center; padding: 50px; background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                <i class="fas fa-box-open" style="font-size: 3rem; color: #ddd; margin-bottom: 20px;"></i>
                <p style="color: #888;">No orders found matching your criteria.</p>
            </div>
        <?php endif; ?>
    </div>
</body>

</html>