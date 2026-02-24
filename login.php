<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Account Page</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="header.css">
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
      color: #C8A2CB;
    }

    /* Account Section */
    .account-container {
      display: flex;
      justify-content: center;
      padding: 40px 20px;
      background: #f1f1f1;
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
      padding: 12px;
      border-radius: 8px;
      border: 1px solid var(--luxury-black);
      cursor: pointer;
      font-size: 16px;
      transition: 0.3s;
      width: 100%;
      font-weight: 600;
      text-transform: uppercase;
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
    <h1>Account</h1>
    <p><a href="index.php">HOME</a> / <a href="myaccount.php">Account</a></p>
  </header>

  <!-- Account Section -->
  <section class="account-container">
    <div class="form-box login">
      <h2>Login</h2>

      <?php if (isset($_SESSION['error'])): ?>
        <div class="error-msg" style="background: #fff5f5; color: #e53e3e; padding: 10px; border-radius: 8px; border: 1px solid #feb2b2; margin-bottom: 20px; font-size: 14px; text-align: center;">
          <?= $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="logdb.php">
        <label>Email Address</label>
        <input type="email" name="email" placeholder="Email" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Password" required>

        <a href="#" class="forgot">Forgot password?</a>

        <button type="submit" class="btn">LOGIN</button>
        <p style="text-align: center; margin-top: 15px; font-size: 0.9rem; color: #555;">
          Don't have an account? <a href="register.php" style="color: #C8A2CB; font-weight: bold; text-decoration: none;">Register</a>
        </p>
      </form>
    </div>
  </section>

  <section class="logo-row"></section>

  <?php include 'footer.php'; ?>
</body>
</html>
