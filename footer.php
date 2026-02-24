<?php
if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
  session_start();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Purse Palace</title>
  <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
  <footer class="footer">
    <div class="footer-container">

      <!-- Logo and Description -->
      <div class="footer-section logo-section">
        <img src="images/logopp.png" alt="Purse Palace" class="footer-logo">
      <p style="color: #ccc;
      text-decoration: none;
      font-size: 0.88rem;
      transition: color 0.3s ease;">Every Purse Palace piece is a testament to the enduring beauty of handcrafted excellence, designed for those who value substance as much as style.</p>
      </div>

      <!-- Account Links -->
      <div class="footer-section">
        <h3>Account</h3>
        <ul>
          <li>
            <?php if (isset($_SESSION['user'])): ?>
              <a href="user-account.php">My Account</a>
            <?php else: ?>
              <a href="login.php">My Account</a>
            <?php endif; ?>
          </li>
          <li>
            <?php if (isset($_SESSION['user'])): ?>
              <a href="user-account.php#recent-orders">Order History</a>
            <?php else: ?>
              <a href="login.php">Order History</a>
            <?php endif; ?>
          </li>
          <li><a href="wishlist.php">Wishlist</a></li>
          <li><a href="#">Specials</a></li>
        </ul>
      </div>

      <!-- Services -->
      <div class="footer-section">
        <h3>Services</h3>
        <ul>
          <li><a href="discount.php">Discount</a></li>
          <li><a href="returns.php">Returns Policy</a></li>
          <li><a href="contact.php">Customer Service</a></li>
          <li><a href="#">Terms & Conditions</a></li>
        </ul>
      </div>

      <!-- Info -->
      <div class="footer-section">
        <h3>Info</h3>
        <ul>
          <li><a href="about.php">About Us</a></li>
          <li><a href="#">FAQ</a></li>
          <li><a href="delivery.php">Delivery Information</a></li>
          <li><a href="contact.php">Contact Us</a></li>
        </ul>
      </div>

      <!-- Newsletter -->
      <div class="footer-section newsletter" id="newsletter">
        <h3>Subscribe to Newsletter</h3>
        <p>Get the latest updates on new products and upcoming sales.</p>
        <form method="POST" action="#newsletter">
          <input type="email" name="email" placeholder="Your email address" required>
          <button type="submit">Subscribe</button>
        </form>
      </div>
    </div>
    <?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST['email'];

  // Check if email already exists
  $check = $conn->prepare("SELECT id FROM newsletter WHERE email = ?");
  $check->bind_param("s", $email);
  $check->execute();
  $check->store_result();

  if ($check->num_rows > 0) {
    echo "⚠️ You are already subscribed.";
  } else {
    $stmt = $conn->prepare("INSERT INTO newsletter (email) VALUES (?)");
    $stmt->bind_param("s", $email);

    if ($stmt->execute()) {
      echo "✅ Thank you for subscribing!";
    } else {
      echo "⚠️ Something went wrong. Please try again.";
    }
  }

  $check->close();
}
?>




    <div class="footer-bottom">
      <p>Copyright &copy; <?php echo date("Y"); ?>. All Rights Reserved.</p>
    </div>
  </footer>


  <script src="script.js"></script>
</body>

</html>