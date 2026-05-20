<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

enforceAuthentication();

$page_title = "Secure Checkout";
$extra_css  = "cart.css";
include 'includes/header.php';
include 'includes/navbar.php';

$userId = $_SESSION['user_id'];

// Fetch cart items for the order summary
$stmt = $pdo->prepare("
    SELECT p.name, p.price, c.quantity, (p.price * c.quantity) AS line_total
    FROM carts c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = ?
");
$stmt->execute([$userId]);
$cartItems = $stmt->fetchAll();

// Redirect away if cart is empty
if (empty($cartItems)) {
    header("Location: cart.php");
    exit();
}

$subtotal = array_sum(array_column($cartItems, 'line_total'));
$tax      = round($subtotal * 0.12, 2);
$total    = $subtotal + $tax;
?>

<div class="cart-wrapper">
    <h1>Checkout</h1>

    <div class="cart-container">
        <div class="cart-items-panel">
            <div class="checkout-card">
                <h2>Shipping &amp; Billing Details</h2>
                <form action="actions/checkout_action.php" method="POST">
                    <div class="form-group">
                        <label for="shipping_name">Full Name</label>
                        <input type="text" id="shipping_name" name="name" class="input-field"
                               placeholder="John Doe"
                               value="<?php echo htmlspecialchars($_SESSION['fullname']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="shipping_address">Delivery Address</label>
                        <input type="text" id="shipping_address" name="address" class="input-field"
                               placeholder="123 Music Lane, Suite A" required>
                    </div>
                    <div class="form-group">
                        <label for="payment_method">Payment Option</label>
                        <select id="payment_method" name="payment" class="input-field">
                            <option value="cod">Cash on Delivery</option>
                            <option value="card">Credit / Debit Card (Simulation)</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-accent btn-block">Place Order &amp; Confirm Stock</button>
                </form>
            </div>
        </div>

        <div class="cart-summary-panel">
            <div class="summary-card">
                <h3>Order Summary</h3>
                <?php foreach ($cartItems as $item): ?>
                <div class="summary-row" style="margin-top:0.75rem;">
                    <span><?php echo htmlspecialchars($item['name']); ?> (x<?php echo $item['quantity']; ?>)</span>
                    <span>$<?php echo number_format($item['line_total'], 2); ?></span>
                </div>
                <?php endforeach; ?>
                <hr>
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span>$<?php echo number_format($subtotal, 2); ?></span>
                </div>
                <div class="summary-row">
                    <span>Tax (12%)</span>
                    <span>$<?php echo number_format($tax, 2); ?></span>
                </div>
                <hr>
                <div class="summary-row summary-total-row">
                    <span>Total</span>
                    <span>$<?php echo number_format($total, 2); ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
