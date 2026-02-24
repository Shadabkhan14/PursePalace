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
  <title>Our Heritage | Purse Palace</title>
  <link rel="stylesheet" href="header.css">
  <link rel="stylesheet" href="footer.css">
  <link rel="stylesheet" href="about.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
  <?php include 'header.php'; ?>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-content">
      <h1>Timeless Elegance</h1>
      <p>Redefining luxury through the art of fine leather craftsmanship.</p>
    </div>
  </section>

  <!-- Our Story -->
  <section class="section-padding">
    <div class="story-grid">
      <div class="story-image">
        <img src="https://images.unsplash.com/photo-1594223274512-ad4803739b7c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Luxury Handbag Craft">
      </div>
      <div class="story-content">
        <h2>Our Heritage</h2>
        <p>Born from a passion for exquisite materials and architectural precision, Purse Palace began with a singular vision: to create handbags that transcend seasons and trends. Each piece is a testament to the enduring beauty of handcrafted excellence.</p>
        <p>We believe that luxury is not just a status, but an experience of quality and attention to detail. Our journey took us across the globe to source the finest ethically-produced leathers and to partner with artisans who have dedicated their lives to the mastery of the stitch.</p>
        <p>Every Purse Palace bag tells a story of patience, precision, and the pursuit of perfection. It is more than an accessory; it is a companion for the modern woman who values substance as much as style.</p>
      </div>
    </div>
  </section>

  <!-- Mission & Vision -->
  <section class="section-padding mission-vision">
    <div class="mission-grid">
      <div class="mission-box">
        <i class="fas fa-gem"></i>
        <h3>Our Mission</h3>
        <p>To empower the modern lifestyle with sophisticated accessories that blend unparalleled functionality with high-end aesthetic appeal.</p>
      </div>
      <div class="mission-box">
        <i class="fas fa-eye"></i>
        <h3>Our Vision</h3>
        <p>To become the global symbol of quiet luxury and dependable elegance, where every detail inspires confidence and grace.</p>
      </div>
    </div>
  </section>

  <!-- What Makes Us Different -->
  <section class="section-padding diff-section">
    <div style="text-align: center; margin-bottom: 50px;">
      <h2>Distinctive Excellence</h2>
    </div>
    <div class="diff-grid">
      <div class="diff-card">
        <i class="fas fa-feather-alt"></i>
        <h3>Premium Materials</h3>
        <p>Select, full-grain leathers chosen for their natural beauty and durability.</p>
      </div>
      <div class="diff-card">
        <div style="font-size: 2rem; color: #d4af37; margin-bottom: 15px;">M</div>
        <h3>Minimalist Philosophy</h3>
        <p>Stripping away the unnecessary to reveal the essence of pure sophistication.</p>
      </div>
      <div class="diff-card">
        <i class="fas fa-check-double"></i>
        <h3>Rigorous QC</h3>
        <p>A multi-stage inspection process ensures every piece is flawless before it reaches you.</p>
      </div>
      <div class="diff-card">
        <i class="fas fa-heart"></i>
        <h3>Client-Centric</h3>
        <p>An unparalleled service experience tailored to your discerning needs.</p>
      </div>
    </div>
  </section>

  <!-- Craftsmanship -->
  <section class="craft-section">
    <div class="craft-text">
        <h2>The Art of the Stitch</h2>
        <p>Our craftsmanship is a sensory journey. From the intoxicating aroma of premium hide to the rhythmic precision of every needle pass, we honor traditional techniques while embracing modern innovation.</p>
        <p>Each bag undergoes over 40 hours of meticulous hand-assembly. We use reinforced stitching at stress points and hand-painted edges to ensure that your Purse Palace piece remains as stunning in a decade as it is today.</p>
    </div>
    <div class="craft-image"></div>
  </section>

  <!-- Trust Bar -->
  <div class="trust-bar section-padding">
    <div class="trust-content">
        <div class="trust-item">
            <i class="fas fa-history"></i>
            <span>10+</span>
            <p>Years of Heritage</p>
        </div>
        <div class="trust-item">
            <i class="fas fa-users"></i>
            <span>50k+</span>
            <p>Global Devotees</p>
        </div>
        <div class="trust-item">
            <i class="fas fa-globe-americas"></i>
            <span>120+</span>
            <p>Cities Served</p>
        </div>
        <div class="trust-item">
            <i class="fas fa-shield-alt"></i>
            <span>100%</span>
            <p>Secure Craft</p>
        </div>
    </div>
  </div>

  <!-- CTA -->
  <section class="section-padding cta-section">
    <h2>Carry Your Confidence</h2>
    <p>Discover a collection designed for those who refuse to compromise.</p>
    <a href="shop.php" class="cta-btn">Discover the Collection</a>
  </section>

  <?php include 'footer.php'; ?>
  <script src="script.js"></script>
</body>

</html>