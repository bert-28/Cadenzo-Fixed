<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

enforceAdminPrivileges();

$page_title = "Warehouse Admin Control";
$extra_css = "profile.css";
include 'includes/header.php';
include 'includes/navbar.php';

// Handle status messages
$statusMsg = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] === 'inserted') $statusMsg = 'Product successfully added to inventory.';
    elseif ($_GET['status'] === 'updated')  $statusMsg = 'Product record updated.';
    elseif ($_GET['status'] === 'purged')   $statusMsg = 'Product deleted from database.';
}

// Fetch all products dynamically from DB
$products = $pdo->query("SELECT * FROM products ORDER BY id ASC")->fetchAll();
?>

<div class="dashboard-layout admin-variant">
    <div class="profile-sidebar crud-form-card">
        <h2>Warehouse CRUD Panel</h2>
        <p style="font-size:0.85rem; color:#7f8c8d; margin-bottom:1.5rem;">Create new instrument lines directly inside the database cluster.</p>

        <?php if ($statusMsg): ?>
            <p class="admin-toast-alert success-msg" style="background:var(--success-color);color:#fff;padding:0.6rem 1rem;border-radius:4px;margin-bottom:1rem;"><?php echo htmlspecialchars($statusMsg); ?></p>
        <?php endif; ?>

        <form action="actions/add_product.php" method="POST">
            <div class="form-group">
                <label>Instrument Name</label>
                <input type="text" name="name" class="input-field" placeholder="e.g., Gibson Les Paul" required>
            </div>
            <div class="form-group">
                <label>Instrument Category</label>
                <select name="category" class="input-field">
                    <option value="guitars">Guitars Collection</option>
                    <option value="drums">Drums Hardware</option>
                    <option value="keyboards">Synthesizers &amp; Keyboards</option>
                </select>
            </div>
            <div class="form-group">
                <label>Unit Price ($)</label>
                <input type="number" step="0.01" min="0.01" name="price" class="input-field" placeholder="e.g., 1200.00" required>
            </div>
            <div class="form-group">
                <label>Stock Count</label>
                <input type="number" min="0" name="stock" class="input-field" placeholder="0" required>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Add Product</button>
        </form>
    </div>

    <div class="profile-main-activity">
        <h2>Centralized Inventory Grid</h2>

        <table class="data-table">
            <thead>
                <tr>
                    <th>DB ID</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr><td colspan="6" style="text-align:center;color:#7f8c8d;">No products found.</td></tr>
                <?php else: ?>
                    <?php foreach ($products as $p): ?>
                    <tr>
                        <td><?php echo $p['id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($p['name']); ?></strong></td>
                        <td><?php echo htmlspecialchars(ucfirst($p['category'])); ?></td>
                        <td>$<?php echo number_format($p['price'], 2); ?></td>
                        <td>
                            <?php if ($p['stock'] > 0): ?>
                                <span style="color:var(--success-color); font-weight:bold;"><?php echo $p['stock']; ?> Units</span>
                            <?php else: ?>
                                <span style="color:var(--accent-color); font-weight:bold;">0 Units (Out of Stock)</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <!-- Inline edit form via a small modal trigger or direct inline form -->
                            <form action="actions/edit_product.php" method="POST" style="display:inline;" onsubmit="return validateEditForm(this)">
                                <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                                <input type="text"   name="name"     value="<?php echo htmlspecialchars($p['name']); ?>"     class="input-field" style="width:130px;display:inline;padding:4px;" required>
                                <select name="category" class="input-field" style="width:90px;display:inline;padding:4px;">
                                    <option value="guitars"   <?php if($p['category']==='guitars')   echo 'selected'; ?>>Guitars</option>
                                    <option value="drums"     <?php if($p['category']==='drums')     echo 'selected'; ?>>Drums</option>
                                    <option value="keyboards" <?php if($p['category']==='keyboards') echo 'selected'; ?>>Keyboards</option>
                                </select>
                                <input type="number" name="price" step="0.01" min="0.01" value="<?php echo $p['price']; ?>" class="input-field" style="width:80px;display:inline;padding:4px;" required>
                                <input type="number" name="stock" min="0"     value="<?php echo $p['stock']; ?>" class="input-field" style="width:60px;display:inline;padding:4px;" required>
                                <button type="submit" class="action-crud-btn edit">Save</button>
                            </form>
                            <a href="actions/delete_product.php?id=<?php echo $p['id']; ?>"
                               class="action-crud-btn delete"
                               onclick="return confirm('Delete <?php echo htmlspecialchars(addslashes($p['name'])); ?> from database?');">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function validateEditForm(form) {
    const price = parseFloat(form.price.value);
    const stock = parseInt(form.stock.value);
    if (!form.name.value.trim()) { alert('Name cannot be empty.'); return false; }
    if (isNaN(price) || price <= 0) { alert('Price must be greater than 0.'); return false; }
    if (isNaN(stock) || stock < 0)  { alert('Stock cannot be negative.'); return false; }
    return true;
}
</script>

<?php include 'includes/footer.php'; ?>
