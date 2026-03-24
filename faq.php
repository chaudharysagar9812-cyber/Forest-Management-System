<?php
$page_title = "FAQ - Forest Management System";
include 'includes/header.php';
?>

<!-- Hero Section -->
<div class="hero" style="margin-bottom: 3rem; background: linear-gradient(135deg, rgba(45, 80, 22, 0.9) 0%, rgba(74, 124, 42, 0.9) 100%), url('./forest.jpg') center/cover no-repeat; height: 250px; border-radius: 10px; display: flex; flex-direction: column; justify-content: center; align-items: center; color: white; text-shadow: 0 2px 6px rgba(0,0,0,0.6);">
    <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">❓ Frequently Asked Questions</h1>
    <p style="font-size: 1.2rem;">Find answers to common questions about our system</p>
</div>

<div class="card" style="margin-bottom: 2rem;">
    <div class="card-header" style="text-align: center;">
        <h2 style="font-size: 2rem; margin-bottom: 0.5rem;">🌲 General Questions</h2>
    </div>
    
    <div style="margin-top: 2rem;">
        <div class="faq-item" style="background: var(--white); padding: 1.5rem; border-radius: 10px; margin-bottom: 1rem; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <h3 style="color: var(--primary-color); margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                <span>🌳</span> What is the Forest Management System?
            </h3>
            <p style="color: var(--text-dark); line-height: 1.8; margin: 0;">
                The Forest Management System is a comprehensive digital platform designed to help manage, monitor, and protect forest resources. It allows users to report issues, track forest information, and enables administrators to manage forests and respond to reports effectively.
            </p>
        </div>

        <div class="faq-item" style="background: var(--white); padding: 1.5rem; border-radius: 10px; margin-bottom: 1rem; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <h3 style="color: var(--primary-color); margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                <span>👥</span> Who can use this system?
            </h3>
            <p style="color: var(--text-dark); line-height: 1.8; margin: 0;">
                Anyone can register as a user to report forest issues and view forest information. Administrators have additional privileges to manage forests, users, and reports. Both roles require registration and login to access their respective dashboards.
            </p>
        </div>

        <div class="faq-item" style="background: var(--white); padding: 1.5rem; border-radius: 10px; margin-bottom: 1rem; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <h3 style="color: var(--primary-color); margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                <span>🔐</span> How do I register for an account?
            </h3>
            <p style="color: var(--text-dark); line-height: 1.8; margin: 0;">
                Click on "Register" in the navigation menu or visit the registration page. Fill in your username, email, full name, and password. Once registered, you can log in and start using the system to report issues and view forests.
            </p>
        </div>

        <div class="faq-item" style="background: var(--white); padding: 1.5rem; border-radius: 10px; margin-bottom: 1rem; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <h3 style="color: var(--primary-color); margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                <span>📱</span> Is the system mobile-friendly?
            </h3>
            <p style="color: var(--text-dark); line-height: 1.8; margin: 0;">
                Yes! The Forest Management System is fully responsive and works seamlessly on desktop computers, tablets, and mobile devices. You can access all features from any device with an internet connection.
            </p>
        </div>
    </div>
</div>

<div class="card" style="margin-bottom: 2rem;">
    <div class="card-header" style="text-align: center;">
        <h2 style="font-size: 2rem; margin-bottom: 0.5rem;">📝 Reporting Issues</h2>
    </div>
    
    <div style="margin-top: 2rem;">
        <div class="faq-item" style="background: var(--white); padding: 1.5rem; border-radius: 10px; margin-bottom: 1rem; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <h3 style="color: var(--primary-color); margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                <span>🔥</span> What types of issues can I report?
            </h3>
            <p style="color: var(--text-dark); line-height: 1.8; margin: 0;">
                You can report various forest-related issues including: forest fires, illegal logging activities, wildlife issues, pollution problems, and any other environmental concerns. Select the appropriate report type when submitting.
            </p>
        </div>

        <div class="faq-item" style="background: var(--white); padding: 1.5rem; border-radius: 10px; margin-bottom: 1rem; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <h3 style="color: var(--primary-color); margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                <span>📸</span> Can I upload images with my report?
            </h3>
            <p style="color: var(--text-dark); line-height: 1.8; margin: 0;">
                Yes! You can upload images (JPG, PNG, GIF formats) when submitting a report. Images help administrators better understand the issue and respond more effectively. Maximum file size is 5MB.
            </p>
        </div>

        <div class="faq-item" style="background: var(--white); padding: 1.5rem; border-radius: 10px; margin-bottom: 1rem; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <h3 style="color: var(--primary-color); margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                <span>📍</span> Do I need to provide location information?
            </h3>
            <p style="color: var(--text-dark); line-height: 1.8; margin: 0;">
                While location is optional, providing accurate location information (GPS coordinates or area name) helps administrators locate and address the issue quickly. You can also select a forest from the dropdown if the issue is related to a specific forest.
            </p>
        </div>

        <div class="faq-item" style="background: var(--white); padding: 1.5rem; border-radius: 10px; margin-bottom: 1rem; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <h3 style="color: var(--primary-color); margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                <span>⏱️</span> How long does it take to process a report?
            </h3>
            <p style="color: var(--text-dark); line-height: 1.8; margin: 0;">
                Reports are typically reviewed within 24-48 hours. Urgent issues like fires are prioritized. You can track the status of your reports in the "My Reports" section of your dashboard. Status updates include: Pending, In Progress, and Resolved.
            </p>
        </div>
    </div>
</div>

<div class="card" style="margin-bottom: 2rem;">
    <div class="card-header" style="text-align: center;">
        <h2 style="font-size: 2rem; margin-bottom: 0.5rem;">🌳 Forest Information</h2>
    </div>
    
    <div style="margin-top: 2rem;">
        <div class="faq-item" style="background: var(--white); padding: 1.5rem; border-radius: 10px; margin-bottom: 1rem; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <h3 style="color: var(--primary-color); margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                <span>🔍</span> How can I view forest information?
            </h3>
            <p style="color: var(--text-dark); line-height: 1.8; margin: 0;">
                After logging in, navigate to "View Forests" from your dashboard. You'll see a list of all forests in the system with details like name, location, area, description, and status. You can also view images associated with each forest.
            </p>
        </div>

        <div class="faq-item" style="background: var(--white); padding: 1.5rem; border-radius: 10px; margin-bottom: 1rem; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <h3 style="color: var(--primary-color); margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                <span>➕</span> Can I add a new forest to the system?
            </h3>
            <p style="color: var(--text-dark); line-height: 1.8; margin: 0;">
                Only administrators can add new forests to the system. If you know of a forest that should be included, please contact an administrator or submit a report with the forest information.
            </p>
        </div>
    </div>
</div>

<div class="card" style="margin-bottom: 2rem;">
    <div class="card-header" style="text-align: center;">
        <h2 style="font-size: 2rem; margin-bottom: 0.5rem;">🔒 Account & Security</h2>
    </div>
    
    <div style="margin-top: 2rem;">
        <div class="faq-item" style="background: var(--white); padding: 1.5rem; border-radius: 10px; margin-bottom: 1rem; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <h3 style="color: var(--primary-color); margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                <span>🔑</span> I forgot my password. How can I reset it?
            </h3>
            <p style="color: var(--text-dark); line-height: 1.8; margin: 0;">
                Currently, password reset functionality is being developed. Please contact support at support@forestmanagement.com or call +9812214009 for assistance with account recovery.
            </p>
        </div>

        <div class="faq-item" style="background: var(--white); padding: 1.5rem; border-radius: 10px; margin-bottom: 1rem; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <h3 style="color: var(--primary-color); margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                <span>🛡️</span> Is my data secure?
            </h3>
            <p style="color: var(--text-dark); line-height: 1.8; margin: 0;">
                Yes! We use secure authentication methods and encrypted password storage. Your personal information and reports are protected with role-based access control. Only authorized administrators can access sensitive data.
            </p>
        </div>

        <div class="faq-item" style="background: var(--white); padding: 1.5rem; border-radius: 10px; margin-bottom: 1rem; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <h3 style="color: var(--primary-color); margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                <span>👤</span> Can I change my account information?
            </h3>
            <p style="color: var(--text-dark); line-height: 1.8; margin: 0;">
                Account modification features are currently being developed. For now, please contact support if you need to update your account information. Administrators can also help update user accounts.
            </p>
        </div>
    </div>
</div>

<div class="card" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); color: var(--white); text-align: center;">
    <h2 style="font-size: 2rem; margin-bottom: 1rem;">Still have questions?</h2>
    <p style="font-size: 1.1rem; line-height: 1.8; margin-bottom: 1.5rem; opacity: 0.95;">
        Can't find the answer you're looking for? Please contact our support team and we'll be happy to help!
    </p>
    <a href="contact.php" class="btn" style="background: var(--white); color: var(--primary-color); font-weight: 600;">Contact Support</a>
</div>

<?php include 'includes/footer.php'; ?>

