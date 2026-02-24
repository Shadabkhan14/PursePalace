<?php
// DB connection
$conn = new mysqli("localhost", "root", "", "ecommerce-fexty");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1️⃣ Sanitize Inputs
    $name = trim($_POST['name']);
    $category_id = intval($_POST['category_id']); // 👈 fixed here
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $qty = intval($_POST['qty']);
    $status = isset($_POST['status']) ? 1 : 0;
    $trending = isset($_POST['trending']) ? 1 : 0;

    // optional fields
    $color = $_POST['color'] ?? '';
    $brand = $_POST['brand'] ?? '';

    // 2️⃣ Handle Image Upload
    $image = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];

    // Sanitize file name (remove spaces, etc.)
    $image = preg_replace("/[^a-zA-Z0-9\._-]/", "_", $image);

    $upload_dir = 'uploads/';
    $image_folder = $upload_dir . $image;

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
    $ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed_ext)) {
        die("❌ Only image files (JPG, JPEG, PNG, GIF) are allowed.");
    }

    if (!move_uploaded_file($image_tmp, $image_folder)) {
        die("❌ Image upload failed. Please check the 'uploads' folder permissions.");
    }

    // 3️⃣ Insert into database (using category_id)
    $stmt = $conn->prepare("
        INSERT INTO products (category_id, name, color, description, brand, price, qty, image, status, trending)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    if (!$stmt) {
        die("❌ Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("issssdisii", $category_id, $name, $color, $description, $brand, $price, $qty, $image, $status, $trending);

    if ($stmt->execute()) {
        header("Location: allpro.php");
        exit();
    } else {
        echo "<h2 style='color:red'>❌ Failed to add product: " . $stmt->error . "</h2>";
    }

    $stmt->close();
    $conn->close();
}
?>
<style>
    .sidebar a:hover, .sidebar a.active {
    background-color: #C8A2cb;
}
</style>