<?php include("head.php"); ?>
<?php include("nav.php"); ?>
<?php include("connect.php"); ?>
<style>
    /* Titles */
    .title {
        text-align: center;
        padding: 40px 0 20px;
    }

    .title h1 {
        color: var(--dark);
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 10px;
    }
    
    /* Service Section */
    .service-section {
        background: white;
        padding: 40px 20px;
        border-radius: 12px;
        margin: 0 auto;
    }

    .services {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
        padding: 20px;
    }

    .service-item {
        text-align: center;
    }

    .service-item h2 {
        color: var(--dark);
        font-size: 1.5rem;
        margin: 15px 0 5px;
    }

    .service-item h3 {
        color: var(--text);
        font-weight: 400;
        font-size: 1rem;
    }

    /* Review Section - Updated Colors */
    .review-container {
        background: white;
        border-radius: 12px;
        margin: 20px;
    }

    .review_title h1 {
        color: var(--dark);
    }

    .write-review-btn {
        background: var(--primary);
    }

    .write-review-btn:hover {
        background: #1557b0;
    }

    .review-card {
        background: var(--light);
        border: 1px solid #e8ecef;
    }

    .review-card::before {
        color: var(--primary);
    }

    .username {
        color: var(--dark);
    }

    .stars {
        color: var(--secondary);
    }
</style>
<body>
    <!-- Slider -->
    <div class="slider">
        <div class="list">
            <div class="item">
                <img src="pics/banner3.jpg" alt="">
               
            </div>
            <div class="item">
                <img src="pics/banner3.jpg" alt="">
                <a href="productpage.php"><button class="btn btn1">SHOP NOW</button></a>
            </div>
            <div class="item">
                <img src="pics/banner3.jpg" alt="">
                
            </div>
        </div>
        <div class="buttons">
            <button id="prev"><</button>
            <button id="next">></button>
        </div>
        <ul class="dots">
            <li class="active"></li>
            <li></li>
            <li></li>
        </ul>
    </div>

    <!-- Best Sellers -->
    <div class="title" style="color:#2A2A4A;">
        <h1>Best Seller Items</h1>
    </div>
    <div class="all-products">
        <?php
        // Query to get best selling products (most ordered items)
        $bestSellerQuery = $pdo->query("
            SELECT 
                pi.product_id,
                pi.product_name,
                pi.brand,
                pi.price,
                pc.color_image1 AS color_image,
                pc.product_colors_id,
                COUNT(oi.order_item_id) AS total_orders
            FROM order_items oi
            JOIN product_info pi ON oi.product_id = pi.product_id
            JOIN product_colors pc ON pi.product_id = pc.product_id
            GROUP BY pi.product_id, pi.product_name, pi.brand, pi.price, pc.color_image1, pc.product_colors_id
            ORDER BY total_orders DESC
            LIMIT 4
        ");
        
        $bestSellers = $bestSellerQuery->fetchAll(PDO::FETCH_ASSOC);
        
        // Get user's wishlist if logged in
        $wishlistItems = [];
        if (isset($_SESSION['user']['uid'])) {
            $userId = $_SESSION['user']['uid'];
            $wishlistQuery = $pdo->prepare("SELECT product_colors_id FROM wishlist WHERE user_id = ?");
            $wishlistQuery->execute([$userId]);
            $wishlistItems = $wishlistQuery->fetchAll(PDO::FETCH_COLUMN);
        }
        
        if (count($bestSellers) > 0) {
            foreach ($bestSellers as $product) {
                $isInWishlist = in_array($product['product_colors_id'], $wishlistItems);
                echo '
                <div class="product" data-product-id="'.$product['product_id'].'">
                    <img src="data:image/jpeg;base64,'.base64_encode($product['color_image']).'" alt="Product Image" class="product-image">
                    <div class="product-info">
                        <div class="p_title_price">
                            <h4 class="product-title">'.$product['product_name'].'</h4>
                            <p class="product-price">$'.$product['price'].'</p><br>
                        </div>
                        <div class="buttons">
                            <form action="productdetail.php" method="get">
                                <input type="hidden" name="id" value="'.$product['product_id'].'">
                                <button type="submit" class="product-btn">View</button>
                            </form>
                            <button class="wishlist-btn '.($isInWishlist ? 'active' : '').'" 
                                    data-product-colors-id="'.$product['product_colors_id'].'">
                                <i class="'.($isInWishlist ? 'fas' : 'far').' fa-heart"></i>
                            </button>
                        </div>
                    </div>
                </div>';
            }
        } else {
            // Fallback to showing some products if no best sellers yet
            $fallbackQuery = $pdo->query("
                SELECT 
                    pi.product_id,
                    pi.product_name,
                    pi.brand,
                    pi.price,
                    pc.color_image1 AS color_image,
                    pc.product_colors_id
                FROM product_info pi
            JOIN product_colors pc ON pi.product_id = pc.product_id
            LIMIT 4
        ");
            
            $fallbackProducts = $fallbackQuery->fetchAll(PDO::FETCH_ASSOC);
            
            foreach ($fallbackProducts as $product) {
                $isInWishlist = in_array($product['product_colors_id'], $wishlistItems);
                echo '
                <div class="product" data-product-id="'.$product['product_id'].'">
                    <img src="data:image/jpeg;base64,'.base64_encode($product['color_image']).'" alt="Product Image" class="product-image">
                    <div class="product-info">
                        <div class="p_title_price">
                            <h4 class="product-title">'.$product['product_name'].'</h4>
                            <p class="product-price">$'.$product['price'].'</p><br>
                        </div>
                        <div class="buttons">
                            <form action="productdetail.php" method="get">
                                <input type="hidden" name="id" value="'.$product['product_id'].'">
                                <button type="submit" class="product-btn">View</button>
                            </form>
                            <button class="wishlist-btn '.($isInWishlist ? 'active' : '').'" 
                                    data-product-colors-id="'.$product['product_colors_id'].'">
                                <i class="'.($isInWishlist ? 'fas' : 'far').' fa-heart"></i>
                            </button>
                        </div>
                    </div>
                </div>';
            }
        }
        ?>
    </div>
<!-- Service Section -->
<div class="service-section">
        <h1>Why Choose Us</h1>
        <div class="services">
            <div class="service-item">
                <div class="service-icon">
                    <img src="images/timing.png" style="width: 70px; height:70px;" alt="">
                </div>
                <h2>Fast Shipping</h2>
                <h3>We deliver your orders quickly and efficiently, ensuring minimal wait times.</h3>
            </div>
            <div class="service-item">
                <div class="service-icon">
                    <img src="images/award-ribbon.png" style="width: 70px; height:70px;" alt="">
                </div>
                <h2>Authentic Quality</h2>
                <h3>All our products are 100% genuine, carefully sourced, and quality-checked.</h3>
            </div>
            <div class="service-item">
                <div class="service-icon">
                    <img src="images/credit-insurance.png" style="width: 70px; height:70px;" alt="">
                </div>
                <h2>Secure & Easy Payments</h2>
                <h3>Enjoy a smooth checkout experience with trusted and secure payment options. </h3>
            </div>
        </div>
    </div>
   
    <!-- Recommended Products -->
    <div class="title">
        <h1>Recommended For You</h1>
    </div>
    <div class="all-products">
        <?php
        // Query to get recommended products (you can customize this logic)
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
            ORDER BY RAND()
            LIMIT 4
        ");
        
        $recommendedProducts = $recommendedQuery->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($recommendedProducts as $product) {
            $isInWishlist = in_array($product['product_colors_id'], $wishlistItems);
            echo '
            <div class="product" data-product-id="'.$product['product_id'].'">
                <img src="data:image/jpeg;base64,'.base64_encode($product['color_image']).'" alt="Product Image" class="product-image">
                <div class="product-info">
                    <div class="p_title_price">
                        <h4 class="product-title">'.$product['product_name'].'</h4>
                        <p class="product-price">$'.$product['price'].'</p><br>
                    </div>
                    <div class="buttons">
                        <form action="productdetail.php" method="get">
                            <input type="hidden" name="id" value="'.$product['product_id'].'">
                            <button type="submit" class="product-btn">View</button>
                        </form>
                        <button class="wishlist-btn '.($isInWishlist ? 'active' : '').'" 
                                data-product-colors-id="'.$product['product_colors_id'].'">
                            <i class="'.($isInWishlist ? 'fas' : 'far').' fa-heart"></i>
                        </button>
                    </div>
                </div>
            </div>';
        }
        ?>
    </div>

    

    <!-- Popular Brands -->
    <div class="title">
        <h1>Popular Brands</h1>
    </div>
    <div class="categories">
        <div class="product_categories">
            <div class="category">
                <a href="sneakers.php">
                    <img src="pics/p1.jpg" alt="">
                    <p>SNEAKERS</p>
                </a>
            </div>
            <div class="category">
                <a href="boots.php">
                    <img src="pics/p2.jpg" alt="">
                    <p>BOOTS</p>
                </a>
            </div>
            <div class="category">
                <a href="sneakers.php">
                    <img src="pics/p3.jpg" alt="">
                    <p>SNEAKERS</p>
                </a>
            </div>
            <div class="category">
                <a href="Slippers.php">
                    <img src="pics/photo_2025-03-12_18-58-50.jpg" alt="">
                    <p>SlIPPERS</p>
                </a>
            </div>
        </div>
    </div>

    <!-- Customer Reviews Section -->
    <div class="review_title">
        <h1>What Our Customers Say</h1>
        <a href="reviewpage.php" class="write-review-btn">Write Review</a>
    </div>
    <div class="review-container">
        <div class="review-grid">
            <?php
            try {
                // Fetch and display all reviews
                $sql = "SELECT r.review_id, r.comment, r.rating, u.username 
                        FROM review r 
                        JOIN userinfo u ON r.user_id = u.uid";
                $stmt = $pdo->query($sql);
                $reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if ($reviews) {
                    foreach ($reviews as $review) {
                        $stars = str_repeat('★', $review['rating']) . str_repeat('☆', 5 - $review['rating']);
                        echo '
                        <div class="review-card">
                            <p class="comment">' . htmlspecialchars($review['comment']) . '</p>
                            <div class="username">' . htmlspecialchars($review['username']) . '</div>
                            <div class="role">Customer</div>
                            <div class="stars">' . $stars . '</div>
                        </div>';
                    }
                } else {
                    echo '<p style="text-align: center; color: #666;">No reviews yet. Be the first to share your thoughts!</p>';
                }
            } catch (PDOException $e) {
                echo '<p style="text-align: center; color: #ff6b6b;">Error: ' . htmlspecialchars($e->getMessage()) . '</p>';
            }
            ?>
        </div>
    </div> <br>

    <!-- Footer -->
    <?php include("footer.php"); ?>

    <!-- JavaScript -->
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

    <style>
        /* Review Section Styling */
        .review-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            overflow-x: auto; /* Enable horizontal scrolling */
            scrollbar-width: thin; /* For Firefox */
            scrollbar-color: #5e72e4 #e6f0fa; /* For Firefox */
        }

        .review-container::-webkit-scrollbar {
            height: 8px; /* For Chrome, Safari, Edge */
        }

        .review-container::-webkit-scrollbar-track {
            background: #e6f0fa; /* Track color */
        }

        .review-container::-webkit-scrollbar-thumb {
            background: #5e72e4; /* Thumb color */
            border-radius: 4px;
        }

        .review-container::-webkit-scrollbar-thumb:hover {
            background: #a1c4fd; /* Thumb hover color */
        }

        .review-grid {
            display: flex;
            flex-wrap: nowrap; /* Prevent wrapping to create a single row */
            gap: 20px;
            padding-bottom: 10px; /* Space for scrollbar */
        }

        .review-card {
            background: #fff;
            border-radius: 15px;
            padding: 20px;
            width: 300px;
            flex: 0 0 auto; /* Prevent cards from shrinking */
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            position: relative;
            text-align: left;
        }

        .review-card::before {
            content: '“';
            font-size: 3em;
            color: #5e72e4;
            position: absolute;
            top: 10px;
            left: 20px;
        }

        .comment {
            font-size: 1em;
            color: #666;
            line-height: 1.6;
            margin: 20px 0 10px;
            word-wrap: break-word;
        }

        .username {
            font-size: 1.1em;
            font-weight: bold;
            color: #2A2A4A;
            margin-bottom: 5px;
        }

        .role {
            font-size: 0.9em;
            color: #999;
        }

        .stars {
            color: #ffd700;
            font-size: 1em;
            margin-top: 5px;
        }

        /* Title Row with Button */
        .review_title {
            display: flex;
            justify-content: space-between; 
            align-items: center; 
            max-width: 1200px;
            margin: 0 auto;
            padding: 10px 20px;
        }

        .review_title h1 {
            font-size: 2.2rem;
            color: #2A2A4A;
            font-weight: bold;
        }

        .write-review-btn {
            background:#2A2A4A;
            color: #fff;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s;
        }

        .write-review-btn:hover {
            background:rgb(59, 60, 60);
        }

        /* Ensure other .title sections aren't affected (if needed) */
        .review_title:not(:has(.write-review-btn)) {
            display: block; 
            text-align: center;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .review_title {
                flex-direction: column; 
                align-items: flex-start;
                gap: 10px;
                padding: 15px 20px; 
            }

            .review_title h1 {
                font-size: 1.8em; 
            }

            .write-review-btn {
                padding: 8px 16px;
                font-size: 0.9em; 
                align-self: center; 
            }

            /* Review Container Adjustments */
            .review-container {
                padding: 10px; 
            }

            .review-grid {
                gap: 15px; 
            }

            .review-card {
                width: 250px; 
                padding: 15px;
            }

            .review-card::before {
                font-size: 2.5em; 
                top: 5px;
                left: 15px;
            }

            .comment {
                font-size: 0.9em; 
                margin: 15px 0 8px;
            }

            .username {
                font-size: 1em; 
            }

            .role {
                font-size: 0.8em; 
            }

            .stars {
                font-size: 0.9em; 
            }
        }

        @media (max-width: 480px) {
            /* Further adjustments for very small screens */
            .review_title h1 {
                font-size: 1.5em; 
            }

            .write-review-btn {
                padding: 6px 12px; 
                font-size: 0.8em; 
            }

            .review-card {
                width: 200px; 
                padding: 10px; 
            }

            .review-card::before {
                font-size: 2em; 
                top: 5px;
                left: 10px;
            }

            .comment {
                font-size: 0.8em; 
                margin: 10px 0 5px; 
            }

            .username {
                font-size: 0.9em; 
            }

            .role {
                font-size: 0.7em; 
            }

            .stars {
                font-size: 0.8em;
            }

            .review-container {
                padding: 5px; 
            }

            .review-grid {
                gap: 10px; 
            }
        }
    </style>
</body>
</html>