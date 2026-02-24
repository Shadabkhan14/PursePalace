<?php
session_start();
include 'db.php'; // Database connection

if (!isset($_GET['order_id'])) {
    echo "<p>❌ No order ID provided.</p>";
    exit();
}

$order_id = intval($_GET['order_id']);
$sql = "SELECT * FROM orders WHERE id = $order_id";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    echo "<p>❌ Order not found.</p>";
    exit();
}

$order = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Payment - Order #<?= $order['id'] ?></title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background-color: var(--luxury-offwhite);
      color: var(--luxury-text);
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    .container {
      background: #fff;
      max-width: 550px;
      width: 95%;
      margin: 60px auto;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.05);
      border: 1px solid var(--luxury-border);
    }

    h2 {
      text-align: center;
      color: var(--luxury-black);
      font-family: 'Playfair Display', serif;
      font-size: 1.8rem;
      font-weight: 700;
      margin-bottom: 30px;
    }

    h2 span {
      display: block;
      font-size: 0.9rem;
      color: var(--luxury-text-muted);
      margin-top: 5px;
      font-family: 'Poppins', sans-serif;
      font-weight: 400;
      letter-spacing: 1px;
    }

    /* ===== Details Box ===== */
    .details {
      background: var(--luxury-beige);
      border-radius: 8px;
      padding: 25px;
      border: 1px solid var(--luxury-border);
      margin-bottom: 30px;
    }

    .details p {
      display: flex;
      justify-content: flex-start;
      gap: 12px;
      align-items: start;
      margin: 12px 0;
      font-size: 0.95rem;
      color: var(--luxury-text);
    }

    .details p strong {
        color: var(--luxury-black);
        min-width: 80px;
    }

    .amount {
      font-size: 1.2rem;
      font-weight: 700;
      color: var(--luxury-gold);
      border-top: 1px solid var(--luxury-border);
      padding-top: 15px;
      text-align: right;
      font-family: 'Playfair Display', serif;
    }

    /* ===== Payment Methods ===== */
    .payment-methods {
      margin-top: 30px;
    }

    .payment-methods h3 {
      text-align: center;
      color: var(--luxury-black);
      font-family: 'Playfair Display', serif;
      font-weight: 600;
      margin-bottom: 25px;
      font-size: 1.3rem;
    }

    .methods-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px;
    }

    .method {
      border: 1px solid var(--luxury-border);
      border-radius: 8px;
      padding: 20px;
      text-align: center;
      cursor: pointer;
      transition: all 0.3s ease;
      background: #fff;
      font-weight: 500;
      color: var(--luxury-text);
      font-size: 0.9rem;
    }

    .method i {
      font-size: 24px;
      display: block;
      margin-bottom: 10px;
      color: var(--luxury-gold);
      transition: 0.3s;
    }

    .method:hover {
      transform: translateY(-3px);
      border-color: var(--luxury-gold);
      box-shadow: 0 5px 15px rgba(212, 175, 55, 0.1);
    }

    .method.active {
      border-color: var(--luxury-gold);
      background: var(--luxury-black);
      color: #fff;
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .method.active i {
      color: var(--luxury-gold);
    }

    /* ===== Button ===== */
    form {
      text-align: center;
      margin-top: 40px;
    }

    .btn {
      background: var(--luxury-gold);
      border: 1px solid var(--luxury-gold);
      color: #fff;
      padding: 15px 45px;
      border-radius: 4px;
      font-size: 0.95rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      display: none;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .btn:hover {
      background: var(--luxury-black);
      border-color: var(--luxury-black);
      transform: translateY(-2px);
    }

    .btn i {
      margin-right: 10px;
    }

    @media (max-width: 600px) {
      .methods-grid {
        grid-template-columns: 1fr;
      }
      .container {
        padding: 25px;
        margin: 30px auto;
      }
    }
  </style>
</head>
<body>
<?php include 'header.php'; ?>

<div class="container">
  <h2>Complete Your Payment
    <span>Order #<?= $order['id'] ?></span>
  </h2>

  <div class="details">
    <p><strong>Name:</strong> <span><?= htmlspecialchars($order['name']) ?></span></p>
    <p><strong>Email:</strong> <span><?= htmlspecialchars($order['email']) ?></span></p>
    <p><strong>Phone:</strong> <span><?= htmlspecialchars($order['phone']) ?></span></p>
    <p><strong>Address:</strong> <span><?= nl2br(htmlspecialchars($order['address'])) ?></span></p>
    <p class="amount">Total: ₹<?= number_format($order['total'], 2) ?></p>
  </div>

  <div class="payment-methods">
    <h3>Select Payment Method</h3>
    <div class="methods-grid">
      <div class="method" data-method="cod">
        <i class="fa-solid fa-truck"></i>
        Cash on Delivery
      </div>
      <div class="method" data-method="card">
        <i class="fa-solid fa-credit-card"></i>
        Credit / Debit Card
      </div>
      <div class="method" data-method="upi">
        <i class="fa-solid fa-mobile-screen"></i>
        UPI / Google Pay
      </div>
      <div class="method" data-method="paypal">
        <i class="fa-brands fa-paypal"></i>
        PayPal
      </div>
    </div>
  </div>

  <form action="payment_details.php" method="POST" id="paymentForm">
    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
    <input type="hidden" name="payment_method" id="paymentMethod" value="">
    <button class="btn" type="submit" id="payBtn">
      <i class="fa-solid fa-wallet"></i> Pay Now
    </button>
  </form>
</div>

<?php include 'footer.php'; ?>

<script>
  const methods = document.querySelectorAll(".method");
  const payBtn = document.getElementById("payBtn");
  const paymentInput = document.getElementById("paymentMethod");

  methods.forEach(method => {
    method.addEventListener("click", () => {
      methods.forEach(m => m.classList.remove("active"));
      method.classList.add("active");
      paymentInput.value = method.dataset.method;
      payBtn.style.display = "inline-block";
      payBtn.innerHTML = `<i class="fa-solid fa-wallet"></i> Pay Now (${method.textContent.trim()})`;
    });
  });
</script>

</body>
</html>
