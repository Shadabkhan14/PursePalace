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
  <title>Purse Palace</title>
  <link rel="stylesheet" href="header.css">
  <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
  <?php include 'header.php'; ?>
  <?php include 'anim.php'; ?>
  <!-- FEATURES -->
  <!-- <section class="features">
    <div>🚚 Free Delivery over $50</div>
    <div>🔄 10 Days Return</div>
    <div>💳 Secure Payment</div>
    <div>📞 24/7 Support</a></div>  
  </section> -->

  <!-- CATEGORIES -->
  <!-- <section class="categories">
    <h2>Top Brand's For Women's Bag</h2>
    <div class="category-grid">
      <div><img src="images/Louis Vuittonlogo.png" alt="">
        <p>Louis Vuitton</p>
      </div>
      <div><img src="images/Gucci-logo.jpg" alt="">
        <p>Gucci</p>
      </div>
      <div><img src="images/Prada-logo.jpg" alt="">
        <p>Prada</p>
      </div>
      <div><img src="images/Hermès-logo.png" alt="">
        <p>Hermès</p>
      </div>
      
      <div><img src="images/Dior-logo.jpg" alt="">
        <p>Dior</p>
      </div>
      <div><img src="images/Saint Laurent (YSL)-logo.png" alt="">
        <p>Saint Laurent (YSL)</p>
      </div>
      <div><img src="images/Bottega Veneta-logo.png" alt="">
        <p>Bottega Veneta</p>
      </div>
      <div><img src="images/Valentino-logo.png" alt="">
        <p>Valentino</p>
      </div>
      
    </div>
  </section> -->

  <!-- RECOMMENDATION -->
  <section class="fashion-section">
    <div class="top-text">
      <h1>WOMEN'S BAGS COLLECTION</h1>
      <p>Discover stylish handbags, totes, clutches & more for every occasion</p>
      <!-- <a href="shop.php" class="btn-outline">Shop Now</a> -->
    </div>

    <div class="cards">
      <div class="card blue">
        <h2>TRENDING NOW</h2>
        <p>Best-selling handbags this season</p>
        <a href="shop.php" class="btn-outline-2">Shop Now</a>
      </div>

      <div class="card pink">
        <h2>EXCLUSIVE DEALS!</h2>
        <p>Up to 40% off Totes & Crossbody Bags</p>
        <a href="shop.php" class="btn-outline-1">Shop Now</a>
      </div>
    </div>
  </section>
  
  <!-- PRODUCT SHOWCASE (PROMO) -->
  <section class="promo-section">
    <div class="promo-content">
      <span class="brand-name">Purse Palace</span>
      <h1 class="promo-heading">Purses For Every Occasion</h1>
      <p class="promo-description">
        From chic crossbody bags that complement your daily look to glamorous clutches for special evenings — our collection elevates every outfit. Explore handcrafted designs made from premium materials, tailored for the modern woman who values both style and function.
      </p>
      <a href="shop.php" class="btn-shop">Shop Now</a>
    </div>
    <div class="promo-image-container">
      <a href="product.php?id=1" class="promo-image-link">
        <img src="uploads/1759677809_shopping (42).webp" alt="Premium Purse Showcase">
      </a>
    </div>
  </section>


  <!-- top girls product -->
  <section class="products-section">
    <h2 class="section-title">Featured PRODUCTS</h2>
    <p class="section-subtitle">The Best in Style, Beauty & Lifestyle</p>

    <div class="products-grid">
      <!-- Product 1 -->
      <div class="product-card reveal-up">
        <div class="product-image">
          <img src="images/H&M.webp"
            alt="Mug The Adventure Begins">
          <!-- <a href="cart.php"><button class="add-to-cart" data-id="1" data-name="Mug The Adventure Begins" data-price="952">Add To
            Cart</button></a> -->
        </div>
        <h3>H&M Ladies Paris Straw tote Bag</h3>
        <p class="price">₹1,499</p>
      </div>

      <!-- Product 2 -->
      <div class="product-card reveal-up">
        <div class="product-image">
          <img src="images/parada.jpg" alt="Mountain Fox - Vector Graphics">
          <!-- <button class="add-to-cart" data-id="2" data-name="Mountain Fox - Vector Graphics" data-price="9.00">Add To
            Cart</button> -->
        </div>
        <h3>Prada Saffiano Bicolour Cuir Bag White - Prendo</h3>
        <p class="price">₹225,870.00 </p>
      </div>

      <!-- Product 3 -->
      <div class="product-card reveal-up">
        <div class="product-image">
          <img src="https://images.ctfassets.net/brzb6u29244a/5KdG6pUL5UuMSZ6hQhJNJO/a26239e855b22454f464e5c54815ba56/HeroCategory-Mobile_Gucci-GG-MONOGRAM-JUNE25-250523000090650033_001_Default.png?&fm=jpg&q=50" alt="Brown Bear Cushion">
          <!-- <button class="add-to-cart" data-id="3" data-name="Brown Bear Cushion" data-price="18.90">Add To Cart</button> -->
        </div>
        <h3>Gucci Top Handle Bags for Women </h3>
        <p class="price">₹799</p>
      </div>
    </div>
  </section>
  <!-- top boys product -->
  <section class="products-section">
    <h2 class="section-title">TOP WOMEN’S BAGS</h2>
    <p class="section-subtitle">Find the perfect handbag, tote, or clutch to match your style</p>

    <div class="products-grid">
      <!-- Product 1 -->
      <div class="product-card reveal-up">
        <div class="product-image">
          <img src="images/tote-bags.webp" alt="Mug The Adventure Begins">
          <!-- <button class="add-to-cart" data-id="1" data-name="Mug The Adventure Begins" data-price="11.90">Add To
            Cart</button> -->
        </div>
        <h3>Classic Leather Tote</h3>
        <p class="price">₹2,499</p>
      </div>

      <!-- Product 2 -->
      <div class="product-card reveal-up">
        <div class="product-image">
          <img src="images/cluch-bags.webp" alt="Mountain Fox - Vector Graphics">
          <!-- <button class="add-to-cart" data-id="2" data-name="Mountain Fox - Vector Graphics" data-price="9.00">Add To
            Cart</button> -->
        </div>
        <h3>Black Charm Clutch</h3>
        <p class="price">₹2,299</p>
      </div>

      <!-- Product 3 -->
      <div class="product-card reveal-up">
        <div class="product-image">
          <img src="images/handbag.webp" alt="Brown Bear Cushion">
          <!-- <button class="add-to-cart" data-id="3" data-name="Brown Bear Cushion" data-price="18.90">Add To Cart</button> -->
        </div>
        <h3>Cream Pearl Embellished Chain Strap Handheld Bag</h3>
        <p class="price">₹2,374</p>
      </div>
    </div>
  </section>
  <!-- fotter -->
  <?php include 'footer.php'; ?>
  <script src="script.js"></script>
</body>

</html>