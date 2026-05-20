<?php
require_once 'includes/db.php';
require_once 'includes/session.php';

$page_title = "Your Shopping Cart";
$extra_css  = "cart.css";
$extra_js   = "cart.js";
include 'includes/header.php';
include 'includes/navbar.php';

// Build unified cart: logged-in users from DB, guests from session
$cartItems = [];

if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("
        SELECT p.id AS product_id, p.name, p.price, p.stock, c.quantity
        FROM carts c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = ?
        ORDER BY c.id ASC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $cartItems = $stmt->fetchAll();
} else {
    // Guest cart: look up each product from DB
    if (!empty($_SESSION['guest_cart'])) {
        $ids = array_keys($_SESSION['guest_cart']);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $pdo->prepare("SELECT id AS product_id, name, price, stock FROM products WHERE id IN ($placeholders)");
        $stmt->execute($ids);
        $rows = $stmt->fetchAll();
        foreach ($rows as $row) {
            $row['quantity'] = $_SESSION['guest_cart'][$row['product_id']];
            $cartItems[] = $row;
        }
    }
}
?>

<div class="cart-wrapper">
    <h1>Your Shopping Cart</h1>

    <div class="cart-container">
        <div class="cart-items-panel">
            <?php if (empty($cartItems)): ?>
                <div class="empty-cart-alert">
                    <p>Your shopping cart is empty.</p>
                    <a href="shop.php" class="btn btn-primary">Browse Instruments</a>
                </div>
            <?php else: ?>
                <?php foreach ($cartItems as $item): ?>
                <div class="cart-item" data-id="<?php echo $item['product_id']; ?>">
                    <div class="cart-item-img">
                        <img src="https://via.placeholder.com/80?text=<?php echo urlencode($item['name']); ?>"
                             alt="<?php echo htmlspecialchars($item['name']); ?>">
                    </div>
                    <div class="cart-item-details">
                        <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                        <p class="unit-price" data-price="<?php echo $item['price']; ?>">
                            Price: $<?php echo number_format($item['price'], 2); ?>
                        </p>
                    </div>
                    <div class="cart-item-qty">
                        <button class="qty-btn minus-btn">-</button>
                        <input type="number" class="qty-input"
                               value="<?php echo $item['quantity']; ?>"
                               min="1"
                               max="<?php echo $item['stock']; ?>">
                        <button class="qty-btn plus-btn">+</button>
                    </div>
                    <div class="cart-item-total">
                        <p class="subtotal">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></p>
                    </div>
                    <div class="cart-item-remove">
                        <a href="actions/remove_from_cart.php?id=<?php echo $item['product_id']; ?>"
                           class="remove-link">&times; Remove</a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <?php if (!empty($cartItems)): ?>
        <div class="cart-summary-panel">
            <div class="summary-card">
                <h2>Order Summary</h2>
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span id="summary-subtotal">$0.00</span>
                </div>
                <div class="summary-row">
                    <span>Tax (12%)</span>
                    <span id="summary-tax">$0.00</span>
                </div>
                <hr>
                <div class="summary-row summary-total-row">
                    <span>Total</span>
                    <span id="summary-total">$0.00</span>
                </div>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="checkout.php" class="btn btn-accent btn-block">Proceed to Checkout</a>
                <?php else: ?>
                    <p style="font-size:0.85rem;color:#7f8c8d;margin-bottom:0.5rem;">You must be logged in to checkout.</p>
                    <a href="login.php" class="btn btn-primary btn-block">Login to Checkout</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
