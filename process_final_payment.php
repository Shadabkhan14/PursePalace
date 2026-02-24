<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $order_id = intval($_POST['order_id']);
    $payment_method = $_POST['payment_method'];

    // In a real app, you'd process the payment here (API calls etc.)
    // For now, we update the database status.
    
    $status = ($payment_method === 'cod') ? 'Pending' : 'Paid';
    
    $sql = "UPDATE orders SET payment_status = ?, payment_method = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $status, $payment_method, $order_id);
    
    if ($stmt->execute()) {
        // Redirect to success page using POST to maintain the current success page logic
        // Or we can just use GET for the success page
        header("Location: payment_success.php?order_id=$order_id&method=$payment_method");
    } else {
        echo "❌ Error updating order status.";
    }
    exit();
}
?>
