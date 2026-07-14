<?php
include("connect.php"); // Include your database connection
include("data.php"); // Include any necessary data functions

// Get the product ID from the URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Check if the ID is valid
if ($id > 0) {
    try {
        // Prepare the SQL query to delete the product
        $sql = "DELETE FROM product_info WHERE product_id = :id";
        $stmt = $pdo->prepare($sql); // Use $conn as your PDO connection variable
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        // Execute the query
        if ($stmt->execute()) {
            echo "<script>window.location.href='product_table.php';</script>";
        } else {
            echo "<script>alert('Failed to delete record'); window.location.href='product_table.php';</script>";
        }
    } catch (PDOException $e) {
        echo "<script>alert('Error: " . htmlspecialchars($e->getMessage()) . "'); window.location.href='product_table.php';</script>";
    }
} else {
    echo "<script>alert('Invalid product ID'); window.location.href='product_table.php';</script>";
}
?>
