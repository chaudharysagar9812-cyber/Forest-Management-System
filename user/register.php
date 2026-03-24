<?php
session_start();
require_once '../config/database.php';

$error = '';
$success = '';

// CSRF token (simple protection for register POST)
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

// Used to repopulate inputs on validation errors
$username = '';
$email = '';
$full_name = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $posted_token = $_POST['csrf_token'] ?? '';
    if (!is_string($posted_token) || !hash_equals($csrf_token, $posted_token)) {
        $error = 'Invalid form submission. Please refresh and try again.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $full_name = trim($_POST['full_name'] ?? '');

        $strlen = function ($v) {
            return function_exists('mb_strlen') ? mb_strlen($v) : strlen($v);
        };

        if ($username === '' || $email === '' || $password === '' || $confirm_password === '' || $full_name === '') {
            $error = 'Please fill in all fields!';
        } elseif ($strlen($full_name) < 2) {
            $error = 'Full name must be at least 2 characters!';
        } elseif ($strlen($full_name) > 100) {
            $error = 'Full name is too long (max 100 characters)!';
        } elseif (!preg_match('/^(?=.*[A-Za-z])[A-Za-z ]+$/', $full_name)) {
            $error = 'Full name must contain letters only (spaces allowed).';
        } elseif ($strlen($username) < 3 || $strlen($username) > 50) {
            $error = 'Username must be between 3 and 50 characters!';
        } elseif (!preg_match('/^[A-Za-z0-9_]+$/', $username)) {
            $error = 'Username can contain only letters, numbers, and underscores!';
        } elseif ($strlen($email) > 100) {
            $error = 'Email is too long (max 100 characters)!';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address!';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters long!';
        } elseif ($password !== $confirm_password) {
            $error = 'Passwords do not match!';
        } elseif (!preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
            $error = 'Password must include at least one letter and one number!';
        } else {
            // Normalize email for consistent uniqueness checks.
            $email_normalized = strtolower($email);

            // Check username uniqueness
            $check_stmt = $conn->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
            if (!$check_stmt) {
                $error = 'Registration failed! Please try again.';
            } else {
                $check_stmt->bind_param("s", $username);
                $check_stmt->execute();
                $result = $check_stmt->get_result();

                if ($result && $result->num_rows > 0) {
                    $error = 'Username already exists!';
                }
                $check_stmt->close();
            }

            // Check email uniqueness
            if ($error === '') {
                $check_stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
                if (!$check_stmt) {
                    $error = 'Registration failed! Please try again.';
                } else {
                    $check_stmt->bind_param("s", $email_normalized);
                    $check_stmt->execute();
                    $result = $check_stmt->get_result();

                    if ($result && $result->num_rows > 0) {
                        $error = 'Email already exists!';
                    }
                    $check_stmt->close();
                }
            }

            // Create user
            if ($error === '') {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $conn->prepare("INSERT INTO users (username, email, password, full_name, role) VALUES (?, ?, ?, ?, 'user')");
                if (!$stmt) {
                    $error = 'Registration failed! Please try again.';
                } else {
                    $stmt->bind_param("ssss", $username, $email_normalized, $hashed_password, $full_name);
                    if ($stmt->execute()) {
                        $success = 'Registration successful! You can now <a href="login.php" style="color: var(--success);">login</a>.';
                        $username = $email = $full_name = '';
                    } else {
                        if (stripos($conn->error, 'duplicate') !== false) {
                            $error = 'Username or email already exists!';
                        } else {
                            $error = 'Registration failed! Please try again.';
                        }
                    }
                    $stmt->close();
                }
            }
        }
    }
}

$page_title = "User Registration";
include '../includes/header.php';
?>
<div class="auth-container">
    <h2>User Registration</h2>
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    <form method="POST" action="">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8'); ?>">
        <div class="form-group">
            <label for="full_name">Full Name</label>
            <input type="text" id="full_name" name="full_name" required value="<?php echo htmlspecialchars($full_name, ENT_QUOTES, 'UTF-8'); ?>">
        </div>
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required value="<?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>">
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required minlength="6" autocomplete="new-password">
        </div>
        <div class="form-group">
            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" required minlength="6" autocomplete="new-password">
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%;">Register</button>
    </form>
    <p style="text-align: center; margin-top: 1rem;">
        Already have an account? <a href="login.php" style="color: var(--primary-color);">Login here</a>
    </p>
    <p style="text-align: center; margin-top: 0.5rem;">
        <a href="../index.php" style="color: var(--text-light);">Back to Home</a>
    </p>
</div>
<?php include '../includes/footer.php'; ?>

