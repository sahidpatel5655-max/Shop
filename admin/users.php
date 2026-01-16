<?php
require_once '../config.php';
include 'includes/header.php';

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM users WHERE id = $id");
    header("Location: users.php");
    exit();
}

$users = $conn->query("SELECT * FROM users");
?>

<h2>Manage Users</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Registered</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $users->fetch_assoc()): ?>
            <tr>
                <td>
                    <?php echo $row['id']; ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($row['name']); ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($row['email']); ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($row['phone']); ?>
                </td>
                <td>
                    <?php echo $row['created_at']; ?>
                </td>
                <td>
                    <a href="users.php?delete=<?php echo $row['id']; ?>" class="btn"
                        style="background: #dc3545; padding: 5px 10px;"
                        onclick="return confirm('Delete this user?');">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include 'includes/footer.php'; ?>