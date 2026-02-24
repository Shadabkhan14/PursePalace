<?php
require 'vendor/autoload.php';
use Razorpay\Api\Api;

include 'db.php';

if (isset($_POST['razorpay_payment_id']) && isset($_POST['razorpay_order_id']) && isset($_POST['razorpay_signature'])) {
    $razorpayPaymentId = $_POST['razorpay_payment_id'];
    $razorpayOrderId = $_POST['razorpay_order_id'];
    $razorpaySignature = $_POST['razorpay_signature'];

    $keyId = "YOUR_KEY_ID";
    $keySecret = "YOUR_KEY_SECRET";
    $api = new Api($keyId, $keySecret);

    $attributes = [
        'razorpay_order_id' => $razorpayOrderId,
        'razorpay_payment_id' => $razorpayPaymentId,
        'razorpay_signature' => $razorpaySignature
    ];

    try {
        $api->utility->verifyPaymentSignature($attributes);
        // Signature is valid
        // Fetch your order from DB using razorpay_order_id
        $res = $conn->query("SELECT * FROM orders WHERE razorpay_order_id = '$razorpayOrderId'");
        if ($res && $res->num_rows > 0) {
            $order = $res->fetch_assoc();
            $order_id = $order['id'];
            // Update order record
            $stmt = $conn->prepare("UPDATE orders SET payment_status = 'Paid', razorpay_payment_id = ?, razorpay_signature = ? WHERE id = ?");
            $stmt->bind_param("ssi", $razorpayPaymentId, $razorpaySignature, $order_id);
            $stmt->execute();

            // Send confirmation email (function shown later)
            sendPaymentConfirmationEmail($order['email'], $order_id, $order['total']);

            echo "Payment Successful for Order #{$order_id}";
            // Redirect or show success page
        } else {
            echo "Order not found in DB.";
        }
    } catch (\Exception $e) {
        // Invalid signature
        echo "Payment verification failed: " . $e->getMessage();
    }
} else {
    echo "Missing required payment parameters.";
}




use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';  // if you have PHPMailer installed

function sendPaymentConfirmationEmail($toEmail, $order_id, $amount) {
    $mail = new PHPMailer(true);
    try {
        // SMTP config
        $mail->isSMTP();
        $mail->Host = 'smtp.example.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'your_smtp_username';
        $mail->Password = 'your_smtp_password';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('noreply@yourdomain.com', 'Your Shop Name');
        $mail->addAddress($toEmail);

        $mail->isHTML(true);
        $mail->Subject = "Order #$order_id Payment Confirmation";
        $mail->Body = "
            <h2>Thank you for your purchase!</h2>
            <p>Your order <strong>#$order_id</strong> has been successfully paid.</p>
            <p>Amount: ₹" . number_format($amount, 2) . "</p>
            <p>We will dispatch soon.</p>
        ";

        $mail->send();
    } catch (Exception $e) {
        // Log error but don’t break flow
        error_log("Email could not be sent. Mailer Error: {$mail->ErrorInfo}");
    }
}
