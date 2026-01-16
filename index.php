<?php
require_once 'config.php';
include 'includes/header.php';

// Fetch featured products (latest 4)
$featured = $conn->query("SELECT * FROM products ORDER BY id DESC LIMIT 4");
// Fetch categories
$categories = $conn->query("SELECT * FROM categories");
?>

<div class="banner">
    <h1>Welcome to Sports Shop</h1>
    <p>Your one stop shop for all sports gear.</p>
    <a href="products.php" class="btn">Shop Now</a>
</div>

<div class="container">
    <h2 class="section-title">Shop by Category</h2>
    <div style="display: flex; justify-content: center; gap: 20px; flex-wrap: wrap; margin-bottom: 40px;">
        <?php while ($cat = $categories->fetch_assoc()): ?>
            <a href="products.php?category=<?php echo $cat['id']; ?>"
                style="background: var(--white); padding: 20px 40px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); font-weight: bold; font-size: 1.2rem; color: var(--dark-color);">
                <?php echo htmlspecialchars($cat['name']); ?>
            </a>
        <?php endwhile; ?>
    </div>

    <h2 class="section-title">Featured Products</h2>
    <div class="product-grid">
        <?php while ($row = $featured->fetch_assoc()): ?>
            <div class="product-card">
                <img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                <h3>
                    <?php echo htmlspecialchars($row['name']); ?>
                </h3>
                <p class="price">₹
                    <?php echo $row['price']; ?>
                </p>
                <a href="product_details.php?id=<?php echo $row['id']; ?>" class="btn">View Details</a>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>