<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db.php'; // database connection

$selected_category = isset($_GET['category']) ? intval($_GET['category']) : 0;

// Fetch products based on category
if ($selected_category > 0) {
  $sql = "SELECT * FROM products WHERE category_id = $selected_category AND status = 1 ORDER BY id DESC";
} else {
  $sql = "SELECT * FROM products WHERE status = 1 ORDER BY id DESC";
}

$result = $conn->query($sql);

// Fetch categories for dropdown
$cat_result = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Purse Palace</title>
  <link rel="stylesheet" href="header.css">
  <link rel="stylesheet" href="shop.css">
</head>
</head>

<body>

  <?php include 'header.php'; ?>
  <!-- Banner -->
  <header class="banner">
    <div class="overlay">
      <h1>Purse Palace: Premium Leather Goods</h1>
      <p><a href="index.php">HOME</a>/ <a href="shop.php">SHOP</a></p>
    </div>
  </header>

  <!-- Filters -->
  <!-- Filters -->
  <!-- === Shop Layout === -->
<div class="shop-container">
  
  <!-- SIDEBAR FILTERS -->
 <!-- SIDEBAR FILTERS -->
<aside class="sidebar">
  <h2>Filter Products</h2>

  <!-- Category Filter (buttons instead of dropdown) -->
  <div class="filter-group">
    <label>Category</label>
    <div class="category-buttons">
      <a href="shop.php" class="cat-btn <?= $selected_category == 0 ? 'active' : '' ?>">All</a>
      <?php
      // Reset category result pointer if needed
      $cat_result->data_seek(0);
      while ($cat = $cat_result->fetch_assoc()):
      ?>
        <a href="shop.php?category=<?= $cat['id'] ?>" 
           class="cat-btn <?= $selected_category == $cat['id'] ? 'active' : '' ?>">
          <?= htmlspecialchars($cat['name']) ?>
        </a>
      <?php endwhile; ?>
    </div>
  </div>

  <!-- You can add more filters here (price, brand, etc.) -->
</aside>


  <!-- PRODUCT GRID -->
  <section class="product-area">
    <div class="product-grid">
      <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <div class="product-card">
            <img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
            <h3 class="product-title"><?php echo $row['name']; ?></h3>
            <p class="price">₹<?php echo $row['price']; ?></p>
            <a href="product.php?id=<?php echo $row['id']; ?>" class="btn">View Details</a>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p>No products available.</p>
      <?php endif; ?>
    </div>

    <div id="pagination" class="pagination"></div>
  </section>
</div>


  <!-- Pagination -->
  <div id="pagination" class="pagination"></div>


  <script>
    const itemsPerPage = 15;
    let currentPage = 1;
    let filteredProducts = [...products]; // Initially all products

    // Display Products
    function displayProducts(page) {
      const productGrid = document.getElementById("productGrid");
      productGrid.innerHTML = "";

      const start = (page - 1) * itemsPerPage;
      const end = start + itemsPerPage;
      const paginatedProducts = filteredProducts.slice(start, end);

      if (paginatedProducts.length === 0) {
        productGrid.innerHTML = `<p>No products found</p>`;
        return;
      }

      paginatedProducts.forEach(p => {
        productGrid.innerHTML += `
        <div class="product-card">
          <img src="${p.img}" alt="${p.name}">
          <h3 class="product-title">${p.name}</h3>
          <p class="product-price">$${p.price}.00</p>
          <p><small>${p.brand} | ${p.color}</small></p>
        </div>
      `;
      });
    }

    // Setup Pagination
    function setupPagination() {
      const pagination = document.getElementById("pagination");
      pagination.innerHTML = "";

      const pageCount = Math.ceil(filteredProducts.length / itemsPerPage);
      for (let i = 1; i <= pageCount; i++) {
        const button = document.createElement("button");
        button.textContent = i;
        if (i === currentPage) button.classList.add("active");

        button.addEventListener("click", () => {
          currentPage = i;
          displayProducts(currentPage);
          setupPagination();

        });
        window.scrollTo({
          top: 0,
          behavior: "smooth"
        });
        pagination.appendChild(button);
      }
    }

    // Apply Filters
    function applyFilters() {
      const colorValue = document.getElementById("colorFilter").value;
      const brandValue = document.getElementById("brandFilter").value;
      const priceValue = document.getElementById("priceFilter").value;

      filteredProducts = products.filter(p => {
        let match = true;

        if (colorValue !== "all" && p.color !== colorValue) match = false;
        if (brandValue !== "all" && p.brand !== brandValue) match = false;

        if (priceValue !== "all") {
          const [min, max] = priceValue.split("-").map(Number);
          if (!(p.price >= min && p.price <= max)) match = false;
        }

        return match;
      });

      currentPage = 1;
      displayProducts(currentPage);
      setupPagination();
    }

    // Event Listeners
    document.getElementById("colorFilter").addEventListener("change", applyFilters);
    document.getElementById("brandFilter").addEventListener("change", applyFilters);
    document.getElementById("priceFilter").addEventListener("change", applyFilters);

    // Init
    displayProducts(currentPage);
    setupPagination();
  </script>


  <?php include 'footer.php'; ?>
  <script>
    function filterByCategory() {
      const category = document.getElementById('categoryFilter').value;
      if (category == 0) {
        window.location.href = 'shop.php';
      } else {
        window.location.href = 'shop.php?category=' + category;
      }
    }
  </script>


</body>

</html>
