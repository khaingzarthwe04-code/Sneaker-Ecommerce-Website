<?php
include("head.php");
include("nav.php");

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    echo "<script>alert('Please log in to checkout.'); window.location.href = '../admin dashboard/login.php';</script>";
    exit;
}

// Check if cart exists and has items
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

// Calculate totals from cart
$total_items = 0;
$total_price = 0;
foreach ($_SESSION['cart'] as $item) {
    $total_items += $item['qty'];
    $total_price += $item['qty'] * $item['price'];
}
$tax = 5; // Matches cart.php
$total_amount = $total_price + $tax;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - KickCo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color:hsl(230, 100%, 98%); /* White background like the checkout image */
            margin: 0;
            padding: 0;
        }

        .checkout_container {
            margin-top: 6rem;
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            padding: 30px;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
            background-color: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); /* Subtle shadow like the image */
            border-radius: 10px;
        }

        /* Left Column (Shipping Address + Payment Method) */
        .left-column {
            flex: 1;
            min-width: 300px;
        }

        /* Right Column (Order Detail + Order Summary) */
        .right-column {
            flex: 1;
            min-width: 300px;
        }

        /* Shipping Address */
        .shipping-address {
            padding: 20px 0;
        }

        .shipping-address h2 {
            font-size: 1.25rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 0.9rem;
            color: #333;
            background-color: #f9f9f9;
        }

        .form-control::placeholder {
            color: #aaa;
        }

        /* Payment Method */
        .payment-method {
            padding: 20px 0;
        }

        .payment-method h2 {
            font-size: 1.25rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .payment-options {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .payment-option {
            flex: 1;
            text-align: center;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            cursor: pointer;
            background-color: #fff;
            transition: border-color 0.3s ease;
        }

        .payment-option input:checked + img {
            border: 2px solid #333;
            border-radius: 5px;
        }

        .payment-option img {
            width: 40px;
            height: auto;
        }

        .btn-success {
            background-color: #fff; /* Matching the "Shop Now" button from the homepage */
            color: #333;
            padding: 12px;
            border: 1px solid #333;
            border-radius: 5px;
            width: 100%;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            text-transform: uppercase;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .btn-success:hover {
            background-color: #333;
            color: #fff;
        }

        .return-to-cart {
            display: inline-block;
            margin-top: 15px;
            color: #007bff;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .return-to-cart i {
            margin-right: 5px;
        }

        .return-to-cart:hover {
            text-decoration: underline;
        }

        /* Order Detail */
        .order-detail {
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
        }

        .order-detail h2 {
            font-size: 1.25rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .item {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            align-items: center;
        }

        .item img {
            width: 60px;
            height: auto;
            border-radius: 5px;
        }

        .item-details p {
            margin: 2px 0;
            font-size: 0.9rem;
            color: #666;
        }

        /* Order Summary */
        .order-summary {
            background-color: #f9f9f9;
            border-radius: 8px;
            padding: 20px;
        }

        .order-summary h2 {
            font-size: 1.25rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .totals p {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
            font-size: 0.95rem;
            color: #666;
        }

        .totals .total {
            font-weight: 600;
            font-size: 1.1rem;
            color: #333;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .checkout_container {
                flex-direction: column;
                padding: 20px;
                gap: 20px;
            }

            .left-column, .right-column {
                flex: 100%;
            }

            .shipping-address h2, .payment-method h2, .order-detail h2, .order-summary h2 {
                font-size: 1.1rem;
            }

            .payment-options {
                flex-wrap: wrap;
            }

            .payment-option {
                flex: 1 1 45%;
            }

            .item img {
                width: 50px;
            }
        }

        @media (max-width: 480px) {
            .checkout_container {
                padding: 10px;
            }

            .shipping-address, .payment-method, .order-detail, .order-summary {
                padding: 15px;
            }

            .shipping-address h2, .payment-method h2, .order-detail h2, .order-summary h2 {
                font-size: 1rem;
            }

            .form-control {
                padding: 8px;
                font-size: 0.85rem;
            }

            .btn-success {
                padding: 10px;
                font-size: 0.9rem;
            }

            .payment-option {
                flex: 1 1 100%;
            }

            .item img {
                width: 40px;
            }

            .item-details p {
                font-size: 0.8rem;
            }

            .totals p {
                font-size: 0.85rem;
            }

            .totals .total {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="checkout_container">
        <!-- Left Column -->
        <div class="left-column">
            <!-- Shipping Address -->
            <div class="shipping-address">
                <h2>SHIPPING ADDRESS</h2>
                <form action="final_checkout.php" method="post">
                    <div class="form-group">
                        <input placeholder="Full Name" type="text" name="order_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <input placeholder="Email" type="email" name="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <input placeholder="Phone Number" type="tel" name="phone_no" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <input placeholder="Address" type="text" name="order_address" class="form-control" required>
                    </div>
                    <input type="hidden" name="total_amount" value="<?= $total_amount ?>">
                    <input type="hidden" name="total_items" value="<?= $total_items ?>">
                    <!-- Payment Method -->
                    <div class="payment-method">
                        <h2>CHOOSE PAYMENT METHOD</h2>
                        <div class="payment-options">
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="credit_card" required style="display: none;">
                                <img src="images/Screenshot 2025-04-09 094526.png" alt="Credit Card" style="height:40px;">
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="PayPal" style="display: none;">
                                <img src="images/photo_2025-04-09_09-47-35.jpg" alt="PayPal">
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="Kpay" style="display: none;">
                                <img src="images/photo_1_2025-04-09_09-33-01.jpg" alt="Kpay">
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="AYApay" style="display: none;">
                                <img src="images/photo_3_2025-04-09_09-33-01.jpg" alt="AYApay" style="height:40px;">
                            </label>
                        </div>
                        <button type="submit" class="btn-success">CONTINUE TO SHIPPING</button>
                    </div>
                    <a class="return-to-cart" href="cart.php"><i class="fas fa-arrow-left"></i> Return to Cart</a>
                </form>
            </div>
        </div>

        <!-- Right Column -->
        <div class="right-column">
            <!-- Order Detail -->
            <div class="order-detail">
                <h2>ORDER DETAIL</h2>
                <?php foreach ($_SESSION['cart'] as $cart_key => $item): ?>
                    <div class="item">
                        <img alt="<?= htmlspecialchars($item['product_name']) ?>" src="<?= $item['image'] ?>">
                        <div class="item-details">
                            <p><?= htmlspecialchars($item['product_name']) ?></p>
                            <p>Color: <?= htmlspecialchars($item['selected_color']) ?> | Size: <?= htmlspecialchars($item['size']) ?></p>
                            <p>Quantity: <?= $item['qty'] ?></p>
                            <p>Price: $<?= number_format($item['price'] * $item['qty'], 2) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Order Summary -->
            <div class="order-summary">
                <h2>ORDER SUMMARY</h2>
                <div class="totals">
                    <p>Total Items: <span><?= $total_items ?></span></p>
                    <p>Subtotal: <span>$<?= number_format($total_price, 2) ?></span></p>
                    <p>Tax: <span>$<?= number_format($tax, 2) ?></span></p>
                    <p class="total">Total Amount: <span>$<?= number_format($total_amount, 2) ?></span></p>
                </div>
            </div>
        </div>
    </div>
</body>
<?php
include("footer.php");?>
</html>