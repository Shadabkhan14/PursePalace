<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <h2>Purse Palace</h2>
    <a href="dash.php" class="<?php echo ($current_page == 'dash.php') ? 'active' : ''; ?>">
        <i class="fas fa-chart-line"></i> Dashboard
    </a>
    <a href="allcat.php" class="<?php echo ($current_page == 'allcat.php' || $current_page == 'addcat.php' || $current_page == 'editcat.php') ? 'active' : ''; ?>">
        <i class="fas fa-layer-group"></i> Categories
    </a>
    <a href="allpro.php" class="<?php echo ($current_page == 'allpro.php' || $current_page == 'addpro.php' || $current_page == 'edit-product.php') ? 'active' : ''; ?>">
        <i class="fas fa-shopping-bag"></i> Products
    </a>
    <a href="allcoupons.php" class="<?php echo ($current_page == 'allcoupons.php' || $current_page == 'addcoupon.php' || $current_page == 'editcoupon.php') ? 'active' : ''; ?>">
        <i class="fas fa-ticket-alt"></i> Coupons
    </a>
    <a href="order.php" class="<?php echo ($current_page == 'order.php' || $current_page == 'edit_order.php') ? 'active' : ''; ?>">
        <i class="fas fa-truck"></i> Orders
    </a>
    <?php if (isset($_SESSION['admin_role']) && $_SESSION['admin_role'] == 'master'): ?>
    <a href="manage_admins.php" class="<?php echo ($current_page == 'manage_admins.php') ? 'active' : ''; ?>">
        <i class="fas fa-users-cog"></i> Manage Admins
    </a>
    <?php endif; ?>
    <div class="logout-btn" onclick="window.location.href='logout.php';">
        <i class="fas fa-sign-out-alt"></i> LOGOUT
    </div>
</div>
