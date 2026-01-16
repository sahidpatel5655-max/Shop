<?php
require_once '../config.php';
include 'includes/header.php';

// Handle Add Category
if (isset($_POST['add_category'])) {
    $name = trim($_POST['name']);
    if (!empty($name)) {
        $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
        $stmt->bind_param("s", $name);
        if ($stmt->execute()) {
            $success = "Category added successfully.";
        } else {
            $error = "Error adding category: " . $conn->error;
        }
    }
}

// Handle Delete Category
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM categories WHERE id = $id");
    header("Location: categories.php");
    exit();
}

$categories = $conn->query("SELECT * FROM categories");
?>

<h2>Manage Categories</h2>

<?php if (isset($success))
    echo "<p class='message success'>$success</p>"; ?>
<?php if (isset($error))
    echo "<p class='message error'>$error</p>"; ?>

<div class="form-container" style="max-width: 100%; margin: 10px 0;">
    <form action="" method="POST" style="display: flex; gap: 10px;">
        <input type="text" name="name" placeholder="New Category Name" required style="flex: 1;">
        <button type="submit" name="add_category" class="btn">Add Category</button>
    </form>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $categories->fetch_assoc()): ?>
            <tr>
                <td>
                    <?php echo $row['id']; ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($row['name']); ?>
                </td>
                <td>
                    <a href="edit_category.php?id=<?php echo $row['id']; ?>" class="btn"
                        style="background: #ffc107; color: #000; margin-right: 5px;">Edit</a>
                    <a href="categories.php?delete=<?php echo $row['id']; ?>" class="btn" style="background: #dc3545;"
                        onclick="return confirm('Are you sure?');">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include 'includes/footer.php'; ?>