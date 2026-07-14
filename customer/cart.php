<?php
include("head.php");
include("nav.php");

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$total_items = 0;
$total_price = 0;
$tax = 5;

foreach ($_SESSION['cart'] as $cart_key => $item) {
    $total_items += $item['qty'];
    $total_price += $item['qty'] * $item['price'];
}

$total_amount = $total_price + $tax;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bag</title>
    <style>
        .bag-container { display: flex; gap: 20px; padding: 20px; }
        .bag { flex: 2; }
        .summary { flex: 1; }
        .bag-item { display: flex; gap: 10px; margin-bottom: 20px; align-items: center; }
        .bag-item-details { flex: 1; }
        .quantity button { padding: 5px 10px; }
        .checkout { background: #000; color: #fff; padding: 10px; border: none; width: 100%; }
        .remove { color: #ff0000; }
    </style>
</head>
<body>
    <div class="bag-container">
        <div class="bag">
            <h1>MY BAG</h1>
            <div class="total">
                TOTAL: (<?= $total_items ?> item<?= $total_items !== 1 ? 's' : '' ?>)
                <span>$<?= number_format($total_amount, 2) ?></span>
            </div>
            
            <?php if (!empty($_SESSION['cart'])): ?>
                <?php foreach ($_SESSION['cart'] as $cart_key => $item): ?>
                    <div class="bag-item">
                        <img alt="<?= htmlspecialchars($item['product_name']) ?>" 
                             src="<?= htmlspecialchars($item['image']) ?>" 
                             style="max-width: 100px; height: auto;">
                        <div class="bag-item-details">
                            <h2><?= htmlspecialchars($item['product_name']) ?></h2>
                            <p>COLOR: <?= htmlspecialchars($item['selected_color']) ?></p>
                            <p>SIZE: <?= htmlspecialchars($item['size']) ?></p>
                            <p>$<?= number_format($item['price'], 2) ?></p>
                            <form action="cartqtycontrol.php" method="post" class="quantity">
                                <button type="submit" name="decrease">-</button>
                                <input type="hidden" name="id" value="<?= htmlspecialchars($cart_key) ?>">
                                <input type="number" value="<?= $item['qty'] ?>" readonly style="width: 50px; text-align: center;">
                                <button type="submit" name="increase">+</button>
                            </form>
                            <form action="cartqtycontrol.php" method="post">
                                <input type="hidden" name="id" value="<?= htmlspecialchars($cart_key) ?>">
                                <button type="submit" name="remove"><i class="fas fa-times remove"></i></button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Your cart is empty.</p>
            <?php endif; ?>
        </div>
        <div class="summary">
            <h2>ORDER SUMMARY</h2>
            <p><span><?= $total_items ?> item<?= $total_items !== 1 ? 's' : '' ?></span> <span>$<?= number_format($total_price, 2) ?></span></p>
            <p><span>Sales Tax</span> <span>$<?= number_format($tax, 2) ?></span></p>
            <p><span>Total</span> <span>$<?= number_format($total_amount, 2) ?></span></p>
            <?php if (!empty($_SESSION['cart'])): ?>
                <form action="checkout.php" method="post">
                    <button type="submit" class="checkout">CHECKOUT</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
    <?php include("footer.php");?>
</body>
</html>