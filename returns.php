<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Returns & Exchanges - Purse Palace</title>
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
            line-height: 1.6;
        }

        .hero-banner {
            background: linear-gradient(to right, var(--luxury-beige), var(--luxury-offwhite));
            background-size: cover;
            background-position: center;
            height: 350px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: black;
            margin-bottom: 60px;
        }

        .hero-banner h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            margin-bottom: 15px;
            letter-spacing: 2px;
        }

        .hero-banner p {
            font-size: 1.2rem;
            font-weight: 300;
            opacity: 0.9;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 20px 100px;
        }

        .policy-section {
            background: white;
            padding: 50px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.05);
            border: 1px solid var(--luxury-border);
        }

        .policy-block {
            margin-bottom: 40px;
        }

        .policy-block:last-child {
            margin-bottom: 0;
        }

        .policy-block h2 {
            font-family: 'Playfair Display', serif;
            color: var(--luxury-black);
            font-size: 1.8rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .policy-block h2 i {
            color: var(--luxury-gold);
            font-size: 1.4rem;
        }

        .policy-block p {
            margin-bottom: 15px;
            color: var(--luxury-text);
        }

        .policy-list {
            list-style: none;
            padding: 0;
        }

        .policy-list li {
            position: relative;
            padding-left: 25px;
            margin-bottom: 12px;
        }

        .policy-list li::before {
            content: "\f00c";
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            position: absolute;
            left: 0;
            color: var(--luxury-gold);
            font-size: 0.9rem;
        }

        .highlight-box {
            background: var(--luxury-beige);
            border-left: 4px solid var(--luxury-gold);
            padding: 25px;
            border-radius: 0 12px 12px 0;
            margin: 30px 0;
        }

        .highlight-box h4 {
            margin-top: 0;
            color: var(--luxury-black);
            font-weight: 700;
        }

        .contact-ref {
            text-align: center;
            margin-top: 50px;
        }

        .btn-contact {
            background: var(--luxury-black);
            color: white;
            padding: 15px 40px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
            transition: 0.3s;
            border: 1px solid var(--luxury-black);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.9rem;
        }

        .btn-contact:hover {
            background: transparent;
            color: var(--luxury-black);
        }

        @media (max-width: 768px) {
            .hero-banner h1 { font-size: 2.5rem; }
            .policy-section { padding: 30px; }
        }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="hero-banner">
        <div>
            <h1>Returns & Exchanges</h1>
            <p>Our commitment to your satisfaction is as enduring as our craftsmanship.</p>
        </div>
    </div>

    <div class="container">
        <div class="policy-section">
            
            <div class="policy-block">
                <h2><i class="fas fa-undo-alt"></i> Return Eligibility</h2>
                <p>At Purse Palace, we take pride in the quality of our luxury items. If for any reason you are not completely satisfied with your purchase, you may return the item within <strong>15 days</strong> of delivery.</p>
                <ul class="policy-list">
                    <li>Items must be in their original, unused condition.</li>
                    <li>Original packaging, dust bags, and tags must be intact.</li>
                    <li>Proof of purchase (order confirmation or receipt) is required.</li>
                    <li>Items purchased during final sale are not eligible for return.</li>
                </ul>
            </div>

            <div class="policy-block">
                <h2><i class="fas fa-sync-alt"></i> Exchange Process</h2>
                <p>Want a different color or style? We offer a seamless exchange process. Simply contact our concierge team to reserve your replacement item.</p>
                <p>Exchanges are subject to product availability. If the desired item is out of stock, a store credit or refund will be issued instead.</p>
            </div>

            <div class="highlight-box">
                <h4><i class="fas fa-info-circle"></i> Quality Inspection</h4>
                <p>All returned items undergo a rigorous quality inspection by our specialists. Purse Palace reserves the right to refuse returns that do not meet our eligibility criteria.</p>
            </div>

            <div class="policy-block">
                <h2><i class="fas fa-money-bill-wave"></i> Refunds</h2>
                <p>Once your return is received and inspected, we will notify you of the approval or rejection of your refund.</p>
                <p>If approved, your refund will be processed, and a credit will automatically be applied to your original method of payment within <strong>7-10 business days</strong>.</p>
            </div>

            <div class="policy-block">
                <h2><i class="fas fa-shipping-fast"></i> Return Shipping</h2>
                <ul class="policy-list">
                    <li>Complimentary return shipping is provided for all domestic orders.</li>
                    <li>For international returns, shipping costs and duties are the responsibility of the customer.</li>
                </ul>
            </div>

            <div class="contact-ref">
                <p>Need further assistance with your return?</p>
                <a href="contact.php" class="btn-contact">Contact Concierge</a>
            </div>

        </div>
    </div>

    <?php include 'footer.php'; ?>

</body>
</html>
