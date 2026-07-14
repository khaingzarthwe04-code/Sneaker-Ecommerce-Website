<?php
function getUsers($pdo)
{   
    $sql = "SELECT uid AS ID, username AS Name, 
    email AS Email,type AS Type, address AS Address FROM userinfo";
    $stmt = $pdo->query($sql);
    $users = $stmt->fetchALL(PDO::FETCH_ASSOC);
    return $users;

}

function getProductInfo($pdo) {
    $sql = "SELECT 
                pi.product_id AS ID,
                pi.product_name AS Name,
                pi.brand AS Brand, 
                pi.category AS Category, 
                pi.price AS Price, 
                ct.color_name AS Color,
                pc.color_image1 AS Image
            FROM product_info pi
            JOIN product_colors pc ON pi.product_id = pc.product_id
            JOIN color_table ct ON pc.color_id = ct.color_id";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


?>