<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

enforceAuthentication();

$page_title = "Customer Dashboard";
$extra_css = "profile.css";
include 'includes/header.php';
include 'includes/navbar.php';

$userId   = $_SESSION['user_id'];
$fullname = htmlspecialchars($_SESSION['fullname']);
$username = htmlspecialchars($_SESSION['username']);
$role     = $_SESSION['role'];

// Fetch the user's current cart items to show as "recent order" simulation
// (No orders table exists in the schema, so we show cart contents)
$cartStmt = $pdo->prepare("
    SELECT p.name, c.quantity, p.price, (c.quantity * p.price) AS line_total
    FROM carts c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = ?
");
$cartStmt->execute([$userId]);
$cartItems = $cartStmt->fetchAll();

$checkoutMsg = '';
if (isset($_GET['checkout']) && $_GET['checkout'] === 'complete') {
    $checkoutMsg = 'Your order was placed successfully! Thank you for shopping at CADENZO.';
}
?>

<div class="dashboard-layout">
    <div class="profile-sidebar">
        <div class="user-avatar-zone">
            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($fullname); ?>&size=120&background=2c3e50&color=fff" alt="User Avatar">
            <h2><?php echo $fullname; ?></h2>
            <p class="role-tag"><?php echo $role === 'admin' ? 'Administrator' : 'Verified Customer'; ?></p>
        </div>
        <hr>
        <div class="user-meta-info">
            <p><strong>Username:</strong> <?php echo $username; ?></p>
            <p><strong>Account Status:</strong> Active Session</p>
        </div>
        <div style="margin-top:1.5rem;">
            <a href="shop.php" class="btn btn-primary btn-block">Browse Shop</a>
            <a href="cart.php" class="btn btn-accent btn-block" style="margin-top:0.5rem;">View Cart</a>
        </div>
    </div>

    <div class="profile-main-activity">
        <?php if ($checkoutMsg): ?>
            <p class="admin-toast-alert success-msg" style="background:var(--success-color);color:#fff;padding:0.8rem 1.2rem;border-radius:4px;margin-bottom:1.5rem;">
                <?php echo htmlspecialchars($checkoutMsg); ?>
            </p>
        <?php endif; ?>

        <h2>Current Cart Items</h2>
        <?php if (empty($cartItems)): ?>
            <p style="color:#7f8c8d;">Your cart is empty. <a href="shop.php">Start shopping &rarr;</a></p>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Instrument</th>
                        <th>Unit Price</th>
                        <th>Qty</th>
                        <th>Line Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $grandTotal = 0; ?>
                    <?php foreach ($cartItems as $item): ?>
                        <?php $grandTotal += $item['line_total']; ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td>$<?php echo number_format($item['price'], 2); ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td>$<?php echo number_format($item['line_total'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr style="font-weight:bold;">
                        <td colspan="3" style="text-align:right;">Total:</td>
                        <td>$<?php echo number_format($grandTotal, 2); ?></td>
                    </tr>
                </tbody>
            </table>
            <div style="text-align:right; margin-top:1rem;">
                <a href="checkout.php" class="btn btn-accent">Proceed to Checkout</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
