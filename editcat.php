<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: myaccount.php");
    exit;
}
include 'db.php'; // Database connection

if (!isset($_GET['id'])) {
    die("Category not found!");
}

$id = intval($_GET['id']);

// Fetch existing category
$sql = "SELECT * FROM categories WHERE id = $id";
$result = $conn->query($sql);
if ($result->num_rows == 0) {
    die("Category not found!");
}
$category = $result->fetch_assoc();

// Update when form submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);

    // Update query (only name)
    $sql = "UPDATE categories SET name='$name' WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Category updated successfully!'); window.location.href='allcat.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Category</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="admin_style.css">
  <style>
    .form-container {
      background: white;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.04);
      max-width: 600px;
      margin-top: 30px;
    }

    .form-group {
      margin-bottom: 25px;
    }

    .form-group label {
      display: block;
      margin-bottom: 10px;
      font-weight: 600;
      color: var(--text-main);
    }

    .form-group input {
      width: 100%;
      padding: 12px 15px;
      border: 1px solid #e0e0e0;
      border-radius: 12px;
      font-size: 1rem;
      transition: 0.3s;
      outline: none;
    }

    .form-group input:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.1);
    }

    .btn-update {
      background: var(--primary);
      color: var(--secondary);
      border: none;
      padding: 14px 30px;
      border-radius: 12px;
      font-size: 1rem;
      font-weight: 700;
      cursor: pointer;
      width: 100%;
      transition: 0.3s;
    }

    .btn-update:hover {
      background: var(--primary-dark);
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
    }
  </style>
</head>
<body>
  <?php include 'admin_sidebar.php'; ?>

  <!-- Main Content -->
  <div class="main">
    <h2 style="font-family: 'Playfair Display', serif; font-size: 2rem; border-bottom: 2px solid var(--primary); padding-bottom: 5px; display: inline-block;">Edit Category</h2>
    
    <div class="form-container">
        <form method="POST">
          <div class="form-group">
            <label>Category Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($category['name']); ?>" required>
          </div>

          <button type="submit" class="btn-update">Update Category</button>
        </form>
    </div>
  </div>
</body>
</html>
