<?php
session_start();
include 'db.php';

if (!isset($_POST['order_id']) || !isset($_POST['payment_method'])) {
    header("Location: shop.php");
    exit();
}

$order_id = intval($_POST['order_id']);
$payment_method = $_POST['payment_method'];

// Fetch order info
$sql = "SELECT * FROM orders WHERE id = $order_id";
$result = $conn->query($sql);
if ($result->num_rows === 0) {
    echo "❌ Order not found.";
    exit();
}
$order = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Payment Details - Order #<?= $order_id ?></title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: var(--luxury-offwhite);
      margin: 0;
      color: var(--luxury-text);
    }

    .container {
      max-width: 500px;
      margin: 60px auto;
      background: #fff;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
      border: 1px solid var(--luxury-border);
    }

    h2 {
      text-align: center;
      color: var(--luxury-black);
      font-family: 'Playfair Display', serif;
      margin-bottom: 30px;
      font-size: 1.8rem;
    }

    .order-summary {
      background: var(--luxury-beige);
      padding: 20px;
      border-radius: 8px;
      margin-bottom: 30px;
      border: 1px solid var(--luxury-border);
      text-align: center;
    }

    .form-group {
      margin-bottom: 20px;
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      color: var(--luxury-black);
      font-size: 0.9rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    input {
      width: 100%;
      padding: 12px 15px;
      border: 1px solid var(--luxury-border);
      border-radius: 4px;
      outline: none;
      transition: all 0.3s ease;
      font-family: 'Poppins', sans-serif;
    }

    input:focus {
      border-color: var(--luxury-gold);
      box-shadow: 0 0 0 2px rgba(212, 175, 55, 0.1);
    }

    .btn {
      width: 100%;
      background: var(--luxury-black);
      border: 1px solid var(--luxury-black);
      color: #fff;
      padding: 15px;
      border-radius: 4px;
      font-weight: 600;
      cursor: pointer;
      margin-top: 10px;
      transition: 0.3s;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .btn:hover {
      background: transparent;
      color: var(--luxury-black);
      transform: translateY(-2px);
    }

    .method-badge {
      display: inline-block;
      padding: 5px 15px;
      border-radius: 20px;
      background: var(--luxury-black);
      color: #fff;
      font-size: 0.75rem;
      margin-top: 8px;
      text-transform: uppercase;
      letter-spacing: 1px;
    }
  </style>
</head>
<body>
<?php include 'header.php'; ?>

<div class="container">
  <h2>Payment Details</h2>
  
  <div class="order-summary">
    <strong>Order #<?= $order_id ?></strong><br>
    <span class="method-badge"><?= strtoupper($payment_method) ?></span><br>
    <span style="font-size: 22px; color: var(--luxury-gold); font-weight: bold; display: block; margin-top: 10px; font-family: 'Playfair Display', serif;">₹<?= number_format($order['total'], 2) ?></span>
  </div>

  <form action="process_final_payment.php" method="POST">
    <input type="hidden" name="order_id" value="<?= $order_id ?>">
    <input type="hidden" name="payment_method" value="<?= $payment_method ?>">

    <?php if ($payment_method === 'card'): ?>
      <div class="form-group">
        <label>Cardholder Name</label>
        <input type="text" name="card_name" placeholder="Full Name on Card" required pattern="[A-Za-z\s]+">
      </div>
      <div class="form-group">
        <label>Card Number</label>
        <input type="text" name="card_number" placeholder="XXXX XXXX XXXX XXXX" required pattern="\d{16}" maxlength="16">
      </div>
      <div style="display: flex; gap: 15px;">
        <div class="form-group" style="flex: 1;">
          <label>Expiry (MM/YY)</label>
          <input type="text" name="expiry" placeholder="MM/YY" required pattern="\d{2}/\d{2}">
        </div>
        <div class="form-group" style="flex: 1;">
          <label>CVV</label>
          <input type="password" name="cvv" placeholder="123" required pattern="\d{3}" maxlength="3">
        </div>
      </div>

    <?php elseif ($payment_method === 'upi'): ?>
      <div class="form-group">
        <label>UPI ID</label>
        <input type="text" name="upi_id" placeholder="yourname@bank" required pattern=".+@.+">
        <p style="font-size: 12px; color: #888; margin-top: 5px;">Example: user@okaxis, john@ybl</p>
      </div>

    <?php elseif ($payment_method === 'paypal'): ?>
      <div class="form-group">
        <label>PayPal Email</label>
        <input type="email" name="paypal_email" placeholder="email@example.com" required>
      </div>

    <?php elseif ($payment_method === 'cod'): ?>
      <div style="text-align: center; margin-bottom: 20px;">
        <p>You have selected <strong>Cash on Delivery</strong>.</p>
        <p style="font-size: 14px; color: #666;">Please confirm your order to proceed. You will pay when the item is delivered.</p>
      </div>
    <?php endif; ?>

    <button type="submit" class="btn">
      <i class="fa-solid fa-circle-check"></i> 
      <?= ($payment_method === 'cod') ? 'Confirm Order' : 'Complete Payment' ?>
    </button>
  </form>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
