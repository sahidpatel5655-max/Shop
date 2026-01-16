<?php
require_once 'config.php';
include 'includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: products.php");
    exit();
}

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT p.*, c.name as cat_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    echo "<div class='container'><p>Product not found.</p></div>";
    include 'includes/footer.php';
    exit();
}
?>

<div class="container">
    <div
        style="display: flex; gap: 40px; background: #fff; padding: 40px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
        <div style="flex: 1;">
            <img src="uploads/<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>"
                style="width: 100%; border-radius: 5px;">
        </div>
        <div style="flex: 1;">
            <h1 style="margin-bottom: 10px;">
                <?php echo htmlspecialchars($product['name']); ?>
            </h1>
            <p style="color: #666; margin-bottom: 20px;">Category:
                <?php echo htmlspecialchars($product['cat_name']); ?>
            </p>
            <p class="price" style="font-size: 2rem;">₹
                <?php echo $product['price']; ?>
            </p>
            <p style="margin-bottom: 30px;">
                <?php echo nl2br(htmlspecialchars($product['description'])); ?>
            </p>

            <form action="add_to_cart.php" method="POST">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <div style="margin-bottom: 20px;">
                    <label>Quantity:</label>
                    <input type="number" name="quantity" value="1" min="1" max="100" style="width: 60px; padding: 5px;">
                </div>
                <!-- Check if logged in in the action script or disable button -->
                <?php if (isset($_SESSION['user_id'])): ?>
                    <button type="submit" class="btn">Add to Cart</button>
                <?php else: ?>
                    <a href="login.php" class="btn" style="background: var(--secondary-color);">Login to Buy</a>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>