<?php
session_start();
include("connect.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
    $color = filter_input(INPUT_POST, 'selected_color', FILTER_SANITIZE_STRING);
    $size_id = filter_input(INPUT_POST, 'size_id', FILTER_SANITIZE_NUMBER_INT);
    $goto = filter_input(INPUT_POST, 'goto', FILTER_SANITIZE_STRING);

    // Fetch product details
    $stmt = $pdo->prepare("SELECT product_name, price FROM product_info WHERE product_id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    // Fetch color_id and image
    $stmt = $pdo->prepare("SELECT ct.color_id, pc.color_image1 
                           FROM color_table ct 
                           JOIN product_colors pc ON ct.color_id = pc.color_id 
                           WHERE ct.color_name = ? AND pc.product_id = ?");
    $stmt->execute([$color, $product_id]);
    $colorData = $stmt->fetch(PDO::FETCH_ASSOC);

    // Fetch size value
    $stmt = $pdo->prepare("SELECT size_value FROM sizes WHERE size_id = ?");
    $stmt->execute([$size_id]);
    $size_value = $stmt->fetchColumn();

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $cart_item = [
        'product_id' => $product_id,
        'product_name' => $product['product_name'],
        'price' => $product['price'],
        'selected_color' => $color,
        'size' => $size_value,  // Store size_value, not size_id
        'qty' => 1,
        'image' => $colorData['color_image1'] ? 'data:image/jpeg;base64,' . base64_encode($colorData['color_image1']) : ''
    ];

    $item_key = "$product_id-{$colorData['color_id']}-$size_id";
    if (isset($_SESSION['cart'][$item_key])) {
        $_SESSION['cart'][$item_key]['qty'] += 1;
    } else {
        $_SESSION['cart'][$item_key] = $cart_item;
    }

    header("Location: $goto.php?id=$product_id");
    exit;
}
?>