<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header('Location: login.php');
    exit();
}

$error = '';
$success = '';

// Get forests for dropdown
$forests = $conn->query("SELECT id, name FROM forests ORDER BY name");

// Get forest_id from URL if present
$selected_forest_id = $_GET['forest_id'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $forest_id = !empty($_POST['forest_id']) ? $_POST['forest_id'] : null;
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $report_type = $_POST['report_type'] ?? '';
    $location = $_POST['location'] ?? '';
    $user_id = $_SESSION['user_id'];
    
    if (empty($title) || empty($description) || empty($report_type)) {
        $error = 'Please fill in all required fields!';
    } else {
        // Handle image upload
        $image_path = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $upload_dir = '../images/reports/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (in_array(strtolower($file_extension), $allowed_extensions)) {
                $file_name = 'report_' . time() . '_' . uniqid() . '.' . $file_extension;
                $target_path = $upload_dir . $file_name;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                    $image_path = 'images/reports/' . $file_name;
                }
            }
        }
        
        $stmt = $conn->prepare("INSERT INTO reports (user_id, forest_id, title, description, report_type, location, image_path) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iisssss", $user_id, $forest_id, $title, $description, $report_type, $location, $image_path);
        
        if ($stmt->execute()) {
            $success = 'Report submitted successfully!';
            // Clear form
            $title = $description = $location = '';
            $selected_forest_id = '';
        } else {
            $error = 'Failed to submit report. Please try again.';
        }
        $stmt->close();
    }
}

$page_title = "Report Issue";
include '../includes/header.php';
?>
<div class="card">
    <div class="card-header" style="display: flex; align-items: center; gap: 1rem;">
        <span style="font-size: 2.5rem;">📝</span>
        <div>
            <h2 style="margin: 0;">Report an Issue</h2>
            <p style="margin: 0.5rem 0 0 0; color: var(--text-light); font-size: 0.95rem;">Help us protect our forests by reporting any issues you encounter.</p>
        </div>
    </div>
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    <form method="POST" action="" enctype="multipart/form-data">
        <div class="form-group">
            <label for="forest_id">Forest (Optional)</label>
            <select id="forest_id" name="forest_id">
                <option value="">Select a forest (optional)</option>
                <?php while ($forest = $forests->fetch_assoc()): ?>
                    <option value="<?php echo $forest['id']; ?>" <?php echo ($selected_forest_id == $forest['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($forest['name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="title">Report Title *</label>
            <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($title ?? ''); ?>" required>
        </div>
        <div class="form-group">
            <label for="report_type">Report Type *</label>
            <select id="report_type" name="report_type" required onchange="updateTypeIcon(this)">
                <option value="">Select type</option>
                <option value="fire">🔥 Fire</option>
                <option value="illegal_logging">🪓 Illegal Logging</option>
                <option value="wildlife">🦋 Wildlife Issue</option>
                <option value="pollution">🌫️ Pollution</option>
                <option value="other">📝 Other</option>
            </select>
        </div>
        <div class="form-group">
            <label for="location">Location</label>
            <input type="text" id="location" name="location" value="<?php echo htmlspecialchars($location ?? ''); ?>" placeholder="e.g., GPS coordinates or area name">
        </div>
        <div class="form-group">
            <label for="description">Description *</label>
            <textarea id="description" name="description" required><?php echo htmlspecialchars($description ?? ''); ?></textarea>
        </div>
        <div class="form-group">
            <label for="image">Upload Image (Optional)</label>
            <input type="file" id="image" name="image" accept="image/*" onchange="previewReportImage(this)">
            <small style="color: var(--text-light);">Accepted formats: JPG, PNG, GIF (Max 5MB)</small>
            <div id="imagePreview" style="margin-top: 1rem; display: none; padding: 1rem; background: var(--bg-light); border-radius: 8px;">
                <p style="margin-bottom: 0.5rem;"><strong>Image Preview:</strong></p>
                <img id="previewImg" src="" alt="Preview" style="max-width: 100%; max-height: 300px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <button type="button" onclick="clearImagePreview()" class="btn btn-danger" style="margin-top: 0.5rem; padding: 0.3rem 0.8rem; font-size: 0.85rem;">Remove Image</button>
            </div>
        </div>
        <script>
            function previewReportImage(input) {
                const preview = document.getElementById('imagePreview');
                const previewImg = document.getElementById('previewImg');
                if (input.files && input.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewImg.src = e.target.result;
                        preview.style.display = 'block';
                    };
                    reader.readAsDataURL(input.files[0]);
                } else {
                    preview.style.display = 'none';
                }
            }
            function clearImagePreview() {
                document.getElementById('image').value = '';
                document.getElementById('imagePreview').style.display = 'none';
                document.getElementById('previewImg').src = '';
            }
            function updateTypeIcon(select) {
                // Visual feedback for selected type
                const selected = select.options[select.selectedIndex];
                if (selected.value) {
                    select.style.borderColor = 'var(--accent-color)';
                }
            }
        </script>
        <button type="submit" class="btn btn-primary">Submit Report</button>
        <a href="dashboard.php" class="btn" style="margin-left: 1rem;">Cancel</a>
    </form>
</div>
<?php include '../includes/footer.php'; ?>

