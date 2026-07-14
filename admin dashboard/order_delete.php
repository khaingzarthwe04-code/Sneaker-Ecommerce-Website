<?php
// Include database connection
include 'connect.php'; // Ensure this file contains your PDO connection setup

// Check if the 'id' parameter is set in the URL
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $order_id = $_GET['id'];

    try {
        // Prepare the DELETE statement for order_items (child table) first due to foreign key constraint
        $stmt = $pdo->prepare("DELETE FROM order_items WHERE order_id = :order_id");
        $stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
        $stmt->execute();

        // Now delete from the orders table
        $stmt = $pdo->prepare("DELETE FROM orders WHERE order_id = :order_id");
        $stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
        $stmt->execute();

        // Check if any rows were affected (i.e., if the order existed and was deleted)
        if ($stmt->rowCount() > 0) {
            // Redirect back to the orders page with a success message
            header("Location: order_table.php?message=Order deleted successfully");
            exit();
        } else {
            // Redirect back with an error message if no rows were deleted
            header("Location: order_table.php?error=Order not found");
            exit();
        }
    } catch (PDOException $e) {
        // Handle any database errors (e.g., foreign key issues, connection problems)
        header("Location: order_table.php?error=Error deleting order: " . $e->getMessage());
        exit();
    }
} else {
    // If no ID is provided, redirect back with an error message
    header("Location: order_table.php?error=No order ID provided");
    exit();
}
?>