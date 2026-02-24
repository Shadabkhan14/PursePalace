<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    // 1. Check if email exists in admins table
    $stmt = $conn->prepare("SELECT * FROM admins WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // 2. Verify password
        if (password_verify($password, $row['password'])) {
            // Success: Set session and redirect to dashboard
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_email'] = $row['email'];
            $_SESSION['admin_role'] = $row['role']; // Store role
            header("Location: dash.php");
            exit;
        } else {
            // Failure: Wrong password
            $_SESSION['admin_error'] = "❌ Incorrect admin password!";
            header("Location: myaccount.php");
            exit;
        }
    } else {
        // Failure: Wrong email
        $_SESSION['admin_error'] = "⚠️ No administrator account found with this email.";
        header("Location: myaccount.php");
        exit;
    }
    $stmt->close();
}
$conn->close();
?>
