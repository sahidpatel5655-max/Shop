<?php
require_once 'config.php';
include 'includes/header.php';

$where = "WHERE 1";
$params = [];
$types = "";

// Filter by Category
if (isset($_GET['category']) && !empty($_GET['category'])) {
    $where .= " AND category_id = ?";
    $params[] = $_GET['category'];
    $types .= "i";
}

// Filter by Subcategory
if (isset($_GET['subcategory']) && !empty($_GET['subcategory'])) {
    $where .= " AND subcategory_id = ?";
    $params[] = $_GET['subcategory'];
    $types .= "i";
}

// Fetch Products
$sql = "SELECT * FROM products $where ORDER BY id DESC";
$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$products = $stmt->get_result();

// Fetch Categories for Sidebar
$categories = $conn->query("SELECT * FROM categories");
?>

<div class="container">
    <div style="display: flex; gap: 30px;">
        <!-- Sidebar Filters -->
        <div style="flex: 1; min-width: 200px;">
            <h3>Categories</h3>
            <ul style="margin-top: 10px;">
                <li><a href="products.php"
                        style="color: var(--dark-color); font-weight: <?php echo !isset($_GET['category']) ? 'bold' : 'normal'; ?>">All
                        Products</a></li>
                <?php while ($cat = $categories->fetch_assoc()): ?>
                    <li style="margin-top: 5px;">
                        <a href="products.php?category=<?php echo $cat['id']; ?>"
                            style="color: var(--dark-color); font-weight: <?php echo (isset($_GET['category']) && $_GET['category'] == $cat['id']) ? 'bold' : 'normal'; ?>">
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </a>
                        <!-- Subcategories -->
                        <?php
                        $subcats = $conn->query("SELECT * FROM subcategories WHERE category_id = " . $cat['id']);
                        if ($subcats->num_rows > 0): ?>
                            <ul style="margin-left: 15px; font-size: 0.9rem;">
                                <?php while ($sub = $subcats->fetch_assoc()): ?>
                                    <li><a href="products.php?category=<?php echo $cat['id']; ?>&subcategory=<?php echo $sub['id']; ?>"
                                            style="color: #666;">
                                            -
                                            <?php echo htmlspecialchars($sub['name']); ?>
                                        </a></li>
                                <?php endwhile; ?>
                            </ul>
                        <?php endif; ?>
                    </li>
                <?php endwhile; ?>
            </ul>
        </div>

        <!-- Product Grid -->
        <div style="flex: 3;">
            <h2 class="section-title">Products</h2>
            <?php if ($products->num_rows > 0): ?>
                <div class="product-grid">
                    <?php while ($row = $products->fetch_assoc()): ?>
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
            <?php else: ?>
                <p>No products found.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>