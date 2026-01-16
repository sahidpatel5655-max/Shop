<?php
require_once '../config.php';
include 'includes/header.php';

// Fetch stats
$users_count = $conn->query("SELECT count(*) FROM users")->fetch_row()[0];
$products_count = $conn->query("SELECT count(*) FROM products")->fetch_row()[0];
$orders_count = $conn->query("SELECT count(*) FROM orders")->fetch_row()[0];
$pending_orders = $conn->query("SELECT count(*) FROM orders WHERE status = 'Pending'")->fetch_row()[0];
$paid_orders = $conn->query("SELECT count(*) FROM orders WHERE status = 'Paid'")->fetch_row()[0];
?>

<h3>Dashboard Overview</h3>
<div class="card-grid">
    <div class="card">
        <h3>
            <?php echo $users_count; ?>
        </h3>
        <p>Total Users</p>
    </div>
    <div class="card">
        <h3>
            <?php echo $products_count; ?>
        </h3>
        <p>Total Products</p>
    </div>
    <div class="card">
        <h3>
            <?php echo $orders_count; ?>
        </h3>
        <p>Total Orders</p>
    </div>
    <div class="card">
        <h3 style="color: #ffc107;">
            <?php echo $pending_orders; ?>
        </h3>
        <p>Pending Orders</p>
    </div>
    <div class="card">
        <h3 style="color: #28a745;">
            <?php echo $paid_orders; ?>
        </h3>
        <p>Paid/Completed Orders</p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>