<?php
require_once '../includes/db.php';
require_once '../includes/session.php';

$productId = intval($_GET['id'] ?? 0);

if ($productId > 0) {
    if (isset($_SESSION['user_id'])) {
        try {
            $stmt = $pdo->prepare("DELETE FROM carts WHERE user_id = ? AND product_id = ?");
            $stmt->execute([$_SESSION['user_id'], $productId]);
        } catch (PDOException $e) {
            die("Database modification error: " . $e->getMessage());
        }
    } else {
        if (isset($_SESSION['guest_cart'][$productId])) {
            unset($_SESSION['guest_cart'][$productId]);
        }
    }
}

header("Location: ../cart.php");
exit();
?>