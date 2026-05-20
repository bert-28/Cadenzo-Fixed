<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ensure an anonymous guest session state array is always initialized
if (!isset($_SESSION['guest_cart'])) {
    $_SESSION['guest_cart'] = []; // Array tracking structure: product_id => quantity
}

/**
 * Hybrid Core Sync Tool: Converts local guest cache arrays into SQL rows upon login
 */
function synchronizeGuestCartToDatabase($userId, $pdo) {
    if (!empty($_SESSION['guest_cart'])) {
        foreach ($_SESSION['guest_cart'] as $productId => $qty) {
            // Check if item already exists in the user's database cart table
            $stmt = $pdo->prepare("SELECT id, quantity FROM carts WHERE user_id = ? AND product_id = ?");
            $stmt->execute([$userId, $productId]);
            $existingItem = $stmt->fetch();

            if ($existingItem) {
                // Combine quantities if the row already exists
                $newQty = $existingItem['quantity'] + $qty;
                $updateStmt = $pdo->prepare("UPDATE carts SET quantity = ? WHERE id = ?");
                $updateStmt->execute([$newQty, $existingItem['id']]);
            } else {
                // Otherwise, insert a clean new database row relationship
                $insertStmt = $pdo->prepare("INSERT INTO carts (user_id, product_id, quantity) VALUES (?, ?, ?)");
                $insertStmt->execute([$userId, $productId, $qty]);
            }
        }
        // Flush the temporary memory array now that persistence is synced
        $_SESSION['guest_cart'] = [];
    }
}
?>