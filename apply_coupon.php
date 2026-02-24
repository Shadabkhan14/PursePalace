<?php
session_start();
include 'db.php';

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['coupon_code'])) {
    $code = strtoupper(trim($_POST['coupon_code']));
    $cart_total = floatval($_POST['cart_total']);

    $stmt = $conn->prepare("SELECT * FROM coupons WHERE code = ? AND status = 1 AND expiry_date >= CURDATE() LIMIT 1");
    $stmt->bind_param("s", $code);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($coupon = $result->fetch_assoc()) {
        if ($cart_total >= $coupon['min_order']) {
            $discount = 0;
            if ($coupon['type'] == 'percent') {
                $discount = ($cart_total * $coupon['value']) / 100;
            } else {
                $discount = $coupon['value'];
            }

            // Store in session
            $_SESSION['coupon'] = [
                'code' => $code,
                'discount' => $discount,
                'type' => $coupon['type'],
                'value' => $coupon['value']
            ];

            $response['success'] = true;
            $response['discount'] = $discount;
            $response['new_total'] = $cart_total - $discount;
            $response['message'] = 'Coupon applied successfully!';
        } else {
            $response['message'] = 'Minimum order value for this coupon is ₹' . $coupon['min_order'];
        }
    } else {
        $response['message'] = 'Invalid or expired coupon code.';
    }
} else {
    $response['message'] = 'Invalid request.';
}

header('Content-Type: application/json');
echo json_encode($response);
?>
