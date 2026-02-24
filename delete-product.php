<?php
// DB Connection
$conn = new mysqli("localhost", "root", "", "ecommerce-fexty");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Validate ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Product ID missing!");
}
$id = intval($_GET['id']);

// Delete product
$sql = "DELETE FROM products WHERE id=$id";
if ($conn->query($sql) === TRUE) {
    header("Location: allpro.php?msg=Product deleted");
    exit;
} else {
    echo "Error deleting product: " . $conn->error;
}

$conn->close();
?>
