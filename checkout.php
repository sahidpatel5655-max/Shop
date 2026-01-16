<?php
require_once 'config.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch Cart to Calculate Total
$result = $conn->query("SELECT c.*, p.price FROM cart c JOIN products p ON c.product_id = p.id WHERE user_id = $user_id");
$total = 0;
while($row = $result->fetch_assoc()) {
    $total += $row['price'] * $row['quantity'];
}

if ($total == 0) {
    echo "<div class='container'><p>Cart is empty.</p><a href='products.php' class='btn'>Shop Now</a></div>";
    include 'includes/footer.php';
    exit();
}

// Handle Order Placement
if (isset($_POST['place_order'])) {
    $payment_method = $_POST['payment_method'];
    $status = ($payment_method == 'COD') ? 'Pending' : 'Paid';

    // Insert Order
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, payment_method, status) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("idss", $user_id, $total, $payment_method, $status);
    $stmt->execute();
    $order_id = $conn->insert_id;

    // Insert Order Items
    $result->data_seek(0); // Reset pointer
    while($row = $result->fetch_assoc()) {
        $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiid", $order_id, $row['product_id'], $row['quantity'], $row['price']);
        $stmt->execute();
    }

    // Clear Cart
    $conn->query("DELETE FROM cart WHERE user_id = $user_id");

    $msg = "Order placed successfully! Status: " . $status;
    echo "<script>alert('$msg'); window.location.href='profile.php';</script>";
    exit();
}
?>

<div class="container">
    <div class="form-container">
        <h2>Checkout</h2>
        <p>Total Amount: <strong>₹<?php echo number_format($total, 2); ?></strong></p>
        
        <form id="checkoutForm" action="" method="POST">
            <h3 style="margin: 20px 0 10px;">Select Payment Method</h3>
            
            <label class="payment-option-label">
                <input type="radio" name="payment_method" value="Card" required> Credit/Debit Card
            </label>
            
            <label class="payment-option-label">
                <input type="radio" name="payment_method" value="UPI" required> UPI
            </label>
            
            <label class="payment-option-label">
                <input type="radio" name="payment_method" value="COD" required> Cash on Delivery (COD)
            </label>

            <button type="button" id="proceedBtn" class="btn" style="width: 100%; margin-top: 20px;">Proceed to Pay</button>
            <input type="hidden" name="place_order" value="1">
        </form>
    </div>
</div>

<!-- Card Modal -->
<div id="cardModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal('cardModal')">&times;</span>
        <h3>Enter Card Details</h3>
        <div class="form-group">
            <label>Card Number</label>
            <input type="text" placeholder="XXXX-XXXX-XXXX-XXXX" name="card_number">
        </div>
        <div class="form-group" style="display:flex; gap:10px;">
            <div style="flex:1">
                <label>Expiry</label>
                <input type="text" placeholder="MM/YY" name="expiry"> 
            </div>
            <div style="flex:1">
                <label>CVV</label>
                <input type="text" placeholder="123" name="cvv">
            </div>
        </div>
        <button type="button" onclick="submitForm('checkoutForm')" class="btn" style="width:100%;">Pay Now</button>
    </div>
</div>

<!-- UPI Modal -->
<div id="upiModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal('upiModal')">&times;</span>
        <h3>Enter UPI Integration</h3>
        <div class="form-group">
            <label>UPI ID</label>
            <input type="text" placeholder="user@upi" name="upi_id">
        </div>
        <button type="button" onclick="submitForm('checkoutForm')" class="btn" style="width:100%;">Pay Now</button>
    </div>
</div>

<script>
document.getElementById('proceedBtn').addEventListener('click', function() {
    const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
    
    if (!paymentMethod) {
        alert('Please select a payment method.');
        return;
    }

    if (paymentMethod.value === 'Card') {
        document.getElementById('cardModal').style.display = 'block';
    } else if (paymentMethod.value === 'UPI') {
        document.getElementById('upiModal').style.display = 'block';
    } else {
        // COD
        document.getElementById('checkoutForm').submit();
    }
});

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

function submitForm(formId) {
    document.getElementById(formId).submit();
}

window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = "none";
    }
}
</script>

<?php include 'includes/footer.php'; ?>