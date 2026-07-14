<?php 
include 'header.php';
include 'sidebar.php';
include 'connect.php';

// Get product ID from URL
$id = $_GET['id'] ?? '';

// Fetch product details from product_info including specifications
$stmt = $pdo->prepare("SELECT * FROM product_info WHERE product_id = :id");
$stmt->execute([':id' => $id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch all available colors from color_table
$stmt = $pdo->query("SELECT color_id, color_name FROM color_table ORDER BY color_name");
$all_colors = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch existing colors, images, and stock from product_colors
$stmt = $pdo->prepare("
    SELECT pc.color_id, pc.color_image1, pc.color_image2, pc.color_image3, pc.color_image4, pc.stock, ct.color_name 
    FROM product_colors pc 
    JOIN color_table ct ON pc.color_id = ct.color_id 
    WHERE pc.product_id = :id
");
$stmt->execute([':id' => $id]);
$existing_colors = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle form submission
if (isset($_POST['submit'])) {
    try {
        $pdo->beginTransaction();
        
        $product_name = $_POST['pname'];
        $brand = $_POST['brand'];
        $category = $_POST['pcategory'];
        $gender = $_POST['gender'];
        $price = $_POST['price'];
        $description = $_POST['description'];
        $spec1 = $_POST['spec1'] ?? null;
        $spec2 = $_POST['spec2'] ?? null;
        $spec3 = $_POST['spec3'] ?? null;
        $spec4 = $_POST['spec4'] ?? null;
        $spec5 = $_POST['spec5'] ?? null;
        $spec6 = $_POST['spec6'] ?? null;

        // Update product_info with specifications
        $sql = "UPDATE product_info 
                SET product_name = :product_name, 
                    brand = :brand, 
                    category = :category, 
                    gender = :gender, 
                    price = :price,
                    description = :description,
                    spec1 = :spec1,
                    spec2 = :spec2,
                    spec3 = :spec3,
                    spec4 = :spec4,
                    spec5 = :spec5,
                    spec6 = :spec6
                WHERE product_id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':product_name' => $product_name,
            ':brand' => $brand,
            ':category' => $category,
            ':gender' => $gender,
            ':price' => $price,
            ':description' => $description,
            ':spec1' => $spec1,
            ':spec2' => $spec2,
            ':spec3' => $spec3,
            ':spec4' => $spec4,
            ':spec5' => $spec5,
            ':spec6' => $spec6,
            ':id' => $id
        ]);

        // Rest of your existing code for handling colors...
        // [Keep all the existing color handling code unchanged]
        
        $pdo->commit();
        echo "<script>window.location.href='product_table.php';</script>";
        exit;
        
    } catch (PDOException $e) {
        $pdo->rollBack();
        die("Database error: " . $e->getMessage());
    } catch (Exception $e) {
        $pdo->rollBack();
        die("Error: " . $e->getMessage());
    }
}
?>

<body>
<main>
    <h1>Edit Product</h1>
    <div class="form">
        <form method="post" action="" enctype="multipart/form-data">
            <input type="hidden" name="pid" value="<?= htmlspecialchars($product['product_id']) ?>">
            <div class="form-columns">
                <div class="form-column">
                    <div class="mb-3">
                        <label for="product_name" class="form-label">Name</label>
                        <input type="text" name="pname" class="form-control" id="product_name" value="<?= htmlspecialchars($product['product_name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="brand" class="form-label">Brand</label>
                        <input type="text" name="brand" class="form-control" id="brand" value="<?= htmlspecialchars($product['brand']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="category" class="form-label">Category</label>
                        <input type="text" name="pcategory" class="form-control" id="category" value="<?= htmlspecialchars($product['category']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">Price</label>
                        <input type="number" step="0.01" name="price" class="form-control" id="price" value="<?= htmlspecialchars($product['price']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="gender" class="form-label">Gender</label>
                        <input type="text" name="gender" class="form-control" id="gender" value="<?= htmlspecialchars($product['gender']) ?>" required>
                    </div>
                </div>
                <div class="form-column">
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label><br>
                        <textarea name="description" class="description" id="description" rows="5" required><?= htmlspecialchars($product['description']) ?></textarea>
                    </div>
                    
                    <!-- Specifications Section -->
                    <div class="mb-3">
                        <label class="form-label">Specifications</label>
                        <div class="spec-grid">
                            <div class="spec-row">
                                <div class="spec-col">
                                    <input type="text" name="spec1" class="form-control" placeholder="Specification 1" value="<?= htmlspecialchars($product['spec1'] ?? '') ?>">
                                </div>
                                <div class="spec-col">
                                    <input type="text" name="spec2" class="form-control" placeholder="Specification 2" value="<?= htmlspecialchars($product['spec2'] ?? '') ?>">
                                </div>
                            </div>
                            <div class="spec-row">
                                <div class="spec-col">
                                    <input type="text" name="spec3" class="form-control" placeholder="Specification 3" value="<?= htmlspecialchars($product['spec3'] ?? '') ?>">
                                </div>
                                <div class="spec-col">
                                    <input type="text" name="spec4" class="form-control" placeholder="Specification 4" value="<?= htmlspecialchars($product['spec4'] ?? '') ?>">
                                </div>
                            </div>
                            <div class="spec-row">
                                <div class="spec-col">
                                    <input type="text" name="spec5" class="form-control" placeholder="Specification 5" value="<?= htmlspecialchars($product['spec5'] ?? '') ?>">
                                </div>
                                <div class="spec-col">
                                    <input type="text" name="spec6" class="form-control" placeholder="Specification 6" value="<?= htmlspecialchars($product['spec6'] ?? '') ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- [Rest of your existing HTML for color sections remains unchanged] -->
            
            <!-- Existing Color and Image Sections -->
            <div id="existing-color-sections">
                <?php foreach ($existing_colors as $color): ?>
                    <div class="color-section">
                        <div class="mb-3">
                            <label class="form-label">Color: <?= htmlspecialchars($color['color_name']) ?></label>
                            <input type="hidden" name="existing_colors[<?= $color['color_id'] ?>][color_id]" value="<?= $color['color_id'] ?>">
                        </div>
                        <div class="mb-3">
                            <label for="stock_<?= $color['color_id'] ?>" class="form-label">Stock</label>
                            <input type="number" name="existing_colors[<?= $color['color_id'] ?>][stock]" class="form-control" id="stock_<?= $color['color_id'] ?>" value="<?= $color['stock'] ?>" min="0" required>
                        </div>
                        <div class="image-container">
                            <?php for ($i = 1; $i <= 4; $i++): ?>
                                <?php if (!empty($color['color_image'.$i])): ?>
                                    <img src="data:image/jpeg;base64,<?= base64_encode($color['color_image'.$i]) ?>" alt="Image <?= $i ?>">
                                <?php endif; ?>
                            <?php endfor; ?>
                        </div>
                        <div class="file-inputs">
                            <?php for ($i = 1; $i <= 4; $i++): ?>
                                <div class="mb-3 file">
                                    <label for="img<?= $i ?>_<?= $color['color_id'] ?>" class="form-label">New Image <?= $i ?></label>
                                    <input type="file" name="existing_colors[<?= $color['color_id'] ?>][img<?= $i ?>]" class="imgform" id="img<?= $i ?>_<?= $color['color_id'] ?>">
                                </div>
                            <?php endfor; ?>
                        </div>
                        <button type="button" class="btn btn-danger remove-color" <?= count($existing_colors) <= 1 ? 'style="display:none;"' : '' ?>>Remove Color</button>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- New Color Sections -->
            <div id="new-color-sections"></div>
            
            <button type="button" id="add-color" class="btn btn-secondary">Add Another Color</button>
            <button type="submit" name="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</main>

<?php include 'right-section.php'; ?>

<style>
.form-columns {
    display: flex;
    gap: 20px;
}
.form-column {
    flex: 1;
}
.file-inputs {
    display: flex;
    gap: 10px;
    margin-top: 10px;
}
.file {
    flex: 1;
}
.color-section {
    margin-top: 1rem;
    border: solid 1px #ddd;
    padding: 5px;
    border-radius: 5px;
    position: relative;
}
#add-color {
    margin: 10px 0;
}
.image-container {
    margin-top: 15px;
    margin-left: 1.5rem;
    display: flex;
    gap: 10px;
    margin-bottom: 15px;
}
.image-container img {
    width: 80px;
    height: 80px;
    border: 1px solid #ddd;
    border-radius: 4px;
}
.remove-color {
    font-size: 10px;
    margin-top: 10px;
}
.image-container img:hover {
    box-shadow: 0 0 5px rgba(0, 0, 0, 0.3);
}
/* Specifications Grid Styles */
.spec-grid {
    display: flex;
    flex-direction: column;
    gap: 10px;
    width: 100%;
}
.spec-row {
    display: flex;
    gap: 10px;
    width: 100%;
}
.spec-col {
    flex: 1;
    width: 100%;
}
.spec-col input {
    width: 100%;
}
</style>

<!-- [Rest of your JavaScript remains unchanged] -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    let newColorIndex = 0;
    const allColors = <?= json_encode($all_colors) ?>;
    const existingColorIds = <?= json_encode(array_column($existing_colors, 'color_id')) ?>;
    
    // Add new color section
    document.getElementById('add-color').addEventListener('click', function() {
        const colorSections = document.getElementById('new-color-sections');
        const newSection = document.createElement('div');
        newSection.className = 'color-section';
        
        // Filter out colors already used
        const availableColors = allColors.filter(color => !existingColorIds.includes(color.color_id));
        
        let colorOptions = '<option value="">-- Select Color --</option>';
        availableColors.forEach(color => {
            colorOptions += `<option value="${color.color_id}">${color.color_name}</option>`;
        });
        
        newSection.innerHTML = `
            <div class="mb-3">
                <label class="form-label">Color</label>
                <select name="new_colors[${newColorIndex}][color_id]" class="form-control" required>
                    ${colorOptions}
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Stock</label>
                <input type="number" name="new_colors[${newColorIndex}][stock]" class="form-control" min="0" required>
            </div>
            <div class="file-inputs">
                ${Array.from({length: 4}, (_, i) => `
                <div class="mb-3 file">
                    <label class="form-label">Image ${i+1}</label>
                    <input type="file" name="new_colors[${newColorIndex}][img${i+1}]" class="imgform" required>
                </div>
                `).join('')}
            </div>
            <button type="button" class="btn btn-danger remove-color">Remove Color</button>
        `;
        
        colorSections.appendChild(newSection);
        newColorIndex++;
        updateRemoveButtons();
    });

    // Remove color section
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-color')) {
            const section = e.target.closest('.color-section');
            if (section.parentElement.id === 'existing-color-sections' && 
                document.querySelectorAll('#existing-color-sections .color-section').length <= 1) {
                alert('You must keep at least one color option');
                return;
            }
            section.remove();
            updateRemoveButtons();
        }
    });

    function updateRemoveButtons() {
        const existingSections = document.querySelectorAll('#existing-color-sections .color-section');
        existingSections.forEach(section => {
            const removeButton = section.querySelector('.remove-color');
            removeButton.style.display = existingSections.length > 1 ? 'block' : 'none';
        });
    }

    updateRemoveButtons();
});
</script>

<script src="js/index.js"></script>
</body>