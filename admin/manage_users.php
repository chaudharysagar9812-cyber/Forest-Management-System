<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit();
}

$message = '';

// Handle user deletion
if (isset($_GET['delete']) && $_GET['delete'] > 0) {
    $delete_id = (int)$_GET['delete'];
    if ($delete_id != $_SESSION['user_id']) { // Prevent self-deletion
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'user'");
        $stmt->bind_param("i", $delete_id);
        if ($stmt->execute()) {
            $message = '<div class="alert alert-success">User deleted successfully!</div>';
        } else {
            $message = '<div class="alert alert-error">Failed to delete user!</div>';
        }
        $stmt->close();
    } else {
        $message = '<div class="alert alert-error">You cannot delete yourself!</div>';
    }
}

// Get all users
$users = $conn->query("SELECT id, username, email, full_name, created_at FROM users WHERE role = 'user' ORDER BY created_at DESC");

$page_title = "Manage Users";
include '../includes/header.php';
?>
<div class="card" style="background: linear-gradient(135deg, rgba(45, 80, 22, 0.05) 0%, rgba(74, 124, 42, 0.05) 100%);">
    <div class="card-header" style="display: flex; align-items: center; gap: 1rem;">
        <span style="font-size: 2.5rem;">👥</span>
        <div>
            <h2 style="margin: 0;">Manage Users</h2>
            <p style="margin: 0.5rem 0 0 0; color: var(--text-light);">View and manage all registered users (<?php echo $users->num_rows; ?> total)</p>
        </div>
    </div>
    <?php echo $message; ?>
</div>

<div class="card">
    <?php if ($users->num_rows > 0): ?>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Registered</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($user = $users->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $user['id']; ?></td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 0.5rem;">
                                    <div style="width: 40px; height: 40px; background: linear-gradient(135deg, var(--secondary-color) 0%, var(--accent-color) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                                        <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                                    </div>
                                    <strong><?php echo htmlspecialchars($user['username']); ?></strong>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                            <td>
                                <a href="?delete=<?php echo $user['id']; ?>" class="btn btn-danger" style="padding: 0.3rem 0.8rem; font-size: 0.85rem;" 
                                   onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.');">🗑️ Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div style="text-align: center; padding: 3rem; color: var(--text-light);">
            <div style="font-size: 4rem; margin-bottom: 1rem;">👤</div>
            <p style="font-size: 1.2rem;">No users found.</p>
            <p>Users will appear here once they register.</p>
        </div>
    <?php endif; ?>
</div>
<?php include '../includes/footer.php'; ?>

