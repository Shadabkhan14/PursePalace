<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']);
    if (($key = array_search($product_id, $_SESSION['wishlist'])) !== false) {
        unset($_SESSION['wishlist'][$key]);
        $_SESSION['wishlist'] = array_values($_SESSION['wishlist']); // reindex

        // DB Sync
        if (isset($_SESSION['user_id'])) {
            include 'db.php';
            $del = $conn->prepare("DELETE FROM wishlist_items WHERE user_id = ? AND product_id = ?");
            $del->bind_param("ii", $_SESSION['user_id'], $product_id);
            $del->execute();
        }
    }
}

header("Location: wishlist.php");
exit;
