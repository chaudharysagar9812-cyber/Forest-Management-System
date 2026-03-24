<?php
session_start();
require_once '../config/database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($username) || empty($email)) {
        $error = 'Please provide both username and email for verification!';
    } elseif (!empty($new_password)) {
        // Password reset mode
        if (strlen($new_password) < 6) {
            $error = 'Password must be at least 6 characters long!';
        } elseif ($new_password !== $confirm_password) {
            $error = 'Passwords do not match!';
        } else {
            // Verify username and email match a user account
            $stmt = $conn->prepare("SELECT id, username, email FROM users WHERE username = ? AND email = ? AND role = 'user'");
            $stmt->bind_param("ss", $username, $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows == 1) {
                // Reset password
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $update_stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = ? AND email = ? AND role = 'user'");
                $update_stmt->bind_param("sss", $hashed_password, $username, $email);
                
                if ($update_stmt->execute()) {
                    $success = 'Password reset successfully! You can now login with your new password.';
                    // Clear form
                    $username = $email = '';
                } else {
                    $error = 'Failed to reset password. Please try again.';
                }
                $update_stmt->close();
            } else {
                $error = 'Invalid username or email! No matching user account found.';
            }
            $stmt->close();
        }
    } else {
        // Verification mode - just check if account exists
        $stmt = $conn->prepare("SELECT id, username, email FROM users WHERE username = ? AND email = ? AND role = 'user'");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $success = 'Account verified! Please enter your new password below.';
        } else {
            $error = 'Invalid username or email! No matching user account found.';
        }
        $stmt->close();
    }
}

$page_title = "Forgot Password - User";
include '../includes/header.php';
?>

<div class="auth-container" style="max-width: 500px;">
    <div style="text-align: center; margin-bottom: 2rem;">
        <div style="font-size: 3rem; margin-bottom: 0.5rem;">🔐</div>
        <h2>Reset Password</h2>
        <p style="color: var(--text-light); margin-top: 0.5rem;">Enter your username and email to reset your password</p>
    </div>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    
    <?php if ($success && empty($new_password)): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    
    <?php if ($success && !empty($new_password)): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($success); ?>
            <div style="margin-top: 1rem;">
                <a href="login.php" class="btn btn-primary" style="width: 100%;">Go to Login</a>
            </div>
        </div>
    <?php else: ?>
        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username *</label>
                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username ?? ''); ?>" required placeholder="Enter your username">
            </div>
            
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>" required placeholder="Enter your registered email">
            </div>
            
            <?php if ($success && empty($new_password)): ?>
                <div class="form-group">
                    <label for="new_password">New Password *</label>
                    <div style="position: relative;">
                        <input type="password" id="new_password" name="new_password" required minlength="6" placeholder="Enter new password (min 6 characters)" style="padding-right: 45px;">
                        <button type="button" onclick="togglePasswordVisibility('new_password', 'newPasswordIcon')" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; font-size: 1.2rem; padding: 5px; color: var(--text-light); transition: all 0.3s; border-radius: 4px;" onmouseover="this.style.background='rgba(0,0,0,0.05)'; this.style.color='var(--primary-color)'" onmouseout="this.style.background='none'; this.style.color='var(--text-light)'" title="Show password">
                            <span id="newPasswordIcon">👁️</span>
                        </button>
                    </div>
                    <small style="color: var(--text-light);">Minimum 6 characters</small>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm New Password *</label>
                    <div style="position: relative;">
                        <input type="password" id="confirm_password" name="confirm_password" required minlength="6" placeholder="Confirm new password" style="padding-right: 45px;">
                        <button type="button" onclick="togglePasswordVisibility('confirm_password', 'confirmPasswordIcon')" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; font-size: 1.2rem; padding: 5px; color: var(--text-light); transition: all 0.3s; border-radius: 4px;" onmouseover="this.style.background='rgba(0,0,0,0.05)'; this.style.color='var(--primary-color)'" onmouseout="this.style.background='none'; this.style.color='var(--text-light)'" title="Show password">
                            <span id="confirmPasswordIcon">👁️</span>
                        </button>
                    </div>
                </div>
            <?php endif; ?>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">
                <?php echo ($success && empty($new_password)) ? 'Reset Password' : 'Verify Account'; ?>
            </button>
        </form>
    <?php endif; ?>
    
    <div style="text-align: center; margin-top: 1.5rem;">
        <a href="login.php" style="color: var(--primary-color); text-decoration: none;">← Back to Login</a>
        <span style="margin: 0 0.5rem; color: var(--text-light);">|</span>
        <a href="register.php" style="color: var(--primary-color); text-decoration: none;">Create New Account</a>
    </div>
    
    <div style="margin-top: 1.5rem; padding: 1rem; background: #e3f2fd; border-radius: 8px; border-left: 4px solid #2196f3;">
        <p style="margin: 0; color: #1565c0; font-size: 0.9rem;">
            <strong>💡 Need Help?</strong><br>
            If you're having trouble resetting your password, contact support at 
            <a href="mailto:support@forestmanagement.com" style="color: var(--primary-color);">support@forestmanagement.com</a> 
            or call <a href="tel:+9812214009" style="color: var(--primary-color);">+9812214009</a>.
        </p>
    </div>
</div>

<script>
    function togglePasswordVisibility(inputId, iconId) {
        const passwordInput = document.getElementById(inputId);
        const passwordIcon = document.getElementById(iconId);
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            passwordIcon.textContent = '🙈';
            passwordIcon.title = 'Hide password';
        } else {
            passwordInput.type = 'password';
            passwordIcon.textContent = '👁️';
            passwordIcon.title = 'Show password';
        }
    }
</script>

<?php include '../includes/footer.php'; ?>

