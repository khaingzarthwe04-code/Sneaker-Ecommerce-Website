<?php
function getUsers($pdo)
{   
    $sql = "SELECT uid AS ID, username AS Name, 
    email AS Email,type AS Type, address AS Address FROM userinfo";
    $stmt = $pdo->query($sql);
    $users = $stmt->fetchALL(PDO::FETCH_ASSOC);
    return $users;

}
function getOrders($pdo) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM orders");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Handle error appropriately (e.g., log it)
        return [];
    }
}
function getProductInfo($pdo) {
    $sql = "
        SELECT 
            pi.product_id, 
            pi.product_name, 
            pi.brand, 
            pi.category,  
            pi.price, 
            pc.color_image1 AS image
        FROM product_info pi
        LEFT JOIN product_colors pc ON pi.product_id = pc.product_id
        GROUP BY pi.product_id
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}




?>
