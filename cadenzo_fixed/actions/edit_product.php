<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';

enforceAdminPrivileges();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = intval($_POST['product_id'] ?? 0);
    $name      = trim($_POST['name'] ?? '');
    $category  = $_POST['category'] ?? '';
    $price     = floatval($_POST['price'] ?? 0);
    $stock     = intval($_POST['stock'] ?? 0);

    $allowedCategories = ['guitars', 'drums', 'keyboards'];

    if ($productId <= 0 || empty($name) || $price <= 0 || $stock < 0 || !in_array($category, $allowedCategories)) {
        die("Invalid product data.");
    }

    try {
        $stmt = $pdo->prepare("UPDATE products SET name = ?, category = ?, price = ?, stock = ? WHERE id = ?");
        $stmt->execute([$name, $category, $price, $stock, $productId]);

        header("Location: ../admin.php?status=updated");
        exit();
    } catch (PDOException $e) {
        die("Update failed: " . $e->getMessage());
    }
}
