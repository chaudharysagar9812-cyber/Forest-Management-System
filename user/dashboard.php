<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header('Location: login.php');
    exit();
}

// Get user statistics
$user_id = $_SESSION['user_id'];

// Total reports by user
$result = $conn->query("SELECT COUNT(*) as count FROM reports WHERE user_id = $user_id");
$total_reports = $result->fetch_assoc()['count'];

// Pending reports
$result = $conn->query("SELECT COUNT(*) as count FROM reports WHERE user_id = $user_id AND status = 'pending'");
$pending_reports = $result->fetch_assoc()['count'];

// Resolved reports
$result = $conn->query("SELECT COUNT(*) as count FROM reports WHERE user_id = $user_id AND status = 'resolved'");
$resolved_reports = $result->fetch_assoc()['count'];

// Recent reports
$recent_reports = $conn->query("SELECT r.*, f.name as forest_name 
                                FROM reports r 
                                LEFT JOIN forests f ON r.forest_id = f.id 
                                WHERE r.user_id = $user_id
                                ORDER BY r.created_at DESC 
                                LIMIT 5");

$page_title = "User Dashboard";
include '../includes/header.php';
?>
<div class="card" style="background: linear-gradient(135deg, rgba(45, 80, 22, 0.05) 0%, rgba(74, 124, 42, 0.05) 100%); border-left: 4px solid var(--primary-color);">
    <div class="card-header" style="display: flex; align-items: center; gap: 1rem;">
        <span style="font-size: 2.5rem;">👋</span>
        <div>
            <h2 style="margin: 0;">Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h2>
            <p style="margin: 0.5rem 0 0 0; color: var(--text-light);">Manage your forest reports and activities from this dashboard.</p>
        </div>
    </div>
</div>

<div class="dashboard-grid">
    <div class="stat-card" style="background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);">
        <div style="font-size: 3rem; margin-bottom: 0.5rem;">📋</div>
        <h3><?php echo $total_reports; ?></h3>
        <p>Total Reports</p>
        <small style="opacity: 0.9;">Your submissions</small>
    </div>
    <div class="stat-card" style="background: linear-gradient(135deg, #e67e22 0%, #d35400 100%);">
        <div style="font-size: 3rem; margin-bottom: 0.5rem;">⏳</div>
        <h3><?php echo $pending_reports; ?></h3>
        <p>Pending Reports</p>
        <small style="opacity: 0.9;">Under review</small>
    </div>
    <div class="stat-card" style="background: linear-gradient(135deg, var(--success) 0%, #229954 100%);">
        <div style="font-size: 3rem; margin-bottom: 0.5rem;">✅</div>
        <h3><?php echo $resolved_reports; ?></h3>
        <p>Resolved Reports</p>
        <small style="opacity: 0.9;">Completed</small>
    </div>
    <div class="stat-card" style="background: linear-gradient(135deg, var(--secondary-color) 0%, var(--accent-color) 100%);">
        <div style="font-size: 3rem; margin-bottom: 0.5rem;">🌲</div>
        <h3>Explore</h3>
        <p>Forest Explorer</p>
        <small style="opacity: 0.9;">Discover forests</small>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 style="display: flex; align-items: center; gap: 0.5rem;">
            <span>⚡</span> Quick Actions
        </h2>
    </div>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-top: 1rem;">
        <a href="report_issue.php" class="btn btn-primary" style="padding: 1.5rem; text-align: center; display: flex; flex-direction: column; align-items: center; gap: 0.5rem;">
            <span style="font-size: 2.5rem;">📝</span>
            <span>Report New Issue</span>
        </a>
        <a href="view_forests.php" class="btn btn-success" style="padding: 1.5rem; text-align: center; display: flex; flex-direction: column; align-items: center; gap: 0.5rem;">
            <span style="font-size: 2.5rem;">🌲</span>
            <span>View Forests</span>
        </a>
        <a href="my_reports.php" class="btn" style="padding: 1.5rem; text-align: center; display: flex; flex-direction: column; align-items: center; gap: 0.5rem; background: var(--accent-color);">
            <span style="font-size: 2.5rem;">📊</span>
            <span>My Reports</span>
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Recent Reports</h2>
    </div>
    <?php if ($recent_reports->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Forest</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($report = $recent_reports->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($report['title']); ?></td>
                        <td><span class="badge badge-info"><?php echo ucfirst(str_replace('_', ' ', $report['report_type'])); ?></span></td>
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
                            <a href="view_report.php?id=<?php echo $report['id']; ?>" class="btn" style="padding: 0.3rem 0.8rem; font-size: 0.85rem;">View</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No reports yet. <a href="report_issue.php">Create your first report</a>!</p>
    <?php endif; ?>
</div>
<?php include '../includes/footer.php'; ?>

