<?php
include("head.php");
include("nav.php");
include("connect.php");
include("data.php");

// Fetch all brands from the database
$brandQuery = $pdo->query("SELECT DISTINCT brand FROM product_info");
$brands = $brandQuery->fetchAll(PDO::FETCH_COLUMN);

// Fetch all categories from the database
$categoryQuery = $pdo->query("SELECT DISTINCT category FROM product_info");
$categories = $categoryQuery->fetchAll(PDO::FETCH_COLUMN);

// Fetch all genders from the database
$genderQuery = $pdo->query("SELECT DISTINCT gender FROM product_info");
$genders = $genderQuery->fetchAll(PDO::FETCH_COLUMN);

// Fetch all distinct colors from the color_table
$colorQuery = $pdo->query("SELECT DISTINCT color_name FROM color_table");
$colors = $colorQuery->fetchAll(PDO::FETCH_COLUMN);
$colors = array_unique($colors);
sort($colors);

// Get search parameters
$selectedBrands = isset($_GET['brand']) ? (array)$_GET['brand'] : [];
$selectedCategories = isset($_GET['category']) ? (array)$_GET['category'] : [];
$selectedGenders = isset($_GET['gender']) ? (array)$_GET['gender'] : [];
$selectedColors = isset($_GET['color']) ? (array)$_GET['color'] : [];
$searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';

// Fetch products based on selected filters
$products = displayProducts($pdo, $selectedBrands, $selectedCategories, $selectedGenders, $selectedColors, $searchTerm);

// Determine initial wishlist state from session
$user_id = isset($_SESSION['user']) ? ($_SESSION['user']['uid'] ?? null) : null;
$wishlistProducts = isset($_SESSION['wishlist']) ? $_SESSION['wishlist'] : [];

function displayProducts($pdo, $selectedBrands, $selectedCategories, $selectedGenders, $selectedColors, $searchTerm = '') {
    $query = "SELECT 
                pi.product_id,
                pi.product_name,
                pi.brand,
                pi.category,
                pi.gender,
                pi.price,
                ct.color_name,
                pc.color_image1 AS color_image,
                pc.product_colors_id
              FROM product_info pi
              JOIN product_colors pc ON pi.product_id = pc.product_id
              JOIN color_table ct ON pc.color_id = ct.color_id
              WHERE 1=1";
    $params = [];

    if (!empty($selectedBrands)) {
        $brandPlaceholders = implode(',', array_fill(0, count($selectedBrands), '?'));
        $query .= " AND pi.brand IN ($brandPlaceholders)";
        $params = array_merge($params, $selectedBrands);
    }
    if (!empty($selectedCategories)) {
        $categoryPlaceholders = implode(',', array_fill(0, count($selectedCategories), '?'));
        $query .= " AND pi.category IN ($categoryPlaceholders)";
        $params = array_merge($params, $selectedCategories);
    }
    if (!empty($selectedGenders)) {
        $genderPlaceholders = implode(',', array_fill(0, count($selectedGenders), '?'));
        $query .= " AND pi.gender IN ($genderPlaceholders)";
        $params = array_merge($params, $selectedGenders);
    }
    if (!empty($selectedColors)) {
        $colorPlaceholders = implode(',', array_fill(0, count($selectedColors), '?'));
        $query .= " AND ct.color_name IN ($colorPlaceholders)";
        $params = array_merge($params, $selectedColors);
    }
    if (!empty($searchTerm)) {
        $query .= " AND (pi.product_name LIKE ? OR pi.brand LIKE ? OR pi.category LIKE ? OR pi.gender LIKE ?)";
        $searchParam = "%$searchTerm%";
        $params[] = $searchParam;
        $params[] = $searchParam;
        $params[] = $searchParam;
        $params[] = $searchParam;
    }

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $groupedProducts = [];
    foreach ($results as $row) {
        $productId = $row['product_id'];
        if (!isset($groupedProducts[$productId])) {
            $groupedProducts[$productId] = [
                'product_id' => $row['product_id'],
                'product_name' => $row['product_name'],
                'brand' => $row['brand'],
                'category' => $row['category'],
                'gender' => $row['gender'],
                'price' => $row['price'],
                'colors' => []
            ];
        }
        $groupedProducts[$productId]['colors'][] = [
            'color_name' => $row['color_name'],
            'color_image' => $row['color_image'],
            'product_colors_id' => $row['product_colors_id']
        ];
    }
    return array_values($groupedProducts);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Products</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .search-header {
            padding: 20px;
            background-color: #f8f9fa;
            margin-bottom: 30px;
        }
        .search-container {
            max-width: 800px;
            margin: 0 auto;
        }
        .search-box {
            display: flex;
            border: 1px solid #ddd;
            border-radius: 30px;
            overflow: hidden;
            background: white;
        }
        .search-box input {
            flex: 1;
            padding: 15px 20px;
            border: none;
            outline: none;
            font-size: 16px;
        }
        .search-box button {
            padding: 0 25px;
            background: #333;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }
        .search-results-count {
            margin-top: 15px;
            font-size: 14px;
            color: #666;
        }
        .brand-filter, .category-filter, .gender-filter, .color-filter { margin-top: 20px; }
        .brand-filter h3, .category-filter h3, .gender-filter h3, .color-filter h3 { font-size: 18px; margin-bottom: 10px; color: #333; }
        .brand-list, .category-list, .gender-list, .color-list { list-style: none; padding: 0; }
        .brand-list li, .category-list li, .gender-list li, .color-list li { margin-bottom: 8px; }
        .brand-list label, .category-list label, .gender-list label, .color-list label { display: flex; align-items: center; cursor: pointer; }
        .brand-list input, .category-list input, .gender-list input, .color-list input { margin-right: 8px; }
        .color-picker { display: flex; justify-content: center; gap: 8px; margin-top: 10px; }
        .color-option { width: 20px; height: 20px; border-radius: 50%; cursor: pointer; border: 2px solid transparent; transition: border 0.2s; }
        .color-option:hover, .color-option.active { border: 2px solid #333; }
        .wishlist-btn.active i { color: #ff4444; }
        .sidebar_container { display: flex; margin-top: 30px; }
        .filter_sidebar { width: 250px; padding-right: 30px; }
        
    </style>
</head>
<body>
    <div class="search-header">
        
    </div>

    <div class="sidebar_container">
        <div class="filter_sidebar">
            <form method="GET" action="" id="filterForm">
                <input type="hidden" name="search" value="<?= htmlspecialchars($searchTerm) ?>">
                
                <div class="brand-filter">
                    <h3>BRANDS</h3>
                    <ul class="brand-list">
                        <?php foreach ($brands as $brand): ?>
                            <li><label><input type="checkbox" name="brand[]" value="<?= htmlspecialchars($brand) ?>" 
                                <?= in_array($brand, $selectedBrands) ? 'checked' : '' ?>> <?= htmlspecialchars($brand) ?></label></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <div class="category-filter">
                    <h3>CATEGORIES</h3>
                    <ul class="category-list">
                        <?php foreach ($categories as $category): ?>
                            <li><label><input type="checkbox" name="category[]" value="<?= htmlspecialchars($category) ?>" 
                                <?= in_array($category, $selectedCategories) ? 'checked' : '' ?>> <?= htmlspecialchars($category) ?></label></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <div class="gender-filter">
                    <h3>GENDER</h3>
                    <ul class="gender-list">
                        <?php foreach ($genders as $gender): ?>
                            <li><label><input type="checkbox" name="gender[]" value="<?= htmlspecialchars($gender) ?>" 
                                <?= in_array($gender, $selectedGenders) ? 'checked' : '' ?>> <?= htmlspecialchars($gender) ?></label></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <div class="color-filter">
                    <h3>COLORS</h3>
                    <ul class="color-list">
                        <?php foreach ($colors as $color): ?>
                            <li><label><input type="checkbox" name="color[]" value="<?= htmlspecialchars($color) ?>" 
                                <?= in_array($color, $selectedColors) ? 'checked' : '' ?>> <?= htmlspecialchars($color) ?></label></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </form>
        </div>

        <div class="main-content">
            <div class="all-products">
                <?php if (empty($products)): ?>
                    <div class="no-results">
                        <p>No products found matching your search criteria.</p>
                        <p>Try adjusting your filters or search term.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <div class="product" data-product-id="<?= $product['product_id'] ?>">
                            <img src="data:image/jpeg;base64,<?= base64_encode($product['colors'][0]['color_image']) ?>" 
                                 alt="Product Image" 
                                 class="product-image">
                            <div class="color-picker">
                                <?php foreach ($product['colors'] as $index => $color): ?>
                                    <div class="color-option <?= $index === 0 ? 'active' : '' ?>" 
                                         style="background-color: <?= htmlspecialchars($color['color_name']) ?>;"
                                         data-image="data:image/jpeg;base64,<?= base64_encode($color['color_image']) ?>"
                                         data-color="<?= htmlspecialchars($color['color_name']) ?>"
                                         data-product-colors-id="<?= $color['product_colors_id'] ?>"
                                         title="<?= htmlspecialchars($color['color_name']) ?>">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="product-info">
                                <div class="p_title_price">
                                    <h4 class="product-title"><?= htmlspecialchars($product['product_name']) ?></h4>
                                    <p class="product-price">$<?= htmlspecialchars($product['price']) ?></p>
                                </div>
                                <div class="buttons">
                                    <form action="productdetail.php" method="get">
                                        <input type="hidden" name="id" value="<?= $product['product_id'] ?>">
                                        <button type="submit" class="product-btn">View</button>
                                    </form>
                                    <button class="wishlist-btn" 
                                            data-product-colors-id="<?= $product['colors'][0]['product_colors_id'] ?>">
                                        <i class="far fa-heart"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-submit form when filters change
        const filterForm = document.getElementById('filterForm');
        const checkboxes = filterForm.querySelectorAll('input[type="checkbox"]');
        
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                filterForm.submit();
            });
        });

        // Color picker functionality
        document.querySelectorAll('.product').forEach(product => {
            const image = product.querySelector('.product-image');
            const colorOptions = product.querySelectorAll('.color-option');
            const wishlistBtn = product.querySelector('.wishlist-btn');
            
            colorOptions.forEach(option => {
                option.addEventListener('click', function() {
                    colorOptions.forEach(opt => opt.classList.remove('active'));
                    this.classList.add('active');
                    const newImageSrc = this.getAttribute('data-image');
                    image.src = newImageSrc;
                    
                    const newProductColorsId = this.getAttribute('data-product-colors-id');
                    wishlistBtn.setAttribute('data-product-colors-id', newProductColorsId);
                });
            });
        });

        // Wishlist functionality
        document.querySelectorAll('.wishlist-btn').forEach(button => {
            button.addEventListener('click', function() {
                const productColorsId = this.getAttribute('data-product-colors-id');
                fetch('wishlist.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ product_colors_id: productColorsId })
                })
                .then(response => response.json())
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
                    console.error('Error:', error);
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

    <?php include("footer.php"); ?>
</body>
</html>