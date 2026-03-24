<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit();
}

$report_id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("SELECT r.*, f.name as forest_name, u.full_name as user_name, u.email as user_email 
                       FROM reports r 
                       LEFT JOIN forests f ON r.forest_id = f.id 
                       LEFT JOIN users u ON r.user_id = u.id 
                       WHERE r.id = ?");
$stmt->bind_param("i", $report_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header('Location: manage_reports.php');
    exit();
}

$report = $result->fetch_assoc();
$stmt->close();

$page_title = "View Report";
include '../includes/header.php';
?>
<div class="card">
    <div class="card-header" style="display: flex; align-items: center; gap: 1rem;">
        <span style="font-size: 2rem;">
            <?php
            $type_icons = [
                'fire' => '🔥',
                'illegal_logging' => '🪓',
                'wildlife' => '🦋',
                'pollution' => '🌫️',
                'other' => '📝'
            ];
            echo $type_icons[$report['report_type']] ?? '📋';
            ?>
        </span>
        <h2 style="margin: 0;"><?php echo htmlspecialchars($report['title']); ?></h2>
    </div>
    
    <?php if ($report['image_path'] && file_exists('../' . $report['image_path'])): ?>
        <div style="margin-bottom: 1.5rem; text-align: center;">
            <img src="../<?php echo htmlspecialchars($report['image_path']); ?>" alt="Report Image" style="max-width: 100%; max-height: 500px; object-fit: contain; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); cursor: pointer;" onclick="window.open(this.src, '_blank')" title="Click to view full size">
            <p style="margin-top: 0.5rem; color: var(--text-light); font-size: 0.9rem;">Click image to view full size</p>
        </div>
    <?php endif; ?>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem; margin-bottom: 1.5rem; padding: 1.5rem; background: var(--bg-light); border-radius: 10px;">
        <div>
            <p style="margin: 0.5rem 0; color: var(--text-light);"><strong>Type:</strong></p>
            <span class="badge badge-info" style="font-size: 1rem; padding: 0.5rem 1rem;">
                <?php echo ucfirst(str_replace('_', ' ', $report['report_type'])); ?>
            </span>
        </div>
        <div>
            <p style="margin: 0.5rem 0; color: var(--text-light);"><strong>Status:</strong></p>
            <?php
            $badge_class = $report['status'] == 'resolved' ? 'badge-success' : 
                         ($report['status'] == 'in_progress' ? 'badge-warning' : 'badge-danger');
            ?>
            <span class="badge <?php echo $badge_class; ?>" style="font-size: 1rem; padding: 0.5rem 1rem;"><?php echo ucfirst($report['status']); ?></span>
        </div>
        <div>
            <p style="margin: 0.5rem 0; color: var(--text-light);"><strong>Forest:</strong></p>
            <p style="margin: 0; font-weight: 600;"><?php echo htmlspecialchars($report['forest_name'] ?? 'N/A'); ?></p>
        </div>
        <div>
            <p style="margin: 0.5rem 0; color: var(--text-light);"><strong>Location:</strong></p>
            <p style="margin: 0; font-weight: 600;"><?php echo htmlspecialchars($report['location'] ?? 'Not specified'); ?></p>
        </div>
        <div>
            <p style="margin: 0.5rem 0; color: var(--text-light);"><strong>Reported By:</strong></p>
            <p style="margin: 0; font-weight: 600;"><?php echo htmlspecialchars($report['user_name']); ?></p>
            <p style="margin: 0; font-size: 0.9rem; color: var(--text-light);"><?php echo htmlspecialchars($report['user_email']); ?></p>
        </div>
        <div>
            <p style="margin: 0.5rem 0; color: var(--text-light);"><strong>Submitted:</strong></p>
            <p style="margin: 0; font-weight: 600;"><?php echo date('F d, Y \a\t h:i A', strtotime($report['created_at'])); ?></p>
        </div>
    </div>
    
    <div style="margin-top: 1.5rem; padding: 1.5rem; background: rgba(45, 80, 22, 0.05); border-radius: 10px; border-left: 4px solid var(--primary-color);">
        <h3 style="color: var(--primary-color); margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">
            <span>📄</span> Description
        </h3>
        <p style="white-space: pre-wrap; line-height: 1.8; color: var(--text-dark);"><?php echo htmlspecialchars($report['description']); ?></p>
    </div>
    
    <div style="margin-top: 1.5rem; padding: 1.5rem; background: var(--bg-light); border-radius: 10px;">
        <h3 style="color: var(--primary-color); margin-bottom: 1rem;">⚙️ Manage Report Status</h3>
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <a href="manage_reports.php" class="btn">← Back to Reports</a>
            <?php if ($report['status'] != 'pending'): ?>
                <a href="manage_reports.php?update_status=pending&id=<?php echo $report['id']; ?>" class="btn btn-warning">⏳ Set Pending</a>
            <?php endif; ?>
            <?php if ($report['status'] != 'in_progress'): ?>
                <a href="manage_reports.php?update_status=in_progress&id=<?php echo $report['id']; ?>" class="btn btn-warning">🔄 Set In Progress</a>
            <?php endif; ?>
            <?php if ($report['status'] != 'resolved'): ?>
                <a href="manage_reports.php?update_status=resolved&id=<?php echo $report['id']; ?>" class="btn btn-success">✅ Mark Resolved</a>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>

