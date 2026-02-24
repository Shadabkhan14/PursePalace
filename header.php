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
  <title>Purse Palace</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="header.css">
</head>

<body>

  <!-- Top Bar -->
  <div class="top-bar">
    <div class="left">Welcome to Purse Palace</div>
    <h2 class="center"><span class="changing-text"></span></h2>
    <div class="right">

      <?php if (isset($_SESSION['user'])): ?>
        <span>👋 Welcome, <?php echo $_SESSION['user']; ?></span> |
        <a href="logout.php"><i class="fa fa-sign-out" aria-hidden="true"></i>Logout</a>
      <?php else: ?>
        <a href="myaccount.php">Admin</a> |
        <a href="register.php">Register</a> |
        <a href="login.php">Login</a>
      <?php endif; ?>
    </div>

  </div>

  <!-- Navbar -->
  <!-- <header class="navbar"> -->
  <nav>
    <img src="images/logopp.png" alt="Purse Palace" class="header-logo">
    <!-- <div class="logo">FEXTY</div> -->

    <ul class="nav-links" id="navLinks">
      <li><a href="index.php">Home</a></li>
      <li><a href="shop.php">Shop</a></li>
      <!-- <li><a href="blog.php">Blog</a></li> -->
      <li><a href="about.php">About</a></li>
      <li><a href="contact.php">Contact</a></li>
    </ul>

    <div class="nav-icons">
      <div class="search-box">
        <input type="text" id="header-search" placeholder="Search..." autocomplete="off">
        <i class="fa fa-search"></i>
        <div id="search-suggestions" class="suggestion-box"></div>
      </div>
      <a href="wishlist.php"><i class="fa-regular fa-heart"></i></a>
      <a href="cart.php"><i class="fa fa-shopping-cart"></i></a>
      <?php if (isset($_SESSION['user'])): ?>
      <a href="user-account.php"><i class="fa fa-bars hamburger" id="hamburger"></i></a>
      <?php endif; ?>
    </div>
  </nav>

  <!-- </header> -->
  <script>
    const hamburger = document.getElementById('hamburger');
    const navLinks = document.getElementById('navLinks');

    hamburger.addEventListener('click', () => {
      navLinks.classList.toggle('active');
    });

  </script>
</body>
  <script>// aimation on top bar
    const texts = ["FREE SHIPPING OVER ₹999", "GET 10% OFF - Use Coupon Code HAPPY123", "70% Off for Featured Bags"];
    let index = 0;
    const changingText = document.querySelector(".changing-text");

    function changeText() {
      changingText.textContent = texts[index];
      changingText.style.animation = "none"; // reset animation
      changingText.offsetHeight; // trigger reflow
      changingText.style.animation = "fade 2s ease-in-out";

      index = (index + 2) % texts.length;
    }

    setInterval(changeText, 3300);
    changeText(); // initial call

    // --- Search Suggestion Logic ---
    const searchInput = document.getElementById('header-search');
    const suggestionBox = document.getElementById('search-suggestions');

    searchInput.addEventListener('input', function() {
      const query = this.value.trim();
      
      if (query.length < 3) {
        suggestionBox.innerHTML = '';
        suggestionBox.style.display = 'none';
        return;
      }

      fetch(`search_suggestions.php?query=${encodeURIComponent(query)}`)
        .then(response => response.json())
        .then(data => {
          suggestionBox.innerHTML = '';
          if (data.length > 0) {
            data.forEach(item => {
              const div = document.createElement('div');
              div.className = 'suggestion-item';
              
              const icon = item.type === 'category' ? '<i class="fa fa-folder-open"></i>' : '<i class="fa fa-shopping-bag"></i>';
              
              div.innerHTML = `
                ${icon}
                <span class="suggestion-name">${item.name}</span>
              `;
              
              div.onclick = () => window.location.href = item.url;
              suggestionBox.appendChild(div);
            });
            suggestionBox.style.display = 'block';
          } else {
            suggestionBox.innerHTML = '<div class="no-suggestions">No results found</div>';
            suggestionBox.style.display = 'block';
          }
        })
        .catch(err => console.error('Error fetching suggestions:', err));
    });

    // Close suggestions when clicking outside
    document.addEventListener('click', function(e) {
      if (!searchInput.contains(e.target) && !suggestionBox.contains(e.target)) {
        suggestionBox.style.display = 'none';
      }
    });
  </script>

</html>