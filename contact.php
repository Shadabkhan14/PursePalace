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
  <title>Connect With Us | Purse Palace</title>
  <link rel="stylesheet" href="header.css">
  <link rel="stylesheet" href="footer.css">
  <link rel="stylesheet" href="contact.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
  <?php include 'header.php'; ?>

  <!-- Hero Section -->
  <section class="contact-hero">
    <div class="hero-content">
      <h1>We’re Here For You</h1>
      <p>Your journey with Purse Palace doesn’t end at checkout. Our dedicated concierge team is ready to assist you with every request.</p>
    </div>
  </section>

  <!-- Main Contact Section -->
  <section class="section-padding">
    <div class="contact-main-grid">
      <!-- Left: Contact Form -->
      <div class="form-wrapper">
        <h2 class="luxury-heading">Speak With Us</h2>
        <form action="#" method="POST" onsubmit="return validateContactForm()" autocomplete="off">
          <div class="form-group">
            <input type="text" id="name" name="name" placeholder=" " required>
            <label for="name">Full Name</label>
          </div>
          
          <div class="form-group">
            <input type="email" id="email" name="email" placeholder=" " required>
            <label for="email">Email Address</label>
          </div>

          <div class="form-group">
            <input type="tel" id="phone" name="phone" placeholder=" ">
            <label for="phone">Phone Number (Optional)</label>
          </div>

          <div class="form-group">
            <input type="text" id="subject" name="subject" placeholder=" " required>
            <label for="subject">Subject</label>
          </div>

          <div class="form-group">
            <textarea id="message" name="message" placeholder=" " rows="5" required></textarea>
            <label for="message">Your Message</label>
          </div>

          <button type="submit" class="luxury-btn">Send Message</button>
        </form>
      </div>

      <!-- Right: Direct Information -->
      <div class="info-sidebar">
        <h2 class="luxury-heading">Direct Contact</h2>
        
        <div class="info-item">
          <h3>Inquiries</h3>
          <p>concierge@pursepalace.com</p>
        </div>

        <div class="info-item">
            <h3>Phone</h3>
            <p>+91 9876543210<br>+91 8765432109</p>
        </div>

        <div class="info-item">
            <h3>Visit Our Store</h3>
            <p>shop no 123, Pali hill road, Bandra<br>Mumbai, 400050</p>
        </div>

        <div class="info-item">
            <h3>Studio Hours</h3>
            <p>Monday – Friday: 09:00 – 18:00<br>Saturday: 10:00 – 16:00<br>Sunday: Closed</p>
        </div>

        <div class="response-promise">
            <p>Professional excellence is our standard. We aim to respond to all inquiries within 24 business hours.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Why Contact Us -->
  <section class="section-padding why-section">
    <h2 class="luxury-heading" style="color: var(--luxury-gold);">Tailored Support</h2>
    <div class="why-grid">
      <div class="why-card">
        <i class="fas fa-shopping-bag"></i>
        <h4>Order Assistance</h4>
        <p>Tracking, modifications, and delivery details for your bespoke orders.</p>
      </div>
      <div class="why-card">
        <i class="fas fa-boxes"></i>
        <h4>Returns & Exchanges</h4>
        <p>Seamlessly manage your returns with our customer-first policy.</p>
      </div>
      <div class="why-card">
        <i class="fas fa-truck-loading"></i>
        <h4>Bulk & Corporate</h4>
        <p>Custom solutions for high-volume gifting and luxury corporate partnerships.</p>
      </div>
      <div class="why-card">
        <i class="fas fa-handshake"></i>
        <h4>Partnerships</h4>
        <p>Exploring collaborative opportunities with global fashion innovators.</p>
      </div>
    </div>
  </section>

  <!-- Location/Map Section -->
  <section class="map-section">
    <div class="map-container">
      <!-- Transparent Overlay Style Map -->
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3771.1278!2d72.8278!3d19.0672!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7c913501a3511%3A0xe5a15664156635a!2sPali+Hill%2C+Bandra+West%2C+Mumbai%2C+Maharashtra+400050!5e0!3m2!1sen!2sin!4v1692880000000!5m2!1sen!2sin" height="500" style="border:0; filter: grayscale(1) contrast(1.2) opacity(0.8);" allowfullscreen="" loading="lazy"></iframe>
      <div class="map-overlay">
          <h3 class="luxury-heading">The Purse Palace Studio</h3>
          <p>Step into the world of handcrafted luxury. Experience our collections in person at our Bandra atelier.</p>
      </div>
    </div>
  </section>

  <!-- Trust Bar -->
  <div class="trust-bar">
    <div class="trust-content">
        <div class="trust-item">
            <i class="fas fa-lock"></i>
            <span>Secure Checkout</span>
        </div>
        <div class="trust-item">
            <i class="fas fa-shipping-fast"></i>
            <span>Fast Global Shipping</span>
        </div>
        <div class="trust-item">
            <i class="fas fa-award"></i>
            <span>Satisfaction Guarantee</span>
        </div>
        <div class="trust-item">
            <i class="fas fa-user-shield"></i>
            <span>Customer-First Policy</span>
        </div>
    </div>
  </div>

  <!-- Closing Statement -->
  <section class="closing-section">
    <h2 class="luxury-heading">Your Experience Matters</h2>
    <p>At Purse Palace, we don't just sell bags; we build relationships of trust and luxury.</p>
  </section>

  <?php include 'footer.php'; ?>

  <script>
    function validateContactForm() {
      const name = document.getElementById('name').value.trim();
      const email = document.getElementById('email').value.trim();
      const message = document.getElementById('message').value.trim();

      const namePattern = /^[A-Za-z\s]+$/;
      const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

      if (!namePattern.test(name)) {
        alert("Please enter a valid full name (letters only).");
        return false;
      }

      if (!emailPattern.test(email)) {
        alert("Please enter a valid email address.");
        return false;
      }

      if (message.length < 10) {
        alert("Your message should be at least 10 characters long.");
        return false;
      }

      alert("✅ Your inquiry has been received. Our concierge will contact you shortly.");
      return true;
    }
  </script>
</body>

</html>
