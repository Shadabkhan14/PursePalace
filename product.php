<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db.php'; // database connection

// --- Fetch the main product ---
if (!isset($_GET['id'])) {
  die("Product not found!");
}

$id = intval($_GET['id']);
$sqlProduct = "SELECT * FROM products WHERE id = $id LIMIT 1";
$resultProduct = $conn->query($sqlProduct);

if ($resultProduct->num_rows == 0) {
  die("Product not found!");
}

$product = $resultProduct->fetch_assoc();

// --- Fetch all other products for "Other Products" grid ---
$sqlAll = "SELECT * FROM products WHERE id != $id ORDER BY id DESC";
$resultAll = $conn->query($sqlAll);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="header.css">
  <link rel="stylesheet" href="shop.css">
  <title><?php echo $product['name']; ?> - Product Details</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      background: var(--luxury-offwhite);
      color: var(--luxury-text);
    }

    .container {
      width: 90%;
      max-width: 1200px;
      margin: auto;
      padding: 20px 0;
      display: flex;
      flex-wrap: wrap;
      gap: 30px;
    }

    .image-section {
      flex: 1;
      min-width: 300px;
    }

    .image-section img {
      width: 100%;
      border-radius: 8px;
      object-fit: cover;
    }

    .details-section {
      flex: 2;
      min-width: 300px;
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }

    .details-section h2 {
      font-family: 'Playfair Display', serif;
      margin-bottom: 5px;
      color: var(--luxury-black);
    }

    .rating {
      color: var(--luxury-gold);
      font-size: 14px;
      margin-bottom: 10px;
    }

    .price {
      color: var(--luxury-gold);
      font-size: 22px;
      font-weight: bold;
      margin: 10px 0;
    }

    .old-price {
      text-decoration: line-through;
      color: #999;
      font-size: 16px;
      margin-left: 10px;
    }

    .discount {
      color: var(--luxury-gold-muted);
      font-weight: bold;
      margin-left: 10px;
    }

    .description {
      margin: 15px 0;
      line-height: 1.6;
    }
    form{
      display: inline-block;
    }
    .btn {
      display:inline-block;
      padding: 12px 25px;
      background: var(--luxury-black);
      color: #fff;
      border-radius: 4px;
      text-decoration: none;
      transition: 0.3s;
      border: 1px solid var(--luxury-black);
      cursor: pointer;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .btn:hover {
      background: transparent;
      color: var(--luxury-black);
    }

    .wishlist {
      margin-left: 10px;
      background: #fff;
      color: #333;
      border: 1px solid #333;
    }

    .wishlist:hover {
      background: var(--luxury-gold);
      border-color: var(--luxury-gold);
      color: #fff;
    }

    .size-options button {
      margin: 5px;
      padding: 8px 15px;
      border: 1px solid #ddd;
      background: #fff;
      cursor: pointer;
      border-radius: 5px;
    }

    .size-options button:hover {
      background: var(--luxury-gold);
      color: #fff;
      border-color: var(--luxury-gold);
    }

    .offers {
      background: #f9f9f9;
      padding: 10px;
      border-radius: 5px;
      margin-top: 20px;
      font-size: 14px;
    }

    .offers h4 {
      margin: 5px 0;
    }

    .offers ul {
      margin: 0;
      padding-left: 20px;
    }

    .delivery {
      margin: 15px 0;
    }

    .delivery input {
      padding: 8px;
      width: 200px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    /* Product Grid for other products */
    .product-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
      margin-top: 40px;
    }

    .product-card {
      background: #fff;
      padding: 15px;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
      text-align: center;
      transition: 0.3s;
    }

    .product-card:hover {
      transform: translateY(-5px);
    }

    .product-card img {
      max-width: 100%;
      height: 200px;
      object-fit: cover;
      border-radius: 8px;
    }

    .product-card h3 {
      margin: 10px 0;
      font-size: 14px;
      font-weight: 500;
      color: var(--luxury-black);
    }

    .product-card .price {
      color: var(--luxury-gold);
      font-weight: bold;
      margin-bottom: 10px;
    }
  </style>
</head>

<body>

  <?php include 'header.php'; ?>

  <div class="container">
    <!-- Image -->
    <div class="image-section">
      <img src="uploads/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
    </div>

    <!-- Details -->
    <div class="details-section">
      <h2><?php echo $product['name']; ?></h2>
      <div class="rating">⭐ 4.5 | 20 Ratings</div>

      <p class="price">₹<?php echo $product['price']; ?>
        <!-- <span class="old-price">₹<?php echo isset($product['old_price']) ? $product['old_price'] : 2999; ?></span> -->
        <!-- <span class="discount">(<?php echo isset($product['discount']) ? $product['discount'] : '25%'; ?> OFF)</span> -->
      </p>

      <!-- <p><strong>Color:</strong> <?php echo $product['color']; ?></p> -->
      <!-- <p><strong>Brand:</strong> <?php echo $product['brand']; ?></p> -->
      <p><strong>Available Quantity:</strong> <?php echo $product['qty']; ?></p>
      <p class="description"><?php echo $product['description']; ?></p>

      <!-- Size Options -->
      <!-- <div class="size-options">
        <p><strong>Select Size (Age Group):</strong></p>
        <button>2-4Y</button>
        <button>4-6Y</button>
        <button>6-8Y</button>
        <button>8-10Y</button>
      </div> -->

      <!-- Cart + Wishlist -->
      <form action="cart.php" method="POST" style="margin-top:15px;">
        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
        <input type="number" name="qty" value="1" min="1" style="padding:8px; width:60px;">
        <button type="submit" class="btn">Add to Cart</button>
        <!-- Wishlist Button -->
      </form>
        <form action="wishlist.php" method="POST">
          <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
          <button type="submit" class="btn ">♡ Wishlist</button>
        </form>
        

      <!-- Delivery -->
      <div class="delivery">
        <p><strong>Delivery Options:</strong></p>
        <input type="text" id="pincode-input" placeholder="Enter 6-digit Pincode" maxlength="6">
        <button id="check-pincode-btn" class="btn" style="padding:8px 15px;">Check</button>
        <div id="pincode-msg" style="margin-top: 10px; font-size: 14px; font-weight: bold;"></div>
      </div>

      <!-- Offers -->
      <div class="offers">
        <h4>Best Offers</h4>
        <ul>
          <li>Best Price: ₹549</li>
          <li>10% off with code <strong>HAPPY123</strong></li>
          <li>500₹ off on orders above 4999₹</li>
          <li>Easy 7 days returns & exchanges</li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Other Products Grid -->
  <h2 style="text-align:center; margin-top:50px;">Other Products</h2>
  <div class="product-grid">
    <?php if ($resultAll->num_rows > 0): ?>
      <?php while ($row = $resultAll->fetch_assoc()): ?>
        <div class="product-card">
          <img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
          <h3><?php echo $row['name']; ?></h3>
          <p class="price">₹<?php echo $row['price']; ?></p>
          <a href="product.php?id=<?php echo $row['id']; ?>" class="btn">View Details</a>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p style="text-align:center;">No other products available.</p>
    <?php endif; ?>
  </div>

  <?php include 'footer.php'; ?>

  <script>
    document.getElementById('check-pincode-btn').addEventListener('click', function() {
      const pincodeInput = document.getElementById('pincode-input');
      const pincodeMsg = document.getElementById('pincode-msg');
      const pincode = pincodeInput.value.trim();

      // Clear previous message
      pincodeMsg.innerHTML = '';
      pincodeMsg.style.color = 'inherit';

      // Validation: Exactly 6 digits
      if (!/^[0-9]{6}$/.test(pincode)) {
        pincodeMsg.innerHTML = '❌ Please enter a valid 6-digit pincode.';
        pincodeMsg.style.color = 'red';
        return;
      }

      pincodeMsg.innerHTML = 'Checking...';
      pincodeMsg.style.color = '#555';

      fetch(`check_pincode.php?pincode=${pincode}`)
        .then(response => response.json())
        .then(data => {
          if (data.available) {
            pincodeMsg.innerHTML = `✅ ${data.message}`;
            pincodeMsg.style.color = '#28a745';
          } else {
            pincodeMsg.innerHTML = `❌ ${data.message}`;
            pincodeMsg.style.color = '#dc3545';
          }
        })
        .catch(err => {
          console.error('Error:', err);
          pincodeMsg.innerHTML = '⚠️ Something went wrong. Please try again later.';
          pincodeMsg.style.color = 'orange';
        });
    });

    // Optional: Trigger check on Enter key
    document.getElementById('pincode-input').addEventListener('keypress', function(e) {
      if (e.key === 'Enter') {
        document.getElementById('check-pincode-btn').click();
      }
    });
  </script>
</body>

</html>