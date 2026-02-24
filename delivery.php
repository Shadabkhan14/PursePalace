<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Delivery Information - Purse Palace</title>
  <link rel="stylesheet" href="header.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --luxury-gold: #D4AF37;
      --luxury-black: #1A1A1A;
      --luxury-offwhite: #F9F9F9;
      --luxury-beige: #F5F5DC;
      --luxury-border: #E5E5E5;
      --luxury-text: #444444;
    }

    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      background: var(--luxury-offwhite);
      color: var(--luxury-text);
      line-height: 1.6;
    }

    /* Banner */
    .banner {
      background: linear-gradient(to right, var(--luxury-beige), var(--luxury-offwhite));
      height: 250px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: var(--luxury-black);
      border-bottom: 1px solid var(--luxury-border);
    }

    .banner h1 {
      font-family: 'Playfair Display', serif;
      font-size: 3rem;
      font-weight: 700;
      margin: 0;
      letter-spacing: 2px;
    }

    .banner p {
      margin-top: 15px;
      font-size: 0.9rem;
      letter-spacing: 1px;
      font-weight: 500;
    }

    .banner p a {
      text-decoration: none;
      color: var(--luxury-text);
      margin: 0 5px;
      transition: color 0.3s ease;
    }

    .banner p a:hover {
      color: var(--luxury-gold);
    }

    /* Main Content */
    .delivery-container {
      max-width: 1000px;
      margin: 60px auto;
      padding: 0 20px 100px;
    }

    /* Pincode Section */
    .pincode-section {
      background: #fff;
      padding: 50px;
      border-radius: 20px;
      box-shadow: 0 15px 40px rgba(0,0,0,0.05);
      text-align: center;
      margin-bottom: 60px;
      border: 1px solid var(--luxury-border);
    }

    .pincode-section h2 {
      font-family: 'Playfair Display', serif;
      margin-bottom: 15px;
      font-weight: 700;
      color: var(--luxury-black);
      font-size: 1.8rem;
    }

    .pincode-section p {
      color: #666;
      margin-bottom: 30px;
    }

    .pincode-form {
      display: flex;
      justify-content: center;
      gap: 15px;
      max-width: 500px;
      margin: 0 auto;
    }

    .pincode-input {
      flex: 1;
      padding: 14px 20px;
      border: 1px solid var(--luxury-border);
      border-radius: 12px;
      font-size: 1rem;
      transition: all 0.3s;
      outline: none;
      background: var(--luxury-offwhite);
    }

    .pincode-input:focus {
      border-color: var(--luxury-gold);
      background: #fff;
      box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.1);
    }

    .check-btn {
      padding: 14px 35px;
      background: var(--luxury-black);
      color: #fff;
      border: none;
      border-radius: 12px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s;
      text-transform: uppercase;
      letter-spacing: 1px;
      font-size: 0.85rem;
    }

    .check-btn:hover {
      background: var(--luxury-gold);
      color: var(--luxury-black);
      transform: translateY(-2px);
    }

    #pincode-result {
      margin-top: 25px;
      font-weight: 500;
      min-height: 24px;
    }

    .success { color: #27ae60; }
    .error { color: #e74c3c; }

    /* Info Grid */
    .info-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 30px;
    }

    .info-card {
      background: #fff;
      padding: 40px 30px;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.03);
      text-align: center;
      transition: all 0.3s ease;
      border: 1px solid var(--luxury-border);
    }

    .info-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 40px rgba(0,0,0,0.08);
      border-color: var(--luxury-gold);
    }

    .info-card i {
      font-size: 2.8rem;
      color: var(--luxury-gold);
      margin-bottom: 25px;
      display: block;
    }

    .info-card h3 {
      font-family: 'Playfair Display', serif;
      font-size: 1.5rem;
      margin-bottom: 15px;
      color: var(--luxury-black);
    }

    .info-card p {
      color: #777;
      font-size: 0.95rem;
      line-height: 1.7;
    }

    @media (max-width: 600px) {
      .pincode-form {
        flex-direction: column;
      }
      .banner h1 {
        font-size: 1.8rem;
      }
    }
  </style>
</head>
<body>

  <?php include 'header.php'; ?>

  <!-- Banner -->
  <header class="banner">
    <div class="overlay">
      <h1>Delivery Information</h1>
      <p><a href="index.php">HOME</a> / <a href="delivery.php">DELIVERY</a></p>
    </div>
  </header>

  <div class="delivery-container">
    
    <!-- Pincode Checker -->
    <div class="pincode-section">
      <h2>Will we deliver to you?</h2>
      <p>Enter your 6-digit pincode to check delivery availability and estimated timelines.</p>
      <div class="pincode-form">
        <input type="text" id="pincode" class="pincode-input" placeholder="Enter Pincode (e.g. 400017)" maxlength="6">
        <button onclick="checkPincode()" class="check-btn">Check Availability</button>
      </div>
      <div id="pincode-result"></div>
    </div>

    <!-- Info Grid -->
    <div class="info-grid">
      <div class="info-card">
        <i class="fas fa-shipping-fast"></i>
        <h3>Fast Delivery</h3>
        <p>We process orders within 24 hours. Enjoy lightning-fast delivery across major cities in 2-4 business days.</p>
      </div>
      <div class="info-card">
        <i class="fas fa-box-open"></i>
        <h3>Premium Packaging</h3>
        <p>Every purse is packed with love and care to ensure it reaches you in perfect, pristine condition.</p>
      </div>
      <div class="info-card">
        <i class="fas fa-map-marked-alt"></i>
        <h3>Order Tracking</h3>
        <p>Stay updated! Receive real-time tracking updates via email and SMS as soon as your order is shipped.</p>
      </div>
    </div>

  </div>

  <?php include 'footer.php'; ?>

  <script>
    function checkPincode() {
      const pincode = document.getElementById('pincode').value;
      const resultDiv = document.getElementById('pincode-result');
      
      if (pincode.length !== 6 || isNaN(pincode)) {
        resultDiv.innerHTML = '<span class="error">Please enter a valid 6-digit pincode.</span>';
        return;
      }

      resultDiv.innerHTML = '<span style="color:#888">Checking...</span>';

      fetch(`check_pincode.php?pincode=${pincode}`)
        .then(response => response.json())
        .then(data => {
          if (data.available) {
            resultDiv.innerHTML = `<span class="success"><i class="fas fa-check-circle"></i> ${data.message}</span>`;
          } else {
            resultDiv.innerHTML = `<span class="error"><i class="fas fa-exclamation-circle"></i> ${data.message}</span>`;
          }
        })
        .catch(err => {
          resultDiv.innerHTML = '<span class="error">Something went wrong. Please try again.</span>';
        });
    }

    // Allow Enter key to trigger check
    document.getElementById('pincode').addEventListener('keypress', function (e) {
      if (e.key === 'Enter') {
        checkPincode();
      }
    });
  </script>

</body>
</html>
