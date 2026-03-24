    </div>
    <footer>
        <div style="max-width: 1200px; margin: 0 auto; padding: 2rem; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
            <div>
                <h3 style="color: var(--white); margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">
                    <span>🌲</span> Forest Management System
                </h3>
                <p style="color: rgba(255, 255, 255, 0.8); line-height: 1.6;">
                    A comprehensive platform for managing, monitoring, and protecting forest resources. Together, we can create a sustainable future.
                </p>
            </div>
            <div>
                <h4 style="color: var(--white); margin-bottom: 1rem;">Quick Links</h4>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if ($_SESSION['role'] == 'user'): ?>
                            <li style="margin-bottom: 0.5rem;"><a href="../user/dashboard.php" style="color: rgba(255, 255, 255, 0.8); text-decoration: none; transition: color 0.3s;">Dashboard</a></li>
                            <li style="margin-bottom: 0.5rem;"><a href="../user/view_forests.php" style="color: rgba(255, 255, 255, 0.8); text-decoration: none; transition: color 0.3s;">View Forests</a></li>
                            <li style="margin-bottom: 0.5rem;"><a href="../user/report_issue.php" style="color: rgba(255, 255, 255, 0.8); text-decoration: none; transition: color 0.3s;">Report Issue</a></li>
                            <li style="margin-bottom: 0.5rem;"><a href="../user/my_reports.php" style="color: rgba(255, 255, 255, 0.8); text-decoration: none; transition: color 0.3s;">My Reports</a></li>
                        <?php else: ?>
                            <li style="margin-bottom: 0.5rem;"><a href="../admin/dashboard.php" style="color: rgba(255, 255, 255, 0.8); text-decoration: none; transition: color 0.3s;">Dashboard</a></li>
                            <li style="margin-bottom: 0.5rem;"><a href="../admin/manage_forests.php" style="color: rgba(255, 255, 255, 0.8); text-decoration: none; transition: color 0.3s;">Manage Forests</a></li>
                            <li style="margin-bottom: 0.5rem;"><a href="../admin/manage_reports.php" style="color: rgba(255, 255, 255, 0.8); text-decoration: none; transition: color 0.3s;">Manage Reports</a></li>
                            <li style="margin-bottom: 0.5rem;"><a href="../admin/manage_users.php" style="color: rgba(255, 255, 255, 0.8); text-decoration: none; transition: color 0.3s;">Manage Users</a></li>
                        <?php endif; ?>
                    <?php else: ?>
                        <li style="margin-bottom: 0.5rem;"><a href="../index.php" style="color: rgba(255, 255, 255, 0.8); text-decoration: none; transition: color 0.3s;">Home</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="../user/register.php" style="color: rgba(255, 255, 255, 0.8); text-decoration: none; transition: color 0.3s;">Register</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="../user/login.php" style="color: rgba(255, 255, 255, 0.8); text-decoration: none; transition: color 0.3s;">User Login</a></li>
                        <li style="margin-bottom: 0.5rem;"><a href="../admin/login.php" style="color: rgba(255, 255, 255, 0.8); text-decoration: none; transition: color 0.3s;">Admin Login</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div>
                <h4 style="color: var(--white); margin-bottom: 1rem;">Information</h4>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li style="margin-bottom: 0.5rem;"><a href="../resources.php" style="color: rgba(255, 255, 255, 0.8); text-decoration: none; transition: color 0.3s;">Resources</a></li>
                    <li style="margin-bottom: 0.5rem;"><a href="../faq.php" style="color: rgba(255, 255, 255, 0.8); text-decoration: none; transition: color 0.3s;">FAQ</a></li>
                    <li style="margin-bottom: 0.5rem;"><a href="../contact.php" style="color: rgba(255, 255, 255, 0.8); text-decoration: none; transition: color 0.3s;">Contact</a></li>
                    <li style="margin-bottom: 0.5rem;"><a href="../about.php" style="color: rgba(255, 255, 255, 0.8); text-decoration: none; transition: color 0.3s;">About</a></li>
                </ul>
            </div>
            <div>
                <h4 style="color: var(--white); margin-bottom: 1rem;">Contact & Support</h4>
                <ul style="list-style: none; padding: 0; margin: 0; color: rgba(255, 255, 255, 0.8);">
                    <li style="margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
                        <span>📧</span> <a href="mailto:support@forestmanagement.com" style="color: rgba(255, 255, 255, 0.8); text-decoration: none;">support@forestmanagement.com</a>
                    </li>
                    <li style="margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
                        <span>🌐</span> www.forestmanagement.com
                    </li>
                    <li style="margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
                        <span>📞</span> <a href="tel:+9812214009" style="color: rgba(255, 255, 255, 0.8); text-decoration: none;">+9812214009</a>
                    </li>
                </ul>
            </div>
        </div>
        <div style="border-top: 1px solid rgba(255, 255, 255, 0.2); margin-top: 2rem; padding-top: 1.5rem; text-align: center;">
            <p style="color: rgba(255, 255, 255, 0.8); margin: 0.5rem 0;">
                &copy; <?php echo date('Y'); ?> Forest Management System. All rights reserved.
            </p>
            <p style="color: rgba(255, 255, 255, 0.8); margin: 0.5rem 0; display: flex; align-items: center; justify-content: center; gap: 0.5rem;">
                <span>🌲</span> Protecting our forests for future generations <span>🌲</span>
            </p>
        </div>
    </footer>
    <style>
        footer a:hover {
            color: var(--white) !important;
            text-decoration: underline !important;
        }
    </style>
</body>
</html>

