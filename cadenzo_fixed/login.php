<?php 
    $page_title = "Account Login"; 
    $extra_css = "login.css";
    $extra_js = "validation.js";
    include 'includes/header.php';
    include 'includes/navbar.php';
?>

<div class="auth-wrapper">
    <div class="auth-card">
        <h2>Welcome Back</h2>
        <p class="auth-subtitle">Log in to manage your cart and view instrument availability.</p>
        
        <form id="loginForm" action="actions/login_action.php" method="POST" novalidate>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" class="input-field" placeholder="Enter your username">
                <span class="error-msg" id="usernameError"></span>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="input-field" placeholder="Enter your password">
                <span class="error-msg" id="passwordError"></span>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">Login</button>
        </form>
        
        <p class="auth-footer">Don't have an account? <a href="register.php">Register here</a></p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>