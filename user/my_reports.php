<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Get all reports by user
$reports = $conn->query("SELECT r.*, f.name as forest_name 
                        FROM reports r 
                        LEFT JOIN forests f ON r.forest_id = f.id 
                        WHERE r.user_id = $user_id
                        ORDER BY r.created_at DESC");

$page_title = "My Reports";
include '../includes/header.php';
?>
<div class="card" style="background: linear-gradient(135deg, rgba(45, 80, 22, 0.05) 0%, rgba(74, 124, 42, 0.05) 100%);">
    <div class="card-header" style="display: flex; align-items: center; gap: 1rem;">
        <span style="font-size: 2.5rem;">📊</span>
        <div>
            <h2 style="margin: 0;">My Reports</h2>
            <p style="margin: 0.5rem 0 0 0; color: var(--text-light);">View and manage all your submitted reports (<?php echo $reports->num_rows; ?> total)</p>
        </div>
    </div>
</div>

<?php if ($reports->num_rows > 0): ?>
    <div class="card">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Type</th>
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
                                <a href="view_report.php?id=<?php echo $report['id']; ?>" class="btn" style="padding: 0.3rem 0.8rem; font-size: 0.85rem;">👁️ View</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php else: ?>
    <div class="card" style="text-align: center; padding: 3rem;">
        <div style="font-size: 5rem; margin-bottom: 1rem;">📭</div>
        <h3 style="color: var(--primary-color); margin-bottom: 1rem;">No Reports Yet</h3>
        <p style="color: var(--text-light); margin-bottom: 2rem;">You haven't submitted any reports yet. Start helping protect our forests!</p>
        <a href="report_issue.php" class="btn btn-primary" style="padding: 1rem 2rem; font-size: 1.1rem;">📝 Create Your First Report</a>
    </div>
<?php endif; ?>
<?php include '../includes/footer.php'; ?>

