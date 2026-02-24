<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: myaccount.php");
    exit;
}
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $category_id = $conn->real_escape_string($_POST['category_id']);
  $name = $conn->real_escape_string($_POST['name']);
  $description = $conn->real_escape_string($_POST['description']);
  $quantity = intval($_POST['quantity']);
  $price = floatval($_POST['price']);
  $status = isset($_POST['status']) ? 'Active' : 'Inactive';
  $trending = isset($_POST['trending']) ? 1 : 0;

  // Handle image upload
  $imageName = "";
  if (!empty($_FILES['image']['name'])) {
    $imageName = time() . "_" . basename($_FILES['image']['name']);
    $target = "uploads/" . $imageName;
    move_uploaded_file($_FILES['image']['tmp_name'], $target);
  }

  // Insert into database (ensure 'description', 'quantity', and 'trending' exist in your table)
 $sql = "INSERT INTO products (name, description, quantity, price, category_id, image, status, trending)
VALUES ('$name', '$description', '$quantity', '$price', '$category_id', '$imageName', '$status', '$trending')";


  if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Product added successfully!'); window.location.href='allpro.php';</script>";
  } else {
    echo 'Error: ' . $conn->error;
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Product - Purse Palace</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="admin_style.css">
  <style>
    .form-container {
      background: white;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.04);
      margin-top: 30px;
    }

    .form-row {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 25px;
      margin-bottom: 25px;
    }

    .form-group {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .form-group.full-width {
      grid-column: 1 / -1;
    }

    label {
      font-weight: 600;
      color: var(--text-main);
      font-size: 0.95rem;
    }

    input[type="text"],
    input[type="number"],
    select,
    textarea,
    input[type="file"] {
      padding: 12px 15px;
      border: 1px solid #e0e0e0;
      border-radius: 12px;
      font-size: 1rem;
      outline: none;
      transition: 0.3s;
      background: #fdfdfd;
    }

    input:focus, select:focus, textarea:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.1);
      background: white;
    }

    textarea {
      resize: vertical;
      min-height: 120px;
    }

    .status-box {
      display: flex;
      align-items: center;
      gap: 20px;
      margin-top: 10px;
      background: #f8f9fd;
      padding: 15px 20px;
      border-radius: 12px;
    }

    .checkbox-group {
      display: flex;
      align-items: center;
      gap: 10px;
      cursor: pointer;
      font-weight: 500;
    }

    .checkbox-group input {
      width: 18px;
      height: 18px;
      cursor: pointer;
    }

    .form-actions {
      display: flex;
      justify-content: flex-end;
      gap: 15px;
      margin-top: 40px;
      padding-top: 25px;
      border-top: 1px solid #f0f0f0;
    }

    .btn {
      padding: 14px 30px;
      border-radius: 12px;
      font-weight: 700;
      cursor: pointer;
      transition: 0.3s;
      border: none;
      font-size: 1rem;
    }

    .btn-save {
      background: var(--primary);
      color: var(--secondary);
    }

    .btn-save:hover {
      background: var(--primary-dark);
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
    }

    .btn-cancel {
      background: #f1f1f1;
      color: var(--text-main);
      text-decoration: none;
      text-align: center;
    }

    .btn-cancel:hover {
      background: #e5e5e5;
    }
  </style>
</head>

<body>
  <?php include 'admin_sidebar.php'; ?>

  <!-- Main Content -->
  <div class="main">
    <h2 style="font-family: 'Playfair Display', serif; font-size: 2rem; border-bottom: 2px solid var(--primary); padding-bottom: 5px; display: inline-block;">Add New Product</h2>
    
    <div class="form-container">
        <form method="POST" enctype="multipart/form-data">

          <div class="form-row">
            <div class="form-group">
              <label>Product Name</label>
              <input type="text" name="name" placeholder="Enter product name" required>
            </div>

            <div class="form-group">
              <label>Select Category</label>
              <select name="category_id" required>
                <option value="" disabled selected>Choose a category</option>
                <?php
                $cat_result = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
                while ($cat = $cat_result->fetch_assoc()) {
                  echo "<option value='{$cat['id']}'>{$cat['name']}</option>";
                }
                ?>
              </select>
            </div>
          </div>

          <div class="form-row">
            <div class="form-group full-width">
              <label>Full Description</label>
              <textarea name="description" placeholder="Describe the product details, materials, etc..."></textarea>
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label>Quantity in Stock</label>
              <input type="number" name="quantity" value="0" min="0">
            </div>

            <div class="form-group">
              <label>Price (₹)</label>
              <input type="number" name="price" step="0.01" placeholder="0.00" required>
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label>Product Image</label>
              <input type="file" name="image">
            </div>

            <div class="form-group">
              <label>Attributes</label>
              <div class="status-box">
                <label class="checkbox-group"><input type="checkbox" name="status" checked> Active Status</label>
                <label class="checkbox-group"><input type="checkbox" name="trending"> Trending Product</label>
              </div>
            </div>
          </div>

          <div class="form-actions">
            <a href="allpro.php" class="btn btn-cancel">Discard Changes</a>
            <button type="submit" class="btn btn-save">Add Product to Catalog</button>
          </div>

        </form>
    </div>
  </div>
</body>

</html>