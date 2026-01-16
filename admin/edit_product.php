<?php
require_once '../config.php';
include 'includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: products.php");
    exit();
}

$id = $_GET['id'];

// Handle Update
if (isset($_POST['update_product'])) {
    $category_id = $_POST['category_id'];
    $subcategory_id = $_POST['subcategory_id'];
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];

    // Check if new image is uploaded
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $target = "../uploads/" . basename($image);
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $stmt = $conn->prepare("UPDATE products SET category_id=?, subcategory_id=?, name=?, description=?, price=?, image=? WHERE id=?");
            $stmt->bind_param("iissssi", $category_id, $subcategory_id, $name, $description, $price, $image, $id);
        } else {
            $error = "Failed to upload image.";
        }
    } else {
        // Update without image
        $stmt = $conn->prepare("UPDATE products SET category_id=?, subcategory_id=?, name=?, description=?, price=? WHERE id=?");
        $stmt->bind_param("iisssi", $category_id, $subcategory_id, $name, $description, $price, $id);
    }

    if (!isset($error)) {
        if ($stmt->execute()) {
            header("Location: products.php");
            exit();
        } else {
            $error = "Error updating product: " . $conn->error;
        }
    }
}

// Fetch Current Data
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    echo "Product not found.";
    include 'includes/footer.php';
    exit();
}

$categories = $conn->query("SELECT * FROM categories");
$subcats_query = $conn->query("SELECT * FROM subcategories");
$all_subcats = [];
while ($row = $subcats_query->fetch_assoc()) {
    $all_subcats[] = $row;
}
?>

<h2>Edit Product</h2>

<?php if (isset($error))
    echo "<p class='message error'>$error</p>"; ?>

<div class="form-container" style="max-width: 800px; margin: 20px auto;">
    <form action="" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
        </div>
        <div class="form-group" style="display: flex; gap: 10px;">
            <div style="flex: 1;">
                <label>Category</label>
                <select name="category_id" id="category_id" required>
                    <option value="">Select Category</option>
                    <?php while ($cat = $categories->fetch_assoc()): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo ($cat['id'] == $product['category_id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div style="flex: 1;">
                <label>Subcategory</label>
                <select name="subcategory_id" id="subcategory_id" required>
                    <option value="">Select Subcategory</option>
                    <!-- Populated by JS -->
                </select>
            </div>
        </div>
        <div class="form-group">
            <label>Price</label>
            <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="3"><?php echo htmlspecialchars($product['description']); ?></textarea>
        </div>
        <div class="form-group">
            <label>Image (Leave blank to keep current)</label>
            <input type="file" name="image">
            <p>Current: <img src="../uploads/<?php echo $product['image']; ?>" width="50"></p>
        </div>
        <button type="submit" name="update_product" class="btn">Update Product</button>
        <a href="products.php" class="btn" style="background: #6c757d;">Cancel</a>
    </form>
</div>

<script>
    const subcats = <?php echo json_encode($all_subcats); ?>;
    const currentSubId = <?php echo $product['subcategory_id'] ? $product['subcategory_id'] : 'null'; ?>;
    const catSelect = document.getElementById('category_id');
    const subSelect = document.getElementById('subcategory_id');

    function populateSubcats(catId, selectedId = null) {
        subSelect.innerHTML = '<option value="">Select Subcategory</option>';
        subcats.forEach(sub => {
            if (sub.category_id == catId) {
                const opt = document.createElement('option');
                opt.value = sub.id;
                opt.textContent = sub.name;
                if (sub.id == selectedId) opt.selected = true;
                subSelect.appendChild(opt);
            }
        });
    }

    // Initial populate
    populateSubcats(catSelect.value, currentSubId);

    catSelect.addEventListener('change', function () {
        populateSubcats(this.value);
    });
</script>

<?php include 'includes/footer.php'; ?>