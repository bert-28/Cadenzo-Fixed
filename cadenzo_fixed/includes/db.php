<?php
try {
    // Dynamically map pathing straight to database directory folder file
    $db_path = __DIR__ . '/../database/cadenzo.db';
    
    $pdo = new PDO("sqlite:" . $db_path);
    // Configure error alerts to intercept invalid database adjustments gracefully
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Explicitly enforce SQLite foreign key constraints
    $pdo->exec("PRAGMA foreign_keys = ON;");
} catch (PDOException $e) {
    die("Database Connection Failure: " . $e->getMessage());
}
?>