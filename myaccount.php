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
  <title>Account Page</title>
  <link rel="stylesheet" href="login.css">
  <link rel="stylesheet" href="header.css">
  <script src="login.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: var(--luxury-offwhite);
      color: var(--luxury-text);
    }

    /* Banner */
    .banner {
      background-color: var(--luxury-black);
      background-image: none;
      height: 200px;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: #fff;
      flex-direction: column;
    }

    .banner h1 {
      font-size: 2rem;
      font-weight: bold;
    }

    .banner p {
      margin-top: 8px;
      font-size: 1rem;
    }

    .banner p a {
      text-decoration: none;
      color: #fff;
      margin: 0 5px;
    }

    .banner p a:hover {
      color: #ff3f6c;
    }

    /* Account Section */
    .account-container {
      display: flex;
      justify-content: center;
      padding: 40px 20px;
      background: var(--luxury-offwhite);
    }

    .form-box {
      background: #fff;
      padding: 30px 25px;
      border-radius: 10px;
      width: 100%;
      max-width: 400px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .form-box h2 {
      margin-bottom: 20px;
      text-align: center;
      color: #333;
    }

    .form-box form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    .form-box label {
      font-size: 0.9rem;
      font-weight: bold;
      color: #555;
    }

    .form-box input {
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      outline: none;
      font-size: 15px;
      width: 100%;
    }

    .form-box input:focus {
      border-color: var(--luxury-gold);
    }

    .form-box .btn {
      background: var(--luxury-black);
      color: #fff;
      padding: 12px 90px;
      border-radius: 8px;
      border: 1px solid var(--luxury-black);
      cursor: pointer;
      font-size: 16px;
      transition: 0.3s;
      width: 100%;
      font-weight: 600;
      text-transform: uppercase;
    }
    .form-box .btn a{
      text-decoration: none;
    }

    .form-box .btn:hover {
      background: transparent;
      color: var(--luxury-black);
    }

    .forgot {
      font-size: 0.85rem;
      color: #555;
      text-align: right;
      text-decoration: none;
    }

    .forgot:hover {
      color: var(--luxury-gold);
    }

    .error {
      color: red;
      font-size: 0.8rem;
    }

    /* -------------------
       RESPONSIVE BREAKPOINTS
    -------------------- */

    /* Smallest phones (iPhone SE, 320px) */
    @media (max-width: 360px) {
      .banner {
        height: 120px;
      }

      .banner h1 {
        font-size: 1.3rem;
      }

      .form-box {
        padding: 20px 15px;
      }

      .form-box input,
      .form-box .btn {
        font-size: 14px;
        padding: 10px;
      }
    }

    /* Medium mobiles (375px - 430px like iPhone 12/14 Pro/Max) */
    @media (max-width: 480px) {
      .banner {
        height: 140px;
      }

      .banner h1 {
        font-size: 1.5rem;
      }

      .form-box {
        padding: 25px 18px;
      }
    }

    /* Tablets (iPad 768px) */
    @media (min-width: 600px) and (max-width: 991px) {
      .account-container {
        padding: 60px;
      }

      .form-box {
        max-width: 500px;
        padding: 35px;
      }

      .form-box h2 {
        font-size: 1.8rem;
      }
    }

    /* Desktops (≥1024px) */
    @media (min-width: 1024px) {
      .account-container {
        padding: 80px;
      }

      .form-box {
        max-width: 450px;
      }

      .form-box h2 {
        font-size: 2rem;
      }
    }
  </style>
</head>

<body>
  <?php include 'header.php'; ?>

  <!-- Banner -->
  <header class="banner">
    <div class="overlay">
      <h1>Account</h1>
      <p><a href="/frontend/index.php">HOME</a>/ <a href="#">Account</a></p>
    </div>
  </header>

  <!-- Account Section -->
  <section class="account-container">

    <!-- Login (LEFT) -->
    <div class="form-box login">
      <h2>Admin</h2>
      <?php if (isset($_SESSION['admin_error'])): ?>
        <div class="error-banner" style="color: #ff3f6c; background: #fff0f3; padding: 10px; border-radius: 8px; margin-bottom: 15px; text-align: center; border: 1px solid #ff3f6c; font-size: 0.9rem;">
          <?php echo $_SESSION['admin_error']; unset($_SESSION['admin_error']); ?>
        </div>
      <?php endif; ?>
      <form id="loginForm" method="POST" action="admin_login_verify.php">
        Email-Adress<input type="email" id="loginEmail" name="email" placeholder="Email" required>
        <span class="error" id="loginEmailError"></span>

        Password<input type="password" id="loginPassword" name="password" placeholder="Password" required>
        <span class="error" id="loginPasswordError"></span>

        <a href="#" class="forgot">Lost your password?</a>
        <button type="submit" class="btn">LOGIN</button>
      </form>
    </div>

    <!-- Divider -->
    <div class="divider"></div>

  </section>

  <!-- Logos -->
  <section class="logo-row">

  </section>
  <?php include 'footer.php'; ?>

</body>

</html>