<?php
require_once("connect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['uid']) && isset($_POST['type'])) {
    $uid = $_POST['uid'];
    $type = $_POST['type'];

    try {
        $stmt = $pdo->prepare("UPDATE userinfo SET type = :type WHERE uid = :uid");
        $stmt->bindParam(':type', $type, PDO::PARAM_STR);
        $stmt->bindParam(':uid', $uid, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            echo "User Role upated successfully!!";
        } else {
            echo "Failed to update user role.";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "Invalid request.";
}
?>