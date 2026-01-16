<?php
require_once 'config.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle Remove
if (isset($_GET['remove'])) {
    $cart_id = $_GET['remove'];
    $conn->query("DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id");
    header("Location: cart.php");
    exit();
}

// Handle Update Quantity
if (isset($_POST['update_qty'])) {
    $cart_id = $_POST['cart_id'];
    $quantity = $_POST['quantity'];
    if ($quantity > 0) {
        $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
        $stmt->bind_param("iii", $quantity, $cart_id, $user_id);
        $stmt->execute();
    }
    header("Location: cart.php");
    exit();
}

// Fetch Cart Items
$sql = "SELECT c.id as cart_id, c.quantity, p.name, p.price, p.image 
        FROM cart c 
        JOIN products p ON c.product_id = p.id 
        WHERE c.user_id = $user_id";
$result = $conn->query($sql);
$total = 0;
?>

<div class="container">
    <h2 class="section-title">Your Cart</h2>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()):
                    $subtotal = $row['price'] * $row['quantity'];
                    $total += $subtotal;
                    ?>
                    <tr>
                        <td><img src="uploads/<?php echo $row['image']; ?>" width="50"></td>
                        <td>
                            <?php echo htmlspecialchars($row['name']); ?>
                        </td>
                        <td>₹
                            <?php echo $row['price']; ?>
                        </td>
                        <td>
                            <form action="" method="POST" style="display: flex; gap: 5px;">
                                <input type="hidden" name="cart_id" value="<?php echo $row['cart_id']; ?>">
                                <input type="number" name="quantity" value="<?php echo $row['quantity']; ?>" min="1"
                                    style="width: 50px;">
                                <button type="submit" name="update_qty" class="btn"
                                    style="padding: 2px 5px; font-size: 0.8rem;">Update</button>
                            </form>
                        </td>
                        <td>₹
                            <?php echo number_format($subtotal, 2); ?>
                        </td>
                        <td>
                            <a href="cart.php?remove=<?php echo $row['cart_id']; ?>" class="btn"
                                style="background: #dc3545; padding: 5px 10px;"
                                onclick="return confirm('Remove item?');">Remove</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div style="text-align: right; margin-top: 20px;">
            <h3>Total Amount: ₹
                <?php echo number_format($total, 2); ?>
            </h3>
            <a href="checkout.php" class="btn" style="margin-top: 20px; font-size: 1.2rem;">Proceed to Checkout</a>
        </div>
    <?php else: ?>
        <p>Your cart is empty.</p>
        <a href="products.php" class="btn">Shop Now</a>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>