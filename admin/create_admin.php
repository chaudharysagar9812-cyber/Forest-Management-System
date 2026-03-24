<?php
/**
 * Admin User Creation/Reset Script
 * Run this file once to create or reset the admin user
 * Access: http://localhost/forest/admin/create_admin.php
 * DELETE THIS FILE after use for security!
 */

require_once '../config/database.php';

$message = '';
$error = '';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? 'admin');
    $password = $_POST['password'] ?? '';
    $email = trim($_POST['email'] ?? 'admin@forest.com');
    $full_name = trim($_POST['full_name'] ?? 'Administrator');
    
    if (empty($username) || empty($password)) {
        $error = 'Username and password are required!';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long!';
    } else {
        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Check if admin user already exists
        $check_stmt = $conn->prepare("SELECT id FROM users WHERE username = ? AND role = 'admin'");
        $check_stmt->bind_param("s", $username);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            // Update existing admin
            $update_stmt = $conn->prepare("UPDATE users SET password = ?, email = ?, full_name = ? WHERE username = ? AND role = 'admin'");
            $update_stmt->bind_param("ssss", $hashed_password, $email, $full_name, $username);
            if ($update_stmt->execute()) {
                $message = "Admin user '$username' password has been reset successfully!";
            } else {
                $error = "Failed to update admin user: " . $conn->error;
            }
            $update_stmt->close();
        } else {
            // Create new admin user
            $insert_stmt = $conn->prepare("INSERT INTO users (username, email, password, full_name, role) VALUES (?, ?, ?, ?, 'admin')");
            $insert_stmt->bind_param("ssss", $username, $email, $hashed_password, $full_name);
            if ($insert_stmt->execute()) {
                $message = "Admin user '$username' created successfully!";
            } else {
                $error = "Failed to create admin user: " . $conn->error;
            }
            $insert_stmt->close();
        }
        $check_stmt->close();
    }
}

// Check existing admin users
$existing_admins = $conn->query("SELECT id, username, email, full_name FROM users WHERE role = 'admin'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create/Reset Admin User</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <div class="card" style="max-width: 600px; margin: 3rem auto;">
            <div class="card-header">
                <h2>🔐 Create/Reset Admin User</h2>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($message): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($message); ?>
                    <p style="margin-top: 1rem;">
                        <a href="login.php" class="btn btn-primary">Go to Login Page</a>
                    </p>
                </div>
            <?php endif; ?>
            
            <?php if ($existing_admins->num_rows > 0): ?>
                <div style="background: var(--bg-light); padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                    <h3 style="color: var(--primary-color); margin-bottom: 0.5rem;">Existing Admin Users:</h3>
                    <ul>
                        <?php while ($admin = $existing_admins->fetch_assoc()): ?>
                            <li>
                                <strong><?php echo htmlspecialchars($admin['username']); ?></strong> 
                                (<?php echo htmlspecialchars($admin['email']); ?>)
                            </li>
                        <?php endwhile; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username *</label>
                    <input type="text" id="username" name="username" value="admin" required>
                </div>
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" value="admin@forest.com" required>
                </div>
                <div class="form-group">
                    <label for="full_name">Full Name *</label>
                    <input type="text" id="full_name" name="full_name" value="Administrator" required>
                </div>
                <div class="form-group">
                    <label for="password">Password *</label>
                    <input type="password" id="password" name="password" required minlength="6" placeholder="Enter new password (min 6 characters)">
                    <small style="color: var(--text-light);">Minimum 6 characters</small>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <?php echo $existing_admins->num_rows > 0 ? 'Reset Admin Password' : 'Create Admin User'; ?>
                </button>
            </form>
            
            <div style="margin-top: 2rem; padding: 1rem; background: #fff3cd; border-radius: 8px; border-left: 4px solid #ffc107;">
                <p style="margin: 0; color: #856404;">
                    <strong>⚠️ Security Warning:</strong> Delete this file after creating/resetting the admin user!
                </p>
            </div>
            
            <div style="margin-top: 1rem; text-align: center;">
                <a href="login.php" class="btn">Back to Login</a>
                <a href="../index.php" class="btn">Go to Home</a>
            </div>
        </div>
    </div>
</body>
</html>

