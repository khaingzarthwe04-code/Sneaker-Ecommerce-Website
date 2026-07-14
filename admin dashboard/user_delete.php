<?php
include("connect.php"); // Include your database connection
include("data.php"); // Include any necessary data functions

// Get the user ID from the URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Check if the ID is valid
if ($id > 0) {
    try {
        // Prepare the SQL query to delete the user
        $sql = "DELETE FROM userinfo WHERE uid = :id";
        $stmt = $pdo->prepare($sql); // Use $conn as your PDO connection variable
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        // Execute the query
        if ($stmt->execute()) {
            echo "<script> window.location.href='user_table.php';</script>";
        } else {
            echo "<script>alert('Failed to delete record'); window.location.href='user_table.php';</script>";
        }
    } catch (PDOException $e) {
        echo "<script>alert('Error: " . $e->getMessage() . "'); window.location.href='user_table.php';</script>";
    }
} else {
    echo "<script>alert('Invalid user ID'); window.location.href='user_table.php';</script>";
}
?>
