<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['order_id'])) {
    die("Invalid request.");
}

$order_id = intval($_POST['order_id']);
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$payment_status = $_POST['payment_status'];
$payment_method = $_POST['payment_method'];

$conn->begin_transaction();

try {
    // 1. Update Customer Info & Statuses
    $stmt = $conn->prepare("UPDATE orders SET name = ?, email = ?, phone = ?, address = ?, payment_status = ?, payment_method = ? WHERE id = ?");
    $stmt->bind_param("ssssssi", $name, $email, $phone, $address, $payment_status, $payment_method, $order_id);
    $stmt->execute();

    // 2. Handle Existing Items (Update or Delete)
    if (isset($_POST['items'])) {
        foreach ($_POST['items'] as $item_id => $data) {
            if ($data['delete'] == "1") {
                $del = $conn->prepare("DELETE FROM order_items WHERE id = ?");
                $del->bind_param("i", $item_id);
                $del->execute();
            } else {
                $qty = intval($data['qty']);
                $upd = $conn->prepare("UPDATE order_items SET quantity = ? WHERE id = ?");
                $upd->bind_param("ii", $qty, $item_id);
                $upd->execute();
            }
        }
    }

    // 3. Handle New Items
    if (isset($_POST['new_items'])) {
        foreach ($_POST['new_items'] as $new_item) {
            $p_id = intval($new_item['product_id']);
            $qty = intval($new_item['qty']);
            $price = floatval($new_item['price']);
            
            $ins = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $ins->bind_param("iiid", $order_id, $p_id, $qty, $price);
            $ins->execute();
        }
    }

    // 4. Recalculate Total
    $recalc = $conn->query("SELECT SUM(quantity * price) as new_total FROM order_items WHERE order_id = $order_id");
    $row = $recalc->fetch_assoc();
    $total = $row['new_total'] ? $row['new_total'] : 0.00;

    // 5. Update Total in Orders table
    $upd_total = $conn->prepare("UPDATE orders SET total = ? WHERE id = ?");
    $upd_total->bind_param("di", $total, $order_id);
    $upd_total->execute();

    $conn->commit();
    header("Location: order.php?success=Order updated successfully.");
} catch (Exception $e) {
    $conn->rollback();
    die("Error updating order: " . $e->getMessage());
}
?>
