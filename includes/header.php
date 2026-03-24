<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Determine the base path for CSS and other assets
$base_path = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false || strpos($_SERVER['PHP_SELF'], '/user/') !== false) ? '../' : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Forest Management System'; ?></title>
    <link rel="stylesheet" href="<?php echo $base_path; ?>css/style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">Forest Management</div>
            <button class="menu-toggle" onclick="toggleMenu()">☰</button>
            <ul id="nav-menu">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['role'] == 'admin'): ?>
                        <li><a href="<?php echo $base_path; ?>admin/dashboard.php">Dashboard</a></li>
                        <li><a href="<?php echo $base_path; ?>admin/manage_users.php">Users</a></li>
                        <li><a href="<?php echo $base_path; ?>admin/manage_forests.php">Forests</a></li>
                        <li><a href="<?php echo $base_path; ?>admin/manage_reports.php">Reports</a></li>
                        <li><a href="<?php echo $base_path; ?>resources.php">Resources</a></li>
                        <li><a href="<?php echo $base_path; ?>faq.php">FAQ</a></li>
                        <li><a href="<?php echo $base_path; ?>contact.php">Contact</a></li>
                        <li><a href="<?php echo $base_path; ?>about.php">About</a></li>
                        <li><a href="<?php echo $base_path; ?>admin/logout.php">Logout</a></li>
                    <?php else: ?>
                        <li><a href="<?php echo $base_path; ?>user/dashboard.php">Dashboard</a></li>
                        <li><a href="<?php echo $base_path; ?>user/view_forests.php">View Forests</a></li>
                        <li><a href="<?php echo $base_path; ?>user/report_issue.php">Report Issue</a></li>
                        <li><a href="<?php echo $base_path; ?>user/my_reports.php">My Reports</a></li>
                        <li><a href="<?php echo $base_path; ?>resources.php">Resources</a></li>
                        <li><a href="<?php echo $base_path; ?>faq.php">FAQ</a></li>
                        <li><a href="<?php echo $base_path; ?>contact.php">Contact</a></li>
                        <li><a href="<?php echo $base_path; ?>about.php">About</a></li>
                        <li><a href="<?php echo $base_path; ?>user/logout.php">Logout</a></li>
                    <?php endif; ?>
                <?php else: ?>
                    <li><a href="<?php echo $base_path; ?>index.php">Home</a></li>
                    <li><a href="<?php echo $base_path; ?>resources.php">Resources</a></li>
                    <li><a href="<?php echo $base_path; ?>faq.php">FAQ</a></li>
                    <li><a href="<?php echo $base_path; ?>contact.php">Contact</a></li>
                    <li><a href="<?php echo $base_path; ?>about.php">About</a></li>
                    <li><a href="<?php echo $base_path; ?>user/register.php">Register</a></li>
                    <li><a href="<?php echo $base_path; ?>user/login.php">User Login</a></li>
                    <li><a href="<?php echo $base_path; ?>admin/login.php">Admin Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>
    <script>
        function toggleMenu() {
            const menu = document.getElementById('nav-menu');
            menu.classList.toggle('active');
        }
    </script>
    <div class="container">

