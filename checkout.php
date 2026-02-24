<?php
session_start();
include 'db.php'; // database connection

if (!isset($_SESSION['user'])) {
    $_SESSION['error'] = "Please log in to complete your checkout.";
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
  echo "<p>Your cart is empty. <a href='shop.php'>Go Shopping</a></p>";
  exit();
}

// Fetch user details for auto-fill
$user_name = $_SESSION['user'];
$reg_name = '';
$reg_email = '';
$reg_phone = '';

$user_stmt = $conn->prepare("SELECT first_name, last_name, email, mobile FROM users WHERE first_name = ? LIMIT 1");
$user_stmt->bind_param("s", $user_name);
$user_stmt->execute();
$user_res = $user_stmt->get_result();
if ($u_row = $user_res->fetch_assoc()) {
    $reg_name = $u_row['first_name'] . ' ' . $u_row['last_name'];
    $reg_email = $u_row['email'];
    $reg_phone = $u_row['mobile'];
}
$user_stmt->close();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $name          = $_POST['name'];
  $email         = $_POST['email'];
  $phone         = $_POST['phone'];
  $pincode       = $_POST['pincode'];
  $address_line  = $_POST['address_line'];
  $locality      = $_POST['locality'];
  $city          = $_POST['city'];
  $state         = $_POST['state'];
  $address_type  = $_POST['address_type'];

  // Combine address fields into one
  $address = "$address_line, $locality, $city - $pincode, $state ($address_type)";

  // Calculate total and apply coupon if exists
  $grand_total = 0;
  foreach ($_SESSION['cart'] as $id => $qty) {
    $sql = "SELECT * FROM products WHERE id=$id";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
      $product = $result->fetch_assoc();
      $grand_total += $product['price'] * $qty;
    }
  }

  $coupon_code = null;
  $discount_amount = 0;

  if (isset($_SESSION['coupon'])) {
      $coupon_code = $_SESSION['coupon']['code'];
      $discount_amount = $_SESSION['coupon']['discount'];
      // Recalculate if needed, but we'll trust the session for now or better, re-verify
      // Re-verifying is safer
      $stmtCoupon = $conn->prepare("SELECT * FROM coupons WHERE code = ? AND status = 1 AND expiry_date >= CURDATE() LIMIT 1");
      $stmtCoupon->bind_param("s", $coupon_code);
      $stmtCoupon->execute();
      $couponRes = $stmtCoupon->get_result();
      if ($couponData = $couponRes->fetch_assoc()) {
          if ($grand_total >= $couponData['min_order']) {
              if ($couponData['type'] == 'percent') {
                  $discount_amount = ($grand_total * $couponData['value']) / 100;
              } else {
                  $discount_amount = $couponData['value'];
              }
          } else {
              $discount_amount = 0;
              $coupon_code = null;
          }
      } else {
          $discount_amount = 0;
          $coupon_code = null;
      }
  }

  $shipping_fee = ($grand_total < 999) ? 100 : 0;
  $final_total = $grand_total + $shipping_fee - $discount_amount;

  // Insert into orders
  $stmt = $conn->prepare("INSERT INTO orders (name,email,phone,address,total,coupon_code,discount_amount,shipping_fee) VALUES (?,?,?,?,?,?,?,?)");
  $stmt->bind_param("ssssdsdd", $name, $email, $phone, $address, $final_total, $coupon_code, $discount_amount, $shipping_fee);
  $stmt->execute();
  $order_id = $stmt->insert_id;

  // Insert order items
  foreach ($_SESSION['cart'] as $id => $qty) {
    $sql = "SELECT * FROM products WHERE id=$id";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
      $product = $result->fetch_assoc();
      $price = $product['price'];
      $stmtItem = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?,?,?,?)");
      $stmtItem->bind_param("iiid", $order_id, $id, $qty, $price);
      $stmtItem->execute();
    }
  }

  // Clear cart and coupon
  $_SESSION['cart'] = [];
  unset($_SESSION['coupon']);

  header("Location: payment.php?order_id=$order_id");
  exit();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout</title>
  <style>
    /* === GLOBAL STYLES === */
    body {
      font-family: 'Poppins', sans-serif;
      background-color: var(--luxury-offwhite);
      margin: 0;
      color: var(--luxury-text);
    }

    /* === PAGE CONTAINER === */
    .checkout-container {
      max-width: 1100px;
      margin: 60px auto;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
      display: grid;
      grid-template-columns: 1.8fr 1.2fr;
      gap: 40px;
      padding: 40px;
      border: 1px solid var(--luxury-border);
    }

    @media (max-width: 900px) {
      .checkout-container {
        grid-template-columns: 1fr;
        padding: 25px;
      }
    }

    /* === LEFT: FORM === */
    .checkout-left h2 {
      font-family: 'Playfair Display', serif;
      font-size: 1.8rem;
      margin-bottom: 30px;
      font-weight: 700;
      border-bottom: 2px solid var(--luxury-gold);
      padding-bottom: 10px;
      display: inline-block;
      color: var(--luxury-black);
    }

    .form-group {
      margin-bottom: 20px;
    }

    label {
      display: block;
      font-weight: 600;
      margin-bottom: 8px;
      font-size: 0.9rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      color: var(--luxury-black);
    }

    input,
    textarea {
      width: 100%;
      padding: 12px 15px;
      border: 1px solid var(--luxury-border);
      border-radius: 4px;
      font-size: 0.95rem;
      transition: all 0.3s ease;
      background-color: #fff;
    }

    input:focus,
    textarea:focus {
      border-color: var(--luxury-gold);
      outline: none;
      box-shadow: 0 0 0 2px rgba(212, 175, 55, 0.1);
    }

    .radio-group label {
      display: inline-block;
      margin-right: 20px;
      font-weight: 500;
      font-size: 0.95rem;
      text-transform: none;
      letter-spacing: 0;
      cursor: pointer;
    }

    /* === RIGHT: ORDER SUMMARY === */
    .checkout-summary {
      background: var(--luxury-beige);
      border: 1px solid var(--luxury-border);
      border-radius: 8px;
      padding: 30px;
      height: fit-content;
    }

    .checkout-summary h3 {
      font-family: 'Playfair Display', serif;
      font-size: 1.4rem;
      font-weight: 700;
      margin-bottom: 20px;
      border-bottom: 1px solid var(--luxury-border);
      padding-bottom: 10px;
      color: var(--luxury-black);
    }

    .summary-row {
      display: flex;
      justify-content: space-between;
      margin-bottom: 15px;
      font-size: 0.95rem;
    }

    .summary-row.total {
      font-weight: 700;
      font-size: 1.1rem;
      margin-top: 20px;
      border-top: 1px solid var(--luxury-border);
      padding-top: 15px;
      color: var(--luxury-black);
    }

    .checkout-btn {
      display: block;
      width: 100%;
      background: var(--luxury-black);
      color: #fff;
      border: 1px solid var(--luxury-black);
      border-radius: 4px;
      padding: 15px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      margin-top: 25px;
      transition: all 0.3s ease;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .checkout-btn:hover {
      background: transparent;
      color: var(--luxury-black);
    }

    .payment-icons {
      margin-top: 30px;
      text-align: center;
      padding-top: 20px;
      border-top: 1px solid var(--luxury-border);
    }

    .payment-icons img {
      height: 24px;
      margin: 0 8px;
      opacity: 0.7;
      filter: grayscale(100%);
      transition: 0.3s;
    }

    .payment-icons img:hover {
      filter: grayscale(0%);
      opacity: 1;
    }

    /* === COUPON SECTION === */
    .coupon-section {
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid var(--luxury-border);
    }
    .coupon-input-group {
        display: flex;
        gap: 10px;
        margin-top: 10px;
    }
    .coupon-input-group input {
        flex: 1;
        text-transform: uppercase;
    }
    .btn-apply {
        background: var(--luxury-gold);
        color: var(--luxury-black);
        border: none;
        padding: 0 20px;
        border-radius: 4px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }
    .btn-apply:hover {
        background: var(--luxury-black);
        color: var(--luxury-gold);
    }
    .discount-row {
        color: #27ae60;
        font-weight: 600;
        display: none;
    }
    #coupon-msg {
        font-size: 0.85rem;
        margin-top: 8px;
        display: block;
    }

    @media (max-width: 768px) {
      .checkout-summary {
        margin-top: 30px;
      }
    }
  </style>
</head>

<body>
  <?php include "header.php"; ?>
  <br>
  <div class="checkout-container">
    <!-- LEFT SIDE: FORM -->
    <div class="checkout-left">
      <h2>Checkout</h2>
      <form method="POST">
        <div class="form-group">
          <label>Full Name</label>
          <input type="text" name="name" value="<?= htmlspecialchars($reg_name) ?>" required pattern="[A-Za-z\s]+" title="Please enter letters only">
        </div>


        <div class="form-group">
          <label>Mobile No</label>
          <input type="tel"
            name="phone"
            value="<?= htmlspecialchars($reg_phone) ?>"
            required
            pattern="[0-9]{10}"
            maxlength="10"
            title="Please enter a 10-digit phone number"
            oninput="this.value = this.value.replace(/[^0-9]/g, '')">
        </div>


        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" value="<?= htmlspecialchars($reg_email) ?>" required>
        </div>

        <div class="form-group">
          <label>Pin Code</label>
          <input type="text"
            name="pincode"
            required
            pattern="[0-9]{6}"
            maxlength="6"
            title="Please enter a valid 6-digit pin code"
            oninput="this.value = this.value.replace(/[^0-9]/g, '')">
        </div>


        <div class="form-group">
          <label>Address (House No, Building, Street, Area)</label>
          <textarea name="address_line" rows="2" required></textarea>
        </div>

        <div class="form-group">
          <label>Locality / Town</label>
          <input type="text" name="locality" required>
        </div>

        <div class="form-group">
          <label>City / District</label>
          <input type="text" name="city" required>
        </div>

        <div class="form-group">
          <label>State</label>
          <input type="text" name="state" required>
        </div>

        <div class="form-group radio-group">
          <label>Address Type</label>
          <label><input type="radio" name="address_type" value="Home" checked> Home</label>
          <label><input type="radio" name="address_type" value="Office"> Office</label>
        </div>

        <button type="submit" class="checkout-btn">Place Order</button>
      </form>
    </div>

    <!-- RIGHT SIDE: ORDER SUMMARY -->
    <div class="checkout-summary">
      <h3>Order Summary</h3>
      <?php
      $grand_total = 0;
      foreach ($_SESSION['cart'] as $id => $qty) {
        $sql = "SELECT * FROM products WHERE id=$id";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
          $product = $result->fetch_assoc();
          $total = $product['price'] * $qty;
          $grand_total += $total;
          echo "
            <div class='summary-row'>
              <span>{$product['name']} × {$qty}</span>
              <span>₹{$total}</span>
            </div>
          ";
        }
      }
      ?>
      <div class="summary-row total">
        <span>Subtotal</span>
        <span>₹<?php echo $grand_total; ?></span>
      </div>
      <div class="summary-row">
        <span>Shipping Fee</span>
        <span><?php echo ($grand_total < 999) ? '₹100.00' : '<span style="color:#27ae60">FREE</span>'; ?></span>
      </div>
      <div class="summary-row total">
        <span>Grand Total</span>
        <?php $initial_shipping = ($grand_total < 999) ? 100 : 0; ?>
        <span id="final-total">₹<?php echo ($grand_total + $initial_shipping); ?></span>
      </div>

      <!-- Coupon Applied (Hidden by default) -->
      <div class="summary-row discount-row" id="discount-row">
        <span id="coupon-label">Discount</span>
        <span id="discount-val">-₹0.00</span>
      </div>

      <!-- Coupon Input -->
      <div class="coupon-section">
          <label>Have a coupon?</label>
          <div class="coupon-input-group">
              <input type="text" id="coupon-code" placeholder="Enter code">
              <button type="button" class="btn-apply" onclick="applyCoupon()">Apply</button>
          </div>
          <span id="coupon-msg"></span>
      </div>

      <div class="payment-icons">
        <img src="https://upload.wikimedia.org/wikipedia/commons/4/41/Visa_Logo.png" alt="Visa">
        <img src="https://upload.wikimedia.org/wikipedia/commons/0/04/Mastercard-logo.png" alt="MasterCard">
        <img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg" alt="PayPal">
      </div>
    </div>
  </div>

  <br>
  <?php include 'footer.php'; ?>

  <script>
  function applyCoupon() {
      const codeInput = document.getElementById('coupon-code');
      if (!codeInput) return;
      
      const code = codeInput.value.trim();
      const msg = document.getElementById('coupon-msg');
      const subtotal = <?php echo $grand_total; ?>;
      const shipping = (subtotal < 999) ? 100 : 0;

      if (!code) {
          msg.style.color = 'red';
          msg.innerText = 'Please enter a coupon code.';
          return;
      }

      fetch('apply_coupon.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: `coupon_code=${encodeURIComponent(code)}&cart_total=${subtotal}`
      })
      .then(response => response.json())
      .then(data => {
          if (data.success) {
              msg.style.color = '#27ae60';
              msg.innerText = data.message;
              
              const discountRow = document.getElementById('discount-row');
              if (discountRow) {
                  discountRow.style.display = 'flex';
                  document.getElementById('coupon-label').innerText = `Discount (${code})`;
                  document.getElementById('discount-val').innerText = `-₹${data.discount.toFixed(2)}`;
                  
                  // Final total = Subtotal + Shipping - Discount
                  const finalTotal = subtotal + shipping - data.discount;
                  document.getElementById('final-total').innerText = `₹${finalTotal.toFixed(2)}`;
              }
          } else {
              if (msg) {
                  msg.style.color = 'red';
                  msg.innerText = data.message;
              }
              const discountRow = document.getElementById('discount-row');
              if (discountRow) {
                  discountRow.style.display = 'none';
              }
              const finalTotalElem = document.getElementById('final-total');
              if (finalTotalElem) {
                  finalTotalElem.innerText = `₹${cartTotal.toFixed(2)}`;
              }
          }
      })
      .catch(err => {
          console.error(err);
          if (msg) {
             msg.style.color = 'red';
             msg.innerText = 'Something went wrong. Please try again.';
          }
      });
  }
  </script>
</body>

</html>