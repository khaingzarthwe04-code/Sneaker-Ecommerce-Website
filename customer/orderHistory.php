<?php
include("head.php");
include("nav.php");
include("connect.php");

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    echo "<script>alert('Please log in to view your order history.'); window.location.href = 'login.php';</script>";
    exit;
}

$user_id = $_SESSION['user']['uid'];

// Fetch all orders for the current user
try {
    $order_stmt = $pdo->prepare("
        SELECT o.order_id, o.created_at, o.total_amount, o.total_items, o.payment, o.order_status,
               o.order_name, o.order_address, o.phone_no
        FROM orders o
        WHERE o.user_id = :user_id
        ORDER BY o.created_at DESC
    ");
    $order_stmt->execute([':user_id' => $user_id]);
    $orders = $order_stmt->fetchAll(PDO::FETCH_ASSOC);

    // For each order, fetch its items
    foreach ($orders as &$order) {
        $items_stmt = $pdo->prepare("
            SELECT 
                oi.*, 
                pi.product_name, 
                pi.brand,
                pi.category,
                s.size_value,
                ct.color_name,
                (SELECT color_image1 FROM product_colors pc WHERE pc.product_id = oi.product_id AND pc.color_id = oi.color_id LIMIT 1) as product_image
            FROM order_items oi
            JOIN product_info pi ON oi.product_id = pi.product_id
            LEFT JOIN sizes s ON oi.size_id = s.size_id
            JOIN color_table ct ON oi.color_id = ct.color_id
            WHERE oi.order_id = :order_id
        ");
        $items_stmt->execute([':order_id' => $order['order_id']]);
        $order['items'] = $items_stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    unset($order); // Break the reference
} catch (PDOException $e) {
    die("Error fetching order history: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color:hsl(230, 100%, 98%); /* Light gray background like the homepage */
            margin: 0;
            padding: 0;
        }
        .order-history-container {
            padding: 40px 20px;
            max-width: 1200px;
            margin: 0 auto;
            text-align: center; /* Center-align content like the homepage */
        }
        .order-history-container h2 {
            font-size: 2rem;
            color: #333;
            margin-bottom: 30px;
            font-weight: 600;
        }
        .order-card {
            background-color: #fff; /* White background for cards */
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05); /* Subtle shadow for depth */
            text-align: left;
        }
        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        .order-header h3 {
            font-size: 1.25rem;
            color: #333;
            margin: 0;
        }
        .order-header p {
            font-size: 0.9rem;
            color: #666;
            margin: 5px 0 0;
        }
        .order-details {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .order-item {
            display: flex;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
            align-items: center;
        }
        .order-item:last-child {
            border-bottom: none;
        }
        .item-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }
        .item-details {
            flex-grow: 1;
        }
        .item-details h5 {
            font-size: 1rem;
            color: #333;
            margin: 0 0 5px;
        }
        .item-details p {
            font-size: 0.85rem;
            color: #666;
            margin: 2px 0;
        }
        .item-price {
            font-weight: 600;
            color: #333;
            font-size: 1rem;
        }
        .status-Pending {
            color: #ff9800;
            font-weight: 600;
        }
        .status-Confirmed {
            color: #4caf50;
            font-weight: 600;
        }
        .no-orders {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }
        .no-orders p {
            font-size: 1.2rem;
            margin-bottom: 20px;
        }
        .btn {
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            font-weight: 500;
            transition: background-color 0.3s ease;
        }
        .btn-primary {
            background-color: #fff;
            color: #333;
            border: 1px solid #333;
        }
        .btn-primary:hover {
            background-color: #333;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="order-history-container">
        <h2>Your Order History</h2>
        
        <?php if (empty($orders)): ?>
            <div class="no-orders">
                <p>You haven't placed any orders yet.</p>
                <a href="index.php" class="btn btn-primary">Start Shopping</a>
            </div>
        <?php else: ?>
            <?php foreach ($orders as $order): ?>
                <div class="order-card">
                    <div class="order-header">
                        <div>
                            <h3>Order #<?= htmlspecialchars($order['order_id']) ?></h3>
                            <p>Placed on <?= date('F j, Y, g:i a', strtotime($order['created_at'])) ?></p>
                        </div>
                        <div>
                            <p><strong>Total:</strong> $<?= number_format($order['total_amount'], 2) ?></p>
                            <p>
                                <strong>Status:</strong> 
                                <span class="status-<?= strtolower($order['order_status']) ?>">
                                    <?= htmlspecialchars($order['order_status']) ?>
                                </span>
                            </p>
                        </div>
                    </div>
                    
                    <div class="order-details">
                        <div style="flex: 1; min-width: 300px;">
                            <h4>Shipping Information</h4>
                            <p><strong>Name:</strong> <?= htmlspecialchars($order['order_name']) ?></p>
                            <p><strong>Address:</strong> <?= htmlspecialchars($order['order_address']) ?></p>
                            <p><strong>Phone:</strong> <?= htmlspecialchars($order['phone_no']) ?></p>
                            <p><strong>Payment Method:</strong> <?= htmlspecialchars($order['payment']) ?></p>
                        </div>
                        
                        <div style="flex: 2; min-width: 300px;">
                            <h4>Order Items (<?= $order['total_items'] ?>)</h4>
                            <?php foreach ($order['items'] as $item): ?>
                                <div class="order-item">
                                    <?php if (!empty($item['product_image'])): ?>
                                        <img src="data:image/jpeg;base64,<?= base64_encode($item['product_image']) ?>" 
                                             alt="<?= htmlspecialchars($item['product_name']) ?>" 
                                             class="item-image">
                                    <?php else: ?>
                                        <div class="item-image" style="background: #eee; display: flex; align-items: center; justify-content: center;">
                                            No Image
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="item-details">
                                        <h5><?= htmlspecialchars($item['product_name']) ?></h5>
                                        <p><?= htmlspecialchars($item['brand']) ?> - <?= htmlspecialchars($item['category']) ?></p>
                                        <p>Size: <?= !empty($item['size_value']) ? htmlspecialchars($item['size_value']) : 'N/A' ?></p>
                                        <p>Color: <?= htmlspecialchars($item['color_name']) ?></p>
                                    </div>
                                    
                                    <div style="text-align: right;">
                                        <p>Qty: <?= $item['quantity'] ?></p>
                                        <p class="item-price">$<?= number_format($item['price'], 2) ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>