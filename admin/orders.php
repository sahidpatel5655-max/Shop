<?php
require_once '../config.php';
include 'includes/header.php';

// Handle Status Update
if (isset($_GET['mark_paid'])) {
    $id = $_GET['mark_paid'];
    $conn->query("UPDATE orders SET status = 'Paid' WHERE id = $id");
    header("Location: orders.php");
    exit();
}

$orders = $conn->query("SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC");
?>

<h2>Manage Orders</h2>

<table>
    <thead>
        <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Amount</th>
            <th>Payment Method</th>
            <th>Status</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $orders->fetch_assoc()): ?>
            <tr>
                <td>#
                    <?php echo $row['id']; ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($row['user_name']); ?>
                </td>
                <td>₹
                    <?php echo $row['total_amount']; ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($row['payment_method']); ?>
                </td>
                <td>
                    <span
                        style="padding: 5px; border-radius: 3px; background: <?php echo $row['status'] == 'Paid' ? '#d4edda' : '#fff3cd'; ?>; color: <?php echo $row['status'] == 'Paid' ? '#155724' : '#856404'; ?>;">
                        <?php echo $row['status']; ?>
                    </span>
                </td>
                <td>
                    <?php echo $row['created_at']; ?>
                </td>
                <td>
                    <?php if ($row['status'] == 'Pending'): ?>
                        <a href="orders.php?mark_paid=<?php echo $row['id']; ?>" class="btn"
                            style="padding: 5px 10px; font-size: 0.8rem;">Mark as Paid</a>
                    <?php else: ?>
                        <button class="btn" style="background: #ccc; cursor: not-allowed; padding: 5px 10px; font-size: 0.8rem;"
                            disabled>Paid</button>
                    <?php endif; ?>
                    <a href="../order_bill.php?id=<?php echo $row['id']; ?>" class="btn" target="_blank"
                        style="background: #17a2b8; padding: 5px 10px; font-size: 0.8rem; margin-left: 5px;">Bill</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include 'includes/footer.php'; ?>