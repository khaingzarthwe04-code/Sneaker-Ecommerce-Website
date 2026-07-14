<?php
require_once 'connect.php';
include 'utils.php'; // Include the utility file

date_default_timezone_set('UTC');

// Fetch Admin details
$admin_stmt = $pdo->prepare("SELECT username, p_image FROM userinfo WHERE type = 'Admin' LIMIT 4");
$admin_stmt->execute();
$admin = $admin_stmt->fetch(PDO::FETCH_ASSOC);
$admin_name = $admin ? htmlspecialchars($admin['username']) : 'Admin';
$admin_image = $admin['p_image'] ?? null;

// Recent Updates with user profile images (show all statuses)
$recent_updates_stmt = $pdo->prepare("
    SELECT o.order_name, o.created_at, u.p_image, o.order_status 
    FROM orders o 
    LEFT JOIN userinfo u ON o.user_id = u.uid 
    ORDER BY o.created_at DESC 
    LIMIT 3");
$recent_updates_stmt->execute();
$recent_updates_result = $recent_updates_stmt->fetchAll(PDO::FETCH_ASSOC);

// Sales Analytics
$date_filter = date('Y-m-d');
$yesterday = date('Y-m-d', strtotime('-1 day'));

// Total Orders Today
$total_orders_stmt = $pdo->prepare("SELECT COUNT(*) as count FROM orders WHERE DATE(created_at) = :date_filter");
$total_orders_stmt->execute(['date_filter' => $date_filter]);
$total_orders_today = $total_orders_stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;

// Total Orders Yesterday
$total_orders_yesterday_stmt = $pdo->prepare("SELECT COUNT(*) as count FROM orders WHERE DATE(created_at) = :yesterday");
$total_orders_yesterday_stmt->execute(['yesterday' => $yesterday]);
$total_orders_yesterday = $total_orders_yesterday_stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
$orders_change = ($total_orders_yesterday > 0) 
    ? (($total_orders_today - $total_orders_yesterday) / $total_orders_yesterday) * 100 
    : ($total_orders_today > 0 ? 100 : 0);

// New Customers Today
$new_customers_stmt = $pdo->prepare("SELECT COUNT(DISTINCT user_id) as count FROM orders WHERE DATE(created_at) = :date_filter");
$new_customers_stmt->execute(['date_filter' => $date_filter]);
$new_customers = $new_customers_stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;

// New Customers Yesterday
$new_customers_yesterday_stmt = $pdo->prepare("SELECT COUNT(DISTINCT user_id) as count FROM orders WHERE DATE(created_at) = :yesterday");
$new_customers_yesterday_stmt->execute(['yesterday' => $yesterday]);
$new_customers_yesterday = $new_customers_yesterday_stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
$customers_change = ($new_customers_yesterday > 0) 
    ? (($new_customers - $new_customers_yesterday) / $new_customers_yesterday) * 100 
    : ($new_customers > 0 ? 100 : 0);

// Total Items Sold Today
$total_items_stmt = $pdo->prepare("SELECT SUM(total_items) as items FROM orders WHERE DATE(created_at) = :date_filter");
$total_items_stmt->execute(['date_filter' => $date_filter]);
$total_items = $total_items_stmt->fetch(PDO::FETCH_ASSOC)['items'] ?? 0;

// Total Items Yesterday
$total_items_yesterday_stmt = $pdo->prepare("SELECT SUM(total_items) as items FROM orders WHERE DATE(created_at) = :yesterday");
$total_items_yesterday_stmt->execute(['yesterday' => $yesterday]);
$total_items_yesterday = $total_items_yesterday_stmt->fetch(PDO::FETCH_ASSOC)['items'] ?? 0;
$items_change = ($total_items_yesterday > 0) 
    ? (($total_items - $total_items_yesterday) / $total_items_yesterday) * 100 
    : ($total_items > 0 ? 100 : 0);
?>

<div class="right">
    <div class="top">
        <button id="menu-btn">
            <span class="material-icons-sharp">menu</span>
        </button>
        <div class="theme-toggler">
            <span class="material-icons-sharp active">light_mode</span>
            <span class="material-icons-sharp">dark_mode</span>
        </div>
        <div class="profile" onclick="toggleDropdown()">
            <div class="info">
                <p><b><?php echo $admin_name; ?></b></p>
                <small class="text-muted">Admin</small>
            </div>
            <div class="profile-photo">
                <?php if (!empty($admin_image)): ?>
                    <img src="data:image/jpeg;base64,<?php echo base64_encode($admin_image); ?>" alt="Admin Profile">
                <?php endif; ?>
            </div>
           
        </div>
    </div>

    <div class="recent-updates">
        <h2>Recent Updates</h2>
        <div class="updates">
            <?php foreach ($recent_updates_result as $row): ?>
                <div class="update">
                    <div class="profile-photo">
                        <?php if (!empty($row['p_image'])): ?>
                            <img src="data:image/jpeg;base64,<?php echo base64_encode($row['p_image']); ?>" alt="User Profile">
                        <?php else: ?>
                            <img src="images/default-profile.jpg" alt="Default Profile">
                        <?php endif; ?>
                    </div>
                    <div class="message">
                        <p><b><?php echo htmlspecialchars($row['order_name']); ?></b> 
                            <?php echo $row['order_status'] === 'Pending' ? 'placed a new order.' : 'order was confirmed.'; ?></p>
                        <small class="text-muted"><?php echo formatTimeAgo($row['created_at']); ?></small>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="sales-analytics">
        <h2>Sales Analytics</h2>
        <div class="item online">
            <div class="icon">
                <span class="material-icons-sharp">shopping_cart</span>
            </div>
            <div class="right">
                <div class="info">
                    <h3>TODAY'S ORDERS</h3>
                    <small class="text-muted">Last 24 Hours</small>
                </div>
                <h5 class="<?php echo $orders_change >= 0 ? 'success' : 'danger'; ?>">
                    <?php echo $orders_change >= 0 ? '+' : ''; ?><?php echo round($orders_change); ?>%
                </h5>
                <h3><?php echo $total_orders_today; ?></h3>
            </div>
        </div>
        <div class="item offline">
            <div class="icon">
                <span class="material-icons-sharp">local_mall</span>
            </div>
            <div class="right">
                <div class="info">
                    <h3>ITEMS SOLD</h3>
                    <small class="text-muted">Last 24 Hours</small>
                </div>
                <h5 class="<?php echo $items_change >= 0 ? 'success' : 'danger'; ?>">
                    <?php echo $items_change >= 0 ? '+' : ''; ?><?php echo round($items_change); ?>%
                </h5>
                <h3><?php echo $total_items; ?></h3>
            </div>
        </div>
        <div class="item customers">
            <div class="icon">
                <span class="material-icons-sharp">person</span>
            </div>
            <div class="right">
                <div class="info">
                    <h3>NEW CUSTOMERS</h3>
                    <small class="text-muted">Last 24 Hours</small>
                </div>
                <h5 class="<?php echo $customers_change >= 0 ? 'success' : 'danger'; ?>">
                    <?php echo $customers_change >= 0 ? '+' : ''; ?><?php echo round($customers_change); ?>%
                </h5>
                <h3><?php echo $new_customers; ?></h3>
            </div>
        </div>  
    </div>
</div>

<style>
    .profile {
        position: relative;
        cursor: pointer;
    }
    .dropdown-menu {
        display: none;
        position: absolute;
        top: 100%;
        right: 0;
        background: var(--color-white);
        border-radius: var(--border-radius-1);
        box-shadow: var(--box-shadow);
        min-width: 120px;
        z-index: 10;
    }
    .dropdown-menu a {
        display: block;
        padding: 0.5rem 1rem;
        color: var(--color-dark);
        transition: all 300ms ease;
    }
    .dropdown-menu a:hover {
        background: var(--color-light);
        color: var(--color-primary);
    }
    .dropdown-menu.show {
        display: block;
    }
</style>

<script>
    function toggleDropdown() {
        const dropdown = document.getElementById('profileDropdown');
        dropdown.classList.toggle('show');
    }
    document.addEventListener('click', function(event) {
        const profile = document.querySelector('.profile');
        const dropdown = document.getElementById('profileDropdown');
        if (!profile.contains(event.target)) {
            dropdown.classList.remove('show');
        }
    });
</script>