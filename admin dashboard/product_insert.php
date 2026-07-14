<?php
include("connect.php");

try {
    if (isset($_POST['submit'])) {
        // Retrieve product data
        $product_name = $_POST['pname'];
        $brand = $_POST['brand'];
        $category = $_POST['pcategory'];
        $price = $_POST['price'];
        $gender = $_POST['gender'];
        $description = $_POST['description'];
        
        // Retrieve specifications
        $spec1 = $_POST['spec1'] ?? null;
        $spec2 = $_POST['spec2'] ?? null;
        $spec3 = $_POST['spec3'] ?? null;
        $spec4 = $_POST['spec4'] ?? null;
        $spec5 = $_POST['spec5'] ?? null;
        $spec6 = $_POST['spec6'] ?? null;

        // Insert into product_info (including specifications)
        $sql = "INSERT INTO product_info 
                (product_name, brand, category, gender, price, description, spec1, spec2, spec3, spec4, spec5, spec6) 
                VALUES 
                (:product_name, :brand, :category, :gender, :price, :description, :spec1, :spec2, :spec3, :spec4, :spec5, :spec6)";
                
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':product_name' => $product_name,
            ':brand' => $brand,
            ':category' => $category,
            ':gender' => $gender,
            ':price' => $price,
            ':description' => $description,
            ':spec1' => $spec1,
            ':spec2' => $spec2,
            ':spec3' => $spec3,
            ':spec4' => $spec4,
            ':spec5' => $spec5,
            ':spec6' => $spec6
        ]);
        
        $product_id = $pdo->lastInsertId();

        // Process each color section
        if (isset($_POST['colors']) && is_array($_POST['colors'])) {
            foreach ($_POST['colors'] as $index => $colorData) {
                $color_name = $colorData['color_name'];
                $stock = $colorData['stock']; // Retrieve stock from form

                // Get or insert color_id
                $color_stmt = $pdo->prepare("SELECT color_id FROM color_table WHERE color_name = :color");
                $color_stmt->execute([':color' => $color_name]);
                $color_id = $color_stmt->fetchColumn();
                
                if (!$color_id) {
                    $pdo->prepare("INSERT INTO color_table (color_name) VALUES (:color)")->execute([':color' => $color_name]);
                    $color_id = $pdo->lastInsertId();
                }

                // Check for duplicate color_id with this product_id
                $check_stmt = $pdo->prepare("SELECT COUNT(*) FROM product_colors WHERE product_id = :product_id AND color_id = :color_id");
                $check_stmt->execute([':product_id' => $product_id, ':color_id' => $color_id]);
                
                if ($check_stmt->fetchColumn() > 0) {
                    echo "<script>alert('Color \"$color_name\" already exists for this product!'); window.location.href='product_create.php';</script>";
                    exit;
                }

                // Handle image uploads
                $imageData = [null, null, null, null]; // Default to NULL if no image
                $fileKeys = ['img1', 'img2', 'img3', 'img4'];
                
                foreach ($fileKeys as $i => $key) {
                    if (isset($_FILES['colors']['tmp_name'][$index][$key]) && 
                        $_FILES['colors']['error'][$index][$key] === UPLOAD_ERR_OK) {
                        $tmp = $_FILES['colors']['tmp_name'][$index][$key];
                        $imageData[$i] = file_get_contents($tmp);
                    }
                }

                // Insert into product_colors
                $sql = "INSERT INTO product_colors 
                        (product_id, color_id, color_image1, color_image2, color_image3, color_image4, stock) 
                        VALUES 
                        (:product_id, :color_id, :image1, :image2, :image3, :image4, :stock)";
                        
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':product_id' => $product_id,
                    ':color_id' => $color_id,
                    ':image1' => $imageData[0],
                    ':image2' => $imageData[1],
                    ':image3' => $imageData[2],
                    ':image4' => $imageData[3],
                    ':stock' => $stock
                ]);
            }
        }

        // Redirect on success
        echo "<script>window.location.href='product_table.php';</script>";
    }
} catch (Exception $e) {
    die("Cannot insert data: " . $e->getMessage());
}
?>