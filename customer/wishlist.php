<?php
session_start();
// Handle AJAX request first
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    
    try {
        // Read the raw POST data
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception('Invalid JSON data');
        }

        $user_id = isset($_SESSION['user']) ? ($_SESSION['user']['uid'] ?? null) : null;
        
        if (!$user_id) {
            echo json_encode(['status' => 'error', 'message' => 'Please login to manage your wishlist']);
            exit();
        }

        if (!isset($data['product_colors_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Product color ID is required']);
            exit();
        }

        include("connect.php");
        $product_colors_id = $data['product_colors_id'];

        // Check if item is already in wishlist
        $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id = ? AND product_colors_id = ?");
        $checkStmt->execute([$user_id, $product_colors_id]);
        $exists = $checkStmt->fetchColumn();

        if ($exists) {
            // Remove from wishlist
            $deleteStmt = $pdo->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_colors_id = ?");
            $deleteStmt->execute([$user_id, $product_colors_id]);
            $status = 'removed';
        } else {
            // Add to wishlist
            $insertStmt = $pdo->prepare("INSERT INTO wishlist (user_id, product_colors_id) VALUES (?, ?)");
            $insertStmt->execute([$user_id, $product_colors_id]);
            $status = 'added';
        }

        // Get updated wishlist count
        $countStmt = $pdo->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id = ?");
        $countStmt->execute([$user_id]);
        $wishlistCount = $countStmt->fetchColumn();

        echo json_encode(['status' => $status, 'count' => $wishlistCount]);
        exit();
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'An error occurred: ' . $e->getMessage()]);
        exit();
    }
}

// Handle GET request (display the wishlist page)
$user_id = isset($_SESSION['user']) ? ($_SESSION['user']['uid'] ?? null) : null;
if (!$user_id) {
    header("Location: ../admin dashboard/login.php");
    exit();
}

include("head.php");
include("connect.php");
include("nav.php");

// Fetch wishlist items without grouping by product_id
$query = "
    SELECT 
        pi.product_id,
        pi.product_name,
        pi.brand,
        pi.category,
        pi.gender,
        pi.price,
        ct.color_name,
        pc.color_image1 AS color_image,
        pc.product_colors_id
    FROM wishlist w
    JOIN product_colors pc ON w.product_colors_id = pc.product_colors_id
    JOIN product_info pi ON pc.product_id = pi.product_id
    JOIN color_table ct ON pc.color_id = ct.color_id
    WHERE w.user_id = ?
    ORDER BY w.added_at DESC
";
$stmt = $pdo->prepare($query);
$stmt->execute([$user_id]);
$wishlistItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wishlist</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body p {
            font-size: 20px;
            text-align: center;
            margin: 2rem 0;
        }
        
        .filter_header {
            margin-top: 5rem;
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
        }
        
        .filter_header h1 {
            font-size: 24px;
            color: #333;
            text-align: center;
        }
        
        .wishlist-container {
            width: 100%;
            min-height: 80vh;
            padding: 20px;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }

        .wishlist-btn {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 20px;
            color: #e63946;
            padding: 5px 10px;
        }

        @media (max-width: 768px) {
            .wishlist-container {
                gap: 15px;
                padding: 10px;
            }
            
            .product {
                width: calc(50% - 10px);
            }
            
            .product-image {
                height: 200px;
            }
        }

        @media (max-width: 480px) {
            .product {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="filter_header">
        <h1>My Wishlist (<?= count($wishlistItems) ?>)</h1>
    </div>

    <div class="wishlist-container">
    <?php if (empty($wishlistItems)): ?>
        <p>Your wishlist is empty.</p>
    <?php else: ?>
        <?php foreach ($wishlistItems as $item): ?>
            <div class="product" data-product-colors-id="<?= $item['product_colors_id'] ?>">
                <img src="data:image/jpeg;base64,<?= base64_encode($item['color_image']) ?>" 
                     alt="Product Image" 
                     class="product-image">
                <div class="product-info">
                    <div class="p_title_price">
                        <h4 class="product-title"><?= htmlspecialchars($item['product_name']) ?></h4>
                        <p class="product-price">$<?= htmlspecialchars($item['price']) ?></p>
                    </div>
                    <div class="buttons">
                        <form action="productdetail.php" method="get">
                            <input type="hidden" name="id" value="<?= $item['product_id'] ?>">
                            <button type="submit" class="product-btn">View</button>
                        </form>
                        <button class="wishlist-btn active" 
                                data-product-colors-id="<?= $item['product_colors_id'] ?>">
                            <i class="fas fa-heart"></i>
                        </button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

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
                        // Remove the product card from view
                        this.closest('.product').remove();
                        // Update the wishlist count in the header
                        const currentCount = parseInt(document.querySelector('.filter_header h1').textContent.match(/\d+/)[0]);
                        document.querySelector('.filter_header h1').textContent = `My Wishlist (${currentCount - 1})`;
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
</body>
</html>