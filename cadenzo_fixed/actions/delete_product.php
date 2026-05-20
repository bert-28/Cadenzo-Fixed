<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';

enforceAdminPrivileges();

$productId = intval($_GET['id'] ?? 0);

if ($productId > 0) {
    try {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$productId]);
    } catch (PDOException $e) {
        die("CRUD Delete Failure: " . $e->getMessage());
    }
}

header("Location: ../admin.php?status=purged");
exit();
?>