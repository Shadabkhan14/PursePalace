<?php
session_start();

// If not logged in, redirect to login page
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';

// Fetch full user record from DB using first name stored in session
$userName     = $_SESSION['user'];
$userEmail    = '';
$userPhone    = '';
$userLastName = '';
$userId       = null;

$stmt = $conn->prepare("SELECT id, first_name, last_name, email, mobile FROM users WHERE first_name = ? LIMIT 1");
$stmt->bind_param("s", $userName);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $userId       = $row['id'];
    $userEmail    = $row['email'];
    $userPhone    = $row['mobile'] ?? '';
    $userLastName = $row['last_name'] ?? '';
}
$stmt->close();

// Fetch recent orders — orders are linked by email (no user_id column in table)
$orders = [];
if ($userEmail) {
    $oStmt = $conn->prepare("SELECT id, total, payment_status, created_at FROM orders WHERE email = ? ORDER BY created_at DESC LIMIT 5");
    if ($oStmt) {
        $oStmt->bind_param("s", $userEmail);
        $oStmt->execute();
        $oResult = $oStmt->get_result();
        while ($oRow = $oResult->fetch_assoc()) {
            $orders[] = $oRow;
        }
        $oStmt->close();
    }
}

// Wishlist count — read from PHP session (managed by wishlist.php)
$wCount = isset($_SESSION['wishlist']) ? count($_SESSION['wishlist']) : 0;

// Cart count — read from PHP session (managed by cart.php)
// $_SESSION['cart'] is an array of [product_id => quantity], so sum all quantities
$cCount = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) {
        $cCount += (int)$qty;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Account - Purse Palace</title>
  <link rel="stylesheet" href="header.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: 'Poppins', sans-serif;
      background: var(--luxury-offwhite);
      color: var(--luxury-text);
      font-size: clamp(14px, 1.1vw, 17px);
    }

    /* ── Banner ── */
    .banner {
      background: var(--luxury-black);
      height: clamp(140px, 18vw, 240px);
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: #fff;
      flex-direction: column;
      padding: 0 20px;
    }
    .banner h1 { font-size: clamp(1.6rem, 3.5vw, 2.8rem); font-weight: 700; }
    .banner p  { margin-top: 8px; font-size: clamp(0.85rem, 1.2vw, 1.1rem); }
    .banner p a { text-decoration: none; color: #fff; margin: 0 5px; }
    .banner p a:hover { color: #ffe4f0; }

    /* ── Layout — fills full screen width ── */
    .account-wrapper {
      width: 100%;
      margin: clamp(18px, 3vw, 50px) 0;
      padding: 0 clamp(14px, 4vw, 60px);
      display: grid;
      grid-template-columns: clamp(190px, 22%, 300px) 1fr;
      gap: clamp(18px, 3vw, 48px);
    }

    /* ── Sidebar ── */
    .sidebar {
      background: #fff;
      border-radius: clamp(12px, 1.5vw, 20px);
      box-shadow: 0 4px 24px rgba(0,0,0,0.08);
      padding: clamp(18px, 2.5vw, 36px) clamp(12px, 2vw, 28px);
      height: fit-content;
      position: sticky;
      top: 20px;
    }

    .user-avatar {
      width: clamp(64px, 7vw, 100px);
      height: clamp(64px, 7vw, 100px);
      background: var(--luxury-gold);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto clamp(10px, 1.2vw, 18px);
      font-size: clamp(1.5rem, 2.8vw, 2.6rem);
      color: #fff;
    }

    .sidebar h3 {
      text-align: center;
      font-size: clamp(0.95rem, 1.3vw, 1.3rem);
      color: #333;
      margin-bottom: 4px;
    }

    .sidebar .user-email {
      text-align: center;
      font-size: clamp(0.7rem, 0.85vw, 0.9rem);
      color: #888;
      margin-bottom: clamp(14px, 2vw, 28px);
      word-break: break-all;
    }

    .sidebar-menu { list-style: none; }
    .sidebar-menu li { margin-bottom: clamp(3px, 0.4vw, 8px); }

    .sidebar-menu li a {
      display: flex;
      align-items: center;
      gap: clamp(8px, 1vw, 14px);
      padding: clamp(9px, 1vw, 14px) clamp(10px, 1.2vw, 18px);
      border-radius: clamp(8px, 1vw, 12px);
      text-decoration: none;
      color: #555;
      font-size: clamp(0.82rem, 0.95vw, 1.05rem);
      transition: background 0.2s, color 0.2s;
    }

    .sidebar-menu li a:hover,
    .sidebar-menu li a.active {
      background: var(--luxury-beige);
      color: var(--luxury-black);
      font-weight: 600;
    }

    .sidebar-menu li a i { width: 20px; text-align: center; color: var(--luxury-gold); }
    .sidebar-menu .logout-link a { color: #e74c3c; }
    .sidebar-menu .logout-link a i { color: #e74c3c; }
    .sidebar-menu .logout-link a:hover { background: #fdecea; color: #c0392b; }

    /* ── Main Content ── */
    .main-content {
      display: flex;
      flex-direction: column;
      gap: clamp(16px, 2vw, 34px);
      width: 100%;
      min-width: 0; /* prevent grid column overflow */
    }

    /* ── Card ── */
    .card {
      background: #fff;
      border-radius: clamp(12px, 1.5vw, 22px);
      box-shadow: 0 6px 28px rgba(0,0,0,0.06);
      padding: clamp(18px, 3vw, 44px);
      max-width: 100%;
    }

    .card h2 {
      font-size: clamp(1.1rem, 1.6vw, 1.7rem);
      color: #333;
      margin-bottom: clamp(14px, 2vw, 28px);
      padding-bottom: clamp(10px, 1.2vw, 18px);
      border-bottom: 2px solid #f0f7f9;
      display: flex;
      align-items: center;
      gap: clamp(8px, 1vw, 14px);
    }
    .card h2 i { color: var(--luxury-gold); }

    /* ── Stats Row ── */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: clamp(12px, 2vw, 28px);
    }

    .stat-box {
      background: #fff;
      border: 1px solid var(--luxury-border);
      border-radius: clamp(10px, 1.2vw, 18px);
      padding: clamp(18px, 2.5vw, 40px) clamp(12px, 1.8vw, 28px);
      text-align: center;
    }
    .stat-box .stat-icon   { font-size: clamp(1.8rem, 3vw, 3.2rem); color: var(--luxury-gold); margin-bottom: clamp(8px, 1vw, 14px); }
    .stat-box .stat-number { font-size: clamp(1.8rem, 3.5vw, 3.8rem); font-weight: 700; color: var(--luxury-black); }
    .stat-box .stat-label  { font-size: clamp(0.8rem, 0.95vw, 1.05rem); color: #888; margin-top: clamp(4px, 0.6vw, 10px); }

    /* ── Profile Info ── */
    .info-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: clamp(12px, 1.5vw, 24px);
    }

    .info-item label {
      display: block;
      font-size: clamp(0.7rem, 0.85vw, 0.9rem);
      font-weight: 600;
      color: #aaa;
      text-transform: uppercase;
      letter-spacing: 0.6px;
      margin-bottom: clamp(4px, 0.6vw, 10px);
    }

    .info-item .info-value {
      font-size: clamp(0.9rem, 1.1vw, 1.15rem);
      color: #333;
      background: #fff;
      padding: clamp(10px, 1.2vw, 18px) clamp(12px, 1.4vw, 22px);
      border: 1px solid var(--luxury-border);
      border-radius: clamp(8px, 1vw, 14px);
    }

    /* ── Orders Table ── */
    .table-scroll { overflow-x: auto; }
    .orders-table { width: 100%; border-collapse: collapse; min-width: 380px; }

    .orders-table th {
      background: #fdf8ff;
      padding: clamp(10px, 1.2vw, 18px) clamp(12px, 1.4vw, 20px);
      text-align: left;
      font-size: clamp(0.72rem, 0.9vw, 0.95rem);
      color: #888;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      white-space: nowrap;
    }

    .orders-table td {
      padding: clamp(12px, 1.3vw, 20px) clamp(12px, 1.4vw, 20px);
      border-bottom: 1px solid #fdf8ff;
      font-size: clamp(0.85rem, 1vw, 1.05rem);
      color: #444;
    }

    .orders-table tr:last-child td { border-bottom: none; }
    .orders-table tbody tr:hover { background: #fdf8ff; }

    .status-badge {
      display: inline-block;
      padding: clamp(3px, 0.4vw, 6px) clamp(10px, 1.2vw, 18px);
      border-radius: 20px;
      font-size: clamp(0.72rem, 0.85vw, 0.92rem);
      font-weight: 600;
      white-space: nowrap;
    }
    .status-pending  { background: #fff3cd; color: #856404; }
    .status-paid     { background: #d1eddc; color: #0a4d20; }
    .status-failed   { background: #f8d7da; color: #721c24; }

    .no-orders {
      text-align: center;
      padding: clamp(24px, 3vw, 50px);
      color: #bbb;
      font-size: clamp(0.9rem, 1.1vw, 1.1rem);
    }
    .no-orders i { font-size: clamp(2rem, 3.5vw, 4rem); margin-bottom: 14px; display: block; color: #ddd; }

    /* ── Quick Links ── */
    .quick-links {
      display: grid;
      grid-template-columns: repeat(6, 1fr);
      gap: clamp(10px, 1.5vw, 22px);
    }

    .quick-link-card {
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: clamp(16px, 2.5vw, 36px) clamp(8px, 1vw, 16px);
      border: 2px solid #fdf8ff;
      border-radius: clamp(10px, 1.2vw, 18px);
      text-decoration: none;
      color: #555;
      transition: all 0.25s;
      text-align: center;
    }

    .quick-link-card:hover {
      border-color: var(--luxury-gold);
      background: var(--luxury-beige);
      color: var(--luxury-black);
      transform: translateY(-4px);
      box-shadow: 0 8px 24px rgba(200, 162, 203, 0.18);
    }

    .quick-link-card i    { font-size: clamp(1.4rem, 2.2vw, 2.4rem); color: var(--luxury-gold); margin-bottom: clamp(7px, 1vw, 14px); }
    .quick-link-card span { font-size: clamp(0.75rem, 0.9vw, 1rem); font-weight: 600; }

    /* ── Breakpoints ── */
    @media (max-width: 1100px) {
      .quick-links { grid-template-columns: repeat(3, 1fr); }
    }

    @media (max-width: 820px) {
      .account-wrapper {
        grid-template-columns: 1fr;
        padding: 0 16px;
        margin: 18px 0;
      }
      .sidebar { position: static; }
      .stats-grid  { grid-template-columns: repeat(3, 1fr); }
      .quick-links { grid-template-columns: repeat(3, 1fr); }
      .info-grid   { grid-template-columns: 1fr 1fr; }
    }

    @media (max-width: 600px) {
      .account-wrapper { padding: 0 10px; gap: 12px; }
      .card  { padding: 16px; }
      .stats-grid  { grid-template-columns: repeat(3, 1fr); gap: 10px; }
      .info-grid   { grid-template-columns: 1fr; }
      .quick-links { grid-template-columns: repeat(2, 1fr); }
      .banner h1   { font-size: 1.4rem; }
    }

    /* ── Reset Password UI ── */
    .hidden { display: none !important; }
    .sidebar-menu li.active-tab a {
      background: #fdf8ff;
      color: #C8A2CB;
      border-left: 4px solid #C8A2CB;
      font-weight: 700;
    }

    .reset-form-group { margin-bottom: 20px; }
    .reset-form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #555; }
    .reset-form-group input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; outline: none; transition: border-color 0.3s; }
    .reset-form-group input:focus { border-color: #C8A2CB; box-shadow: 0 0 0 3px rgba(200, 162, 203, 0.1); }
    
    .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
    .alert-success { background: #f0fff4; color: #2f855a; border: 1px solid #c6f6d5; }
    .alert-error { background: #fff5f5; color: #c53030; border: 1px solid #feb2b2; }
  </style>
</head>
<body>

<?php include 'header.php'; ?>

<!-- Banner -->
<header class="banner">
  <h1>My Account</h1>
  <p>
    <a href="index.php">HOME</a> /
    <a href="#">My Account</a>
  </p>
</header>

<!-- Account Content -->
<div class="account-wrapper">

  <!-- ── Sidebar ── -->
  <aside class="sidebar">
    <div class="user-avatar">
      <i class="fa fa-user"></i>
    </div>
    <h3><?php echo htmlspecialchars($userName . ' ' . $userLastName); ?></h3>
    <p class="user-email"><?php echo htmlspecialchars($userEmail); ?></p>

    <ul class="sidebar-menu">
      <li><a href="#" id="dashboard-link" class="active"><i class="fa fa-home"></i> Dashboard</a></li>
      <li><a href="track-order.php"><i class="fa fa-box"></i> My Orders</a></li>
      <li><a href="wishlist.php"><i class="fa-regular fa-heart"></i> Wishlist</a></li>
      <li><a href="cart.php"><i class="fa fa-shopping-cart"></i> My Cart</a></li>
      <li><a href="#" id="reset-pw-link"><i class="fa fa-key"></i> Reset Password</a></li>
      <li><a href="shop.php"><i class="fa fa-store"></i> Shop</a></li>
      <li class="logout-link"><a href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
    </ul>
  </aside>

  <!-- ── Main ── -->
  <div class="main-content">

    <!-- Notifications -->
    <?php if (isset($_SESSION['success'])): ?>
      <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
      <div class="alert alert-error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <div id="dashboard-sections">

    <!-- Stats -->
    <div class="card">
      <h2><i class="fa fa-chart-bar"></i> Overview</h2>
      <div class="stats-grid">
        <div class="stat-box">
          <div class="stat-icon"><i class="fa fa-box"></i></div>
          <div class="stat-number"><?php echo count($orders); ?></div>
          <div class="stat-label">Recent Orders</div>
        </div>
        <div class="stat-box">
          <div class="stat-icon"><i class="fa-regular fa-heart"></i></div>
          <div class="stat-number"><?php echo $wCount; ?></div>
          <div class="stat-label">Wishlist Items</div>
        </div>
        <div class="stat-box">
          <div class="stat-icon"><i class="fa fa-shopping-cart"></i></div>
          <div class="stat-number"><?php echo $cCount; ?></div>
          <div class="stat-label">Cart Items</div>
        </div>
      </div>
    </div>

    <!-- Profile Info -->
    <div class="card">
      <h2><i class="fa fa-user-circle"></i> Profile Information</h2>
      <div class="info-grid">
        <div class="info-item">
          <label>First Name</label>
          <div class="info-value"><?php echo htmlspecialchars($userName); ?></div>
        </div>
        <div class="info-item">
          <label>Last Name</label>
          <div class="info-value"><?php echo htmlspecialchars($userLastName ?: '—'); ?></div>
        </div>
        <div class="info-item">
          <label>Email Address</label>
          <div class="info-value"><?php echo htmlspecialchars($userEmail ?: '—'); ?></div>
        </div>
        <div class="info-item">
          <label>Phone Number</label>
          <div class="info-value"><?php echo htmlspecialchars($userPhone ?: '—'); ?></div>
        </div>
      </div>
    </div>

    <!-- Recent Orders -->
    <div class="card" id="recent-orders">
      <h2><i class="fa fa-receipt"></i> Recent Orders</h2>
      <?php if (!empty($orders)): ?>
        <div class="table-scroll">
        <table class="orders-table">
          <thead>
            <tr>
              <th>Order #</th>
              <th>Date</th>
              <th>Total</th>
              <th>Payment Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($orders as $order):
              $rawStatus  = strtolower($order['payment_status'] ?? 'pending');
              $statusClass = ($rawStatus === 'paid') ? 'status-paid' : (($rawStatus === 'failed') ? 'status-failed' : 'status-pending');
            ?>
            <tr>
              <td>#<?php echo htmlspecialchars($order['id']); ?></td>
              <td><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
              <td>INR <?php echo number_format($order['total'], 2); ?></td>
              <td><span class="status-badge <?php echo $statusClass; ?>"><?php echo ucfirst($rawStatus); ?></span></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        </div><!-- /table-scroll -->
      <?php else: ?>
        <div class="no-orders">
          <i class="fa fa-box-open"></i>
          <p>You haven't placed any orders yet.</p>
        </div>
      <?php endif; ?>
    </div>

    <!-- Quick Links -->
    <div class="card">
      <h2><i class="fa fa-bolt"></i> Quick Actions</h2>
      <div class="quick-links">
        <a href="shop.php" class="quick-link-card">
          <i class="fa fa-bag-shopping"></i>
          <span>Browse Shop</span>
        </a>
        <a href="cart.php" class="quick-link-card">
          <i class="fa fa-shopping-cart"></i>
          <span>View Cart</span>
        </a>
        <a href="wishlist.php" class="quick-link-card">
          <i class="fa-regular fa-heart"></i>
          <span>My Wishlist</span>
        </a>
        <a href="track-order.php" class="quick-link-card">
          <i class="fa fa-truck"></i>
          <span>Track Orders</span>
        </a>
        <a href="contact.php" class="quick-link-card">
          <i class="fa fa-headset"></i>
          <span>Support</span>
        </a>
        <a href="logout.php" class="quick-link-card" style="border-color:#fde8ea;">
          <i class="fa fa-sign-out-alt" style="color:#e74c3c;"></i>
          <span style="color:#e74c3c;">Logout</span>
        </a>
      </div>
    </div>

    </div><!-- /dashboard-sections -->

    <!-- Reset Password View (Hidden by default) -->
    <div id="reset-pw-section" class="hidden">
      <div class="card">
        <h2><i class="fa fa-key"></i> Reset Your Password</h2>
        <p style="margin-bottom: 25px; color: #666; font-size: 14px;">Ensure your account is secure with a strong password.</p>
        
        <form action="update_password.php" method="POST" id="resetPwForm" style="max-width: 500px;">
          <div class="reset-form-group">
            <label>Current Password</label>
            <input type="password" name="current_password" required>
          </div>
          <div class="reset-form-group">
            <label>New Password</label>
            <input 
              type="password" 
              name="new_password" 
              required 
              pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).{8,}" 
              title="Min 8 chars: 1 Capital, 1 Number, 1 Special Char.">
          </div>
          <div class="reset-form-group">
            <label>Confirm New Password</label>
            <input type="password" name="confirm_password" required>
          </div>
          <button type="submit" class="btn">Update Password</button>
        </form>
      </div>
    </div>

  </div><!-- /main-content -->
</div><!-- /account-wrapper -->

<?php include 'footer.php'; ?>

<script>
  const dashLink = document.getElementById('dashboard-link');
  const resetLink = document.getElementById('reset-pw-link');
  const dashSection = document.getElementById('dashboard-sections');
  const resetSection = document.getElementById('reset-pw-section');

  function showDashboard() {
    dashSection.classList.remove('hidden');
    resetSection.classList.add('hidden');
    dashLink.classList.add('active');
    resetLink.classList.remove('active');
  }

  function showResetForm() {
    dashSection.classList.add('hidden');
    resetSection.classList.remove('hidden');
    dashLink.classList.remove('active');
    resetLink.classList.add('active');
  }

  dashLink.addEventListener('click', (e) => {
    e.preventDefault();
    showDashboard();
  });

  resetLink.addEventListener('click', (e) => {
    e.preventDefault();
    showResetForm();
  });

  // Client-side confirmation check
  document.getElementById('resetPwForm').addEventListener('submit', function(e) {
    const newPass = this.querySelector('input[name="new_password"]').value;
    const confirmPass = this.querySelector('input[name="confirm_password"]').value;
    
    if (newPass !== confirmPass) {
      e.preventDefault();
      alert("❌ New password and confirmation do not match!");
    }
  });
</script>
</body>
</html>
