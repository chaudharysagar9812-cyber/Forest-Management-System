<?php
$page_title = "Contact Us - Forest Management System";
include 'includes/header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $message = $_POST['message'] ?? '';
    
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = 'Please fill in all fields!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address!';
    } else {
        // In a real application, you would send an email or save to database
        $success = 'Thank you for contacting us! We will get back to you soon.';
        // Clear form
        $name = $email = $subject = $message = '';
    }
}
?>

<!-- Hero Section -->
<div class="hero" style="margin-bottom: 3rem; background: linear-gradient(135deg, rgba(45, 80, 22, 0.9) 0%, rgba(74, 124, 42, 0.9) 100%), url('./forest.jpg') center/cover no-repeat; height: 250px; border-radius: 10px; display: flex; flex-direction: column; justify-content: center; align-items: center; color: white; text-shadow: 0 2px 6px rgba(0,0,0,0.6);">
    <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">📞 Contact Us</h1>
    <p style="font-size: 1.2rem;">We're here to help! Get in touch with our team</p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-bottom: 2rem;">
    <!-- Contact Information Card -->
    <div class="card" style="background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(232, 245, 233, 0.3) 100%);">
        <div class="card-header">
            <h2 style="font-size: 2rem; margin-bottom: 1rem;">📍 Contact Information</h2>
        </div>
        <div style="line-height: 2.5;">
            <div style="display: flex; align-items: start; gap: 1rem; margin-bottom: 1.5rem;">
                <span style="font-size: 2rem;">📧</span>
                <div>
                    <h3 style="color: var(--primary-color); margin-bottom: 0.3rem;">Email</h3>
                    <p style="color: var(--text-dark); margin: 0;">
                        <a href="mailto:support@forestmanagement.com" style="color: var(--primary-color); text-decoration: none;">support@forestmanagement.com</a><br>
                        <a href="mailto:info@forestmanagement.com" style="color: var(--primary-color); text-decoration: none;">info@forestmanagement.com</a>
                    </p>
                </div>
            </div>
            <div style="display: flex; align-items: start; gap: 1rem; margin-bottom: 1.5rem;">
                <span style="font-size: 2rem;">📞</span>
                <div>
                    <h3 style="color: var(--primary-color); margin-bottom: 0.3rem;">Phone</h3>
                    <p style="color: var(--text-dark); margin: 0;">
                        <a href="tel:+9812214009" style="color: var(--primary-color); text-decoration: none;">+9812214009</a><br>
                        <small style="color: var(--text-light);">Available: Mon-Fri, 9 AM - 6 PM</small>
                    </p>
                </div>
            </div>
            <div style="display: flex; align-items: start; gap: 1rem; margin-bottom: 1.5rem;">
                <span style="font-size: 2rem;">🌐</span>
                <div>
                    <h3 style="color: var(--primary-color); margin-bottom: 0.3rem;">Website</h3>
                    <p style="color: var(--text-dark); margin: 0;">
                        <a href="https://www.forestmanagement.com" target="_blank" style="color: var(--primary-color); text-decoration: none;">www.forestmanagement.com</a>
                    </p>
                </div>
            </div>
            <div style="display: flex; align-items: start; gap: 1rem;">
                <span style="font-size: 2rem;">📍</span>
                <div>
                    <h3 style="color: var(--primary-color); margin-bottom: 0.3rem;">Address</h3>
                    <p style="color: var(--text-dark); margin: 0;">
                        Forest Management Office<br>
                        Conservation Building<br>
                        Environmental District<br>
                        Country
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Form Card -->
    <div class="card">
        <div class="card-header">
            <h2 style="font-size: 2rem; margin-bottom: 0.5rem;">✉️ Send us a Message</h2>
            <p style="color: var(--text-light); margin: 0;">Fill out the form below and we'll get back to you</p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="name">Your Name *</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Your Email *</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="subject">Subject *</label>
                <select id="subject" name="subject" required>
                    <option value="">Select a subject</option>
                    <option value="General Inquiry">General Inquiry</option>
                    <option value="Report Issue">Report Issue</option>
                    <option value="Technical Support">Technical Support</option>
                    <option value="Partnership">Partnership Opportunity</option>
                    <option value="Feedback">Feedback & Suggestions</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="form-group">
                <label for="message">Message *</label>
                <textarea id="message" name="message" rows="6" required><?php echo htmlspecialchars($message ?? ''); ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Send Message</button>
        </form>
    </div>
</div>

<!-- Emergency Contacts -->
<div class="card" style="background: linear-gradient(135deg, rgba(220, 53, 69, 0.1) 0%, rgba(255, 193, 7, 0.1) 100%); border-left: 4px solid #dc3545;">
    <div class="card-header">
        <h2 style="font-size: 2rem; margin-bottom: 0.5rem;">🚨 Emergency Contacts</h2>
        <p style="color: var(--text-light);">For urgent forest-related emergencies</p>
    </div>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-top: 1.5rem;">
        <div style="background: var(--white); padding: 1.5rem; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            <h3 style="color: #dc3545; margin-bottom: 0.5rem;">🔥 Forest Fire</h3>
            <p style="color: var(--text-dark); margin-bottom: 0.5rem;"><strong>Emergency Hotline:</strong></p>
            <p style="color: var(--primary-color); font-size: 1.2rem; font-weight: bold; margin: 0;">101</p>
        </div>
        <div style="background: var(--white); padding: 1.5rem; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            <h3 style="color: #dc3545; margin-bottom: 0.5rem;">🪓 Illegal Activity</h3>
            <p style="color: var(--text-dark); margin-bottom: 0.5rem;"><strong>Report Line:</strong></p>
            <p style="color: var(--primary-color); font-size: 1.2rem; font-weight: bold; margin: 0;">+9812214009</p>
        </div>
        <div style="background: var(--white); padding: 1.5rem; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            <h3 style="color: #dc3545; margin-bottom: 0.5rem;">🦋 Wildlife Emergency</h3>
            <p style="color: var(--text-dark); margin-bottom: 0.5rem;"><strong>Wildlife Rescue:</strong></p>
            <p style="color: var(--primary-color); font-size: 1.2rem; font-weight: bold; margin: 0;">+9812214009</p>
        </div>
    </div>
</div>

<!-- Office Hours -->
<div class="card" style="margin-top: 2rem;">
    <div class="card-header">
        <h2 style="font-size: 2rem; margin-bottom: 0.5rem;">🕐 Office Hours</h2>
    </div>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-top: 1rem;">
        <div>
            <h3 style="color: var(--primary-color); margin-bottom: 0.5rem;">Weekdays</h3>
            <p style="color: var(--text-dark); margin: 0;">Monday - Friday<br>9:00 AM - 6:00 PM</p>
        </div>
        <div>
            <h3 style="color: var(--primary-color); margin-bottom: 0.5rem;">Weekend</h3>
            <p style="color: var(--text-dark); margin: 0;">Saturday<br>10:00 AM - 2:00 PM</p>
        </div>
        <div>
            <h3 style="color: var(--primary-color); margin-bottom: 0.5rem;">Emergency</h3>
            <p style="color: var(--text-dark); margin: 0;">24/7 Available<br>For urgent matters only</p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

