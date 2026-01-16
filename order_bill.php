<?php
require_once 'config.php';
session_start();

if (!isset($_GET['id'])) {
    die("Order ID missing.");
}

$order_id = $_GET['id'];

// Check Authorization: User can only view their own, Admin can view all
if (isset($_SESSION['admin_id'])) {
    // Admin access allowed
} elseif (isset($_SESSION['user_id'])) {
    // Check if order belongs to user
    $check = $conn->prepare("SELECT id FROM orders WHERE id = ? AND user_id = ?");
    $check->bind_param("ii", $order_id, $_SESSION['user_id']);
    $check->execute();
    if ($check->get_result()->num_rows === 0) {
        die("Unauthorized access to this order.");
    }
} else {
    die("Please login.");
}

// Fetch Order Details
$stmt = $conn->prepare("SELECT o.*, u.name, u.email, u.phone, u.address FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

// Fetch Items
$stmt = $conn->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$items = $stmt->get_result();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #
        <?php echo $order['id']; ?>
    </title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }

        .invoice-box {
            max-width: 800px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #eee;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }

        .logo {
            font-size: 2rem;
            font-weight: bold;
            color: #ff5722;
        }

        .company-info {
            text-align: right;
        }

        .details {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th,
        table td {
            padding: 10px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        table th {
            background: #ff5722;
            color: #fff;
        }

        .total {
            text-align: right;
            margin-top: 20px;
            font-size: 1.5rem;
            font-weight: bold;
        }

        .btn {
            display: inline-block;
            background: #333;
            color: #fff;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            cursor: pointer;
            border: none;
        }

        @media print {
            .btn {
                display: none;
            }

            body {
                background: #fff;
            }

            .invoice-box {
                box-shadow: none;
                border: none;
            }
        }
    </style>
</head>

<body>

    <div style="text-align: center; margin-bottom: 20px;">
        <button onclick="window.print()" class="btn">Download/Print Bill</button>
    </div>

    <div class="invoice-box">
        <div class="header">
            <div class="logo">SportsShop</div>
            <div class="company-info">
                <p>123 Sports Street</p>
                <p>Stadium City, SC 40001</p>
                <p>support@sportsshop.com</p>
            </div>
        </div>

        <div class="details">
            <div>
                <h3>Bill To:</h3>
                <p><strong>
                        <?php echo htmlspecialchars($order['name']); ?>
                    </strong></p>
                <p>
                    <?php echo htmlspecialchars($order['address']); ?>
                </p>
                <p>
                    <?php echo htmlspecialchars($order['phone']); ?>
                </p>
                <p>
                    <?php echo htmlspecialchars($order['email']); ?>
                </p>
            </div>
            <div style="text-align: right;">
                <h3>Order Info:</h3>
                <p><strong>Order ID:</strong> #
                    <?php echo $order['id']; ?>
                </p>
                <p><strong>Date:</strong>
                    <?php echo $order['created_at']; ?>
                </p>
                <p><strong>Status:</strong>
                    <?php echo $order['status']; ?>
                </p>
                <p><strong>Payment:</strong>
                    <?php echo $order['payment_method']; ?>
                </p>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($item = $items->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <?php echo htmlspecialchars($item['name']); ?>
                        </td>
                        <td>₹
                            <?php echo $item['price']; ?>
                        </td>
                        <td>
                            <?php echo $item['quantity']; ?>
                        </td>
                        <td>₹
                            <?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div class="total">
            Total: ₹
            <?php echo number_format($order['total_amount'], 2); ?>
        </div>
    </div>

</body>

</html>