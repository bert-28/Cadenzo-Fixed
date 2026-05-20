<?php
require_once '../includes/db.php';
require_once '../includes/session.php';
require_once '../includes/auth.php';

// Enforce login constraints to ensure clear order tracking
enforceAuthentication();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user_id'];

    try {
        // 1. Open an isolated SQLite transaction block
        $pdo->beginTransaction();

        // 2. Fetch the user's active cart rows
        $cartStmt = $pdo->prepare("SELECT c.product_id, c.quantity, p.stock, p.name FROM carts c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?");
        $cartStmt->execute([$userId]);
        $items = $cartStmt->fetchAll();

        if (empty($items)) {
            $pdo->rollBack();
            die("Checkout failed: Your cart is empty.");
        }

        // 3. Final Verification Step: Check stock right before processing the order
        foreach ($items as $item) {
            if ($item['stock'] < $item['quantity']) {
                // Roll back the transaction if an item is out of stock to prevent ghost stocks
                $pdo->rollBack();
                die("Ghost Stock Avoided: '{$item['name']}' is no longer available in the requested quantity. Your order was not processed.");
            }
        }

        // 4. Update Stock Counts: Deduct items from inventory database records
        $updateStock = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
        foreach ($items as $item) {
            $updateStock->execute([$item['quantity'], $item['product_id']]);
        }

        // 5. Empty the customer's cart table rows
        $clearCart = $pdo->prepare("DELETE FROM carts WHERE user_id = ?");
        $clearCart->execute([$userId]);

        // 6. Commit the transaction safely to the database
        $pdo->commit();

        header("Location: ../profile.php?checkout=complete");
        exit();
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        die("Critical check-out system transaction fault: " . $e->getMessage());
    }
}
?>