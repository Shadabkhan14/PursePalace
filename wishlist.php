<?php
session_start();
include 'db.php'; // database connection

// Initialize wishlist if not exists
if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

// Add product to wishlist
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']);
    
    // Avoid duplicate entries
    if (!in_array($product_id, $_SESSION['wishlist'])) {
        $_SESSION['wishlist'][] = $product_id;

        // DB Sync
        if (isset($_SESSION['user_id'])) {
            $uId = $_SESSION['user_id'];
            $check = $conn->prepare("SELECT id FROM wishlist_items WHERE user_id = ? AND product_id = ?");
            $check->bind_param("ii", $uId, $product_id);
            $check->execute();
            if ($check->get_result()->num_rows === 0) {
                $ins = $conn->prepare("INSERT INTO wishlist_items (user_id, product_id) VALUES (?, ?)");
                $ins->bind_param("ii", $uId, $product_id);
                $ins->execute();
            }
        }
    }
}

// Fetch wishlist products from DB
$wishlist_products = [];
if (!empty($_SESSION['wishlist'])) {
    $ids = implode(',', $_SESSION['wishlist']);
    $sql = "SELECT * FROM products WHERE id IN ($ids)";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $wishlist_products[] = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wishlist</title>
    <link rel="stylesheet" href="header.css">
    <link rel="stylesheet" href="shop.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--luxury-offwhite);
            color: var(--luxury-text);
            margin: 0;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px 0;
        }

        .container h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            color: var(--luxury-black);
            margin-bottom: 40px;
            text-align: center;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 30px;
        }

        .product-card {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid var(--luxury-border);
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            border-color: var(--luxury-gold);
        }

        .product-card img {
            max-width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .product-card h3 {
            margin: 10px 0;
            font-size: 1.1rem;
            font-family: 'Playfair Display', serif;
            color: var(--luxury-black);
        }

        .product-card .price {
            color: var(--luxury-gold);
            font-weight: 600;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }

        .product-card .btn {
            display: inline-block;
            text-decoration: none;
            color: #fff;
            background-color: var(--luxury-black);
            border-radius: 4px;
            padding: 10px 20px;
            font-size: 0.9rem;
            transition: 0.3s;
            border: 1px solid var(--luxury-black);
            margin-bottom: 10px;
        }

        .product-card .btn:hover {
            background-color: transparent;
            color: var(--luxury-black);
        }

        .remove-btn {
            background: transparent;
            color: #999;
            padding: 5px 10px;
            border: none;
            cursor: pointer;
            font-size: 0.85rem;
            text-decoration: underline;
            transition: 0.3s;
        }

        .remove-btn:hover {
            color: #e74c3c;
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="container">
    <h2 style="text-align:center; margin-bottom:30px;">My Wishlist</h2>
    
    <?php if (!empty($wishlist_products)): ?>
    <div class="product-grid">
        <?php foreach($wishlist_products as $product): ?>
        <div class="product-card">
            <img src="uploads/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
            <h3><?php echo $product['name']; ?></h3>
            <p class="price">₹<?php echo $product['price']; ?></p>
            <a href="product.php?id=<?php echo $product['id']; ?>" class="btn">View Details</a>

            <!-- Remove from Wishlist -->
            <form method="POST" action="remove_wishlist.php" style="margin-top:10px;">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <button type="submit" class="remove-btn">Remove</button>
            </form>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
        <p style="text-align:center;">Your wishlist is empty.</p>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
