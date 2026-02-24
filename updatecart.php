<?php
session_start();

// Handle Update Cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['qty'])) {
    foreach ($_POST['qty'] as $id => $quantity) {
        $quantity = intval($quantity);
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id] = $quantity;
        }
    }
}

// Handle Clear Cart
if (isset($_POST['clear_cart'])) {
    $_SESSION['cart'] = [];
}

// Handle Remove Single Item
if (isset($_POST['remove_id'])) {
    $remove_id = $_POST['remove_id'];
    if (isset($_SESSION['cart'][$remove_id])) {
        unset($_SESSION['cart'][$remove_id]);
    }
}

// Redirect back to cart.php
header("Location: cart.php");
exit();
