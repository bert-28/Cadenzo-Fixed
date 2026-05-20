<?php
require_once '../includes/db.php';
require_once '../includes/session.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Standard input sanitization checks to prevent framework crashes
    if (empty($fullname) || strlen($username) < 4 || strlen($password) < 6) {
        die("Invalid parameters provided. Please retry form completion.");
    }

    try {
        // Enforce credential uniqueness across database entries
        $check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $check->execute([$username]);
        if ($check->fetch()) {
            die("Registration error: That username is already registered.");
        }

        // Apply robust secure hashing functions to the plain-text password
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);

        // Commit the sanitized entity payload data to the SQLite engine
        $stmt = $pdo->prepare("INSERT INTO users (fullname, username, password_hash, role) VALUES (?, ?, ?, 'customer')");
        $stmt->execute([$fullname, $username, $passwordHash]);

        header("Location: ../login.php?success=registered");
        exit();
    } catch (PDOException $e) {
        die("System registration anomaly: " . $e->getMessage());
    }
}
?>