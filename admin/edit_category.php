<?php
require_once '../config.php';
include 'includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: categories.php");
    exit();
}

$id = $_GET['id'];

// Handle Update
if (isset($_POST['update_category'])) {
    $name = trim($_POST['name']);
    if (!empty($name)) {
        $stmt = $conn->prepare("UPDATE categories SET name = ? WHERE id = ?");
        $stmt->bind_param("si", $name, $id);
        if ($stmt->execute()) {
            header("Location: categories.php");
            exit();
        } else {
            $error = "Error updating category: " . $conn->error;
        }
    }
}

// Fetch Current Data
$stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$category = $stmt->get_result()->fetch_assoc();

if (!$category) {
    echo "Category not found.";
    include 'includes/footer.php';
    exit();
}
?>

<h2>Edit Category</h2>

<?php if (isset($error))
    echo "<p class='message error'>$error</p>"; ?>

<div class="form-container" style="max-width: 500px; margin: 20px auto;">
    <form action="" method="POST">
        <div class="form-group">
            <label>Category Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($category['name']); ?>" required>
        </div>
        <button type="submit" name="update_category" class="btn">Update Category</button>
        <a href="categories.php" class="btn" style="background: #6c757d;">Cancel</a>
    </form>
</div>

<?php include 'includes/footer.php'; ?>