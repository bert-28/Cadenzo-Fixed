<?php
require_once 'includes/db.php';
require_once 'includes/session.php';

$page_title = "Browse Instruments";
$extra_css  = "shop.css";
$extra_js   = "modal.js";
include 'includes/header.php';
include 'includes/navbar.php';

// Optional category filter
$categoryFilter = $_GET['category'] ?? '';
$allowedCategories = ['guitars', 'drums', 'keyboards'];

if ($categoryFilter && in_array($categoryFilter, $allowedCategories)) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE category = ? ORDER BY id ASC");
    $stmt->execute([$categoryFilter]);
} else {
    $categoryFilter = '';
    $stmt = $pdo->query("SELECT * FROM products ORDER BY id ASC");
}
$products = $stmt->fetchAll();
?>

<div class="shop-header">
    <h1>Our Instrument Catalog</h1>
    <p>Real-time inventory synchronization direct from our physical warehouse.</p>

    <div style="margin-top:1rem; display:flex; gap:0.5rem; flex-wrap:wrap; justify-content:center;">
        <a href="shop.php" class="btn <?php echo $categoryFilter === '' ? 'btn-accent' : 'btn-primary'; ?>">All</a>
        <a href="shop.php?category=guitars"   class="btn <?php echo $categoryFilter === 'guitars'   ? 'btn-accent' : 'btn-primary'; ?>">Guitars</a>
        <a href="shop.php?category=drums"     class="btn <?php echo $categoryFilter === 'drums'     ? 'btn-accent' : 'btn-primary'; ?>">Drums</a>
        <a href="shop.php?category=keyboards" class="btn <?php echo $categoryFilter === 'keyboards' ? 'btn-accent' : 'btn-primary'; ?>">Keyboards</a>
    </div>
</div>

<div class="products-grid">
    <?php if (empty($products)): ?>
        <p style="color:#7f8c8d; grid-column:1/-1; text-align:center;">No instruments found in this category.</p>
    <?php else: ?>
        <?php foreach ($products as $p): ?>
        <?php
            $inStock    = $p['stock'] > 0;
            $badgeClass = $inStock ? 'badge-instock' : 'badge-outofstock';
            $badgeText  = $inStock ? 'In Stock' : 'Out of Stock';
            $stockLabel = $inStock ? $p['stock'] . ' available' : '0 available (Out of Stock)';
            // Category-based placeholder image text
            $imgPlaceholder = urlencode($p['name']);
            $desc = match($p['category']) {
                'guitars'   => 'A premium electric guitar offering rich tone, reliable hardware, and classic craftsmanship.',
                'drums'     => 'A professional drum kit built for stage performance and studio recording alike.',
                'keyboards' => 'A full-featured keyboard workstation with expressive keys and versatile synthesis capabilities.',
                default     => 'A quality musical instrument from the CADENZO collection.',
            };
        ?>
        <div class="product-card">
            <div class="badge <?php echo $badgeClass; ?>"><?php echo $badgeText; ?></div>
            <div class="img-container">
                <img src="https://via.placeholder.com/200x150?text=<?php echo $imgPlaceholder; ?>"
                     alt="<?php echo htmlspecialchars($p['name']); ?>">
            </div>
            <div class="product-info">
                <h3><?php echo htmlspecialchars($p['name']); ?></h3>
                <p class="price">$<?php echo number_format($p['price'], 2); ?></p>
                <button class="btn btn-primary btn-block open-modal-btn"
                        data-id="<?php echo $p['id']; ?>"
                        data-name="<?php echo htmlspecialchars($p['name']); ?>"
                        data-price="$<?php echo number_format($p['price'], 2); ?>"
                        data-desc="<?php echo htmlspecialchars($desc); ?>"
                        data-stock="<?php echo htmlspecialchars($stockLabel); ?>"
                        data-img="https://via.placeholder.com/400x300?text=<?php echo $imgPlaceholder; ?>">
                    View Details
                </button>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<div id="productModal" class="modal-overlay">
    <div class="modal-card">
        <span class="close-modal">&times;</span>
        <div class="modal-body">
            <div class="modal-image-panel">
                <div class="zoom-frame" id="zoomFrame">
                    <img id="modalImg" src="" alt="Product Image">
                </div>
                <p class="zoom-tip">Hover over image to zoom</p>
            </div>
            <div class="modal-details-panel">
                <h2 id="modalName">Product Name</h2>
                <span id="modalStockBadge" class="modal-stock">Stock State</span>
                <p id="modalPrice" class="modal-price">$0.00</p>
                <p id="modalDesc" class="modal-description">Product description goes here.</p>

                <form action="actions/add_to_cart.php" method="POST">
                    <input type="hidden" name="product_id" id="modalProductId" value="">
                    <button type="submit" class="btn btn-accent btn-block" id="modalCartBtn">Add to Cart</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
