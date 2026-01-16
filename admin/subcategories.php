<?php
require_once '../config.php';
include 'includes/header.php';

// Handle Add Subcategory
if (isset($_POST['add_subcategory'])) {
    $category_id = $_POST['category_id'];
    $name = trim($_POST['name']);
    if (!empty($name) && !empty($category_id)) {
        $stmt = $conn->prepare("INSERT INTO subcategories (category_id, name) VALUES (?, ?)");
        $stmt->bind_param("is", $category_id, $name);
        if ($stmt->execute()) {
            $success = "Subcategory added successfully.";
        } else {
            $error = "Error adding subcategory: " . $conn->error;
        }
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM subcategories WHERE id = $id");
    header("Location: subcategories.php");
    exit();
}

$categories = $conn->query("SELECT * FROM categories");
$subcategories = $conn->query("SELECT s.*, c.name as category_name FROM subcategories s JOIN categories c ON s.category_id = c.id");
?>

<h2>Manage Subcategories</h2>

<?php if (isset($success))
    echo "<p class='message success'>$success</p>"; ?>
<?php if (isset($error))
    echo "<p class='message error'>$error</p>"; ?>

<div class="form-container" style="max-width: 100%; margin: 10px 0;">
    <form action="" method="POST" style="display: flex; gap: 10px;">
        <select name="category_id" required style="flex: 1;">
            <option value="">Select Category</option>
            <?php while ($cat = $categories->fetch_assoc()): ?>
                <option value="<?php echo $cat['id']; ?>">
                    <?php echo htmlspecialchars($cat['name']); ?>
                </option>
            <?php endwhile; ?>
        </select>
        <input type="text" name="name" placeholder="Subcategory Name" required style="flex: 1;">
        <button type="submit" name="add_subcategory" class="btn">Add Subcategory</button>
    </form>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Category</th>
            <th>Subcategory Name</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $subcategories->fetch_assoc()): ?>
            <tr>
                <td>
                    <?php echo $row['id']; ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($row['category_name']); ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($row['name']); ?>
                </td>
                <td>
                    <a href="edit_subcategory.php?id=<?php echo $row['id']; ?>" class="btn"
                        style="background: #ffc107; color: #000; margin-right: 5px;">Edit</a>
                    <a href="subcategories.php?delete=<?php echo $row['id']; ?>" class="btn" style="background: #dc3545;"
                        onclick="return confirm('Are you sure?');">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include 'includes/footer.php'; ?>