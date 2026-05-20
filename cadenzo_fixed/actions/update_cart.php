<?php
require_once '../includes/db.php';
require_once '../includes/session.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = intval($_POST['product_id'] ?? 0);
    $newQty = intval($_POST['quantity'] ?? 1);

    if ($newQty < 1) $newQty = 1;

    try {
        // Fetch current warehouse limits to validate the update request
        $stmt = $pdo->prepare("SELECT stock FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        $prod = $stmt->fetch();

        if ($prod && $prod['stock'] < $newQty) {
            die("Stock error: Requested quantity exceeds warehouse capacity.");
        }

        if (isset($_SESSION['user_id'])) {
            $update = $pdo->prepare("UPDATE carts SET quantity = ? WHERE user_id = ? AND product_id = ?");
            $update->execute([$newQty, $_SESSION['user_id'], $productId]);
        } else {
            if (isset($_SESSION['guest_cart'][$productId])) {
                $_SESSION['guest_cart'][$productId] = $newQty;
            }
        }
        echo "Success";
    } catch (PDOException $e) {
        http_response_code(500);
        echo "Database error";
    }
}
?>