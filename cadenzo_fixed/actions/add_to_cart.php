<?php
require_once '../includes/db.php';
require_once '../includes/session.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = intval($_POST['product_id'] ?? 0);
    $quantity  = 1;

    if ($productId <= 0) {
        die("Invalid product.");
    }

    try {
        // Fetch current stock and name
        $prodQuery = $pdo->prepare("SELECT stock, name FROM products WHERE id = ?");
        $prodQuery->execute([$productId]);
        $product = $prodQuery->fetch();

        if (!$product) {
            die("Product not found.");
        }

        if (isset($_SESSION['user_id'])) {
            // Logged-in: persist to DB
            $userId = $_SESSION['user_id'];

            $cartCheck = $pdo->prepare("SELECT id, quantity FROM carts WHERE user_id = ? AND product_id = ?");
            $cartCheck->execute([$userId, $productId]);
            $cartItem = $cartCheck->fetch();

            $existingQty = $cartItem ? $cartItem['quantity'] : 0;
            $newQty      = $existingQty + $quantity;

            // BUG FIX: check against total requested qty, not just the increment
            if ($product['stock'] < $newQty) {
                die("Stock limit reached: only {$product['stock']} unit(s) of \"{$product['name']}\" available.");
            }

            if ($cartItem) {
                $update = $pdo->prepare("UPDATE carts SET quantity = ? WHERE id = ?");
                $update->execute([$newQty, $cartItem['id']]);
            } else {
                $insert = $pdo->prepare("INSERT INTO carts (user_id, product_id, quantity) VALUES (?, ?, ?)");
                $insert->execute([$userId, $productId, $quantity]);
            }
        } else {
            // Guest: persist to session
            $existingQty = $_SESSION['guest_cart'][$productId] ?? 0;
            $newQty      = $existingQty + $quantity;

            // BUG FIX: validate total qty against stock for guest cart too
            if ($product['stock'] < $newQty) {
                die("Stock limit reached: only {$product['stock']} unit(s) of \"{$product['name']}\" available.");
            }

            $_SESSION['guest_cart'][$productId] = $newQty;
        }

        header("Location: ../cart.php");
        exit();
    } catch (PDOException $e) {
        die("Cart error: " . $e->getMessage());
    }
}
