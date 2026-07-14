<?php
// Include database connection and data fetching functions
include 'connect.php'; // Ensure this file contains your PDO connection setup
include 'data.php'; // Ensure this file contains the getOrders function

// Fetch orders from the database
$orders = getOrders($pdo); // Use $pdo as your PDO connection variable
?>

<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<main>
    <h1>Dashboard</h1>
    <div class="recent-orders">
        <h2>Order Information</h2>
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Order Name</th>
                    <th>Address</th>
                    <th>Phone No</th>
                    <th>Total Amount</th>
                    <th>Total Items</th>
                    <th>Payment Method</th>
                    <th>Status</th>
                    <th>Change Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($orders)): ?>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($order['order_id']); ?></td>
                            <td><?php echo htmlspecialchars($order['order_name']); ?></td>
                            <td><?php echo htmlspecialchars($order['order_address']); ?></td>
                            <td><?php echo htmlspecialchars($order['phone_no']); ?></td>
                            <td><?php echo htmlspecialchars($order['total_amount']); ?></td>
                            <td><?php echo htmlspecialchars($order['total_items']); ?></td>
                            <td><?php echo htmlspecialchars($order['payment']); ?></td>
                            <td><?php echo htmlspecialchars($order['order_status']); ?></td>
                            <td>
                            <form method="POST" action="order_status_change.php" style="display:inline; ">
                                    <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                                    <select name="order_status"  onchange="this.form.submit()">
                                        <option value="Pending" <?php echo $order['order_status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="Confirmed" <?php echo $order['order_status'] === 'Confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                    </select>
                                </form>
                            </td>
                            <td>
                                
                                <a href="order_delete.php?id=<?php echo $order['order_id']; ?>">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10">No orders found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <a href="#">Show All</a>
    </div>
</main>

<!-- =========END OF MAIN========= -->
<?php include 'right-section.php'; ?>

<script src="js/index.js"></script>