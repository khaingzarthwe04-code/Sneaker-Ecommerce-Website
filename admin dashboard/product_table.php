<?php
include 'connect.php'; // Database connection
include 'data.php';    // Include the file with getProductInfo() function

$products = getProductInfo($pdo);
?>

<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>
<main>
    <h1>Dashboard</h1>
    <div class="recent-orders">
        <h2>Product Table</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Brand</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Image</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?= htmlspecialchars($product['product_id']) ?></td>
                        <td><?= htmlspecialchars($product['product_name']) ?></td>
                        <td><?= htmlspecialchars($product['brand']) ?></td>
                        <td><?= htmlspecialchars($product['category']) ?></td>
                        <td>$<?= number_format($product['price'], 2) ?></td>
                        <td style="text-align: center; vertical-align: middle;">
                            <?php if (!empty($product['image'])): ?>
                                <img src="data:image/jpeg;base64,<?= base64_encode($product['image']) ?>" 
                                     alt="Product Image" 
                                     style="width: 90px; height: 90px; display: inline-block;">
                            <?php else: ?>
                                <span>No Image</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="product_edit.php?id=<?= htmlspecialchars($product['product_id']) ?>" class="btn btn-primary">Edit</a>
                            <a href="product_delete.php?id=<?= htmlspecialchars($product['product_id']) ?>" class="btn btn-danger">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="8">No products found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <a href="#">Show All</a> <!-- Optional link, can be implemented later -->
    </div>
</main>

<?php include 'right-section.php'; ?>
<script src="js/index.js"></script>