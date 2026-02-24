<?php
session_start();

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle Add to Cart
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['product_id'])) {
    $product_id = $_POST['product_id'];
    $qty = intval($_POST['qty']);
    include 'db.php';

    // If product already in cart, update qty
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $qty;
    } else {
        $_SESSION['cart'][$product_id] = $qty;
    }

    // DB Sync
    if (isset($_SESSION['user_id'])) {
        $uid = $_SESSION['user_id'];
        $nQty = $_SESSION['cart'][$product_id];
        $stmt = $conn->prepare("INSERT INTO cart_items (user_id, product_id, quantity) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE quantity = ?");
        // Note: I didn't add the UNIQUE constraint in the previous SQL, let me fix it by checking existence first or using a better SQL
        // Actually, it's better to just delete and re-insert or update if exists
        $check = $conn->prepare("SELECT id FROM cart_items WHERE user_id = ? AND product_id = ?");
        $check->bind_param("ii", $uid, $product_id);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $upd = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE user_id = ? AND product_id = ?");
            $upd->bind_param("iii", $nQty, $uid, $product_id);
            $upd->execute();
        } else {
            $ins = $conn->prepare("INSERT INTO cart_items (user_id, product_id, quantity) VALUES (?, ?, ?)");
            $ins->bind_param("iii", $uid, $product_id, $nQty);
            $ins->execute();
        }
    }

    header("Location: cart.php");
    exit();
}

// Handle Update Cart
if (isset($_POST['update_cart'])) {
    include 'db.php';
    foreach ($_POST['qty'] as $id => $quantity) {
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$id]);
            if (isset($_SESSION['user_id'])) {
                $del = $conn->prepare("DELETE FROM cart_items WHERE user_id = ? AND product_id = ?");
                $del->bind_param("ii", $_SESSION['user_id'], $id);
                $del->execute();
            }
        } else {
            $_SESSION['cart'][$id] = $quantity;
            if (isset($_SESSION['user_id'])) {
                $upd = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE user_id = ? AND product_id = ?");
                $upd->bind_param("iii", $quantity, $_SESSION['user_id'], $id);
                $upd->execute();
            }
        }
    }
}

// Handle Clear Cart
if (isset($_POST['clear_cart'])) {
    if (isset($_SESSION['user_id'])) {
        include 'db.php';
        $del = $conn->prepare("DELETE FROM cart_items WHERE user_id = ?");
        $del->bind_param("i", $_SESSION['user_id']);
        $del->execute();
    }
    $_SESSION['cart'] = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Your Cart</title>
  <style>
    /* === GLOBAL STYLES === */

    .container {
      max-width: 1000px;
      margin: 60px auto;
      background: #fff;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
      border: 1px solid var(--luxury-border);
    }

    .container h2 {
      text-align: center;
      color: var(--luxury-black);
      font-family: 'Playfair Display', serif;
      font-weight: 700;
      margin-bottom: 40px;
      font-size: 2.2rem;
    }

    /* === TABLE STYLES === */
    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 30px;
      font-size: 0.95rem;
    }

    th {
      text-align: left;
      padding: 16px;
      background: var(--luxury-beige);
      color: var(--luxury-black);
      font-weight: 600;
      text-transform: uppercase;
      font-size: 0.85rem;
      letter-spacing: 1px;
      border-bottom: 2px solid var(--luxury-border);
    }

    td {
      padding: 20px 16px;
      border-bottom: 1px solid var(--luxury-border);
      vertical-align: middle;
    }

    tr:last-child td {
      border-bottom: none;
    }

    .product-info {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .product-info img {
      width: 70px;
      height: 70px;
      object-fit: cover;
      border-radius: 8px;
      border: 1px solid var(--luxury-border);
    }

    .product-info span {
      font-weight: 500;
      color: var(--luxury-black);
      font-family: 'Playfair Display', serif;
      font-size: 1.05rem;
    }

    input[type="number"] {
      width: 70px;
      padding: 8px;
      border-radius: 4px;
      border: 1px solid var(--luxury-border);
      text-align: center;
      font-size: 0.95rem;
      transition: all 0.3s ease;
    }

    input[type="number"]:focus {
      border-color: var(--luxury-gold);
      outline: none;
      box-shadow: 0 0 0 2px rgba(212, 175, 55, 0.1);
    }

    td[data-label="Total"],
    td[data-label="Price"] {
      font-weight: 600;
      color: var(--luxury-gold);
    }

    /* === SHIPPING ALERT === */
    .shipping-alert {
      background: #fdf9f6;
      border: 1px solid var(--luxury-gold);
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 25px;
      display: flex;
      align-items: center;
      gap: 12px;
      font-size: 0.9rem;
      color: var(--luxury-black);
    }
    .shipping-alert i {
      color: var(--luxury-gold);
      font-size: 1.2rem;
    }
    .shipping-alert b {
      color: var(--luxury-gold);
    }
    .shipping-fee-row {
      color: #888;
      font-weight: 500;
      font-size: 0.95rem;
    }
    .free-shipping {
      color: #27ae60;
      font-weight: 600;
    }

    /* === GRAND TOTAL === */
    .grand-total-row td {
      font-weight: 700;
      border-top: 2px solid var(--luxury-black);
      color: var(--luxury-black);
      font-size: 1.2rem;
      padding-top: 25px;
    }

    /* === BUTTONS === */
    .actions {
      display: flex;
      justify-content: flex-end;
      gap: 15px;
      flex-wrap: wrap;
      margin-top: 30px;
      border-top: 1px solid var(--luxury-border);
      padding-top: 30px;
    }

    .btn {
      background: var(--luxury-black);
      color: #fff;
      border: 1px solid var(--luxury-black);
      border-radius: 4px;
      padding: 12px 25px;
      font-size: 0.9rem;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      transition: all 0.3s ease;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .btn:hover {
      background: transparent;
      color: var(--luxury-black);
    }

    .btn-outline {
      background: transparent;
      color: var(--luxury-black);
      border: 1px solid var(--luxury-black);
    }

    .btn-outline:hover {
      background: var(--luxury-black);
      color: #fff;
    }

    .btn-gold {
      background: var(--luxury-gold);
      border-color: var(--luxury-gold);
    }

    .btn-gold:hover {
      background: var(--luxury-black);
      border-color: var(--luxury-black);
      color: #fff;
    }

    .btn:disabled {
      background: #ccc;
      border-color: #ccc;
      cursor: not-allowed;
    }

    .btn-remove {
      background: #feebeb;
      color: #ff7675;
      border: none;
      width: 38px;
      height: 38px;
      border-radius: 10px;
      cursor: pointer;
      transition: 0.3s;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.1rem;
    }

    .btn-remove:hover {
      background: #ff7675;
      color: white;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(255, 118, 117, 0.2);
    }

    /* === RESPONSIVE === */
    @media (max-width: 768px) {
      .container {
        padding: 25px;
        margin: 20px;
      }

      table, thead, tbody, th, td, tr {
        display: block;
      }

      th {
        display: none;
      }

      tr {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        margin-bottom: 20px;
        padding: 15px;
        border: 1px solid var(--luxury-border);
      }

      td {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border: none;
        border-bottom: 1px solid var(--luxury-border-muted);
      }

      td::before {
        content: attr(data-label);
        font-weight: 600;
        color: var(--luxury-text-muted);
        text-transform: uppercase;
        font-size: 0.75rem;
      }

      td:last-child {
        border-bottom: none;
      }

      .product-info {
        flex-direction: row;
        align-items: center;
      }

      .product-info img {
        width: 60px;
        height: 60px;
      }
      
      .actions {
        justify-content: center;
      }
    }
  </style>
</head>
<body>
<?php include "header.php"; ?>
<br>
<div class="container">
  <h2>Your Shopping Cart</h2>

  <?php if (!empty($_SESSION['cart'])): ?>
    <?php
    include 'db.php';
    $subtotal = 0;
    foreach ($_SESSION['cart'] as $id => $qty) {
        $sql = "SELECT price FROM products WHERE id=$id";
        $res = $conn->query($sql);
        if ($res && $res->num_rows > 0) {
            $p = $res->fetch_assoc();
            $subtotal += $p['price'] * $qty;
        }
    }
    $shipping_threshold = 999;
    $shipping_fee = ($subtotal < $shipping_threshold) ? 100 : 0;
    ?>

    <?php if ($subtotal < $shipping_threshold): ?>
      <div class="shipping-alert">
        <i class="fas fa-shipping-fast"></i>
        <span>Add <b>₹<?php echo ($shipping_threshold - $subtotal); ?></b> more to your cart for <b>FREE Shipping!</b></span>
      </div>
    <?php else: ?>
      <div class="shipping-alert" style="border-color: #27ae60; background: #f0fff4;">
        <i class="fas fa-check-circle" style="color: #27ae60;"></i>
        <span>Congratulations! You've unlocked <b>FREE Shipping</b> on this order.</span>
      </div>
    <?php endif; ?>
    <form method="POST" action="updatecart.php">
      <table>
        <tr>
        <th>Product</th>
          <th>Price</th>
          <th>Quantity</th>
          <th>Total</th>
          <th>Action</th>
        </tr>
        <?php
        include 'db.php';
        $grand_total = 0;

        foreach ($_SESSION['cart'] as $id => $qty) {
            $sql = "SELECT * FROM products WHERE id=$id";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                $product = $result->fetch_assoc();
                $total = $product['price'] * $qty;
                $grand_total += $total;

                echo "<tr>
                        <td data-label='Product'>
                          <div class='product-info'>
                            <img src='uploads/{$product['image']}' alt='{$product['name']}'>
                            <span>{$product['name']}</span>
                          </div>
                        </td>
                        <td data-label='Price'>₹{$product['price']}</td>
                        <td data-label='Quantity'><input type='number' name='qty[$id]' value='$qty' min='1'></td>
                        <td data-label='Total'>₹$total</td>
                        <td data-label='Action'>
                          <button type='submit' name='remove_id' value='$id' class='btn-remove' title='Remove Item'>
                            <i class='fas fa-trash-alt'></i>
                          </button>
                        </td>
                      </tr>";
            }
        }
        ?>
        <tr>
          <td colspan="4" align="right" class="shipping-fee-row">Subtotal</td>
          <td class="shipping-fee-row">₹<?php echo $grand_total; ?></td>
        </tr>
        <tr>
          <td colspan="4" align="right" class="shipping-fee-row">Shipping Fee</td>
          <td class="shipping-fee-row">
            <?php if ($shipping_fee > 0): ?>
              ₹<?php echo $shipping_fee; ?>
            <?php else: ?>
              <span class="free-shipping">FREE</span>
            <?php endif; ?>
          </td>
        </tr>
        <tr class="grand-total-row">
          <td colspan="4" align="right">Grand Total</td>
          <td>₹<?php echo ($grand_total + $shipping_fee); ?></td>
        </tr>
      </table>

      <div class="actions">
        <button type="submit" name="update_cart" class="btn btn-outline">Update Cart</button>
        <a href="checkout.php" class="btn btn-gold">Checkout Now</a>
      </div>
    </form>
  <?php else: ?>
    <p style="text-align:center;">Your cart is empty!</p>
  <?php endif; ?>
</div>
<br>
<?php include 'footer.php'; ?>
</body>
</html>
