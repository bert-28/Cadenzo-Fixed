<?php 
    $page_title = "Create Account"; 
    $extra_css = "register.css"; // Uses same structural styles as login
    $extra_js = "validation.js";
    include 'includes/header.php';
    include 'includes/navbar.php';
?>

<div class="auth-wrapper">
    <div class="auth-card">
        <h2>Join CADENZO</h2>
        <p class="auth-subtitle">Create an account to track your orders and save items.</p>
        
        <form id="registerForm" action="actions/register_action.php" method="POST" novalidate>
            <div class="form-group">
                <label for="fullname">Full Name</label>
                <input type="text" id="fullname" name="fullname" class="input-field" placeholder="e.g., John Doe">
                <span class="error-msg" id="fullnameError"></span>
            </div>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" class="input-field" placeholder="Choose a unique username">
                <span class="error-msg" id="usernameError"></span>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="input-field" placeholder="Minimum 6 characters">
                <span class="error-msg" id="passwordError"></span>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" class="input-field" placeholder="Re-enter password">
                <span class="error-msg" id="confirmPasswordError"></span>
            </div>
            
            <button type="submit" class="btn btn-accent btn-block">Register Account</button>
        </form>
        
        <p class="auth-footer">Already have an account? <a href="login.php">Login here</a></p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>