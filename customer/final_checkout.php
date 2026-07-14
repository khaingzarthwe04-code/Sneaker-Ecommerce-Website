<?php
include("head.php");
include("nav.php");
include("connect.php");

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    echo "<script>alert('Please log in to checkout.'); window.location.href = 'login.php';</script>";
    exit;
}

// Check if POST data and cart exist
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

// Get form data
$order_name = $_POST['order_name'] ?? '';
$order_address = $_POST['order_address'] ?? '';
$phone_no = $_POST['phone_no'] ?? '';
$payment_method = $_POST['payment_method'] ?? '';
$total_amount = $_POST['total_amount'] ?? 0;
$total_items = $_POST['total_items'] ?? 0;
$user_id = $_SESSION['user']['uid'] ?? 0;

// Validate input
if (empty($order_name) || empty($order_address) || empty($phone_no) || empty($payment_method)) {
    echo "<p style='color: red;'>Please fill all fields.</p>";
    exit;
}

try {
    // Start transaction
    $pdo->beginTransaction();

    // ==================== STOCK VALIDATION ====================
    $stock_check_stmt = $pdo->prepare("
        SELECT pc.stock, pi.product_name, ct.color_name
        FROM product_colors pc
        JOIN product_info pi ON pc.product_id = pi.product_id
        JOIN color_table ct ON pc.color_id = ct.color_id
        WHERE pc.product_id = :product_id AND ct.color_name = :color_name
        FOR UPDATE
    ");

    $update_stock_stmt = $pdo->prepare("
        UPDATE product_colors pc
        JOIN color_table ct ON pc.color_id = ct.color_id
        SET pc.stock = pc.stock - :quantity
        WHERE pc.product_id = :product_id AND ct.color_name = :color_name
    ");

    // First pass: Check all items have sufficient stock and add product_name to cart_items
    $cart_items = $_SESSION['cart']; // Copy cart to modify it
    foreach ($cart_items as $cart_key => &$item) { // Use & to modify the array directly
        $product_id = $item['product_id'];
        $selected_color = $item['selected_color'];

        $stock_check_stmt->execute([
            ':product_id' => $product_id,
            ':color_name' => $selected_color
        ]);
        $stock_data = $stock_check_stmt->fetch();

        if (!$stock_data) {
            throw new Exception("Product color combination not found!");
        }

        if ($stock_data['stock'] < $item['qty']) {
            throw new Exception(
                "Not enough stock for {$stock_data['product_name']} in {$stock_data['color_name']}. " .
                "Available: {$stock_data['stock']}, Requested: {$item['qty']}"
            );
        }

        // Add product_name to the item array
        $item['product_name'] = $stock_data['product_name'];
    }
    unset($item); // Unset the reference after the loop

    // ==================== CREATE ORDER ====================
    $order_stmt = $pdo->prepare("
        INSERT INTO orders (user_id, order_name, order_address, phone_no, total_amount, total_items, payment) 
        VALUES (:user_id, :order_name, :order_address, :phone_no, :total_amount, :total_items, :payment)
    ");
    $order_stmt->execute([
        ':user_id' => $user_id,
        ':order_name' => $order_name,
        ':order_address' => $order_address,
        ':phone_no' => $phone_no,
        ':total_amount' => $total_amount,
        ':total_items' => $total_items,
        ':payment' => $payment_method
    ]);
    $order_id = $pdo->lastInsertId();

    // ==================== PROCESS ITEMS ====================
    $color_stmt = $pdo->prepare("SELECT color_id FROM color_table WHERE color_name = :color_name");
    $size_stmt = $pdo->prepare("SELECT size_id FROM sizes WHERE size_value = :size_value");
    $item_stmt = $pdo->prepare("
        INSERT INTO order_items (order_id, product_id, quantity, price, color_id, size_id) 
        VALUES (:order_id, :product_id, :quantity, :price, :color_id, :size_id)
    ");

    foreach ($cart_items as $cart_key => $item) {
        $product_id = $item['product_id'];
        $selected_color = $item['selected_color'];
        $size_value = $item['size'] ?? null;

        // Get color ID
        $color_stmt->execute([':color_name' => $selected_color]);
        $color_id = $color_stmt->fetchColumn();

        // Get size ID (if size exists)
        $size_id = null;
        if (!empty($size_value)) {
            $size_stmt->execute([':size_value' => $size_value]);
            $size_id = $size_stmt->fetchColumn();
            
            if ($size_id === false) {
                throw new Exception("Size not found: " . $size_value);
            }
        }

        // Insert order item
        $item_stmt->execute([
            ':order_id' => $order_id,
            ':product_id' => $product_id,
            ':quantity' => $item['qty'],
            ':price' => $item['price'],
            ':color_id' => $color_id,
            ':size_id' => $size_id
        ]);

        // ==================== UPDATE STOCK ====================
        $update_stock_stmt->execute([
            ':quantity' => $item['qty'],
            ':product_id' => $product_id,
            ':color_name' => $selected_color
        ]);

        if ($update_stock_stmt->rowCount() === 0) {
            throw new Exception("Failed to update stock for product ID: $product_id");
        }
    }

    // Commit transaction if all succeeded
    $pdo->commit();

    // Clear cart
    unset($_SESSION['cart']);

    $message = "Thank you for your purchase! Your order #$order_id has been placed successfully.";
} catch (Exception $e) {
    $pdo->rollBack();
    $message = "Order failed: " . htmlspecialchars($e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color:hsl(230, 100%, 98%);;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .invoice-container {
            max-width: 800px;
            margin: 7rem auto;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            width: 100%;
            flex: 1;
        }
        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid rgb(1, 15, 29);
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .invoice-header h1 {
            font-size: 24px;
            color: rgb(1, 15, 29);
            margin: 0;
        }
        .invoice-header .details {
            text-align: right;
        }
        .invoice-header .details p {
            margin: 0;
            font-size: 14px;
            color: #333;
        }
        .billing-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .billing-info div {
            width: 48%;
        }
        .billing-info p {
            margin: 5px 0;
            font-size: 14px;
            color: #333;
        }
        .billing-info strong {
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table th, table td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            font-size: 14px;
        }
        table th {
            background: #f8f9fa;
            color: #333;
            font-weight: bold;
        }
        table td {
            color: #555;
        }
        .totals {
            text-align: right;
            margin-top: 20px;
        }
        .totals p {
            margin: 5px 0;
            font-size: 14px;
            color: #333;
        }
        .totals .total {
            font-size: 18px;
            font-weight: bold;
            background: rgb(1, 15, 29);
            color: #fff;
            padding: 10px 20px;
            display: inline-block;
            border-radius: 4px;
        }
        .thank-you {
            text-align: center;
            margin-top: 20px;
            font-size: 16px;
            color: #28a745;
        }
        .btn-primary {
            display: block;
            width: 200px;
            margin: 20px auto;
            background: rgb(1, 15, 29);
            color: #fff;
            padding: 10px 20px;
            text-align: center;
            text-decoration: none;
            border-radius: 4px;
            font-size: 16px;
        }
        .error-message {
            color: #dc3545;
            font-size: 1.2em;
            text-align: center;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <?php include("nav.php"); ?>
    
    <div class="invoice-container">
        <div class="invoice-header">
            <div>
                <h1>INVOICE</h1>
            </div>
            <div class="details">
                <p><strong>Invoice Number:</strong> #<?= isset($order_id) ? $order_id : 'N/A' ?></p>
                <p><strong>Date:</strong> <?= date('m/d/Y') ?></p>
            </div>
        </div>

        <div class="billing-info">
            <div>
                <p>Customer Name</p>
                <p>Street Address</p>
                <p>Phone Number</p>
            </div>
            <div>
                <p><?= htmlspecialchars($order_name) ?></p>
                <p><?= htmlspecialchars($order_address) ?></p>
                <p><?= htmlspecialchars($phone_no) ?></p>
            </div>
        </div>

        <?php if (isset($order_id)): ?>
            <table>
                <thead>
                    <tr>
                        <th>ITEM</th>
                        <th>QUANTITY</th>
                        <th>RATE</th>
                        <th>AMOUNT</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_items as $item): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars($item['product_name']) ?><br>
                                Color: <?= htmlspecialchars($item['selected_color']) ?><br>
                                <?php if (!empty($item['size'])): ?>
                                    Size: <?= htmlspecialchars($item['size']) ?>
                                <?php endif; ?>
                            </td>
                            <td><?= $item['qty'] ?></td>
                            <td>$<?= number_format($item['price'], 2) ?></td>
                            <td>$<?= number_format($item['qty'] * $item['price'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="totals">
                <p>Subtotal: $<?= number_format($total_amount, 2) ?></p>
                <p>Discount: $0.00</p>
                <p>Tax: $0.00</p>
                <p>Paid: $0.00</p>
                <p class="total">Total: $<?= number_format($total_amount, 2) ?></p>
            </div>

            <div class="thank-you">
                <p><?= $message ?></p>
            </div>
        <?php else: ?>
            <div class="error-message"><?= $message ?></div>
            <p style="text-align: center;">Please try again or contact support.</p>
        <?php endif; ?>

        <a href="index.php" class="btn-primary">Return to Home</a>
    </div>

    <?php include("footer.php"); ?>
</body>
</html>