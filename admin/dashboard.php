<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit();
}

// Get statistics
$stats = [];

// Total users
$result = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'");
$stats['users'] = $result->fetch_assoc()['count'];

// Total forests
$result = $conn->query("SELECT COUNT(*) as count FROM forests");
$stats['forests'] = $result->fetch_assoc()['count'];

// Total reports
$result = $conn->query("SELECT COUNT(*) as count FROM reports");
$stats['reports'] = $result->fetch_assoc()['count'];

// Pending reports
$result = $conn->query("SELECT COUNT(*) as count FROM reports WHERE status = 'pending'");
$stats['pending_reports'] = $result->fetch_assoc()['count'];

// Pending workload percentage
$pending_percentage = $stats['reports'] > 0
    ? round(($stats['pending_reports'] / max($stats['reports'], 1)) * 100)
    : 0;

// Reports by type (for simple distribution)
$report_type_counts = [];
$result = $conn->query("SELECT report_type, COUNT(*) as count FROM reports GROUP BY report_type");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $report_type_counts[$row['report_type']] = (int)$row['count'];
    }
}

// Recent reports
$recent_reports = $conn->query("SELECT r.*, u.full_name, f.name as forest_name 
                                FROM reports r 
                                LEFT JOIN users u ON r.user_id = u.id 
                                LEFT JOIN forests f ON r.forest_id = f.id 
                                ORDER BY r.created_at DESC 
                                LIMIT 5");

$page_title = "Admin Dashboard";
include '../includes/header.php';
?>
<div class="card" style="background: linear-gradient(135deg, rgba(45, 80, 22, 0.06) 0%, rgba(74, 124, 42, 0.12) 100%); border-left: 4px solid var(--primary-color); margin-bottom: 2rem;">
    <div class="card-header" style="display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 1rem;">
            <span style="font-size: 2.8rem;">👋</span>
            <div>
                <h2 style="margin: 0;">Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h2>
                <p style="margin: 0.5rem 0 0 0; color: var(--text-light); font-size: 0.95rem;">
                    Monitor system health, track reports, and manage forests &amp; users from this advanced overview.
                </p>
            </div>
        </div>
        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
            <a href="manage_reports.php" class="btn btn-primary" style="padding: 0.5rem 1.2rem; font-size: 0.9rem;">Review Reports</a>
            <a href="manage_forests.php" class="btn" style="padding: 0.5rem 1.2rem; font-size: 0.9rem;">Manage Forests</a>
            <a href="manage_users.php" class="btn" style="padding: 0.5rem 1.2rem; font-size: 0.9rem;">Manage Users</a>
        </div>
    </div>
</div>

<!-- KPI Overview -->
<div class="dashboard-grid" style="margin-bottom: 2rem;">
    <div class="stat-card" style="background: linear-gradient(135deg, #3498db 0%, #2980b9 100%); position: relative; overflow: hidden;">
        <div style="font-size: 2.4rem; margin-bottom: 0.3rem;">👥</div>
        <h3><?php echo $stats['users']; ?></h3>
        <p>Total Users</p>
        <small style="opacity: 0.9;">Active community members</small>
        <div style="position:absolute; right:-20px; bottom:-20px; font-size:4rem; opacity:0.15;">👥</div>
    </div>
    <div class="stat-card" style="background: linear-gradient(135deg, var(--secondary-color) 0%, var(--accent-color) 100%); position: relative; overflow: hidden;">
        <div style="font-size: 2.4rem; margin-bottom: 0.3rem;">🌲</div>
        <h3><?php echo $stats['forests']; ?></h3>
        <p>Total Forests</p>
        <small style="opacity: 0.9;">Managed locations</small>
        <div style="position:absolute; right:-20px; bottom:-20px; font-size:4rem; opacity:0.15;">🌲</div>
    </div>
    <div class="stat-card" style="background: linear-gradient(135deg, #9b59b6 0%, #8e44ad 100%); position: relative; overflow: hidden;">
        <div style="font-size: 2.4rem; margin-bottom: 0.3rem;">📋</div>
        <h3><?php echo $stats['reports']; ?></h3>
        <p>Total Reports</p>
        <small style="opacity: 0.9;">All time submissions</small>
        <div style="position:absolute; right:-20px; bottom:-20px; font-size:4rem; opacity:0.15;">📋</div>
    </div>
    <div class="stat-card" style="background: linear-gradient(135deg, #e67e22 0%, #d35400 100%); position: relative; overflow: hidden;">
        <div style="font-size: 2.4rem; margin-bottom: 0.3rem;">⏳</div>
        <h3><?php echo $stats['pending_reports']; ?></h3>
        <p>Pending Reports</p>
        <small style="opacity: 0.9;"><?php echo $pending_percentage; ?>% of total workload</small>
        <div style="position:absolute; right:-20px; bottom:-20px; font-size:4rem; opacity:0.15;">⏳</div>
    </div>
</div>

<!-- Activity & Workload -->
<div class="dashboard-grid" style="margin-bottom: 2rem;">
    <div class="card">
        <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
            <h2 style="margin: 0; display: flex; align-items: center; gap: 0.5rem;">
                <span>📈</span> Workload Overview
            </h2>
        </div>
        <div style="padding: 1.5rem 1.5rem 0.5rem 1.5rem;">
            <p style="margin: 0 0 0.5rem 0; color: var(--text-light); font-size: 0.9rem;">
                Pending vs resolved workload (based on total reports).
            </p>
            <div style="margin-top: 0.75rem;">
                <div style="display: flex; justify-content: space-between; font-size: 0.9rem; margin-bottom: 0.3rem;">
                    <span>Pending</span>
                    <span><?php echo $pending_percentage; ?>%</span>
                </div>
                <div style="width: 100%; height: 10px; background: var(--bg-light); border-radius: 999px; overflow: hidden;">
                    <div style="width: <?php echo $pending_percentage; ?>%; height: 100%; background: linear-gradient(90deg, #e67e22, #d35400);"></div>
                </div>
                <p style="margin: 0.75rem 0 0; font-size: 0.85rem; color: var(--text-light);">
                    <?php if ($stats['reports'] > 0): ?>
                        <?php echo $stats['pending_reports']; ?> of <?php echo $stats['reports']; ?> reports are currently pending.
                    <?php else: ?>
                        No reports yet. Once users start reporting, workload insights will appear here.
                    <?php endif; ?>
                </p>
            </div>
        </div>
        <?php if (!empty($report_type_counts)): ?>
            <div style="padding: 1rem 1.5rem 1.5rem 1.5rem; margin-top: 0.5rem; border-top: 1px solid rgba(0,0,0,0.05);">
                <h3 style="margin: 0 0 0.75rem 0; font-size: 1rem; color: var(--text-dark);">Issue type distribution</h3>
                <?php
                $total_types = array_sum($report_type_counts);
                $type_icons = [
                    'fire' => '🔥',
                    'illegal_logging' => '🪓',
                    'wildlife' => '🦋',
                    'pollution' => '🌫️',
                    'other' => '📝'
                ];
                ?>
                <?php foreach ($report_type_counts as $type => $count): 
                    $percent = $total_types > 0 ? round(($count / $total_types) * 100) : 0;
                    $icon = $type_icons[$type] ?? '📋';
                ?>
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.4rem; font-size: 0.9rem;">
                        <div style="display: flex; align-items: center; gap: 0.4rem;">
                            <span><?php echo $icon; ?></span>
                            <span><?php echo ucfirst(str_replace('_', ' ', $type)); ?></span>
                        </div>
                        <span style="color: var(--text-light);"><?php echo $count; ?> (<?php echo $percent; ?>%)</span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
            <h2 style="margin: 0; display: flex; align-items: center; gap: 0.5rem;">
                <span>⚡</span> Quick Actions
            </h2>
        </div>
        <div style="padding: 1.5rem; display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 1rem;">
            <a href="manage_reports.php" class="card" style="text-decoration: none; padding: 1rem; cursor: pointer;">
                <div style="font-size: 1.8rem; margin-bottom: 0.5rem;">🛠️</div>
                <h3 style="margin: 0 0 0.25rem 0; font-size: 1rem; color: var(--text-dark);">Review Reports</h3>
                <p style="margin: 0; font-size: 0.85rem; color: var(--text-light);">Update statuses and respond to issues.</p>
            </a>
            <a href="manage_forests.php" class="card" style="text-decoration: none; padding: 1rem; cursor: pointer;">
                <div style="font-size: 1.8rem; margin-bottom: 0.5rem;">🌳</div>
                <h3 style="margin: 0 0 0.25rem 0; font-size: 1rem; color: var(--text-dark);">Add Forest</h3>
                <p style="margin: 0; font-size: 0.85rem; color: var(--text-light);">Register new forest areas in the system.</p>
            </a>
            <a href="manage_users.php" class="card" style="text-decoration: none; padding: 1rem; cursor: pointer;">
                <div style="font-size: 1.8rem; margin-bottom: 0.5rem;">👥</div>
                <h3 style="margin: 0 0 0.25rem 0; font-size: 1rem; color: var(--text-dark);">Manage Users</h3>
                <p style="margin: 0; font-size: 0.85rem; color: var(--text-light);">Review and manage user accounts.</p>
            </a>
            <a href="../user/view_forests.php" class="card" style="text-decoration: none; padding: 1rem; cursor: pointer;">
                <div style="font-size: 1.8rem; margin-bottom: 0.5rem;">📍</div>
                <h3 style="margin: 0 0 0.25rem 0; font-size: 1rem; color: var(--text-dark);">View as User</h3>
                <p style="margin: 0; font-size: 0.85rem; color: var(--text-light);">Open the user-facing forest list.</p>
            </a>
        </div>
    </div>
</div>

<!-- Recent Reports Table -->
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h2 style="margin: 0; display: flex; align-items: center; gap: 0.5rem;">
            <span>📊</span> Recent Reports
        </h2>
        <a href="manage_reports.php" class="btn btn-primary" style="padding: 0.5rem 1.5rem;">View All</a>
    </div>
    <?php if ($recent_reports->num_rows > 0): ?>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Type</th>
                        <th>User</th>
                        <th>Forest</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($report = $recent_reports->fetch_assoc()): ?>
                        <tr>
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
                            <td><?php echo htmlspecialchars($report['full_name']); ?></td>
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
        </div>
    <?php else: ?>
        <div style="text-align: center; padding: 3rem; color: var(--text-light);">
            <div style="font-size: 4rem; margin-bottom: 1rem;">📭</div>
            <p style="font-size: 1.2rem;">No reports yet.</p>
            <p>Reports will appear here once users start submitting them.</p>
        </div>
    <?php endif; ?>
</div>
<?php include '../includes/footer.php'; ?>

