<?php
session_start();
include("connect.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the user ID from the session
    $user_id = isset($_SESSION['user']) ? ($_SESSION['user']['uid'] ?? null) : null;
    $product_id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
    $goto = filter_input(INPUT_POST, 'goto', FILTER_SANITIZE_STRING);

    if (!$user_id) {
        // Redirect to login if user is not logged in
        header("Location: ../admin dashboard/login.php");
        exit;
    }

    if (!$product_id) {
        // Redirect back with an error if product_id is missing
        header("Location: $goto.php?error=missing_product_id");
        exit;
    }

    try {
        // Check if the product is already in the wishlist
        $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id = ? AND product_id = ?");
        $checkStmt->execute([$user_id, $product_id]);
        $exists = $checkStmt->fetchColumn();

        if (!$exists) {
            // Add to wishlist if it doesn't exist
            $insertStmt = $pdo->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)");
            $insertStmt->execute([$user_id, $product_id]);
        }

        // Redirect back to the referring page
        header("Location: $goto.php?id=$product_id");
        exit;
    } catch (Exception $e) {
        // Redirect with an error message
        header("Location: $goto.php?error=" . urlencode("Failed to add to wishlist: " . $e->getMessage()));
        exit;
    }
} else {
    // If accessed directly without POST, redirect to homepage
    header("Location: index.php");
    exit;
}
?>