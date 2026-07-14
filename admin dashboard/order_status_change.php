<?php
require_once("connect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['order_id']) && isset($_POST['order_status'])) {
    $order_id = $_POST['order_id'];
    $order_status = $_POST['order_status'];

    // Validate order_status to ensure it's either 'Pending' or 'Confirmed'
    if (!in_array($order_status, ['Pending', 'Confirmed'])) {
        echo "Invalid order status. Only 'Pending' or 'Confirmed' are allowed.";
        exit;
    }

    try {
        $stmt = $pdo->prepare("UPDATE orders SET order_status = :order_status WHERE order_id = :order_id");
        $stmt->bindParam(':order_status', $order_status, PDO::PARAM_STR);
        $stmt->bindParam(':order_id', $order_id, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            // Redirect back to order_table.php with a success message
            header("Location: order_table.php?message=Order+status+updated+successfully");
            exit;
        } else {
            echo "Failed to update order status.";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "Invalid request.";
}
?>