<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user'] = $row['first_name'];
            $_SESSION['user_id'] = $row['id'];
            $userId = $row['id'];

            // 1. Restore Wishlist
            $wStmt = $conn->prepare("SELECT product_id FROM wishlist_items WHERE user_id = ?");
            $wStmt->bind_param("i", $userId);
            $wStmt->execute();
            $wRes = $wStmt->get_result();
            if (!isset($_SESSION['wishlist'])) $_SESSION['wishlist'] = [];
            while ($wRow = $wRes->fetch_assoc()) {
                if (!in_array($wRow['product_id'], $_SESSION['wishlist'])) {
                    $_SESSION['wishlist'][] = $wRow['product_id'];
                }
            }
            $wStmt->close();

            // 2. Restore Cart
            $cStmt = $conn->prepare("SELECT product_id, quantity FROM cart_items WHERE user_id = ?");
            $cStmt->bind_param("i", $userId);
            $cStmt->execute();
            $cRes = $cStmt->get_result();
            if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
            while ($cRow = $cRes->fetch_assoc()) {
                $pId = $cRow['product_id'];
                $pQty = $cRow['quantity'];
                // Merge quantities: if already in session, take the higher one or add them? 
                // Usually, we just take the DB one as source of truth or merge.
                // Let's merge: session qty + DB qty? No, let's just ensure DB items are present.
                if (isset($_SESSION['cart'][$pId])) {
                    $_SESSION['cart'][$pId] = max($_SESSION['cart'][$pId], $pQty);
                } else {
                    $_SESSION['cart'][$pId] = $pQty;
                }
            }
            $cStmt->close();

            header("Location: index.php");
            exit;
        } else {
            $_SESSION['error'] = "❌ Incorrect password!";
            header("Location: login.php");
            exit;
        }
    } else {
        $_SESSION['error'] = "⚠️ No account found with this email.";
        header("Location: login.php");
        exit;
    }
}
?>
