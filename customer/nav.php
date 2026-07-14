<?php
// Include database connection
include("connect.php");
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Calculate cart quantity
$cartQty = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $product) {
        $cartQty += $product['qty'];
    }
}


// Calculate wishlist quantity
$wishlistQty = 0;
$user_id = isset($_SESSION['user']) ? ($_SESSION['user']['uid'] ?? null) : null;
$profile_image = "default_profile.png"; // Default fallback image

if ($user_id && isset($pdo)) {
    try {
        // Get wishlist count
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $wishlistQty = $stmt->fetchColumn();

        // Get user profile image
        $stmt = $pdo->prepare("SELECT p_image FROM userinfo WHERE uid = ?");
        $stmt->execute([$user_id]);
        $user_data = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user_data && !empty($user_data['p_image']) && $user_data['p_image'] !== null) {
            $image_data = base64_encode($user_data['p_image']);
            if ($image_data !== false) {
                $profile_image = "data:image/jpeg;base64," . $image_data;
            }
        }
    } catch (Exception $e) {
        $wishlistQty = 0;
        // Keep default image on error
    }
}
?>  
<nav class="header" id="header">
    <div class="nav">
        <a href="index.php" class="nav__logo">
            <img src="pics/logo2.png" alt="" width="80px" height="80px">
            <img src="pics/logo3.png" alt="" width="110px" height="90px">
        </a>
        <div class="nav__menu" id="nav-menu">
            <ul class="nav__list">
                <li class="nav__item">
                    <a href="productpage.php" class="nav__link">Shop Now</a>
                </li>
                <li class="nav__item">
                    <a href="men.php" class="nav__link">Men</a>
                </li>
                <li class="nav__item">
                    <a href="women.php" class="nav__link">Women</a>
                </li>
                <li class="nav__item">
                    <a href="kids.php" class="nav__link">Kids</a>
                </li>
                
                <li class="nav__item dropdown">
                    <a href="#" class="nav__link dropdown-toggle">Brands</a>
                    <div class="dropdown-menu">
                        <a href="nike.php" class="dropdown-item">
                            <img src="images/nike.png" style="width:30px; height:20px;margin-right:15px;">
                            Nike 
                        </a>
                        <a href="adidas.php" class="dropdown-item">
                            <img src="images/adidas.png" style="width:20px; height:20px;margin-right:15px;">
                            Adidas
                        </a>
                        <a href="newbalance.php" class="dropdown-item">
                            <img src="images/new.png" style="width:25px; height:20px;margin-right:15px;">
                            New Balance
                        </a>
                        <a href="puma.php" class="dropdown-item">
                            <img src="images/puma.png" style="width:25px; height:20px;margin-right:15px;">
                            Puma
                        </a>
                        <a href="converse.php" class="dropdown-item">
                            <img src="images/converse.png" style="width:20px; height:20px;margin-right:15px;">
                            Converse
                        </a>
                    </div>
                </li>
                <li class="nav__item dropdown">
                    <a href="#" class="nav__link dropdown-toggle">Categories</a>
                    <div class="dropdown-menu">
                        <a href="sneakers.php" class="dropdown-item">
                            <img src="images/sneakers (2).png" style="width:30px; height:30px;margin-right:15px;">
                            Sneakers 
                        </a>
                        <a href="Slippers.php" class="dropdown-item">
                            <img src="images/sandal.png" style="width:30px; height:30px;margin-right:15px;">
                            Slippers
                        </a>
                        <a href="boots.php" class="dropdown-item">
                            <img src="images/hiking.png" style="width:30px; height:30px;margin-right:15px;">
                            Boots
                        </a>
                    </div>
                </li>
            </ul>

            <!-- Close button -->
            <div class="nav__close" id="nav-close">
                <i class="ri-close-line"></i>
            </div>
        </div>

        <div class="nav__actions">
            <!-- Search button -->
            <form action="search.php" method="GET" class="search-form">
                <div class="input-container">
                    <input type="text" name="search" class="input" placeholder="search..." required>
                    <button type="submit" class="icon">
                        <svg width="19px" height="19px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier"> 
                                <path opacity="1" d="M14 5H20" stroke="#000" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path> 
                                <path opacity="1" d="M14 8H17" stroke="#000" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path> 
                                <path d="M21 11.5C21 16.75 16.75 21 11.5 21C6.25 21 2 16.75 2 11.5C2 6.25 6.25 2 11.5 2" stroke="#000" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path> 
                                <path opacity="1" d="M22 22L20 20" stroke="#000" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"></path> 
                            </g>
                        </svg>
                    </button>
                </div>
            </form>
                    
            <!-- Favorite button -->
            <a href="wishlist.php" class="nav__fav">
                <i class="ri-heart-line"></i>
                <?php if ($wishlistQty > 0): ?>
                    <span class="badge"><sub><?= $wishlistQty ?></sub></span>
                <?php endif; ?>
            </a>

            <!-- Cart button -->
            <div class="cart_icon" onclick="toggleCart()">
                <a href="cart.php">
                    <i class="ri-shopping-bag-line nav__fav"></i>
                    <?php if ($cartQty > 0): ?>
                        <span class="badge"><sub><?= $cartQty ?></sub></span>
                    <?php endif; ?>
                </a>
            </div>

            <!-- Login/Profile button -->
            <?php if (isset($_SESSION['user']) && isset($_SESSION['user']['username'])): ?>
                <!-- Display user dropdown with profile image if logged in -->
                <div class="profile-dropdown">
                    <img src="<?php echo htmlspecialchars($profile_image); ?>" 
                         class="nav__profile-img" 
                         id="login-btn" 
                         alt="Profile"
                         onerror="this.src='default_profile.png'">
                    <div class="profile-dropdown-content" id="dropdownContent">
                        <h3><?= htmlspecialchars($_SESSION['user']['username']) ?></h3>
                        <a href="user_profile.php" class="dropdown-item">
                            <img src="images/user (2).png" style="width:30px; height:30px; margin-right:15px;">
                            Profile
                        </a>
                        <a href="orderHistory.php" class="dropdown-item">
                            <img src="images/file.png" style="width:30px; height:30px; margin-right:15px;">
                            Order History
                        </a>
                       
                        <a href="../admin dashboard/logout.php" class="dropdown-item">
                            <img src="images/logout.png" style="width:30px; height:30px; margin-right:15px;">
                            Sign Out
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <!-- Display login link if not logged in -->
                <a href="../admin dashboard/login.php">
                    <i class="ri-user-line nav__login" id="login-btn"></i>
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<style>
    .nav__profile-img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        cursor: pointer;
        object-fit: cover;
    }
   
    
    /* Style for the badge */
    .nav__fav {
        position: relative;
        display: inline-flex;
        align-items: center;
        text-decoration: none;
        color: #333;
    }

    .nav__fav .badge {
        position: absolute;
        top: -10px;
        right: -10px;
        background-color: #ff4444;
        color: white;
        border-radius: 50%;
        padding: 2px 6px;
        font-size: 12px;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const loginBtn = document.getElementById('login-btn');
        const dropdownContent = document.getElementById('dropdownContent');
        
        if (loginBtn && dropdownContent) {
            loginBtn.addEventListener('click', function(e) {
                e.preventDefault();
                dropdownContent.style.display = dropdownContent.style.display === 'block' ? 'none' : 'block';
            });
            
            // Close dropdown when clicking outside
            document.addEventListener('click', function(event) {
                if (!event.target.closest('.profile-dropdown')) {
                    dropdownContent.style.display = 'none';
                }
            });
        }
    });
</script>