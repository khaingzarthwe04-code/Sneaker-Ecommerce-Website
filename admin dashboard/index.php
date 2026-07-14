<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<?php
// Database connection
$conn = new mysqli("127.0.0.1", "root", "", "kickco_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get date filter from input (default to today)
$date_filter = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// Total Sales calculation
$total_sales_query = "SELECT SUM(total_amount) as total FROM orders WHERE DATE(created_at) = '$date_filter'";
$total_sales_result = $conn->query($total_sales_query);
$total_sales = $total_sales_result->fetch_assoc()['total'] ?? 0;

// Total Orders
$total_orders_query = "SELECT COUNT(*) as count FROM orders WHERE DATE(created_at) = '$date_filter'";
$total_orders_result = $conn->query($total_orders_query);
$total_orders = $total_orders_result->fetch_assoc()['count'] ?? 0;

// Total Items Sold
$total_items_query = "SELECT SUM(total_items) as items FROM orders WHERE DATE(created_at) = '$date_filter'";
$total_items_result = $conn->query($total_items_query);
$total_items = $total_items_result->fetch_assoc()['items'] ?? 0;

// Most Sold Brands (Bar Chart Data)
$most_sold_query = "
    SELECT p.brand, SUM(oi.quantity) as total_quantity
    FROM order_items oi
    JOIN product_info p ON oi.product_id = p.product_id
    WHERE DATE(oi.created_at) = '$date_filter'
    GROUP BY p.brand
    ORDER BY total_quantity DESC
    LIMIT 5";
$most_sold_result = $conn->query($most_sold_query);
$most_sold_brands = [];
$most_sold_quantities = [];
while ($row = $most_sold_result->fetch_assoc()) {
    $most_sold_brands[] = $row['brand'];
    $most_sold_quantities[] = $row['total_quantity'];
}

// Payment Methods (Pie Chart Data)
$payment_query = "
    SELECT payment, COUNT(*) as count
    FROM orders
    WHERE DATE(created_at) = '$date_filter'
    GROUP BY payment";
$payment_result = $conn->query($payment_query);
$payment_methods = [];
$payment_counts = [];
while ($row = $payment_result->fetch_assoc()) {
    $payment_methods[] = $row['payment'];
    $payment_counts[] = $row['count'];
}

// Top 10 Loyal Customers
$loyal_customers_query = "
    SELECT u.username, COUNT(o.order_id) as order_count, SUM(o.total_amount) as total_spent
    FROM orders o
    JOIN userinfo u ON o.user_id = u.uid
    GROUP BY u.uid, u.username
    ORDER BY order_count DESC, total_spent DESC
    LIMIT 10";
$loyal_customers_result = $conn->query($loyal_customers_query);

// Calculate percentages
$sales_target = 5000;
$orders_target = 10;
$items_target = 20;

$sales_percentage = $total_sales > 0 ? min(($total_sales / $sales_target) * 100, 100) : 0;
$orders_percentage = $total_orders > 0 ? min(($total_orders / $orders_target) * 100, 100) : 0;
$items_percentage = $total_items > 0 ? min(($total_items / $items_target) * 100, 100) : 0;
?>

<main>
    <h1>Dashboard</h1>

    <div class="date">
        <form method="GET">
            <input type="date" name="date" value="<?php echo $date_filter; ?>" onchange="this.form.submit()">
        </form>
    </div>

    <div class="insights">
        <div class="sales">
            <span class="material-icons-sharp">analytics</span>
            <div class="middle">
                <div class="left">
                    <h3>Total Sales</h3>
                    <h1>$<?php echo number_format($total_sales, 2); ?></h1>
                </div>
                <div class="progress">
                    <svg>
                        <circle cx='38' cy='38' r='36' style="stroke-dasharray: 226; stroke-dashoffset: <?php echo 226 - (226 * $sales_percentage / 100); ?>"></circle>
                    </svg>
                    <div class="number">
                        <p><?php echo round($sales_percentage); ?>%</p>
                    </div>
                </div>
            </div>
            <small class="text-muted">Selected Date</small>
        </div>

        <div class="expenses">
            <span class="material-icons-sharp">bar_chart</span>
            <h3>Most Sold Brands</h3>
            <canvas id="mostSoldChart" style="max-width: 300px; max-height: 200px; "></canvas>
            <small class="text-muted">Selected Date</small>
        </div>
        
        <div class="income">
        <span class="material-icons-sharp">pie_chart_outline</span>
            <h3>Payment Methods</h3>
            <canvas id="paymentChart" style="max-width: 200px; max-height: 200px; justify-self: center;"></canvas>
            <small class="text-muted">Selected Date</small>
        </div>
    </div>

    <div class="recent-orders">
            <h2>Top 10 Loyal Customers</h2>
            <table>
                <thead>
                    <tr>
                        <th>Customer Name</th>
                        <th>Order Count</th>
                        <th>Total Spent</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $loyal_customers_result->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['username']); ?></td>
                            <td><?php echo $row['order_count']; ?></td>
                            <td>$<?php echo number_format($row['total_spent'], 2); ?></td>
                            <td class="primary"><a href="customer_details.php?username=<?php echo urlencode($row['username']); ?>">Details</a></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
            <a href="#">Show All</a>
        </div>
    
</main>

<?php include 'right-section.php'; ?>

<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Bar Chart: Most Sold Brands
const mostSoldCtx = document.getElementById('mostSoldChart').getContext('2d');
const mostSoldChart = new Chart(mostSoldCtx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($most_sold_brands); ?>,
        datasets: [{
            label: 'Quantity Sold',
            data: <?php echo json_encode($most_sold_quantities); ?>,
            backgroundColor: 'rgba(115, 128, 236, 0.7)',
            borderColor: 'rgba(115, 128, 236, 1)',
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Quantity'
                }
            }
        },
        plugins: {
            legend: {
                display: false
            }
        }
    }
});

// Pie Chart: Payment Methods
const paymentCtx = document.getElementById('paymentChart').getContext('2d');
const paymentChart = new Chart(paymentCtx, {
    type: 'pie',
    data: {
        labels: <?php echo json_encode($payment_methods); ?>,
        datasets: [{
            data: <?php echo json_encode($payment_counts); ?>,
            backgroundColor: [
                'rgba(255, 119, 130, 0.7)',
                'rgba(65, 241, 182, 0.7)',
                'rgba(255, 187, 85, 0.7)',
                'rgba(115, 128, 236, 0.7)'
            ],
            borderColor: [
                'rgba(255, 119, 130, 1)',
                'rgba(65, 241, 182, 1)',
                'rgba(255, 187, 85, 1)',
                'rgba(115, 128, 236, 1)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
</script>

<script src="js/orders.js"></script>
<script src="js/index.js"></script>
</body>
</html>