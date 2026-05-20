<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';

enforceAdminPrivileges();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $category = $_POST['category'] ?? '';
    $price    = floatval($_POST['price'] ?? 0);
    $stock    = intval($_POST['stock'] ?? 0);

    $allowedCategories = ['guitars', 'drums', 'keyboards'];

    if (empty($name) || $price <= 0 || $stock < 0 || !in_array($category, $allowedCategories)) {
        die("Invalid product data provided.");
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO products (name, category, price, stock) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $category, $price, $stock]);

        header("Location: ../admin.php?status=inserted");
        exit();
    } catch (PDOException $e) {
        die("Insert failed: " . $e->getMessage());
    }
}
