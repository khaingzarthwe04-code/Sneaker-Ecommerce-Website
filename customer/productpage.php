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

// Check if brands are selected (can be multiple)
$selectedBrands = isset($_GET['brand']) ? (array)$_GET['brand'] : [];
$selectedCategories = isset($_GET['category']) ? (array)$_GET['category'] : [];
$selectedGenders = isset($_GET['gender']) ? (array)$_GET['gender'] : [];
$selectedColors = isset($_GET['color']) ? (array)$_GET['color'] : [];
$searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';
$sortBy = isset($_GET['sort']) ? $_GET['sort'] : 'default'; // Default sorting

// Fetch products based on selected filters and sorting
$products = displayProducts($pdo, $selectedBrands, $selectedCategories, $selectedGenders, $selectedColors, $searchTerm, $sortBy);

// Determine initial wishlist state from session
$user_id = isset($_SESSION['user']) ? ($_SESSION['user']['uid'] ?? null) : null;
$wishlistProducts = isset($_SESSION['wishlist']) ? $_SESSION['wishlist'] : [];

function displayProducts($pdo, $selectedBrands, $selectedCategories, $selectedGenders, $selectedColors, $searchTerm = '', $sortBy = 'default') {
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
        $params[] = "%$searchTerm%";
        $params[] = "%$searchTerm%";
        $params[] = "%$searchTerm%";
        $params[] = "%$searchTerm%";
    }

    // Add sorting to the query
    switch ($sortBy) {
        case 'price_asc':
            $query .= " ORDER BY pi.price ASC";
            break;
        case 'price_desc':
            $query .= " ORDER BY pi.price DESC";
            break;
        case 'name_asc':
            $query .= " ORDER BY pi.product_name ASC";
            break;
        case 'name_desc':
            $query .= " ORDER BY pi.product_name DESC";
            break;
        default:
            // Default sorting (e.g., by product ID or no sorting)
            $query .= " ORDER BY pi.product_id ASC";
            break;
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

// Define color mapping for display (hex codes based on the image)
$colorMap = [
    'BEIGE' => '#F5F5DC',
    'BLACK' => '#000000',
    'BLUE' => '#0000FF',
    'BROWN' => '#8B4513',
    'GOLD' => '#FFD700',
    'GRAY' => '#808080',
    'GREEN' => '#008000',
    'ORANGE' => '#FFA500',
    'PINK' => '#FFC1CC',
    'PURPLE' => '#800080'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Filter</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .brand-filter, .category-filter, .gender-filter, .color-filter { margin-top: 20px; }
        .brand-filter h3, .category-filter h3, .gender-filter h3, .color-filter h3 { font-size: 18px; margin-bottom: 10px; color: #333; }
        .brand-list, .category-list, .gender-list, .color-list { list-style: none; padding: 0; }
        .brand-list li, .category-list li, .gender-list li, .color-list li { margin-bottom: 8px; }
        .brand-list label, .category-list label, .gender-list label, .color-list label { display: flex; align-items: center; cursor: pointer; }
        .brand-list input, .category-list input, .gender-list input, .color-list input { margin-right: 8px; }
        
        /* Color filter styles */
        .color-list label { 
            display: flex; 
            align-items: center; 
            gap: 8px; 
        }
        .color-circle { 
            width: 20px; 
            height: 20px; 
            border-radius: 50%; 
            display: inline-block; 
            border: 1px solid #ccc; 
        }
        .color-picker { display: flex; justify-content: center; gap: 8px; margin-top: 10px; }
        .color-option { width: 20px; height: 20px; border-radius: 50%; cursor: pointer; border: 2px solid transparent; transition: border 0.2s; }
        .color-option:hover, .color-option.active { border: 2px solid #333; }
        .wishlist-btn.active i { color: #ff4444; }

        /* Dropdown styles for sorting */
        .filters {
            position: relative;
            display: flex;
            gap: 15px;
            align-items: center;
        }
        .sort-dropdown {
            position: relative;
            display: inline-block;
        }

        .sort-btn {
            background: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 16px;
            color: #333;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .sort-options {
            position: absolute;
            top: 100%;
            right: 0;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            z-index: 10;
            min-width:200px;
            opacity: 0;
            transform: translateY(10px);
            transition: all 0.3s ease;
            pointer-events: none;
        }

        .sort-dropdown:hover .sort-options {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        .sort-options a {
            align-items: center;
            margin: 0;
            display: flex;
            padding: 10px 15px;
            color: #333;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .sort-options a:hover {
            color: #007bff;
            padding-left: 25px;
        }       
    </style>
</head>
<body>
    <div class="search" id="search">
        <form method="GET" action="" class="search__form">
            <i class="ri-search-line search__icon"></i>
            <input type="search" name="search" placeholder="What are you looking for?" class="search__input" value="<?= htmlspecialchars($searchTerm) ?>">
            <button type="submit">Search</button>
        </form>
        <i class="ri-close-line search__close" id="search-close"></i>
    </div>

    <div class="filter_header">
        <h1>Products For You (<?= count($products) ?>)</h1>
        <div class="filters">
            <a id="hideFiltersLink">Hide Filters <i class="fas fa-filter"></i></a>
            <div class="sort-dropdown">
                <a href="#" class="sort-btn">Sort By<i class="fas fa-chevron-down"></i></a>
                <div class="sort-options">
                    <a href="?<?= buildQueryString($selectedBrands, $selectedCategories, $selectedGenders, $selectedColors, $searchTerm, 'default') ?>">Default</a>
                    <a href="?<?= buildQueryString($selectedBrands, $selectedCategories, $selectedGenders, $selectedColors, $searchTerm, 'price_asc') ?>">Price: Low to High</a>
                    <a href="?<?= buildQueryString($selectedBrands, $selectedCategories, $selectedGenders, $selectedColors, $searchTerm, 'price_desc') ?>">Price: High to Low</a>
                    <a href="?<?= buildQueryString($selectedBrands, $selectedCategories, $selectedGenders, $selectedColors, $searchTerm, 'name_asc') ?>">Name: A to Z</a>
                    <a href="?<?= buildQueryString($selectedBrands, $selectedCategories, $selectedGenders, $selectedColors, $searchTerm, 'name_desc') ?>">Name: Z to A</a>
                </div>
            </div>
        </div>
    </div>

    <div class="sidebar_container">
        <div class="filter_sidebar">
            <form method="GET" action="" id="filterForm">
                <div class="brand-filter">
                    <h3>BRANDS</h3>
                    <ul class="brand-list">
                        <?php foreach ($brands as $brand): ?>
                            <li><label><input type="checkbox" name="brand[]" value="<?= htmlspecialchars($brand) ?>" <?= in_array($brand, $selectedBrands) ? 'checked' : '' ?>> <?= htmlspecialchars($brand) ?></label></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="category-filter">
                    <h3>CATEGORIES</h3>
                    <ul class="category-list">
                        <?php foreach ($categories as $category): ?>
                            <li><label><input type="checkbox" name="category[]" value="<?= htmlspecialchars($category) ?>" <?= in_array($category, $selectedCategories) ? 'checked' : '' ?>> <?= htmlspecialchars($category) ?></label></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="gender-filter">
                    <h3>GENDER</h3>
                    <ul class="gender-list">
                        <?php foreach ($genders as $gender): ?>
                            <li><label><input type="checkbox" name="gender[]" value="<?= htmlspecialchars($gender) ?>" <?= in_array($gender, $selectedGenders) ? 'checked' : '' ?>> <?= htmlspecialchars($gender) ?></label></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="color-filter">
                    <h3>COLORS</h3>
                    <ul class="color-list">
                        <?php foreach ($colors as $color): ?>
                            <li>
                                <label>
                                    <input type="checkbox" name="color[]" value="<?= htmlspecialchars($color) ?>" <?= in_array($color, $selectedColors) ? 'checked' : '' ?>>
                                    <span class="color-circle" style="background-color: <?= isset($colorMap[strtoupper($color)]) ? $colorMap[strtoupper($color)] : strtolower($color) ?>;"></span>
                                    <?= htmlspecialchars($color) ?>
                                </label>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <input type="hidden" name="search" value="<?= htmlspecialchars($searchTerm) ?>">
                <input type="hidden" name="sort" value="<?= htmlspecialchars($sortBy) ?>">
            </form>
        </div>

        <div class="main-content">
            <div class="all-products">
                <?php if (empty($products)): ?>
                    <p>No products found.</p>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <div class="product" data-product-id="<?= $product['product_id'] ?>">
                            <button class="wishlist-btn" 
                                    data-product-colors-id="<?= $product['colors'][0]['product_colors_id'] ?>">
                                <i class="far fa-heart"></i>
                            </button>
                            <img src="data:image/jpeg;base64,<?= base64_encode($product['colors'][0]['color_image']) ?>" 
                                alt="Product Image" 
                                class="product-image">
                            <div class="color-picker">
                                <?php foreach ($product['colors'] as $index => $color): ?>
                                    <div class="color-option <?= $index === 0 ? 'active' : '' ?>" 
                                        style="background-color: <?= isset($colorMap[strtoupper($color['color_name'])]) ? $colorMap[strtoupper($color['color_name'])] : strtolower($color['color_name']) ?>;"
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
                                    <p class="product-price">$<?= htmlspecialchars($product['price']) ?></p><br>
                                </div>
                                <div class="buttons">
                                    <form action="productdetail.php" method="get">
                                        <input type="hidden" name="id" value="<?= $product['product_id'] ?>">
                                        <button type="submit" class="product-btn">View Product</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php
    // Function to build query string for sorting links
    function buildQueryString($brands, $categories, $genders, $colors, $search, $sort) {
        $params = [];
        foreach ($brands as $brand) {
            $params[] = "brand[]=" . urlencode($brand);
        }
        foreach ($categories as $category) {
            $params[] = "category[]=" . urlencode($category);
        }
        foreach ($genders as $gender) {
            $params[] = "gender[]=" . urlencode($gender);
        }
        foreach ($colors as $color) {
            $params[] = "color[]=" . urlencode($color);
        }
        if (!empty($search)) {
            $params[] = "search=" . urlencode($search);
        }
        $params[] = "sort=" . urlencode($sort);
        return implode('&', $params);
    }
    ?>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const hideFiltersLink = document.getElementById('hideFiltersLink');
        const sidebar = document.querySelector('.filter_sidebar');
        const filterForm = document.getElementById('filterForm');
        const checkboxes = filterForm.querySelectorAll('input[type="checkbox"]');
        const sortBtn = document.querySelector('.sort-btn');
        const sortOptions = document.querySelector('.sort-options');

        // Toggle sidebar visibility
        hideFiltersLink.addEventListener('click', function(event) {
            event.preventDefault();
            if (sidebar.style.display === 'none' || sidebar.style.display === '') {
                sidebar.style.display = 'block';
                hideFiltersLink.innerHTML = 'Hide Filters <i class="fas fa-filter"></i>';
            } else {
                sidebar.style.display = 'none';
                hideFiltersLink.innerHTML = 'Show Filters <i class="fas fa-filter"></i>';
            }
        });

        // Toggle sort dropdown
        sortBtn.addEventListener('click', function(event) {
            event.preventDefault();
            sortOptions.classList.toggle('show');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            if (!sortBtn.contains(event.target) && !sortOptions.contains(event.target)) {
                sortOptions.classList.remove('show');
            }
        });

        // Auto-apply filters on checkbox change
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const urlParams = new URLSearchParams();
                const allCheckboxes = filterForm.querySelectorAll('input[type="checkbox"]:checked');
                
                const filters = {
                    'brand[]': [],
                    'category[]': [],
                    'gender[]': [],
                    'color[]': []
                };
                
                allCheckboxes.forEach(checked => {
                    const name = checked.name;
                    if (filters[name]) {
                        filters[name].push(checked.value);
                    }
                });

                for (const [key, values] of Object.entries(filters)) {
                    if (values.length > 0) {
                        values.forEach(value => urlParams.append(key, value));
                    }
                }

                const searchInput = filterForm.querySelector('input[name="search"]');
                if (searchInput.value) {
                    urlParams.set('search', searchInput.value);
                }

                const sortInput = filterForm.querySelector('input[name="sort"]');
                if (sortInput.value) {
                    urlParams.set('sort', sortInput.value);
                }

                if (allCheckboxes.length === 0 && !searchInput.value && !sortInput.value) {
                    window.location.href = window.location.pathname;
                } else {
                    window.location.href = `${window.location.pathname}?${urlParams.toString()}`;
                }
            });
        });

        // Color picker and wishlist functionality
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

    <?php include("footer.php"); ?>
    <script src="js/search.js"></script>
    <script src="js/imageslider.js"></script>
</body>
</html>