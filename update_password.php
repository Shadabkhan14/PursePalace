<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    $userName = $_SESSION['user'];

    // 1. Basic match check
    if ($new_password !== $confirm_password) {
        $_SESSION['error'] = "❌ New passwords do not match.";
        header("Location: user-account.php");
        exit;
    }

    // 2. Fetch user data
    $stmt = $conn->prepare("SELECT id, password FROM users WHERE first_name = ? LIMIT 1");
    $stmt->bind_param("s", $userName);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if (!$user || !password_verify($current_password, $user['password'])) {
        $_SESSION['error'] = "❌ Current password is incorrect.";
        header("Location: user-account.php");
        exit;
    }

    // 3. Complexity validation
    $regex = "/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).{8,}$/";
    if (!preg_match($regex, $new_password)) {
        $_SESSION['error'] = "❌ New password must be at least 8 characters long and include an uppercase letter, a number, and a special character.";
        header("Location: user-account.php");
        exit;
    }

    // 4. Update password
    $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);
    $updateStmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
    $updateStmt->bind_param("si", $hashedPassword, $user['id']);
    
    if ($updateStmt->execute()) {
        $_SESSION['success'] = "✅ Password updated successfully!";
    } else {
        $_SESSION['error'] = "❌ Failed to update password. Please try again.";
    }

    header("Location: user-account.php");
    exit;
}
?>
