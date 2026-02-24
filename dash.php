<?php
session_start();
include 'db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: myaccount.php");
    exit;
}

// Fetch Stats
// 1. Total Revenue
$rev_res = $conn->query("SELECT SUM(total) as total_rev FROM orders WHERE payment_status = 'Paid' OR payment_status = 'Delivered'");
$revenue = $rev_res->fetch_assoc()['total_rev'] ?? 0;

// 2. Total Orders
$ord_res = $conn->query("SELECT COUNT(*) as total_orders FROM orders");
$total_orders = $ord_res->fetch_assoc()['total_orders'] ?? 0;

// 3. Pending Orders
$pend_res = $conn->query("SELECT COUNT(*) as pend_orders FROM orders WHERE payment_status = 'Pending'");
$pending_orders = $pend_res->fetch_assoc()['pend_orders'] ?? 0;

// 4. Total Products
$pro_res = $conn->query("SELECT COUNT(*) as total_pro FROM products");
$total_products = $pro_res->fetch_assoc()['total_pro'] ?? 0;

// 5. Recent Orders (Last 5)
$recent_orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purse Palace | Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin_style.css">
    <style>
        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .welcome-msg h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 5px;
            color: var(--secondary);
        }

        .welcome-msg p { color: var(--text-light); }

        .date-display {
            background: white;
            padding: 10px 20px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(0,0,0,0.03);
            color: var(--primary);
            border: 1px solid var(--luxury-border);
        }

        /* Stats Cards */
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .card {
            background: var(--card-glass);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
            border: 1px solid rgba(255,255,255,0.8);
            transition: 0.3s;
            position: relative;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }

        .card-icon {
            width: 50px;
            height: 50px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            margin-bottom: 20px;
        }

        .rev-icon { background: rgba(212, 175, 55, 0.1); color: var(--primary); }
        .ord-icon { background: rgba(10, 10, 10, 0.05); color: var(--secondary); }
        .pro-icon { background: rgba(212, 175, 55, 0.1); color: var(--primary); }
        .pend-icon { background: rgba(10, 10, 10, 0.05); color: var(--secondary); }

        .card .value {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .card .label {
            color: var(--text-light);
            font-weight: 500;
            font-size: 0.95rem;
        }

        /* Analytics Grid */
        .analytics-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
        }

        .section-card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        }

        .section-card h3 {
            margin-bottom: 25px;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* Recent Activity Table */
        .recent-table {
            width: 100%;
            border-collapse: collapse;
        }

        .recent-table th {
            text-align: left;
            padding: 15px;
            color: var(--text-light);
            font-weight: 600;
            font-size: 0.85rem;
            border-bottom: 1px solid #f0f0f0;
        }

        .recent-table td {
            padding: 15px;
            font-size: 0.95rem;
            border-bottom: 1px solid #f9f9f9;
        }

        .status-pill {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-paid { background: #e3fcef; color: #155724; }
        .status-pending { background: #fff4e5; color: #856404; }

        /* Quick Actions */
        .action-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .action-btn {
            padding: 15px;
            border-radius: 15px;
            background: #f8f9fd;
            display: flex;
            align-items: center;
            gap: 15px;
            text-decoration: none;
            color: var(--text-main);
            font-weight: 600;
            transition: 0.3s;
            border: 1px solid transparent;
        }

        .action-btn:hover {
            background: white;
            border-color: var(--primary);
            color: var(--primary-dark);
            transform: translateX(5px);
        }

        .action-btn i {
            width: 35px;
            height: 35px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        @media (max-width: 1200px) {
            .analytics-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <?php include 'admin_sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main">
        <header class="header-section">
            <div class="welcome-msg">
                <h1>Hello, Admin! 👋</h1>
                <p>Here's what's happening with Purse Palace today.</p>
            </div>
            <div class="date-display">
                <i class="far fa-calendar-check"></i>
                <?php echo date('M d, Y'); ?>
            </div>
        </header>

        <!-- Stats Overview -->
        <div class="dashboard-cards">
            <div class="card">
                <div class="card-icon rev-icon"><i class="fas fa-wallet"></i></div>
                <div class="value">₹<?php echo number_format($revenue, 2); ?></div>
                <div class="label">Total Revenue</div>
            </div>
            <div class="card">
                <div class="card-icon ord-icon"><i class="fas fa-box"></i></div>
                <div class="value"><?php echo $total_orders; ?></div>
                <div class="label">Total Orders</div>
            </div>
            <div class="card">
                <div class="card-icon pend-icon"><i class="fas fa-clock"></i></div>
                <div class="value"><?php echo $pending_orders; ?></div>
                <div class="label">Pending Orders</div>
            </div>
            <div class="card">
                <div class="card-icon pro-icon"><i class="fas fa-tags"></i></div>
                <div class="value"><?php echo $total_products; ?></div>
                <div class="label">Active Products</div>
            </div>
        </div>

        <!-- Analytics Grid -->
        <div class="analytics-grid">
            <!-- Recent Orders -->
            <div class="section-card">
                <h3>Recent Activity <a href="order.php" style="font-size: 0.8rem; color: var(--primary); text-decoration: none;">View All</a></h3>
                <table class="recent-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $recent_orders->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                            <td><?php echo date('M d', strtotime($row['created_at'])); ?></td>
                            <td>₹<?php echo number_format($row['total'], 2); ?></td>
                            <td>
                                <span class="status-pill <?php echo ($row['payment_status'] == 'Paid' || $row['payment_status'] == 'Delivered') ? 'status-paid' : 'status-pending'; ?>">
                                    <?php echo $row['payment_status']; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <!-- Quick Actions -->
            <div class="section-card">
                <h3>Quick Actions</h3>
                <div class="action-list">
                    <a href="addpro.php" class="action-btn">
                        <i class="fas fa-plus" style="color: #00b894;"></i> Add New Product
                    </a>
                    <a href="addcat.php" class="action-btn">
                        <i class="fas fa-folder-plus" style="color: #0984e3;"></i> Create Category
                    </a>
                    <a href="order.php" class="action-btn">
                        <i class="fas fa-search-dollar" style="color: #6c5ce7;"></i> Audit Orders
                    </a>
                    <a href="allpro.php" class="action-btn">
                        <i class="fas fa-warehouse" style="color: #ff7675;"></i> Inventory Check
                    </a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>