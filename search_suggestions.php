<?php
include 'db.php';

if (isset($_GET['query'])) {
    $query = mysqli_real_escape_string($conn, $_GET['query']);
    
    if (strlen($query) >= 3) {
        $results = [];

        // Search in Categories
        $cat_query = "SELECT id, name FROM categories WHERE name LIKE '%$query%' AND status = 1 LIMIT 5";
        $cat_result = mysqli_query($conn, $cat_query);
        while ($row = mysqli_fetch_assoc($cat_result)) {
            $results[] = [
                'id' => $row['id'],
                'name' => $row['name'],
                'type' => 'category',
                'url' => 'shop.php?category=' . $row['id']
            ];
        }

        // Search in Products
        $prod_query = "SELECT id, name, price, image FROM products WHERE name LIKE '%$query%' AND status = 1 LIMIT 5";
        $prod_result = mysqli_query($conn, $prod_query);
        while ($row = mysqli_fetch_assoc($prod_result)) {
            $results[] = [
                'id' => $row['id'],
                'name' => $row['name'],
                'price' => $row['price'],
                'image' => $row['image'],
                'type' => 'product',
                'url' => 'product.php?id=' . $row['id']
            ];
        }

        header('Content-Type: application/json');
        echo json_encode($results);
    }
}
?>
