<?php
require_once '../includes/db.php';
require_once '../includes/session.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        die("Please complete all authorization form fields.");
    }

    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // Verify cryptographically hashed security parameters
        if ($user && password_verify($password, $user['password_hash'])) {
            // Write session parameters to local memory
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['fullname'] = $user['fullname'];

            // Execute hybrid tracking synchronization mechanics
            synchronizeGuestCartToDatabase($user['id'], $pdo);

            // Dynamically route users based on system authority groups
            if ($user['role'] === 'admin') {
                header("Location: ../admin.php");
            } else {
                header("Location: ../profile.php");
            }
            exit();
        } else {
            die("Authentication rejected: Invalid username or password.");
        }
    } catch (PDOException $e) {
        die("Internal authentication module crash: " . $e->getMessage());
    }
}
?>