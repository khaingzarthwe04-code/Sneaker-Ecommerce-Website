<aside>
    <div class="top">
        <div class="logo">
            
            <h1>Kick <span class="danger"> Co </span></h1>
        </div>
        <div class="close" id="close-btn">
            <span class="material-icons-sharp">close</span>
        </div>
    </div>
    <div class="sidebar">
        <a href="index.php">
            <span class="material-icons-sharp">grid_view</span>
            <h3>Dashboard</h3>
        </a>
        <a href="user_table.php">
            <span class="material-icons-sharp">person</span>
            <h3>Users</h3>
        </a>
        <a href="product_table.php">
            <span class="material-icons-sharp">inventory_2</span>
            <h3>Products</h3>
        </a>
        <a href="product_create.php">
            <span class="material-icons-sharp">add_box</span>
            <h3>Add Product</h3>
        </a>
        <a href="order_table.php">
            <span class="material-icons-sharp">list_alt</span>
            <h3>Orders</h3>
        </a>
        <a href="profile.php">
            <span class="material-icons-sharp">account_circle</span>
            <h3>User Profile</h3>
        </a>
        <a href="message.php" class="active">
            <span class="material-icons-sharp">email</span>
            <h3>Messages</h3>
            <?php
            $conn = new mysqli("127.0.0.1", "root", "", "kickco_db");
            if (!$conn->connect_error) {
                $message_count_query = "
                    SELECT COUNT(*) as total 
                    FROM (
                        SELECT order_id 
                        FROM orders 
                        WHERE order_status = 'Pending' 
                        UNION 
                        SELECT uid 
                        FROM userinfo 
                        WHERE type = 'User' 
                    ) AS combined";
                $message_count_result = $conn->query($message_count_query);
                $message_count = $message_count_result && $message_count_result->num_rows > 0 
                    ? $message_count_result->fetch_assoc()['total'] 
                    : 0;
                if ($message_count > 0) {
                    echo '<span class="message-count">' . $message_count . '</span>';
                }
            }
            ?>
        </a>
        <a href="logout.php">
            <span class="material-icons-sharp">logout</span>
            <h3>Logout</h3>
        </a>
    </div>   
</aside>