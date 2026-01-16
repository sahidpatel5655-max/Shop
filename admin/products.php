<?php
require_once '../config.php';
include 'includes/header.php';

// Handle Add Product
if (isset($_POST['add_product'])) {
    $category_id = $_POST['category_id'];
    $subcategory_id = $_POST['subcategory_id'];
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];

    // Image Upload
    $image = $_FILES['image']['name'];
    $target = "../uploads/" . basename($image);

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $stmt = $conn->prepare("INSERT INTO products (category_id, subcategory_id, name, description, price, image) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iissss", $category_id, $subcategory_id, $name, $description, $price, $image);

        if ($stmt->execute()) {
            $success = "Product added successfully.";
        } else {
            $error = "Error adding product: " . $conn->error;
        }
    } else {
        $error = "Failed to upload image.";
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM products WHERE id = $id");
    header("Location: products.php");
    exit();
}

$categories = $conn->query("SELECT * FROM categories");
// Fetch all subcategories for JS
$sub_query = $conn->query("SELECT * FROM subcategories");
$all_subcats = [];
while ($row = $sub_query->fetch_assoc()) {
    $all_subcats[] = $row;
}
$products = $conn->query("SELECT p.*, c.name as cat_name, s.name as sub_name FROM products p JOIN categories c ON p.category_id = c.id LEFT JOIN subcategories s ON p.subcategory_id = s.id ORDER BY p.id DESC");
?>

<h2>Manage Products</h2>

<?php if (isset($success))
    echo "<p class='message success'>$success</p>"; ?>
<?php if (isset($error))
    echo "<p class='message error'>$error</p>"; ?>

<div class="form-container" style="max-width: 800px; margin: 20px auto;">
    <form action="" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" required>
        </div>
        <div class="form-group" style="display: flex; gap: 10px;">
            <div style="flex: 1;">
                <label>Category</label>
                <select name="category_id" id="category_id" required>
                    <option value="">Select Category</option>
                    <?php while ($cat = $categories->fetch_assoc()): ?>
                        <option value="<?php echo $cat['id']; ?>">
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div style="flex: 1;">
                <label>Subcategory</label>
                <select name="subcategory_id" id="subcategory_id" required>
                    <option value="">Select Subcategory</option>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label>Price</label>
            <input type="number" step="0.01" name="price" required>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="3"></textarea>
        </div>
        <div class="form-group">
            <label>Image</label>
            <input type="file" name="image" required>
        </div>
        <button type="submit" name="add_product" class="btn">Add Product</button>
    </form>
</div>

<table style="font-size: 0.9rem;">
    <thead>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $products->fetch_assoc()): ?>
            <tr>
                <td>
                    <?php echo $row['id']; ?>
                </td>
                <td><img src="../uploads/<?php echo $row['image']; ?>" width="50"></td>
                <td>
                    <?php echo htmlspecialchars($row['name']); ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($row['cat_name']); ?> >
                    <?php echo htmlspecialchars($row['sub_name']); ?>
                </td>
                <td>₹
                    <?php echo $row['price']; ?>
                </td>
                <td>
                    <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn"
                        style="background: #ffc107; padding: 5px 10px; font-size: 0.8rem; margin-right: 5px; color: #000;">Edit</a>
                    <a href="products.php?delete=<?php echo $row['id']; ?>" class="btn"
                        style="background: #dc3545; padding: 5px 10px; font-size: 0.8rem;"
                        onclick="return confirm('Delete this product?');">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<script>
    const subcats = <?php echo json_encode($all_subcats); ?>;
    const catSelect = document.getElementById('category_id');
    const subSelect = document.getElementById('subcategory_id');

    catSelect.addEventListener('change', function () {
        const catId = this.value;
        subSelect.innerHTML = '<option value="">Select Subcategory</option>';

        subcats.forEach(sub => {
            if (sub.category_id == catId) {
                const opt = document.createElement('option');
                opt.value = sub.id;
                opt.textContent = sub.name;
                subSelect.appendChild(opt);
            }
        });
    });
</script>

<?php include 'includes/footer.php'; ?>