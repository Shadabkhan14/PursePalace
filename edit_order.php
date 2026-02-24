<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: myaccount.php");
    exit;
}
include 'db.php';

if (!isset($_GET['id'])) {
    die("Order ID is required.");
}

$order_id = intval($_GET['id']);

// Fetch Order
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
if (!$order) die("Order not found.");

// Fetch Order Items
$items_stmt = $conn->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$items_stmt->bind_param("i", $order_id);
$items_stmt->execute();
$items_result = $items_stmt->get_result();

// Fetch All Products (for adding new items)
$all_products = $conn->query("SELECT id, name, price FROM products ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Order #<?php echo $order_id; ?> - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin_style.css">
    <style>
        .header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .btn-back {
            color: var(--text-light);
            text-decoration: none;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
        }

        .btn-back:hover {
            color: var(--primary);
        }

        .card {
            background: white;
            padding: 20px 25px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
            margin-bottom: 25px;
        }

        h3 {
            margin-bottom: 25px;
            color: var(--text-main);
            font-size: 1.25rem;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid #f0f0f0;
            padding-bottom: 15px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        label {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--text-main);
        }

        input, select, textarea {
            padding: 10px 14px;
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            outline: none;
            font-size: 0.9rem;
            transition: 0.3s;
            background: #fdfdfd;
        }

        input:focus, select:focus, textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.1);
            background: white;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .items-table th {
            text-align: left;
            padding: 15px;
            color: var(--text-light);
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #f0f0f0;
        }

        .items-table td {
            padding: 15px;
            border-bottom: 1px solid #f8f9fd;
            color: var(--text-main);
            font-size: 0.95rem;
        }

        .remove-btn {
            color: #ff7675;
            cursor: pointer;
            border: none;
            background: none;
            font-size: 1.1rem;
            transition: 0.3s;
        }

        .remove-btn:hover {
            transform: scale(1.1);
        }

        .add-item-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 25px;
            align-items: end;
            padding: 20px;
            background: #f8f9fd;
            border: 2px dashed #e0e0e0;
            border-radius: 15px;
        }

        .add-item-row .btn-add {
            height: 42px;
            white-space: nowrap;
        }

        @media (max-width: 600px) {
            .add-item-row {
                grid-template-columns: 1fr;
            }
        }

        .btn-add {
            background: var(--primary);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-add:hover {
            background: var(--primary-dark);
            box-shadow: 0 5px 15px rgba(212, 175, 55, 0.2);
        }

        .btn-submit {
            background: var(--primary);
            color: var(--secondary);
            border: none;
            padding: 16px;
            border-radius: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            width: 100%;
            font-size: 1.1rem;
            margin-top: 20px;
        }

        .btn-submit:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(212, 175, 55, 0.3);
        }

        .total-display {
            text-align: right;
            margin-top: 25px;
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--primary);
            padding-top: 20px;
            border-top: 2px solid #f8f9fd;
        }
    </style>
</head>
<body>
    <?php include 'admin_sidebar.php'; ?>

    <div class="main">
        <div style="max-width: 1000px; margin: 0 auto;">
            <div class="header-actions">
                <h2 style="font-family: 'Playfair Display', serif; font-size: 2rem; border-bottom: 2px solid var(--primary); padding-bottom: 5px; display: inline-block;">Edit Order #<?php echo $order_id; ?></h2>
                <a href="order.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Orders</a>
            </div>

        <form action="update_order_logic.php" method="POST">
            <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">

            <!-- Customer Details -->
            <div class="card">
                <h3><i class="fas fa-user-edit"></i> Customer Details</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Customer Name</label>
                        <input type="text" name="name" value="<?php echo htmlspecialchars($order['name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($order['email']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="text" name="phone" value="<?php echo htmlspecialchars($order['phone']); ?>" required>
                    </div>
                    <div class="form-group" style="grid-column: span 1;">
                        <label>Payment Status</label>
                        <select name="payment_status">
                            <option value="Pending" <?php if($order['payment_status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                            <option value="Paid" <?php if($order['payment_status'] == 'Paid') echo 'selected'; ?>>Paid</option>
                            <option value="Delivered" <?php if($order['payment_status'] == 'Delivered') echo 'selected'; ?>>Delivered</option>
                            <option value="Cancelled" <?php if($order['payment_status'] == 'Cancelled') echo 'selected'; ?>>Cancelled</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Payment Method</label>
                        <select name="payment_method">
                            <option value="COD" <?php if($order['payment_method'] == 'cod') echo 'selected'; ?>>COD (Cash on Delivery)</option>
                            <option value="CARD" <?php if($order['payment_method'] == 'card') echo 'selected'; ?>>Credit/Debit Card</option>
                            <option value="UPI" <?php if($order['payment_method'] == 'upi') echo 'selected'; ?>>UPI / Google Pay</option>
                            <option value="PAYPAL" <?php if($order['payment_method'] == 'paypal') echo 'selected'; ?>>PayPal</option>
                        </select>
                    </div>
                </div>
                <div class="form-group" style="margin-top: 20px;">
                    <label>Shipping Address</label>
                    <textarea name="address" rows="3" required><?php echo htmlspecialchars($order['address']); ?></textarea>
                </div>
            </div>

            <!-- Order Items -->
            <div class="card">
                <h3><i class="fas fa-shopping-bag"></i> Order Items</h3>
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="items-body">
                        <?php while ($item = $items_result->fetch_assoc()): ?>
                            <tr class="item-row-data">
                                <td><?php echo htmlspecialchars($item['name']); ?></td>
                                <td>₹<?php echo number_format($item['price'], 2); ?></td>
                                <td>
                                    <input type="number" name="items[<?php echo $item['id']; ?>][qty]" value="<?php echo $item['quantity']; ?>" min="1" style="width: 60px;">
                                    <input type="hidden" name="items[<?php echo $item['id']; ?>][delete]" value="0" class="delete-input">
                                </td>
                                <td>₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                <td>
                                    <button type="button" class="remove-btn" onclick="markForDeletion(this)"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

                <div class="add-item-row">
                    <div class="form-group">
                        <label>Add New Product</label>
                        <select id="new-product-select">
                            <option value="">Select a product...</option>
                            <?php 
                            $all_products->data_seek(0);
                            while($p = $all_products->fetch_assoc()): ?>
                                <option value="<?php echo $p['id']; ?>" data-price="<?php echo $p['price']; ?>"><?php echo $p['name']; ?> - ₹<?php echo $p['price']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Qty</label>
                        <input type="number" id="new-product-qty" value="1" min="1">
                    </div>
                    <button type="button" class="btn-add" onclick="addNewProduct()"><i class="fas fa-plus"></i> Add</button>
                </div>

                <div class="total-display" style="font-size: 1rem; color: #888; border-top: none; padding-top: 0; margin-top: 10px;">
                    Subtotal: ₹<?php echo number_format($order['total'] - $order['shipping_fee'] + $order['discount_amount'], 2); ?><br>
                    Shipping Fee: ₹<?php echo number_format($order['shipping_fee'], 2); ?><br>
                    <?php if (!empty($order['coupon_code'])): ?>
                        <span style="color: #27ae60;">
                            Coupon: <strong><?php echo $order['coupon_code']; ?></strong> (-₹<?php echo number_format($order['discount_amount'], 2); ?>)
                        </span><br>
                    <?php endif; ?>
                </div>
                <div class="total-display">
                    Grand Total: ₹<?php echo number_format($order['total'], 2); ?>
                </div>
            </div>

            <button type="submit" class="btn-submit">Save Changes</button>
        </form>
    </div>
</div>

    <script>
        function markForDeletion(btn) {
            const row = btn.closest('tr');
            const deleteInput = row.querySelector('.delete-input');
            deleteInput.value = "1";
            row.style.background = "#ffeaea";
            row.style.opacity = "0.5";
            btn.innerHTML = '<i class="fas fa-undo"></i>';
            btn.setAttribute('onclick', 'undoDeletion(this)');
            btn.style.color = "#28a745";
        }

        function undoDeletion(btn) {
            const row = btn.closest('tr');
            const deleteInput = row.querySelector('.delete-input');
            deleteInput.value = "0";
            row.style.background = "none";
            row.style.opacity = "1";
            btn.innerHTML = '<i class="fas fa-trash"></i>';
            btn.setAttribute('onclick', 'markForDeletion(this)');
            btn.style.color = "#dc3545";
        }

        let newProductCount = 0;
        function addNewProduct() {
            const select = document.getElementById('new-product-select');
            const qtyInput = document.getElementById('new-product-qty');
            
            if (select.value === "") return;

            const productId = select.value;
            const productName = select.options[select.selectedIndex].text.split(' - ')[0];
            const price = parseFloat(select.options[select.selectedIndex].dataset.price);
            const qty = parseInt(qtyInput.value);

            const tbody = document.getElementById('items-body');
            const newRow = document.createElement('tr');
            newRow.innerHTML = `
                <td>${productName} <span class="badge" style="background: #e3fcef; color: #155724; font-size: 10px; padding: 2px 5px; border-radius: 4px;">New</span></td>
                <td>₹${price.toFixed(2)}</td>
                <td>
                    <input type="number" name="new_items[${newProductCount}][qty]" value="${qty}" min="1" style="width: 60px;">
                    <input type="hidden" name="new_items[${newProductCount}][product_id]" value="${productId}">
                    <input type="hidden" name="new_items[${newProductCount}][price]" value="${price}">
                </td>
                <td>₹(${(price * qty).toFixed(2)})</td>
                <td>
                    <button type="button" class="remove-btn" onclick="this.closest('tr').remove()"><i class="fas fa-trash"></i></button>
                </td>
            `;
            tbody.appendChild(newRow);
            newProductCount++;

            // Reset
            select.value = "";
            qtyInput.value = 1;
        }
    </script>
</body>
</html>
