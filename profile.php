<?php
require_once 'config.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();
$orders = $conn->query("SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC");
?>

<div class="container">
    <h2 class="section-title">My Profile</h2>
    <div style="background: #fff; padding: 20px; border-radius: 5px; margin-bottom: 20px;">
        <p><strong>Name:</strong>
            <?php echo htmlspecialchars($user['name']); ?>
        </p>
        <p><strong>Email:</strong>
            <?php echo htmlspecialchars($user['email']); ?>
        </p>
        <p><strong>Phone:</strong>
            <?php echo htmlspecialchars($user['phone']); ?>
        </p>
        <p><strong>Address:</strong>
            <?php echo htmlspecialchars($user['address']); ?>
        </p>
    </div>

    <h3>My Orders</h3>
    <?php if ($orders->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Bill</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $orders->fetch_assoc()): ?>
                    <tr>
                        <td>#
                            <?php echo $row['id']; ?>
                        </td>
                        <td>
                            <?php echo $row['created_at']; ?>
                        </td>
                        <td>₹
                            <?php echo $row['total_amount']; ?>
                        </td>
                        <td>
                            <span
                                style="padding: 3px 8px; border-radius: 3px; background: <?php echo $row['status'] == 'Paid' ? '#d4edda' : '#fff3cd'; ?>; color: <?php echo $row['status'] == 'Paid' ? '#155724' : '#856404'; ?>;">
                                <?php echo $row['status']; ?>
                            </span>
                        </td>
                        <td>
                            <a href="order_bill.php?id=<?php echo $row['id']; ?>" class="btn" target="_blank"
                                style="padding: 3px 8px; font-size: 0.8rem;">Bill</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No orders found.</p>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>