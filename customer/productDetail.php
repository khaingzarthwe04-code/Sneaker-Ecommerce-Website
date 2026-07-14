<?php
include("head.php");
include("nav.php");
include("connect.php");
include("data.php");

$id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);

// Fetch user's wishlist if logged in
$wishlistItems = [];
if (isset($_SESSION['user']['uid'])) {
    $userId = $_SESSION['user']['uid'];
    $wishlistQuery = $pdo->prepare("SELECT product_colors_id FROM wishlist WHERE user_id = ?");
    $wishlistQuery->execute([$userId]);
    $wishlistItems = $wishlistQuery->fetchAll(PDO::FETCH_COLUMN);
}

function displaySpecificProduct($pdo, $id) {
    $query = "SELECT 
                pi.product_id,
                pi.product_name,
                pi.brand,
                pi.category,
                pi.price,
                pi.description,
                pi.spec1,
                pi.spec2,
                pi.spec3,
                pi.spec4,
                pi.spec5,
                pi.spec6,
                ct.color_name,
                pc.stock,
                pc.color_image1,
                pc.color_image2,
                pc.color_image3,
                pc.color_image4
              FROM product_info pi
              JOIN product_colors pc ON pi.product_id = pc.product_id
              JOIN color_table ct ON pc.color_id = ct.color_id
              WHERE pi.product_id = ?";

    $stmt = $pdo->prepare($query);
    $stmt->execute([$id]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($results)) {
        return null;
    }

    $sizeQuery = "SELECT size_id, size_value FROM sizes";
    $sizeStmt = $pdo->prepare($sizeQuery);
    $sizeStmt->execute();
    $availableSizes = $sizeStmt->fetchAll(PDO::FETCH_ASSOC);

    $productData = [
        'product_id' => $results[0]['product_id'],
        'product_name' => $results[0]['product_name'],
        'brand' => $results[0]['brand'],
        'category' => $results[0]['category'],
        'price' => $results[0]['price'],
        'description' => $results[0]['description'],
        'spec1' => $results[0]['spec1'],
        'spec2' => $results[0]['spec2'],
        'spec3' => $results[0]['spec3'],
        'spec4' => $results[0]['spec4'],
        'spec5' => $results[0]['spec5'],
        'spec6' => $results[0]['spec6'],
        'colors' => [],
        'available_sizes' => $availableSizes
    ];

    foreach ($results as $row) {
        $productData['colors'][] = [
            'color_name' => $row['color_name'],
            'stock' => $row['stock'],
            'color_image1' => $row['color_image1'],
            'color_image2' => $row['color_image2'],
            'color_image3' => $row['color_image3'],
            'color_image4' => $row['color_image4']
        ];
    }

    return $productData;
}

$product = displaySpecificProduct($pdo, $id);
if (!$product) {
    die("Product not found.");
}

$colorImages = [];
foreach ($product['colors'] as $color) {
    $colorImages[$color['color_name']] = [
        'main' => !empty($color['color_image1']) ? 'data:image/jpeg;base64,' . base64_encode($color['color_image1']) : '',
        'img2' => !empty($color['color_image2']) ? 'data:image/jpeg;base64,' . base64_encode($color['color_image2']) : '',
        'img3' => !empty($color['color_image3']) ? 'data:image/jpeg;base64,' . base64_encode($color['color_image3']) : '',
        'img4' => !empty($color['color_image4']) ? 'data:image/jpeg;base64,' . base64_encode($color['color_image4']) : '',
        'stock' => $color['stock']
    ];
}

$colorSwatches = [
    'Black' => '#000000',
    'Blue' => '#0000FF',
    'Brown' => '#8B4513',
    'White' => '#f6f6f9',
    'Grey' => '#808080',
    'Pink' => '#FFC0CB',
    'Red' => '#FF0000',
    'Green' => '#008000',
    'DarkBlue' => '#111142'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details - <?= htmlspecialchars($product['product_name']) ?></title>
    <link rel="stylesheet" href="styles.css">
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
    <style>
        .prodrow {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            padding: 20px;
        }
        .prod_column1, .prod_column2 {
            flex: 1;
            min-width: 300px;
        }
        .productimg img {
            max-width: 100%;
            height: auto;
            border: 1px solid #ddd;
            cursor: pointer;
        }
        .smallimg {
            display: flex;
            gap: 10px;
            margin-top: 10px;
            flex-wrap: wrap;
        }
        .smallimgrow img {
            cursor: pointer;
            border: 1px solid #ddd;
            transition: border-color 0.3s;
        }
        .smallimgrow img:hover {
            border-color: #333;
        }
        .prod_column2 form button  {
            background-color: #2A2A4A;
            color: #f2f2f2;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }
        .prod_column2 form button:hover {
            background-color: #fff;
            color: #2A2A4A ;
            border: solid 1px #2A2A4A;
        }
        .prod_column2 form button:disabled {
            background-color: #ccc;
            cursor: not-allowed;
        }
        .productd h2 {
            font-size: 24px;
            margin-bottom: 10px;
        }
        .productd h3 {
            font-size: 20px;
            color: #333;
        }
        .color-picker {
            display: flex;
            gap: 8px;
            margin-top: 10px;
        }
        .color-option {
            display: flex;
            align-items: center;
        }
        .color-option input[type="radio"] {
            display: none;
        }
        .color-swatch {
            width: 30px;
            height: 30px;
            border: 2px solid #ccc;
            border-radius: 50%;
            display: inline-block;
            cursor: pointer;
            transition: border-color 0.3s;
        }
        .color-option input[type="radio"]:checked + .color-swatch {
            border-color: #000;
        }
        .product_size select {
            padding: 5px;
            font-size: 16px;
            margin-top: 10px;
        }
        .size_link {
            margin-left: 10px;
            color: #007BFF;
            text-decoration: none;
        }
        .size_link:hover {
            text-decoration: underline;
        }
        #stockDisplay {
            margin-top: 5px;
            margin-left: 1.7rem;
            font-weight: bold;
        }
        .product_color{
            margin-left: 1.7rem;
        }
        .out-of-stock {
            color: #FF0000;
        }
        .in-stock {
            color: #008000;
        }
        .specs-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .specs-table th, .specs-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .specs-table th {
            background-color: #f2f2f2;
            width: 30%;
        }
        .specs-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        table {
            margin-left: 1.5rem;
            text-align: center;
            width: 400px;
            height: 100px;
            border-collapse: collapse;
            border-radius: 20px;
        }
    </style>
</head>
<body>
    <!-- Search Bar -->
    <div class="search" id="search">
        <form method="GET" action="productpage.php" class="search__form">
            <i class="ri-search-line search__icon"></i>
            <input type="search" name="search" placeholder="What are you looking for?" class="search__input">
            <button type="submit">Search</button>
        </form>
        <i class="ri-close-line search__close" id="search-close"></i>
    </div>

    <div class="prodrow">
        <div class="prod_column1">
            <div class="productimg">
                <?php if (!empty($product['colors'][0]['color_image1'])): ?>
                    <img id="mainImage" 
                         src="data:image/jpeg;base64,<?= base64_encode($product['colors'][0]['color_image1']) ?>" 
                         width="410" 
                         height="200"
                         alt="<?= htmlspecialchars($product['product_name']) ?>">
                <?php else: ?>
                    <p>No main image available</p>
                <?php endif; ?>

                <div class="smallimg" id="smallImages">
                    <?php
                    $firstColor = $product['colors'][0];
                    $images = [
                        $firstColor['color_image2'] ? 'data:image/jpeg;base64,' . base64_encode($firstColor['color_image2']) : '',
                        $firstColor['color_image3'] ? 'data:image/jpeg;base64,' . base64_encode($firstColor['color_image3']) : '',
                        $firstColor['color_image4'] ? 'data:image/jpeg;base64,' . base64_encode($firstColor['color_image4']) : ''
                    ];

                    foreach ($images as $image) {
                        if (!empty($image)) {
                            echo '<div class="smallimgrow" onclick="changeImage(\'' . htmlspecialchars($image) . '\')">';
                            echo '<img src="' . htmlspecialchars($image) . '" width="130" height="100" alt="Thumbnail">';
                            echo '</div>';
                        }
                    }
                    ?>
                </div>
            </div>
        </div>

        <div class="prod_column2">
            <div class="productd">
                <h2><?= htmlspecialchars($product['product_name']) ?></h2>
                <h3>$<?= number_format($product['price'], 2) ?></h3>
                <div id="stockDisplay" class="<?= ($product['colors'][0]['stock'] > 0) ? 'in-stock' : 'out-of-stock' ?>">
                    <?= ($product['colors'][0]['stock'] > 0) ? "{$product['colors'][0]['stock']} available" : "Out of stock" ?>
                </div>

                <!-- Color Picker -->
                <div class="product_color">
                    <h4>Select Color</h4>
                    <div class="color-picker">
                        <?php
                        if (!empty($product['colors'])) {
                            foreach ($product['colors'] as $index => $color) {
                                $colorName = $color['color_name'];
                                $swatchColor = $colorSwatches[$colorName] ?? '#000000';
                                $checked = $index === 0 ? 'checked' : '';
                                echo '<label class="color-option">';
                                echo '<input type="radio" name="color" value="' . htmlspecialchars($colorName) . '" ' . $checked . ' data-stock="' . $color['stock'] . '">';
                                echo '<span class="color-swatch" style="background-color: ' . $swatchColor . ';" title="' . htmlspecialchars($colorName) . '"></span>';
                                echo '</label>';
                            }
                        } else {
                            echo '<p>No colors available</p>';
                        }
                        ?>
                    </div>
                </div>

                <!-- Size Picker -->
                <div class="product_size">
                    <h4>Select Size</h4>
                    <select name="size" id="sizeSelect">
                        <?php
                        if (!empty($product['available_sizes'])) {
                            foreach ($product['available_sizes'] as $size) {
                                echo '<option value="' . htmlspecialchars($size['size_id']) . '">' . 
                                     htmlspecialchars($size['size_value']) . '</option>';
                            }
                        } else {
                            echo '<option value="">No sizes available</option>';
                        }
                        ?>
                    </select>
                    <a href="#" class="size_link">View Size and Fitting</a>
                </div>

                <form action="addtocart.php" method="post" id="addToCartForm">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($product['product_id']) ?>">
                    <input type="hidden" name="goto" value="productdetail">
                    <input type="hidden" name="selected_color" id="selectedColor" value="<?= htmlspecialchars($product['colors'][0]['color_name'] ?? '') ?>">
                    <input type="hidden" name="size_id" id="selectedSizeId" value="<?= htmlspecialchars($product['available_sizes'][0]['size_id'] ?? '') ?>">
                    <button type="submit" class="d_product-btn" id="addToCartBtn" <?= ($product['colors'][0]['stock'] <= 0) ? 'disabled' : '' ?>>
                        <?= ($product['colors'][0]['stock'] > 0) ? 'Add To Cart' : 'Out of Stock' ?>
                    </button>
                </form>

                <!-- Product Details Section -->
                <h3>Product Details</h3>
                <p><?= !empty($product['description']) ? htmlspecialchars($product['description']) : 'No description available.' ?></p>

                <!-- Specifications Table -->
                <h3>Specifications</h3>
                <table border="1" cellpadding="10px">
                    <?php
                    $specs = [
                        $product['spec1'],
                        $product['spec2'],
                        $product['spec3'],
                        $product['spec4'],
                        $product['spec5'],
                        $product['spec6']
                    ];
                    
                    // Remove empty specifications
                    $specs = array_filter($specs);
                    
                    // Split into chunks of 2 for 2 columns
                    $specChunks = array_chunk($specs, 2);
                    
                    // Display up to 3 rows (6 specs total)
                    for ($i = 0; $i < min(3, count($specChunks)); $i++) {
                        echo '<tr>';
                        foreach ($specChunks[$i] as $spec) {
                            echo '<td>' . htmlspecialchars($spec) . '</td>';
                        }
                        // Fill empty cells if last row has only one specification
                        if (count($specChunks[$i]) < 2) {
                            echo '<td></td>';
                        }
                        echo '</tr>';
                    }
                    ?>
                </table>
            </div>
        </div>
    </div>
    <div class="title">
        <h1>Recommended For You</h1>
    </div>
    <div class="all-products">
        <?php
        $recommendedQuery = $pdo->query("
            SELECT 
                pi.product_id,
                pi.product_name,
                pi.brand,
                pi.price,
                pc.color_image1 AS color_image,
                pc.product_colors_id
            FROM product_info pi
            JOIN product_colors pc ON pi.product_id = pc.product_id
            WHERE pi.product_id != $id  -- Exclude the current product
            ORDER BY RAND()
            LIMIT 4
        ");
        
        $recommendedProducts = $recommendedQuery->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($recommendedProducts as $product) {
            $isInWishlist = in_array($product['product_colors_id'], $wishlistItems);
            echo '
            <div class="product" data-product-id="' . $product['product_id'] . '">
                <img src="data:image/jpeg;base64,' . base64_encode($product['color_image']) . '" alt="Product Image" class="product-image">
                <div class="product-info">
                    <div class="p_title_price">
                        <h4 class="product-title">' . htmlspecialchars($product['product_name']) . '</h4>
                        <p class="product-price">$' . number_format($product['price'], 2) . '</p><br>
                    </div>
                    <div class="buttons">
                        <form action="productdetail.php" method="get">
                            <input type="hidden" name="id" value="' . $product['product_id'] . '">
                            <button type="submit" class="product-btn">View</button>
                        </form>
                        <button class="wishlist-btn ' . ($isInWishlist ? 'active' : '') . '" 
                                data-product-colors-id="' . $product['product_colors_id'] . '">
                            <i class="' . ($isInWishlist ? 'fas' : 'far') . ' fa-heart"></i>
                        </button>
                    </div>
                </div>
            </div>';
        }
        ?>
    </div>
    <script>
        const colorImages = <?php echo json_encode($colorImages); ?>;

        function changeImage(src) {
            const mainImage = document.getElementById("mainImage");
            if (src) {
                mainImage.src = src;
            } else {
                mainImage.src = '';
                mainImage.alt = 'Image not available';
            }
        }

        // Handle color selection
        const colorRadios = document.querySelectorAll('input[name="color"]');
        const stockDisplay = document.getElementById('stockDisplay');
        const addToCartBtn = document.getElementById('addToCartBtn');
        
        colorRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                const selectedColor = this.value;
                const stock = parseInt(this.getAttribute('data-stock'));
                document.getElementById('selectedColor').value = selectedColor;

                // Update stock display
                if (stock > 0) {
                    stockDisplay.textContent = `${stock} available`;
                    stockDisplay.className = 'in-stock';
                    addToCartBtn.textContent = 'Add To Cart';
                    addToCartBtn.disabled = false;
                } else {
                    stockDisplay.textContent = 'Out of stock';
                    stockDisplay.className = 'out-of-stock';
                    addToCartBtn.textContent = 'Out of Stock';
                    addToCartBtn.disabled = true;
                }

                if (colorImages[selectedColor]) {
                    // Update main image
                    const mainImageSrc = colorImages[selectedColor].main;
                    if (mainImageSrc) {
                        document.getElementById('mainImage').src = mainImageSrc;
                    } else {
                        document.getElementById('mainImage').src = '';
                        document.getElementById('mainImage').alt = 'Image not available';
                    }

                    // Update small images
                    const smallImagesContainer = document.getElementById('smallImages');
                    smallImagesContainer.innerHTML = '';

                    const smallImages = [
                        colorImages[selectedColor].img2,
                        colorImages[selectedColor].img3,
                        colorImages[selectedColor].img4
                    ];

                    smallImages.forEach(imgSrc => {
                        if (imgSrc) {
                            const div = document.createElement('div');
                            div.className = 'smallimgrow';
                            div.onclick = () => changeImage(imgSrc);
                            const img = document.createElement('img');
                            img.src = imgSrc;
                            img.width = 130;
                            img.height = 100;
                            img.alt = 'Thumbnail';
                            div.appendChild(img);
                            smallImagesContainer.appendChild(div);
                        }
                    });
                }
            });
        });

        // Handle size selection
        const sizeSelect = document.getElementById('sizeSelect');
        sizeSelect.addEventListener('change', function() {
            document.getElementById('selectedSizeId').value = this.value;
        });

        // Handle main image click to reset to the default main image
        const mainImage = document.getElementById('mainImage');
        mainImage.addEventListener('click', function() {
            const selectedColor = document.querySelector('input[name="color"]:checked').value;
            const mainImageSrc = colorImages[selectedColor].main;
            if (mainImageSrc) {
                this.src = mainImageSrc;
            } else {
                this.src = '';
                this.alt = 'Image not available';
            }
        });
    </script>
    <?php include("footer.php"); ?>
    <script src="js/search.js"></script>
    <script src="js/imageslider.js"></script>
    <script>
             document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.wishlist-btn').forEach(button => {
            button.addEventListener('click', function() {
                const productColorsId = this.getAttribute('data-product-colors-id');
                fetch('wishlist.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ product_colors_id: productColorsId })
                })
                .then(response => {
                    const contentType = response.headers.get('content-type');
                    if (!contentType || !contentType.includes('application/json')) {
                        return response.text().then(text => {
                            throw new Error('Invalid response: ' + text);
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.status === 'added') {
                        this.classList.add('active');
                        this.innerHTML = '<i class="fas fa-heart"></i>';
                        updateWishlistCount(data.count);
                    } else if (data.status === 'removed') {
                        this.classList.remove('active');
                        this.innerHTML = '<i class="far fa-heart"></i>';
                        updateWishlistCount(data.count);
                    } else if (data.status === 'error') {
                        alert(data.message || 'An error occurred.');
                        if (data.message === 'Please login to manage your wishlist') {
                            window.location.href = '../admin dashboard/login.php';
                        }
                    }
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                    alert('An error occurred. Please try again.');
                });
            });
        });

        function updateWishlistCount(count) {
            const badge = document.querySelector('.nav__fav .badge');
            if (count > 0) {
                if (badge) {
                    badge.textContent = count;
                } else {
                    const newBadge = document.createElement('span');
                    newBadge.className = 'badge';
                    newBadge.innerHTML = `<sub>${count}</sub>`;
                    document.querySelector('.nav__fav').appendChild(newBadge);
                }
            } else if (badge) {
                badge.remove();
            }
        }
    });
    </script>
</body>
</html>