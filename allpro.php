<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: myaccount.php");
    exit;
}
include 'db.php';

// Fetch products
$sql = "SELECT products.*, categories.name AS category_name 
        FROM products 
        LEFT JOIN categories ON products.category_id = categories.id 
        ORDER BY products.id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>All Products - Purse Palace</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin_style.css">
    <style>
        /* Table Style Enhancement */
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

        tr:hover {
            background-color: #fbfbfb;
        }

        img {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            object-fit: cover;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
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
            font-size: 1rem;
        }

        .btn-edit { 
            background-color: var(--secondary); 
            color: white;
            margin-right: 8px; 
        }
        .btn-delete { 
            background-color: #feebeb; 
            color: #ff7675; 
        }

        .btn-edit:hover { 
            background-color: var(--primary); 
            color: var(--secondary); 
            transform: translateY(-2px);
        }
        .btn-delete:hover { 
            background-color: #ff7675; 
            color: white; 
            transform: translateY(-2px);
        }

        .actions-cell {
            display: flex;
            gap: 10px;
            align-items: center;
        }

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
            font-size: 0.9rem;
        }

        .btn-add:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(212, 175, 55, 0.3);
        }

        .status-badge {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .status-active { background: #e3fcef; color: #00b894; }
        .status-inactive { background: #feebeb; color: #ff7675; }
    </style>
</head>

<body>

    <?php include 'admin_sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <h2 style="font-family: 'Playfair Display', serif; font-size: 2rem; border-bottom: 2px solid var(--primary); padding-bottom: 5px;">📦 Product Inventory</h2>
            <a href="addpro.php" class="btn-add"><i class="fas fa-plus"></i> Add Product</a>
        </div>
        <div class="section-card">
            <?php if ($result && $result->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><img src="uploads/<?= htmlspecialchars($row['image']) ?>" alt="Product Image"></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['category_name']) ?></td>
                                <td><span class="status-badge <?= $row['status'] ? "status-active" : "status-inactive" ?>"><?= $row['status'] ? "Active" : "Inactive" ?></span></td>
                                <td class="actions-cell">
                                    <a href="edit-product.php?id=<?= $row['id'] ?>" class="btn-icon btn-edit" title="Edit Product"><i class="fas fa-edit"></i></a>
                                    <a href="delete-product.php?id=<?= $row['id'] ?>" class="btn-icon btn-delete" title="Delete Product"
                                        onclick="return confirm('Are you sure?');"><i class="fas fa-trash-alt"></i></a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>

                </table>
            <?php else: ?>
                <p style="text-align:center;">No products found.</p>
            <?php endif; ?>

            <?php $conn->close(); ?>
        </div>
    </div>

</body>

</html>
