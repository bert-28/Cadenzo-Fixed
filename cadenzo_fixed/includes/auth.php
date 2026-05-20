<?php
require_once __DIR__ . '/session.php';

function isUserLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
}

function enforceAuthentication() {
    if (!isUserLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

function enforceAdminPrivileges() {
    if (!isAdmin()) {
        header("Location: index.php");
        exit();
    }
}
?>