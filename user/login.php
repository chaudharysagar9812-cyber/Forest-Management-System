<?php
session_start();
require_once '../config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (!empty($username) && !empty($password)) {
        $stmt = $conn->prepare("SELECT id, username, password, role, full_name FROM users WHERE username = ? AND role = 'user'");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['full_name'] = $user['full_name'];
                header('Location: dashboard.php');
                exit();
            } else {
                $error = 'Invalid password!';
            }
        } else {
            $error = 'Invalid username or you are not a registered user!';
        }
        $stmt->close();
    } else {
        $error = 'Please fill in all fields!';
    }
}

$page_title = "User Login";
include '../includes/header.php';
?>
<div class="auth-container">
    <h2>User Login</h2>
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="POST" action="">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <div style="position: relative;">
                <input type="password" id="password" name="password" required style="padding-right: 45px;">
                <button type="button" id="togglePassword" onclick="togglePasswordVisibility()" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; font-size: 1.2rem; padding: 5px; color: var(--text-light); transition: all 0.3s; border-radius: 4px;" onmouseover="this.style.background='rgba(0,0,0,0.05)'; this.style.color='var(--primary-color)'" onmouseout="this.style.background='none'; this.style.color='var(--text-light)'" title="Show password">
                    <span id="passwordIcon">👁️</span>
                </button>
            </div>
        </div>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; font-size: 0.9rem; color: var(--text-dark);">
                <input type="checkbox" id="rememberMe" name="rememberMe" style="width: auto; margin: 0;">
                <span>Remember me</span>
            </label>
            <a href="forgot_password.php" style="color: var(--primary-color); text-decoration: none; font-size: 0.9rem;">Forgot Password?</a>
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
    </form>
    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const passwordIcon = document.getElementById('passwordIcon');
            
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
    <p style="text-align: center; margin-top: 1rem;">
        Don't have an account? <a href="register.php" style="color: var(--primary-color);">Register here</a>
    </p>
    <p style="text-align: center; margin-top: 0.5rem;">
        <a href="../index.php" style="color: var(--text-light);">Back to Home</a>
    </p>
</div>
<?php include '../includes/footer.php'; ?>

