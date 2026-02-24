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
  <title>Create Account - Purse Palace</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="header.css">
  <style>
    :root {
      --luxury-black: #0a0a0a;
      --luxury-beige: #f5e6d3;
      --luxury-gold: #d4af37;
      --luxury-gold-muted: #b8931b;
      --luxury-offwhite: #faf9f6;
      --luxury-text: #2d2d2d;
      --luxury-border: #e1e1e1;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: var(--luxury-offwhite);
      color: var(--luxury-text);
    }

    /* Banner */
    .banner {
      background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('images/luxury-bg.jpg'); /* Fallback to solid if image missing */
      background-color: var(--luxury-black);
      background-size: cover;
      background-position: center;
      height: 200px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      color: var(--luxury-gold);
      text-align: center;
    }

    .banner h1 {
      font-family: 'Playfair Display', serif;
      font-size: 2.5rem;
      font-weight: 700;
      margin-bottom: 10px;
    }

    .banner p {
      font-size: 0.9rem;
      color: #fff;
      letter-spacing: 1px;
    }

    .banner a {
      color: var(--luxury-gold);
      text-decoration: none;
      font-weight: 500;
      transition: 0.3s;
    }

    .banner a:hover {
      color: #fff;
    }

    /* Form Container */
    .account-container {
      display: flex;
      justify-content: center;
      padding: 60px 15px;
    }

    .form-box {
      background: #fff;
      padding: 45px 40px;
      border-radius: 0; /* Modern, sharp luxury look */
      max-width: 500px;
      width: 100%;
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.05);
      border: 1px solid var(--luxury-border);
    }

    .form-box h2 {
      font-family: 'Playfair Display', serif;
      text-align: center;
      font-size: 2rem;
      margin-bottom: 12px;
      color: var(--luxury-black);
    }

    .form-box p {
      text-align: center;
      color: #777;
      font-size: 0.95rem;
      margin-bottom: 30px;
      line-height: 1.6;
    }

    /* Input Fields */
    .input-group {
      position: relative;
      margin-bottom: 25px;
    }

    .input-group input {
      width: 100%;
      padding: 12px 0;
      font-size: 15px;
      border: none;
      border-bottom: 1px solid var(--luxury-border);
      border-radius: 0;
      outline: none;
      transition: 0.3s;
      background: transparent;
    }

    .input-group input:focus {
      border-bottom-color: var(--luxury-gold);
    }

    .input-group label {
      position: absolute;
      top: 12px;
      left: 0;
      font-size: 15px;
      color: #999;
      transition: 0.3s ease;
      pointer-events: none;
    }

    .input-group input:focus+label,
    .input-group input:not(:placeholder-shown)+label {
      top: -15px;
      left: 0;
      font-size: 12px;
      color: var(--luxury-gold);
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    /* Button */
    .btn {
      width: 100%;
      padding: 16px;
      background-color: var(--luxury-black);
      color: var(--luxury-gold);
      font-weight: 700;
      border: 1px solid var(--luxury-gold);
      border-radius: 0;
      cursor: pointer;
      font-size: 14px;
      text-transform: uppercase;
      letter-spacing: 2px;
      transition: all 0.4s ease;
      margin-top: 10px;
    }

    .btn:hover {
      background-color: var(--luxury-gold);
      color: var(--luxury-black);
    }

    /* Links */
    .terms {
      font-size: 12px;
      color: #888;
      text-align: center;
      margin-top: 20px;
    }

    .terms a {
      color: var(--luxury-black);
      text-decoration: underline;
      transition: 0.3s;
    }

    .terms a:hover {
      color: var(--luxury-gold);
    }

    .login-link {
      text-align: center;
      margin-top: 30px;
      font-size: 14px;
      padding-top: 20px;
      border-top: 1px solid var(--luxury-border);
    }

    .login-link a {
      color: var(--luxury-gold);
      font-weight: 700;
      text-decoration: none;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .login-link a:hover {
      color: var(--luxury-black);
    }

    /* Responsive */
    @media (max-width: 480px) {
      .form-box {
        padding: 30px 20px;
      }

      .banner {
        height: 180px;
      }

      .form-box h2 {
        font-size: 1.5rem;
      }
    }
  </style>
</head>

<body>
  <?php include 'header.php'; ?>

  <header class="banner">
    <h1>Create Account</h1>
    <p><a href="index.php">HOME</a> / <a href="#">REGISTER</a></p>
  </header>

  <section class="account-container">
    <div class="form-box">
      <h2>Create your account</h2>
      <p>Looks like you're new here! Sign up with your mobile number to get started.</p>

      <?php if (isset($_SESSION['error'])): ?>
          <div style="background: #fee; color: #f44; padding: 15px; margin-bottom: 20px; border-left: 4px solid #f44; font-size: 14px;">
              <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
          </div>
      <?php endif; ?>

      <form method="POST" action="regdb.php">
        <div class="input-group">
          <input
            type="text"
            name="firstName"
            required
            oninput="this.value = this.value.replace(/[^A-Za-z\s]/g, '');">
          <label for="firstName">First Name</label>
        </div>

        <div class="input-group">
          <input
            type="text"
            name="lastName"
            required
            oninput="this.value = this.value.replace(/[^A-Za-z\s]/g, '');">
          <label for="lastName">Last Name</label>
        </div>

        <div class="input-group">
          <input
            type="tel"
            name="mobile"
            id="mobile"
            maxlength="10"
            pattern="[0-9]{10}"
            inputmode="numeric"
            oninput="this.value = this.value.replace(/[^0-9]/g, '');"
            required>
          <label for="mobile">Mobile Number</label>
        </div>

        <div class="input-group">
          <input type="email" name="email" id="email" required>
          <label for="email">Email Address</label>
        </div>

        <div class="input-group">
          <input 
            type="password" 
            name="password" 
            id="password" 
            required 
            pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).{8,}" 
            title="Password must be at least 8 characters long, include a capital letter, a number, and a special character.">
          <label for="password">Password</label>
          <small style="font-size: 11px; color: #888; display: block; margin-top: 5px;">
            Min 8 chars: 1 Capital, 1 Number, 1 Special Char.
          </small>
        </div>

        <button type="submit" class="btn">Continue</button>

        <p class="terms">
          By continuing, you agree to Purse Palace
          <a href="#">Terms of Use</a> & <a href="#">Privacy Policy</a>.
        </p>
      </form>

      <p class="login-link">
        Already have an account? <a href="login.php">Log in</a>
      </p>
    </div>
  </section>

  <?php include 'footer.php'; ?>
</body>

</html>