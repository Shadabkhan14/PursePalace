<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: myaccount.php");
    exit;
}
include 'db.php';

// Fetch coupons
$sql = "SELECT * FROM coupons ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Coupons - Purse Palace Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin_style.css">
    <style>
        .section-card {
            background: white;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 18px 15px;
            text-align: left;
            border-bottom: 1px solid #f0f0f0;
        }

        th {
            color: var(--text-light);
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            font-size: 0.95rem;
            color: var(--text-main);
        }

        .btn-icon {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-edit { background: var(--secondary); color: white; margin-right: 8px; }
        .btn-delete { background: #feebeb; color: #ff7675; }

        .btn-edit:hover { background: var(--primary); color: var(--secondary); transform: translateY(-2px); }
        .btn-delete:hover { background: #ff7675; color: white; transform: translateY(-2px); }

        .btn-add {
            background: var(--primary);
            color: var(--secondary);
            padding: 12px 25px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.2);
        }

        .status-badge {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .status-active { background: #e3fcef; color: #00b894; }
        .status-inactive { background: #feebeb; color: #ff7675; }

        .coupon-code {
            font-family: monospace;
            background: #f8f9fd;
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: 600;
            color: var(--luxury-gold);
        }
    </style>
</head>

<body>

    <?php include 'admin_sidebar.php'; ?>

    <div class="main">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <h2 style="font-family: 'Playfair Display', serif; font-size: 2rem; border-bottom: 2px solid var(--primary); padding-bottom: 5px;">🎟️ Coupons</h2>
            <a href="addcoupon.php" class="btn-add"><i class="fas fa-plus"></i> New Coupon</a>
        </div>

        <div class="section-card">
            <?php if ($result && $result->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Type</th>
                            <th>Value</th>
                            <th>Min Order</th>
                            <th>Expiry</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><span class="coupon-code"><?= htmlspecialchars($row['code']) ?></span></td>
                                <td><?= ucfirst($row['type']) ?></td>
                                <td><?= $row['type'] == 'percent' ? $row['value'] . '%' : '₹' . $row['value'] ?></td>
                                <td>₹<?= $row['min_order'] ?></td>
                                <td><?= date('d M Y', strtotime($row['expiry_date'])) ?></td>
                                <td>
                                    <span class="status-badge <?= $row['status'] ? 'status-active' : 'status-inactive' ?>">
                                        <?= $row['status'] ? 'Active' : 'Inactive' ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="editcoupon.php?id=<?= $row['id'] ?>" class="btn-icon btn-edit" title="Edit"><i class="fas fa-edit"></i></a>
                                    <a href="deletecoupon.php?id=<?= $row['id'] ?>" class="btn-icon btn-delete" onclick="return confirm('Delete this coupon?');" title="Delete"><i class="fas fa-trash-alt"></i></a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="text-align:center;">No coupons found. Create one to get started!</p>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>
