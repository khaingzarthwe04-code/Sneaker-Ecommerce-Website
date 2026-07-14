<?php 
include 'header.php'; 
include 'sidebar.php'; 
include 'connect.php'; // Include the database connection

// Fetch available colors from color_table
$stmt = $pdo->query("SELECT color_name FROM color_table ORDER BY color_name");
$colors = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Fetch available sizes from sizes table
$stmt = $pdo->query("SELECT size_id, size_value FROM sizes ORDER BY size_value");
$sizes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main>
    <h1>Dashboard</h1>
    <div class="form">
        <form method="post" action="product_insert.php" enctype="multipart/form-data">
            <div class="form-columns">
                <div class="form-column">
                    <div class="mb-3">
                        <label for="product_name" class="form-label">Name</label>
                        <input type="text" name="pname" class="form-control" id="product_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="brand" class="form-label">Brand</label>
                        <input type="text" name="brand" class="form-control" id="brand" required>
                    </div>
                    <div class="mb-3">
                        <label for="category" class="form-label">Category</label>
                        <input type="text" name="pcategory" class="form-control" id="category" required>
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">Price</label>
                        <input type="number" step="0.01" name="price" class="form-control" id="price" value="<?= htmlspecialchars($product['price']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="gender" class="form-label">Gender</label>
                        <input type="text" name="gender" class="form-control" id="gender" required>
                    </div>
                </div>
                <div class="form-column">
                <div class="mb-3">
                        <label for="description" class="form-label">Description</label><br>
                        <textarea name="description" class="description" id="description" rows="5" required></textarea>
                    </div>
                    
                    <!-- Specifications Section -->
                    <div class="mb-3">
                        <label class="form-label">Specifications</label>
                        <div class="spec-grid">
                            <div class="spec-row">
                                <div class="spec-col">
                                    <input type="text" name="spec1" class="form-control" placeholder="Specification 1">
                                </div>
                                <div class="spec-col">
                                    <input type="text" name="spec2" class="form-control" placeholder="Specification 2">
                                </div>
                            </div>
                            <div class="spec-row">
                                <div class="spec-col">
                                    <input type="text" name="spec3" class="form-control" placeholder="Specification 3">
                                </div>
                                <div class="spec-col">
                                    <input type="text" name="spec4" class="form-control" placeholder="Specification 4">
                                </div>
                            </div>
                            <div class="spec-row">
                                <div class="spec-col">
                                    <input type="text" name="spec5" class="form-control" placeholder="Specification 5">
                                </div>
                                <div class="spec-col">
                                    <input type="text" name="spec6" class="form-control" placeholder="Specification 6">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Color Sections -->
            <div id="color-sections">
                <div class="color-section">
                    <div class="mb-3">
                        <label for="color_0" class="form-label">Color</label>
                        <select name="colors[0][color_name]" class="form-control" id="color_0" required>
                            <option value="">--- Select Color ---</option>
                            <?php foreach ($colors as $color): ?>
                                <option value="<?= htmlspecialchars($color) ?>"><?= htmlspecialchars($color) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="stock_0" class="form-label">Stock</label>
                        <input type="number" name="colors[0][stock]" class="form-control" id="stock_0" min="0" required>
                    </div>
                    
                    <div class="file-inputs">
                        <div class="mb-3 file">
                            <label for="img1_0" class="form-label">Image 1</label>
                            <input type="file" name="colors[0][img1]" class="imgform" id="img1_0" required>
                        </div>
                        <div class="mb-3 file">
                            <label for="img2_0" class="form-label">Image 2</label>
                            <input type="file" name="colors[0][img2]" class="imgform" id="img2_0" required>
                        </div>
                        <div class="mb-3 file">
                            <label for="img3_0" class="form-label">Image 3</label>
                            <input type="file" name="colors[0][img3]" class="imgform" id="img3_0" required>
                        </div>
                        <div class="mb-3 file">
                            <label for="img4_0" class="form-label">Image 4</label>
                            <input type="file" name="colors[0][img4]" class="imgform" id="img4_0" required>
                        </div>
                    </div>
                    <button type="button" class="btn btn-danger remove-color" style="display: none;">Remove Color</button>
                </div>
            </div>
            <button type="button" id="add-color" class="btn btn-secondary">Add Another Color</button>

            <button type="submit" name="submit" class="btn btn-primary">Create</button>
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
    border: 1px solid #ddd;
    padding: 10px;
    margin-bottom: 10px;
    border-radius: 5px;
}
#add-color {
    margin: 10px 0;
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    let colorIndex = 1; // Start at 1 since 0 is the initial section

    // Add new color section
    document.getElementById('add-color').addEventListener('click', function() {
        const colorSections = document.getElementById('color-sections');
        const newSection = document.createElement('div');
        newSection.className = 'color-section';
        newSection.innerHTML = `
            <div class="mb-3">
                <label for="color_${colorIndex}" class="form-label">Color</label>
                <select name="colors[${colorIndex}][color_name]" class="form-control" id="color_${colorIndex}" required>
                    <option value="">-- Select Color --</option>
                    <?php foreach ($colors as $color): ?>
                        <option value="<?= htmlspecialchars($color) ?>"><?= htmlspecialchars($color) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="stock_${colorIndex}" class="form-label">Stock</label>
                <input type="number" name="colors[${colorIndex}][stock]" class="form-control" id="stock_${colorIndex}" min="0" required>
            </div>
            <div class="file-inputs">
                <div class="mb-3 file">
                    <label for="img1_${colorIndex}" class="form-label">Image 1</label>
                    <input type="file" name="colors[${colorIndex}][img1]" class="imgform" id="img1_${colorIndex}" required>
                </div>
                <div class="mb-3 file">
                    <label for="img2_${colorIndex}" class="form-label">Image 2</label>
                    <input type="file" name="colors[${colorIndex}][img2]" class="imgform" id="img2_${colorIndex}" required>
                </div>
                <div class="mb-3 file">
                    <label for="img3_${colorIndex}" class="form-label">Image 3</label>
                    <input type="file" name="colors[${colorIndex}][img3]" class="imgform" id="img3_${colorIndex}" required>
                </div>
                <div class="mb-3 file">
                    <label for="img4_${colorIndex}" class="form-label">Image 4</label>
                    <input type="file" name="colors[${colorIndex}][img4]" class="imgform" id="img4_${colorIndex}" required>
                </div>
            </div>
            <button type="button" class="btn btn-danger remove-color">Remove Color</button>
        `;
        colorSections.appendChild(newSection);
        colorIndex++;
        updateRemoveButtons();
    });

    // Remove color section
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-color')) {
            e.target.parentElement.remove();
            updateRemoveButtons();
        }
    });

    // Update visibility of remove buttons
    function updateRemoveButtons() {
        const sections = document.querySelectorAll('.color-section');
        sections.forEach((section, index) => {
            const removeButton = section.querySelector('.remove-color');
            if (sections.length > 1) {
                removeButton.style.display = 'block';
            } else {
                removeButton.style.display = 'none';
            }
        });
    }

    // Initial call to set button visibility
    updateRemoveButtons();
});
</script>

<script src="js/index.js"></script>