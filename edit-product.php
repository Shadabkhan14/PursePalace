<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: myaccount.php");
    exit;
}
include 'db.php';

// Get product ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Product ID missing!");
}
$id = intval($_GET['id']);

// Update on form submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Sanitize inputs
    $name = $conn->real_escape_string($_POST['name']);
    $category_id = intval($_POST['category_id']);
    $brand = $conn->real_escape_string($_POST['brand']);
    $color = $conn->real_escape_string($_POST['color']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = floatval($_POST['price']);
    $qty = intval($_POST['qty']);
    $status = isset($_POST['status']) ? 1 : 0;
    $trending = isset($_POST['trending']) ? 1 : 0;

    // Handle image upload
    if (!empty($_FILES['image']['name'])) {
        $imgName = time() . "_" . basename($_FILES['image']['name']);
        $target = "uploads/" . $imgName;
        move_uploaded_file($_FILES['image']['tmp_name'], $target);

        $sql = "UPDATE products 
                SET name='$name',
                    category_id='$category_id',
                    brand='$brand',
                    color='$color',
                    description='$description',
                    price='$price',
                    qty='$qty',
                    status='$status',
                    trending='$trending',
                    image='$imgName'
                WHERE id=$id";
    } else {
        $sql = "UPDATE products 
                SET name='$name',
                    category_id='$category_id',
                    brand='$brand',
                    color='$color',
                    description='$description',
                    price='$price',
                    qty='$qty',
                    status='$status',
                    trending='$trending'
                WHERE id=$id";
    }

    if ($conn->query($sql) === TRUE) {
        header("Location: allpro.php?msg=Product updated successfully");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}

// Fetch product data
$result = $conn->query("SELECT * FROM products WHERE id=$id");
$product = $result->fetch_assoc();
if (!$product) {
    die("Product not found!");
}

// Fetch active categories
$cat_result = $conn->query("SELECT id, name FROM categories WHERE status = 1 ORDER BY name ASC");
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Product - Purse Palace</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin_style.css">
    <style>
        .form-container {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
            margin-top: 30px;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 25px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        label {
            font-weight: 600;
            color: var(--text-main);
            font-size: 0.95rem;
        }

        input[type="text"],
        input[type="number"],
        select,
        textarea,
        input[type="file"] {
            padding: 12px 15px;
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            font-size: 1rem;
            outline: none;
            transition: 0.3s;
            background: #fdfdfd;
        }

        input:focus, select:focus, textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.1);
            background: white;
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        .current-image {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 15px;
            padding: 15px;
            background: #f8f9fd;
            border-radius: 12px;
        }

        .current-image img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .status-box {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-top: 10px;
            background: #f8f9fd;
            padding: 15px 20px;
            border-radius: 12px;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            font-weight: 500;
        }

        .checkbox-group input {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-top: 40px;
            padding-top: 25px;
            border-top: 1px solid #f0f0f0;
        }

        .btn {
            padding: 14px 30px;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            border: none;
            font-size: 1rem;
            text-decoration: none;
        }

        .btn-update {
            background: var(--primary);
            color: var(--secondary);
        }

        .btn-update:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
        }

        .btn-cancel {
            background: #f1f1f1;
            color: var(--text-main);
            text-align: center;
        }

        .btn-cancel:hover {
            background: #e5e5e5;
        }
    </style>
</head>

<body>

    <?php include 'admin_sidebar.php'; ?>

    <!-- Main -->
    <div class="main">
        <h2 style="font-family: 'Playfair Display', serif; font-size: 2rem; border-bottom: 2px solid var(--primary); padding-bottom: 5px; display: inline-block;">Update Product</h2>
        
        <div class="form-container">
            <form method="post" enctype="multipart/form-data">

                <div class="form-row">
                    <div class="form-group">
                        <label>Product Name</label>
                        <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Select Category</label>
                        <select name="category_id" required>
                            <option value="">-- Select Category --</option>
                            <?php 
                            // Re-fetch categories as the previous loop might have exhausted the result
                            $cat_result = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
                            while ($cat = $cat_result->fetch_assoc()): 
                            ?>
                                <option value="<?= $cat['id'] ?>" <?= ($product['category_id'] == $cat['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['name']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group full-width">
                        <label>Full Description</label>
                        <textarea name="description"><?= htmlspecialchars($product['description']) ?></textarea>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Quantity</label>
                        <input type="number" name="qty" value="<?= $product['qty'] ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Price (₹)</label>
                        <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Product Image</label>
                        <div class="current-image">
                            <img src="uploads/<?= $product['image'] ?>" alt="Current">
                            <span>Change Image:</span>
                        </div>
                        <input type="file" name="image">
                    </div>

                    <div class="form-group">
                        <label>Attributes</label>
                        <div class="status-box">
                            <label class="checkbox-group"><input type="checkbox" name="status" <?= $product['status'] ? "checked" : "" ?>> Active Status</label>
                            <label class="checkbox-group"><input type="checkbox" name="trending" <?= $product['trending'] ? "checked" : "" ?>> Trending Product</label>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="allpro.php" class="btn btn-cancel">Cancel</a>
                    <button type="submit" class="btn btn-update">Save Product Details</button>
                </div>
            </form>
        </div>
    </div>

</body>

</html>