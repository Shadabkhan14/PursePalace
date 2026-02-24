<?php
session_start();
include 'db.php';

if (isset($_GET['order_id'])) {
    $order_id = intval($_GET['order_id']);
    $method = $_GET['method'] ?? '';

    // Payment status is already updated in process_final_payment.php
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Payment Successful | Purse Palace</title>
      <link rel="stylesheet" href="header.css">
      <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
      <style>
        :root {
          --luxury-black: #0a0a0a;
          --luxury-gold: #d4af37;
          --luxury-offwhite: #faf9f6;
          --luxury-text: #2d2d2d;
          --luxury-text-muted: #666;
          --luxury-border: #e1e1e1;
        }

        body {
          margin: 0;
          font-family: 'Poppins', sans-serif;
          background-color: var(--luxury-offwhite, #faf9f6);
          display: flex;
          justify-content: center;
          align-items: center;
          min-height: 100vh;
          text-align: center;
          color: var(--luxury-text, #2d2d2d);
        }

        .success-container {
          background: #fff;
          border-radius: 12px;
          padding: 60px 40px;
          box-shadow: 0 15px 45px rgba(0, 0, 0, 0.08);
          max-width: 500px;
          width: 90%;
          border: 1px solid var(--luxury-border, #e1e1e1);
          animation: fadeInUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
          position: relative;
          overflow: hidden;
          z-index: 10;
        }

        @keyframes fadeInUp {
          from { opacity: 0; transform: translateY(40px); }
          to { opacity: 1; transform: translateY(0); }
        }

        .circle {
          width: 110px;
          height: 110px;
          border-radius: 50%;
          background: var(--luxury-gold, #d4af37);
          display: flex;
          align-items: center;
          justify-content: center;
          margin: 0 auto 30px;
          animation: scaleIn 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
          box-shadow: 0 10px 25px rgba(212, 175, 55, 0.3);
        }

        @keyframes scaleIn {
          0% { transform: scale(0); opacity: 0; }
          100% { transform: scale(1); opacity: 1; }
        }

        .circle i {
          font-size: 55px;
          color: white;
        }

        h2 {
          font-family: 'Playfair Display', serif;
          color: var(--luxury-black, #0a0a0a);
          font-size: 2.4rem;
          font-weight: 700;
          margin-bottom: 20px;
        }

        .order-id {
          font-weight: 700;
          color: var(--luxury-gold, #d4af37);
        }

        p {
          font-size: 1.05rem;
          color: var(--luxury-text-muted, #666);
          margin-bottom: 35px;
          line-height: 1.6;
        }

        .btn-continue {
          display: inline-block;
          background-color: #0a0a0a; /* Hardcoded for guaranteed visibility */
          background-color: var(--luxury-black, #0a0a0a);
          color: #fff !important;
          padding: 16px 45px;
          border-radius: 4px;
          text-decoration: none;
          font-weight: 600;
          font-size: 1rem;
          transition: all 0.3s ease;
          border: 1px solid #0a0a0a;
          text-transform: uppercase;
          letter-spacing: 1.5px;
          margin-top: 10px;
          position: relative;
          z-index: 20;
        }

        .btn-continue:hover {
          background-color: transparent !important;
          color: #0a0a0a !important;
          transform: translateY(-3px);
          box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        /* Bursting Confetti Animation */
        .confetti-container {
          position: absolute;
          top: 0;
          left: 0;
          width: 100%;
          height: 100%;
          pointer-events: none;
        }

        .confetti {
          position: absolute;
          width: 12px;
          height: 12px;
          background: var(--luxury-gold, #d4af37);
          border-radius: 50%;
          opacity: 0;
        }

        @keyframes burst {
          0% {
            transform: translate(0, 0) scale(1);
            opacity: 1;
          }
          100% {
            transform: translate(var(--x), var(--y)) scale(0);
            opacity: 0;
          }
        }
      </style>
    </head>
    <body>
      <div class="success-container">
        <div class="confetti-container" id="confettiContainer">
          <!-- Dynamic confetti spans will be generated here -->
        </div>

        <div class="circle">
          <i class="fas fa-check"></i>
        </div>

        <h2>Order Placed Successfully 🎉</h2>
        <p>Your payment for <span class="order-id">Order #<?= $order_id ?></span> was completed successfully.</p>
        <p>Thank you for shopping with <strong>Purse Palace</strong>! Your order will be processed shortly.</p>
        <a href="shop.php" class="btn-continue"><i class="fas fa-shopping-bag"></i> Continue Shopping</a>
      </div>

      <script>
        // Bursting animation logic
        function createConfetti() {
          const container = document.getElementById('confettiContainer');
          const colors = ['#d4af37', '#b8931b', '#f5e6d3', '#0a0a0a'];
          
          for (let i = 0; i < 50; i++) {
            const confetti = document.createElement('div');
            confetti.className = 'confetti';
            
            // Randomly position in the center
            confetti.style.left = '50%';
            confetti.style.top = '50%';
            
            // Random velocity direction
            const angle = Math.random() * Math.PI * 2;
            const velocity = 100 + Math.random() * 200;
            const x = Math.cos(angle) * velocity + 'px';
            const y = Math.sin(angle) * velocity + 'px';
            
            confetti.style.setProperty('--x', x);
            confetti.style.setProperty('--y', y);
            
            // Random style
            confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
            const size = 5 + Math.random() * 10 + 'px';
            confetti.style.width = size;
            confetti.style.height = size;
            
            // Animation
            confetti.style.animation = `burst ${1 + Math.random()}s cubic-bezier(0.1, 0.8, 0.1, 1) forwards`;
            confetti.style.animationDelay = Math.random() * 0.2 + 's';
            
            container.appendChild(confetti);
            
            // Remove after animation
            setTimeout(() => {
              confetti.remove();
            }, 2000);
          }
        }

        // Run burst on load
        window.onload = createConfetti;
        // Periodic subtle bursts
        setInterval(createConfetti, 4000);
      </script>
    </body>
    </html>
    <?php
    exit();
} else {
    echo "<p>❌ Invalid payment request.</p>";
}
?>
