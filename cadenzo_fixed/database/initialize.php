<?php
/**
 * CADENZO Database Initializer
 * Run once in your browser: http://localhost/CADENZO/database/initialize.php
 * This creates and seeds the cadenzo.db SQLite file in the /database/ folder.
 * DELETE this file before going live.
 */

$databaseFile = __DIR__ . '/cadenzo.db'; // Matches the path in includes/db.php

echo "<h2>CADENZO Database Initializer</h2>";

try {
    $pdo = new PDO("sqlite:" . $databaseFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "✔ Database file created at: <code>$databaseFile</code><br>";

    // Create tables
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id            INTEGER PRIMARY KEY AUTOINCREMENT,
            username      TEXT NOT NULL UNIQUE,
            password_hash TEXT NOT NULL,
            fullname      TEXT NOT NULL,
            role          TEXT NOT NULL DEFAULT 'customer'
        );

        CREATE TABLE IF NOT EXISTS products (
            id       INTEGER PRIMARY KEY AUTOINCREMENT,
            name     TEXT NOT NULL,
            category TEXT NOT NULL,
            price    REAL NOT NULL,
            stock    INTEGER NOT NULL DEFAULT 0
        );

        CREATE TABLE IF NOT EXISTS carts (
            id         INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id    INTEGER NOT NULL,
            product_id INTEGER NOT NULL,
            quantity   INTEGER NOT NULL DEFAULT 1,
            FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE CASCADE,
            FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
        );
    ");

    echo "✔ Tables created.<br>";

    // Seed products
    $productCount = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    if ($productCount == 0) {
        $insert = $pdo->prepare("INSERT INTO products (name, category, price, stock) VALUES (?, ?, ?, ?)");
        $insert->execute(['Fender Stratocaster Electric Guitar',    'guitars',   899.99, 5]);
        $insert->execute(['Yamaha Stage Custom Drum Kit',           'drums',     649.00, 0]);
        $insert->execute(['Roland Phantom Synthesizer Workstation', 'keyboards', 1450.00, 3]);
        echo "✔ Sample products seeded.<br>";
    }

    // Seed admin account
    $adminCount = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
    if ($adminCount == 0) {
        $adminHash = password_hash('cadenzoadmin123', PASSWORD_BCRYPT);
        $insert    = $pdo->prepare("INSERT INTO users (username, password_hash, fullname, role) VALUES (?, ?, ?, ?)");
        $insert->execute(['admin', $adminHash, 'Head Warehouse Admin', 'admin']);
        echo "✔ Admin account created. Username: <strong>admin</strong> / Password: <strong>cadenzoadmin123</strong><br>";
    }

    echo "<p style='color:green;font-weight:bold;margin-top:1rem;'>
        Setup complete! <strong>Delete this file before going live.</strong>
    </p>";

} catch (Exception $e) {
    echo "<p style='color:red;font-weight:bold;'>Initialization failed: " . htmlspecialchars($e->getMessage()) . "</p>";
}
?>
