<?php require_once __DIR__ . '/auth.php'; ?>
<nav class="navbar">
    <div class="nav-container">
        <a href="index.php" class="nav-logo">
            <span>CADENZO</span>
        </a>

        <ul class="nav-menu">
            <li><a href="index.php" class="nav-link">Home</a></li>
            <li><a href="shop.php" class="nav-link">Shop</a></li>

            <?php if (isUserLoggedIn()): ?>
                <li><a href="cart.php" class="nav-link">Cart</a></li>
                <li><a href="profile.php" class="nav-link">Profile</a></li>
                <?php if (isAdmin()): ?>
                    <li><a href="admin.php" class="nav-link admin-flag">Admin Panel</a></li>
                <?php endif; ?>
                <li><a href="logout.php" class="btn btn-nav-logout">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php" class="btn btn-nav-login">Login</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>
<main class="main-content">
