<?php
require_once '../config.php';
include 'includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: subcategories.php");
    exit();
}

$id = $_GET['id'];

// Handle Update
if (isset($_POST['update_subcategory'])) {
    $category_id = $_POST['category_id'];
    $name = trim($_POST['name']);

    if (!empty($name) && !empty($category_id)) {
        $stmt = $conn->prepare("UPDATE subcategories SET category_id = ?, name = ? WHERE id = ?");
        $stmt->bind_param("isi", $category_id, $name, $id);
        if ($stmt->execute()) {
            header("Location: subcategories.php");
            exit();
        } else {
            $error = "Error updating subcategory: " . $conn->error;
        }
    }
}

// Fetch Current Data
$stmt = $conn->prepare("SELECT * FROM subcategories WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$subcategory = $stmt->get_result()->fetch_assoc();

if (!$subcategory) {
    echo "Subcategory not found.";
    include 'includes/footer.php';
    exit();
}

$categories = $conn->query("SELECT * FROM categories");
?>

<h2>Edit Subcategory</h2>

<?php if (isset($error))
    echo "<p class='message error'>$error</p>"; ?>

<div class="form-container" style="max-width: 500px; margin: 20px auto;">
    <form action="" method="POST">
        <div class="form-group">
            <label>Category</label>
            <select name="category_id" required>
                <option value="">Select Category</option>
                <?php while ($cat = $categories->fetch_assoc()): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php echo ($cat['id'] == $subcategory['category_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat['name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Subcategory Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($subcategory['name']); ?>" required>
        </div>
        <button type="submit" name="update_subcategory" class="btn">Update Subcategory</button>
        <a href="subcategories.php" class="btn" style="background: #6c757d;">Cancel</a>
    </form>
</div>

<?php include 'includes/footer.php'; ?>