<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: myaccount.php");
    exit;
}
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $code       = strtoupper(trim($_POST['code']));
    $type       = $_POST['type'];
    $value      = $_POST['value'];
    $min_order  = $_POST['min_order'];
    $expiry     = $_POST['expiry_date'];
    $status     = isset($_POST['status']) ? 1 : 0;

    $stmt = $conn->prepare("INSERT INTO coupons (code, type, value, min_order, expiry_date, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssddsi", $code, $type, $value, $min_order, $expiry, $status);
    
    if ($stmt->execute()) {
        header("Location: allcoupons.php");
        exit();
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Coupon - Purse Palace Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin_style.css">
    <style>
        .form-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
            max-width: 600px;
            margin: 20px auto;
        }
        .form-group { margin-bottom: 25px; }
        label { display: block; font-weight: 600; margin-bottom: 10px; color: var(--text-main); }
        input[type="text"], input[type="number"], input[type="date"], select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e1e1e1;
            border-radius: 10px;
            font-family: 'Poppins', sans-serif;
            background: #fdf9f6;
        }
        .btn-submit {
            background: var(--luxury-black);
            color: var(--luxury-gold);
            padding: 15px 30px;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            width: 100%;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.3s;
        }
        .btn-submit:hover {
            background: var(--luxury-gold);
            color: var(--luxury-black);
        }
    </style>
</head>
<body>
    <?php include 'admin_sidebar.php'; ?>
    <div class="main">
        <h2 style="font-family: 'Playfair Display', serif; font-size: 2rem; border-bottom: 2px solid var(--primary); padding-bottom: 5px; margin-bottom: 30px;">Add New Coupon</h2>
        
        <?php if(isset($error)): ?>
            <div style="color: red; margin-bottom: 20px;"><?= $error ?></div>
        <?php endif; ?>

        <div class="form-card">
            <form method="POST">
                <div class="form-group">
                    <label>Coupon Code</label>
                    <input type="text" name="code" placeholder="e.g. LUXURY20" required>
                </div>
                <div class="form-group">
                    <label>Discount Type</label>
                    <select name="type" required>
                        <option value="percent">Percentage (%)</option>
                        <option value="fixed">Fixed Amount (₹)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Discount Value</label>
                    <input type="number" name="value" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Minimum Order Value (₹)</label>
                    <input type="number" name="min_order" step="0.01" value="0.00">
                </div>
                <div class="form-group">
                    <label>Expiry Date</label>
                    <input type="date" name="expiry_date" required>
                </div>
                <div class="form-group">
                    <label><input type="checkbox" name="status" checked> Active</label>
                </div>
                <button type="submit" class="btn-submit">Create Coupon</button>
            </form>
        </div>
    </div>
</body>
</html>
