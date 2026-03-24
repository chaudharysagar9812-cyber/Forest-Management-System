<?php
$page_title = "Home - Forest Management System";
include 'includes/header.php';
?>
<!-- Full Screen Hero Section -->
<div style="width: 100vw; position: relative; left: 50%; right: 50%; margin-left: -50vw; margin-right: -50vw; margin-bottom: 3rem; margin-top: -2rem;">
    <div class="hero" style="background: linear-gradient(135deg, rgba(45, 80, 22, 0.08) 0%, rgba(74, 124, 42, 0.08) 100%), url('jungle.jpg') center/cover no-repeat; background-size: cover; background-position: center; min-height: 90vh; border-radius: 0; margin: 0; padding: 8rem 2rem; filter: none; -webkit-filter: none;">
        <h1 style="font-size: 3.5rem; margin-bottom: 1.5rem; text-shadow: 0 2px 12px rgba(0, 0, 0, 0.35);">Welcome to Forest Management System</h1>
        <p style="font-size: 1.4rem; margin-bottom: 2.5rem; text-shadow: 0 1px 8px rgba(0, 0, 0, 0.3);">Protecting and managing our forests for a sustainable future</p>
        <div style="margin-top: 2rem; display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="user/register.php" class="btn" style="padding: 1rem 2.5rem; font-size: 1.1rem; box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);">Get Started</a>
            <a href="user/login.php" class="btn btn-primary" style="padding: 1rem 2.5rem; font-size: 1.1rem; box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);">User Login</a>
        </div>
    </div>
</div>

<div class="dashboard-grid">
    <div class="stat-card">
        <h3>🌲</h3>
        <p>Forest Conservation</p>
        <small style="opacity: 0.8;">Track and protect forest resources</small>
    </div>
    <div class="stat-card">
        <h3>🦋</h3>
        <p>Wildlife Protection</p>
        <small style="opacity: 0.8;">Monitor and preserve biodiversity</small>
    </div>
    <div class="stat-card">
        <h3>🌱</h3>
        <p>Sustainable Management</p>
        <small style="opacity: 0.8;">Ensure long-term forest health</small>
    </div>
    <div class="stat-card">
        <h3>📊</h3>
        <p>Data Tracking</p>
        <small style="opacity: 0.8;">Comprehensive reporting system</small>
    </div>
</div>

<!-- About Section -->
<div class="card" style="background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(232, 245, 233, 0.3) 100%);">
    <div class="card-header">
        <h2 style="font-size: 2.5rem; text-align: center; margin-bottom: 1rem;">🌲 About Forest Management System</h2>
    </div>
    
    <div style="text-align: center; margin-bottom: 2rem;">
        <p style="font-size: 1.2rem; color: var(--text-dark); line-height: 1.8; max-width: 800px; margin: 0 auto;">
            The Forest Management System is a comprehensive digital platform designed to revolutionize how we manage, monitor, and protect our precious forest resources. Our mission is to create a sustainable future by empowering communities, administrators, and conservationists with powerful tools to track forest health, report environmental issues, and maintain detailed records of forest activities.
        </p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 3rem;">
        <div style="background: var(--white); padding: 2rem; border-radius: 10px; box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);">
            <h3 style="color: var(--primary-color); margin-bottom: 1rem; font-size: 1.5rem;">🎯 Our Mission</h3>
            <p style="line-height: 1.8; color: var(--text-dark);">
                To provide an accessible, efficient, and comprehensive platform that enables effective forest management, promotes environmental conservation, and facilitates rapid response to forest-related issues through community engagement and data-driven decision making.
            </p>
        </div>
        
        <div style="background: var(--white); padding: 2rem; border-radius: 10px; box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);">
            <h3 style="color: var(--primary-color); margin-bottom: 1rem; font-size: 1.5rem;">👁️ Our Vision</h3>
            <p style="line-height: 1.8; color: var(--text-dark);">
                To become the leading digital solution for forest management, creating a network of informed citizens and administrators working together to preserve our forests for future generations while maintaining ecological balance and biodiversity.
            </p>
        </div>
        
        <div style="background: var(--white); padding: 2rem; border-radius: 10px; box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);">
            <h3 style="color: var(--primary-color); margin-bottom: 1rem; font-size: 1.5rem;">💡 Why Choose Us</h3>
            <p style="line-height: 1.8; color: var(--text-dark);">
                Our system combines cutting-edge technology with user-friendly design, making forest management accessible to everyone. With real-time reporting, comprehensive tracking, and seamless collaboration between users and administrators, we make forest conservation easier and more effective.
            </p>
        </div>
    </div>

    <div style="margin-top: 3rem;">
        <h3 style="color: var(--primary-color); margin-bottom: 1.5rem; font-size: 1.8rem; text-align: center;">✨ Key Features</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
            <div style="display: flex; align-items: start; gap: 1rem; padding: 1rem; background: rgba(255, 255, 255, 0.7); border-radius: 8px;">
                <span style="font-size: 2rem;">🌳</span>
                <div>
                    <h4 style="color: var(--primary-color); margin-bottom: 0.5rem;">Forest Inventory</h4>
                    <p style="color: var(--text-dark); line-height: 1.6; margin: 0;">Comprehensive tracking of forest locations, areas, and status with detailed documentation.</p>
                </div>
            </div>
            
            <div style="display: flex; align-items: start; gap: 1rem; padding: 1rem; background: rgba(255, 255, 255, 0.7); border-radius: 8px;">
                <span style="font-size: 2rem;">📝</span>
                <div>
                    <h4 style="color: var(--primary-color); margin-bottom: 0.5rem;">Issue Reporting</h4>
                    <p style="color: var(--text-dark); line-height: 1.6; margin: 0;">Quick and easy reporting system for fires, illegal activities, wildlife issues, and more.</p>
                </div>
            </div>
            
            <div style="display: flex; align-items: start; gap: 1rem; padding: 1rem; background: rgba(255, 255, 255, 0.7); border-radius: 8px;">
                <div>
                    <span style="font-size: 2rem;">👥</span>
                </div>
                <div>
                    <h4 style="color: var(--primary-color); margin-bottom: 0.5rem;">User Management</h4>
                    <p style="color: var(--text-dark); line-height: 1.6; margin: 0;">Separate dashboards for administrators and users with role-based access control.</p>
                </div>
            </div>
            
            <div style="display: flex; align-items: start; gap: 1rem; padding: 1rem; background: rgba(255, 255, 255, 0.7); border-radius: 8px;">
                <span style="font-size: 2rem;">📊</span>
                <div>
                    <h4 style="color: var(--primary-color); margin-bottom: 0.5rem;">Analytics & Tracking</h4>
                    <p style="color: var(--text-dark); line-height: 1.6; margin: 0;">Real-time statistics and comprehensive activity logging for better decision making.</p>
                </div>
            </div>
            
            <div style="display: flex; align-items: start; gap: 1rem; padding: 1rem; background: rgba(255, 255, 255, 0.7); border-radius: 8px;">
                <span style="font-size: 2rem;">🖼️</span>
                <div>
                    <h4 style="color: var(--primary-color); margin-bottom: 0.5rem;">Image Documentation</h4>
                    <p style="color: var(--text-dark); line-height: 1.6; margin: 0;">Upload and manage images for forests and reports to provide visual evidence.</p>
                </div>
            </div>
            
            <div style="display: flex; align-items: start; gap: 1rem; padding: 1rem; background: rgba(255, 255, 255, 0.7); border-radius: 8px;">
                <span style="font-size: 2rem;">📱</span>
                <div>
                    <h4 style="color: var(--primary-color); margin-bottom: 0.5rem;">Responsive Design</h4>
                    <p style="color: var(--text-dark); line-height: 1.6; margin: 0;">Fully responsive interface that works seamlessly on desktop, tablet, and mobile devices.</p>
                </div>
            </div>
        </div>
    </div>

    <div style="margin-top: 3rem; padding: 2rem; background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); border-radius: 15px; color: var(--white); text-align: center;">
        <h3 style="font-size: 1.8rem; margin-bottom: 1rem;">🌍 Join Us in Protecting Our Forests</h3>
        <p style="font-size: 1.1rem; line-height: 1.8; max-width: 700px; margin: 0 auto; opacity: 0.95;">
            Every forest matters. Every report counts. Together, we can create a sustainable future where forests thrive and biodiversity flourishes. Register today and become part of the solution!
        </p>
        <div style="margin-top: 2rem;">
            <a href="user/register.php" class="btn" style="background: var(--white); color: var(--primary-color); font-weight: 600;">Get Started Now</a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Get Started</h2>
    </div>
    <p>Choose your role to access the system:</p>
    <div style="display: flex; gap: 1rem; margin-top: 1.5rem; flex-wrap: wrap;">
        <a href="user/register.php" class="btn">Register as User</a>
        <a href="user/login.php" class="btn btn-primary">User Login</a>
        <a href="admin/login.php" class="btn btn-success">Admin Login</a>
    </div>
</div>
<?php include 'includes/footer.php'; ?>

