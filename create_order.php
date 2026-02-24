<?php
require 'vendor/autoload.php';  // composer autoload
use Razorpay\Api\Api;

include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect data from checkout form
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $pincode = $_POST['pincode'];
    $address_line = $_POST['address_line'];
    $locality = $_POST['locality'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $address_type = $_POST['address_type'];
    $address = "$address_line, $locality, $city - $pincode, $state ($address_type)";

    // Calculate total from session cart
    $grand_total = 0;
    foreach ($_SESSION['cart'] as $id => $qty) {
        $res = $conn->query("SELECT * FROM products WHERE id=$id");
        if ($res && $res->num_rows > 0) {
            $product = $res->fetch_assoc();
            $grand_total += $product['price'] * $qty;
        }
    }

    // Insert into orders table (pending)
    $stmt = $conn->prepare("INSERT INTO orders (name, email, phone, address, total) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssd", $name, $email, $phone, $address, $grand_total);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    // Insert order items
    foreach ($_SESSION['cart'] as $id => $qty) {
        $res = $conn->query("SELECT * FROM products WHERE id=$id");
        if ($res && $res->num_rows > 0) {
            $product = $res->fetch_assoc();
            $price = $product['price'];
            $stmt2 = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt2->bind_param("iiid", $order_id, $id, $qty, $price);
            $stmt2->execute();
        }
    }

    // Create Razorpay order
    $keyId = "YOUR_KEY_ID";
    $keySecret = "YOUR_KEY_SECRET";
    $api = new Api($keyId, $keySecret);

    $razorpayOrder = $api->order->create([
        'receipt' => "receipt#{$order_id}",
        'amount' => $grand_total * 100,  // amount in paise
        'currency' => 'INR',
        'payment_capture' => 1  // auto-capture
    ]);

    $razorpayOrderId = $razorpayOrder['id'];

    // Store razorpay_order_id in your orders DB
    $conn->query("UPDATE orders SET razorpay_order_id = '$razorpayOrderId' WHERE id = $order_id");

    // Pass data to frontend
    $data = [
        "key" => $keyId,
        "amount" => $grand_total * 100,
        "name" => $name,
        "email" => $email,
        "phone" => $phone,
        "order_id" => $razorpayOrderId,
        "currency" => 'INR'
    ];
    ?>
    <!DOCTYPE html>
    <html>
    <head>
      <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    </head>
    <body>
    <form id="razorpay-form">
      <script
        src="https://checkout.razorpay.com/v1/checkout.js"
        data-key="<?= $data['key'] ?>"
        data-amount="<?= $data['amount'] ?>"
        data-currency="<?= $data['currency'] ?>"
        data-merchant_order_id="<?= $order_id ?>"
        data-order_id="<?= $data['order_id'] ?>"
        data-buttontext="Pay with Razorpay"
        data-name="Your Company"
        data-description="Test Transaction"
        data-prefill.name="<?= htmlspecialchars($name) ?>"
        data-prefill.email="<?= htmlspecialchars($email) ?>"
        data-prefill.contact="<?= htmlspecialchars($phone) ?>"
        data-theme.color="#F37254"
      ></script>
      <input type="hidden" custom="Hidden Element" name="hidden">
    </form>
    </body>
    </html>
    <?php
    exit();
}
?>
    