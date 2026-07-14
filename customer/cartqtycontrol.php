<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cart_key = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_STRING);

    if (isset($_POST['increase']) && isset($_SESSION['cart'][$cart_key])) {
        $_SESSION['cart'][$cart_key]['qty']++;
    } elseif (isset($_POST['decrease']) && isset($_SESSION['cart'][$cart_key])) {
        $_SESSION['cart'][$cart_key]['qty']--;
        if ($_SESSION['cart'][$cart_key]['qty'] <= 0) {
            unset($_SESSION['cart'][$cart_key]);
        }
    } elseif (isset($_POST['remove']) && isset($_SESSION['cart'][$cart_key])) {
        unset($_SESSION['cart'][$cart_key]);
    }

    header("Location: cart.php");
    exit;
}
?>

