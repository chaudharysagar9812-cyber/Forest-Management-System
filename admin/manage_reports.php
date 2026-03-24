<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit();
}

$message = '';

// Handle status update
if (isset($_GET['update_status']) && isset($_GET['id'])) {
    $report_id = (int)$_GET['id'];
    $new_status = $_GET['update_status'];
    
    if (in_array($new_status, ['pending', 'in_progress', 'resolved'])) {
        $stmt = $conn->prepare("UPDATE reports SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $report_id);
        if ($stmt->execute()) {
            $message = '<div class="alert alert-success">Report status updated successfully!</div>';
        } else {
            $message = '<div class="alert alert-error">Failed to update status!</div>';
        }
        $stmt->close();
    }
}

// Handle report deletion
if (isset($_GET['delete']) && $_GET['delete'] > 0) {
    $delete_id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM reports WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    if ($stmt->execute()) {
        $message = '<div class="alert alert-success">Report deleted successfully!</div>';
    } else {
        $message = '<div class="alert alert-error">Failed to delete report!</div>';
    }
    $stmt->close();
}

// Get filter
$filter = $_GET['filter'] ?? 'all';

// Build query
$query = "SELECT r.*, u.full_name, u.email, f.name as forest_name 
          FROM reports r 
          LEFT JOIN users u ON r.user_id = u.id 
          LEFT JOIN forests f ON r.forest_id = f.id";

if ($filter != 'all') {
    $query .= " WHERE r.status = '$filter'";
}

$query .= " ORDER BY r.created_at DESC";

$reports = $conn->query($query);

$page_title = "Manage Reports";
include '../includes/header.php';
?>
<div class="card" style="background: linear-gradient(135deg, rgba(45, 80, 22, 0.05) 0%, rgba(74, 124, 42, 0.05) 100%);">
    <div class="card-header" style="display: flex; align-items: center; gap: 1rem;">
        <span style="font-size: 2.5rem;">📋</span>
        <div>
            <h2 style="margin: 0;">Manage Reports</h2>
            <p style="margin: 0.5rem 0 0 0; color: var(--text-light);">Total: <?php echo $reports->num_rows; ?> reports</p>
        </div>
    </div>
    <?php echo $message; ?>
    <div style="display: flex; gap: 1rem; margin-top: 1.5rem; flex-wrap: wrap;">
        <a href="?filter=all" class="btn <?php echo $filter == 'all' ? 'btn-primary' : ''; ?>" style="padding: 0.75rem 1.5rem;">
            📊 All Reports
        </a>
        <a href="?filter=pending" class="btn <?php echo $filter == 'pending' ? 'btn-primary' : ''; ?>" style="padding: 0.75rem 1.5rem;">
            ⏳ Pending
        </a>
        <a href="?filter=in_progress" class="btn <?php echo $filter == 'in_progress' ? 'btn-primary' : ''; ?>" style="padding: 0.75rem 1.5rem;">
            🔄 In Progress
        </a>
        <a href="?filter=resolved" class="btn <?php echo $filter == 'resolved' ? 'btn-primary' : ''; ?>" style="padding: 0.75rem 1.5rem;">
            ✅ Resolved
        </a>
    </div>
</div>

<div class="card">
    <?php if ($reports->num_rows > 0): ?>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>User</th>
                        <th>Forest</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($report = $reports->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <?php if ($report['image_path'] && file_exists('../' . $report['image_path'])): ?>
                                    <img src="../<?php echo htmlspecialchars($report['image_path']); ?>" alt="Report image" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                <?php else: ?>
                                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #95a5a6 0%, #7f8c8d 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: white;">📷</div>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $report['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($report['title']); ?></strong></td>
                            <td>
                                <?php
                                $type_icons = [
                                    'fire' => '🔥',
                                    'illegal_logging' => '🪓',
                                    'wildlife' => '🦋',
                                    'pollution' => '🌫️',
                                    'other' => '📝'
                                ];
                                $icon = $type_icons[$report['report_type']] ?? '📋';
                                ?>
                                <span class="badge badge-info">
                                    <?php echo $icon . ' ' . ucfirst(str_replace('_', ' ', $report['report_type'])); ?>
                                </span>
                            </td>
                            <td>
                                <strong><?php echo htmlspecialchars($report['full_name']); ?></strong><br>
                                <small style="color: var(--text-light);"><?php echo htmlspecialchars($report['email']); ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($report['forest_name'] ?? 'N/A'); ?></td>
                            <td>
                                <?php
                                $badge_class = $report['status'] == 'resolved' ? 'badge-success' : 
                                             ($report['status'] == 'in_progress' ? 'badge-warning' : 'badge-danger');
                                ?>
                                <span class="badge <?php echo $badge_class; ?>"><?php echo ucfirst($report['status']); ?></span>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($report['created_at'])); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="view_report.php?id=<?php echo $report['id']; ?>" class="btn" style="padding: 0.3rem 0.8rem; font-size: 0.85rem;">👁️ View</a>
                                    <?php if ($report['status'] != 'resolved'): ?>
                                        <a href="?update_status=resolved&id=<?php echo $report['id']; ?>" class="btn btn-success" style="padding: 0.3rem 0.8rem; font-size: 0.85rem;">✅ Resolve</a>
                                    <?php endif; ?>
                                    <a href="?delete=<?php echo $report['id']; ?>" class="btn btn-danger" style="padding: 0.3rem 0.8rem; font-size: 0.85rem;" 
                                       onclick="return confirm('Are you sure you want to delete this report?');">🗑️ Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div style="text-align: center; padding: 3rem; color: var(--text-light);">
            <div style="font-size: 4rem; margin-bottom: 1rem;">📭</div>
            <p style="font-size: 1.2rem;">No reports found.</p>
            <p>Reports will appear here once users start submitting them.</p>
        </div>
    <?php endif; ?>
</div>
<?php include '../includes/footer.php'; ?>

