<?php include("header.php"); ?>
<?php include("sidebar.php"); ?>
<?php include("utils.php"); // Include the utility file ?>

<?php
include("connect.php");

// Fetch messages (new orders and new user registrations)
$messages_query = "
    SELECT 
        'New Order' AS type, 
        order_id AS id, 
        order_name AS name, 
        created_at AS timestamp,
        NULL AS p_image
    FROM orders 
    WHERE order_status = 'Pending' 
    UNION 
    SELECT 
        'New User' AS type, 
        uid AS id, 
        username AS name,
        created_at AS timestamp,
        p_image
    FROM userinfo 
    WHERE type = 'User' 
    ORDER BY timestamp DESC 
    LIMIT 10";
$messages_result = mysqli_query($conn, $messages_query);

// Check if query failed
if ($messages_result === false) {
    $error_message = "Query failed: " . mysqli_error($conn);
}

// Count total unread messages for sidebar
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
$message_count_result = mysqli_query($conn, $message_count_query);
$message_count = $message_count_result && mysqli_num_rows($message_count_result) > 0 
    ? mysqli_fetch_assoc($message_count_result)['total'] 
    : 0;
?>

<main>
    <h1>Messages</h1>

    <div class="m_recent-updates" style="margin-top: 2rem;">
        <h2>Recent Notifications</h2>
        <div class="m_updates">
            <?php if (isset($error_message)) { ?>
                <div class="update">
                    <div class="message">
                        <p><?php echo $error_message; ?></p>
                    </div>
                </div>
            <?php } elseif ($messages_result && mysqli_num_rows($messages_result) > 0) { ?>
                <?php while ($row = mysqli_fetch_assoc($messages_result)) { ?>
                    <div class="m_update">
                        <div class="m_profile-photo">
                            <?php
                            if ($row['type'] === 'New Order') {
                                $image_src = "../admin dashboard/images/email.png";
                            } else {
                                $image_src = !empty($row['p_image']) 
                                    ? "data:image/jpeg;base64," . base64_encode($row['p_image'])
                                    : "../admin dashboard/images/user (1).png";
                            }
                            ?>
                            <img src="<?php echo htmlspecialchars($image_src); ?>" alt="<?php echo $row['type']; ?>">
                        </div>
                        <div class="m_message">
                            <p>
                                <b><?php echo htmlspecialchars($row['name']); ?></b> 
                                <?php echo $row['type'] === 'New Order' ? 'placed a new order (ID: ' . $row['id'] . ').' : 'created a new account.'; ?>
                            </p>
                            <?php if ($row['timestamp']) { ?>
                                <small class="m_text-muted"><?php echo formatTimeAgo($row['timestamp']); ?></small>
                            <?php } else { ?>
                                <small class="m_text-muted">Time not available</small>
                            <?php } ?>
                            <!-- Delete Link -->
                        </div>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <div class="update">
                    <div class="message">
                        <p>No new messages available.</p>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</main>

<?php include("right-section.php"); ?>

<script src="js/index.js"></script>
</body>
</html>