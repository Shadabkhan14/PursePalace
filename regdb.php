<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstName = trim($_POST['firstName']);
    $lastName  = trim($_POST['lastName']);
    $mobile    = trim($_POST['mobile']);
    $email     = trim($_POST['email']);
    $password_raw = $_POST['password'];

    // --- Backend Validation ---

    // Validate Mobile Number (Strict 10 digits)
    if (!preg_match('/^[0-9]{10}$/', $mobile)) {
        $_SESSION['error'] = "Mobile number must be exactly 10 digits.";
        header("Location: register.php");
        exit;
    }
    
    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->close();
        $_SESSION['error'] = "Email already registered. Please login.";
        header("Location: register.php");
        exit;
    }
    $stmt->close();

    // Check if mobile number already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE mobile = ?");
    $stmt->bind_param("s", $mobile);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->close();
        $_SESSION['error'] = "Mobile number already registered. Please use another.";
        header("Location: register.php");
        exit;
    }
    $stmt->close();

    // Password Validation
    if (empty($password_raw)) {
        $_SESSION['error'] = "Password cannot be empty.";
        header("Location: register.php");
        exit;
    }

    // Password complexity check: 8+ chars, 1 Capital, 1 Number, 1 Special Char
    if (!preg_match('/(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[\W_]).{8,}/', $password_raw)) {
        $_SESSION['error'] = "Password must be at least 8 characters long, include a capital letter, a number, and a special character.";
        header("Location: register.php");
        exit;
    }

    // Hash the password
    $hashedPassword = password_hash($password_raw, PASSWORD_DEFAULT);

    // Insert new user
    $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, mobile, email, password) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $firstName, $lastName, $mobile, $email, $hashedPassword);

    if ($stmt->execute()) {
        $_SESSION['user'] = $firstName;
        $_SESSION['success'] = "Registration successful! Welcome.";
        header("Location: index.php"); 
        exit;
    } else {
        $_SESSION['error'] = "Registration failed. Please try again.";
        header("Location: register.php");
        exit;
    }
    $stmt->close();
}
?>