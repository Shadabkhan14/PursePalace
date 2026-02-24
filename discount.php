<?php
session_start();
include 'db.php';

// Fetch active coupons that are not expired
$sql = "SELECT * FROM coupons WHERE status = 1 AND expiry_date >= CURDATE() ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exclusive Offers - Purse Palace</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
            background-color: var(--luxury-offwhite);
            margin: 0;
            color: var(--luxury-text);
        }

        .hero-banner {
            background: linear-gradient(to right, var(--luxury-beige), var(--luxury-offwhite));
            background-size: cover;
            background-position: center;
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: black;
            margin-bottom: 50px;
        }

        .hero-banner h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            margin-bottom: 10px;
            letter-spacing: 2px;
        }

        .hero-banner p {
            font-size: 1.1rem;
            font-weight: 300;
            opacity: 0.9;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px 80px;
        }

        .coupon-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
        }

        .coupon-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border: 1px solid var(--luxury-border);
            display: flex;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
        }

        .coupon-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
        }

        /* Side Strip */
        .coupon-side {
            background: var(--luxury-black);
            width: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--luxury-gold);
            writing-mode: vertical-rl;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 3px;
            font-family: 'Playfair Display', serif;
            transform: rotate(180deg);
        }

        .coupon-content {
            padding: 30px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .off-value {
            font-size: 2rem;
            font-weight: 800;
            color: var(--luxury-black);
            margin-bottom: 5px;
            font-family: 'Playfair Display', serif;
        }

        .off-type {
            font-weight: 600;
            color: var(--luxury-gold);
            text-transform: uppercase;
            font-size: 0.9rem;
            margin-bottom: 15px;
            display: block;
        }

        .min-order {
            font-size: 0.85rem;
            color: #888;
            margin-bottom: 20px;
        }

        .coupon-code-box {
            background: var(--luxury-beige);
            border: 2px dashed var(--luxury-gold);
            padding: 12px;
            text-align: center;
            border-radius: 12px;
            cursor: pointer;
            transition: 0.3s;
            position: relative;
        }

        .coupon-code-box:hover {
            background: #fffdf0;
        }

        .code-text {
            font-family: monospace;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--luxury-black);
            letter-spacing: 2px;
        }

        .copy-hint {
            display: block;
            font-size: 0.7rem;
            color: #999;
            margin-top: 5px;
            text-transform: uppercase;
        }

        .expiry {
            font-size: 0.75rem;
            color: #555;
            margin-top: 15px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .empty-state {
            text-align: center;
            padding: 100px 20px;
        }

        .empty-state i {
            font-size: 4rem;
            color: var(--luxury-border);
            margin-bottom: 20px;
        }

        .empty-state h2 {
            font-family: 'Playfair Display', serif;
            color: var(--luxury-black);
        }

        /* Toast Notification */
        #toast {
            visibility: hidden;
            min-width: 250px;
            background-color: var(--luxury-black);
            color: var(--luxury-gold);
            text-align: center;
            border-radius: 10px;
            padding: 16px;
            position: fixed;
            z-index: 1000;
            left: 50%;
            bottom: 30px;
            transform: translateX(-50%);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            font-weight: 600;
        }

        #toast.show {
            visibility: visible;
            animation: fadein 0.5s, fadeout 0.5s 2.5s;
        }

        @keyframes fadein { from {bottom: 0; opacity: 0;} to {bottom: 30px; opacity: 1;} }
        @keyframes fadeout { from {bottom: 30px; opacity: 1;} to {bottom: 0; opacity: 0;} }

        @media (max-width: 768px) {
            .hero-banner h1 { font-size: 2.22rem; }
            .coupon-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="hero-banner">
        <div>
            <h1>Luxury for Less</h1>
            <p>Exclusive discounts and rewards curated for you.</p>
        </div>
    </div>

    <div class="container">
        <?php if ($result->num_rows > 0): ?>
            <div class="coupon-grid">
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="coupon-card">
                        <div class="coupon-side">Purse Palace</div>
                        <div class="coupon-content">
                            <div>
                                <div class="off-value">
                                    <?php 
                                        if ($row['type'] == 'percent') {
                                            echo $row['value'] . "% OFF";
                                        } else {
                                            echo "₹" . $row['value'] . " OFF";
                                        }
                                    ?>
                                </div>
                                <span class="off-type">Exclusive Reward</span>
                                <div class="min-order">
                                    <i class="fas fa-shopping-cart"></i> Valid on orders over ₹<?php echo number_format($row['min_order'], 2); ?>
                                </div>
                            </div>

                            <div>
                                <div class="coupon-code-box" onclick="copyCode('<?php echo $row['code']; ?>')">
                                    <span class="code-text"><?php echo $row['code']; ?></span>
                                    <span class="copy-hint">Click to Copy</span>
                                </div>
                                <div class="expiry">
                                    <i class="far fa-clock"></i> Expires on: <?php echo date('M d, Y', strtotime($row['expiry_date'])); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-ticket-alt"></i>
                <h2>No Active Coupons Found</h2>
                <p>Check back soon for upcoming sales and exclusive promo codes.</p>
                <br>
                <a href="shop.php" class="btn" style="background: var(--luxury-black); color: white; padding: 12px 30px; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-block;">Continue Shopping</a>
            </div>
        <?php endif; ?>
    </div>

    <div id="toast">Code copied to clipboard!</div>

    <?php include 'footer.php'; ?>

    <script>
        function copyCode(code) {
            navigator.clipboard.writeText(code).then(() => {
                const toast = document.getElementById("toast");
                toast.className = "show";
                setTimeout(() => { toast.className = toast.className.replace("show", ""); }, 3000);
            });
        }
    </script>
</body>
</html>
