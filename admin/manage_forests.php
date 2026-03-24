<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit();
}

$message = '';
$error = '';

// Handle forest deletion
if (isset($_GET['delete']) && $_GET['delete'] > 0) {
    $delete_id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM forests WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    if ($stmt->execute()) {
        $message = '<div class="alert alert-success">Forest deleted successfully!</div>';
    } else {
        $message = '<div class="alert alert-error">Failed to delete forest!</div>';
    }
    $stmt->close();
}

// Handle forest addition/editing
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? null;
    $name = $_POST['name'] ?? '';
    $location = $_POST['location'] ?? '';
    $area = $_POST['area'] ?? 0;
    $description = $_POST['description'] ?? '';
    $status = $_POST['status'] ?? 'active';
    $created_by = $_SESSION['user_id'];
    
    if (empty($name) || empty($location) || $area <= 0) {
        $error = 'Please fill in all required fields!';
    } else {
        // Handle image upload
        $image_path = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $upload_dir = '../images/forests/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (in_array(strtolower($file_extension), $allowed_extensions)) {
                $file_name = 'forest_' . time() . '_' . uniqid() . '.' . $file_extension;
                $target_path = $upload_dir . $file_name;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                    $image_path = 'images/forests/' . $file_name;
                }
            }
        }
        
        if ($id) {
            // Update existing forest
            if ($image_path) {
                $stmt = $conn->prepare("UPDATE forests SET name = ?, location = ?, area = ?, description = ?, status = ?, image_path = ? WHERE id = ?");
                $stmt->bind_param("ssdsssi", $name, $location, $area, $description, $status, $image_path, $id);
            } else {
                $stmt = $conn->prepare("UPDATE forests SET name = ?, location = ?, area = ?, description = ?, status = ? WHERE id = ?");
                $stmt->bind_param("ssdssi", $name, $location, $area, $description, $status, $id);
            }
        } else {
            // Insert new forest
            $stmt = $conn->prepare("INSERT INTO forests (name, location, area, description, status, created_by, image_path) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssdssis", $name, $location, $area, $description, $status, $created_by, $image_path);
        }
        
        if ($stmt->execute()) {
            $message = '<div class="alert alert-success">Forest ' . ($id ? 'updated' : 'added') . ' successfully!</div>';
        } else {
            $error = 'Failed to save forest. Please try again.';
        }
        $stmt->close();
    }
}

// Get forest for editing
$edit_forest = null;
if (isset($_GET['edit']) && $_GET['edit'] > 0) {
    $edit_id = (int)$_GET['edit'];
    $result = $conn->query("SELECT * FROM forests WHERE id = $edit_id");
    if ($result->num_rows > 0) {
        $edit_forest = $result->fetch_assoc();
    }
}

// Get all forests
$forests = $conn->query("SELECT f.*, u.full_name as created_by_name 
                        FROM forests f 
                        LEFT JOIN users u ON f.created_by = u.id 
                        ORDER BY f.created_at DESC");

$page_title = "Manage Forests";
include '../includes/header.php';
?>
<div class="card">
    <div class="card-header" style="display: flex; align-items: center; gap: 1rem;">
        <span style="font-size: 2rem;"><?php echo $edit_forest ? '✏️' : '➕'; ?></span>
        <h2 style="margin: 0;"><?php echo $edit_forest ? 'Edit Forest' : 'Add New Forest'; ?></h2>
    </div>
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if ($message): ?>
        <?php echo $message; ?>
    <?php endif; ?>
    <form method="POST" action="" enctype="multipart/form-data">
        <?php if ($edit_forest): ?>
            <input type="hidden" name="id" value="<?php echo $edit_forest['id']; ?>">
        <?php endif; ?>
        <div class="form-group">
            <label for="name">Forest Name *</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($edit_forest['name'] ?? ''); ?>" required>
        </div>
        <div class="form-group">
            <label for="location">Location *</label>
            <input type="text" id="location" name="location" value="<?php echo htmlspecialchars($edit_forest['location'] ?? ''); ?>" required>
        </div>
        <div class="form-group">
            <label for="area">Area (sq km) *</label>
            <input type="number" id="area" name="area" step="0.01" min="0" value="<?php echo $edit_forest['area'] ?? ''; ?>" required>
        </div>
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="active" <?php echo ($edit_forest['status'] ?? '') == 'active' ? 'selected' : ''; ?>>Active</option>
                <option value="protected" <?php echo ($edit_forest['status'] ?? '') == 'protected' ? 'selected' : ''; ?>>Protected</option>
                <option value="restricted" <?php echo ($edit_forest['status'] ?? '') == 'restricted' ? 'selected' : ''; ?>>Restricted</option>
            </select>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description"><?php echo htmlspecialchars($edit_forest['description'] ?? ''); ?></textarea>
        </div>
        <div class="form-group">
            <label for="image">Upload Image (Optional)</label>
            <input type="file" id="image" name="image" accept="image/*" onchange="previewImage(this)">
            <small style="color: var(--text-light);">Accepted formats: JPG, PNG, GIF (Max 5MB)</small>
            <?php if ($edit_forest && $edit_forest['image_path']): ?>
                <div style="margin-top: 1rem; padding: 1rem; background: var(--bg-light); border-radius: 8px;">
                    <p style="margin-bottom: 0.5rem;"><strong>Current Image:</strong></p>
                    <img src="../<?php echo htmlspecialchars($edit_forest['image_path']); ?>" alt="Current forest image" style="max-width: 300px; max-height: 200px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    <p style="margin-top: 0.5rem;"><a href="../<?php echo htmlspecialchars($edit_forest['image_path']); ?>" target="_blank" class="btn" style="padding: 0.3rem 0.8rem; font-size: 0.85rem;">View Full Size</a></p>
                </div>
            <?php endif; ?>
            <div id="imagePreview" style="margin-top: 1rem; display: none;">
                <p><strong>Preview:</strong></p>
                <img id="previewImg" src="" alt="Preview" style="max-width: 300px; max-height: 200px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
            </div>
        </div>
        <script>
            function previewImage(input) {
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
        </script>
        <button type="submit" class="btn btn-primary"><?php echo $edit_forest ? 'Update Forest' : 'Add Forest'; ?></button>
        <?php if ($edit_forest): ?>
            <a href="manage_forests.php" class="btn">Cancel</a>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <div class="card-header" style="display: flex; align-items: center; gap: 1rem;">
        <span style="font-size: 2rem;">🌲</span>
        <h2 style="margin: 0;">All Forests (<?php echo $forests->num_rows; ?>)</h2>
    </div>
    <?php if ($forests->num_rows > 0): ?>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Location</th>
                        <th>Area</th>
                        <th>Status</th>
                        <th>Created By</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($forest = $forests->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <?php if ($forest['image_path'] && file_exists('../' . $forest['image_path'])): ?>
                                    <img src="../<?php echo htmlspecialchars($forest['image_path']); ?>" alt="<?php echo htmlspecialchars($forest['name']); ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                <?php else: ?>
                                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, var(--secondary-color) 0%, var(--accent-color) 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: white;">🌲</div>
                                <?php endif; ?>
                            </td>
                            <td><strong><?php echo htmlspecialchars($forest['name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($forest['location']); ?></td>
                            <td><?php echo number_format($forest['area'], 2); ?> sq km</td>
                            <td>
                                <span class="badge <?php echo $forest['status'] == 'protected' ? 'badge-success' : ($forest['status'] == 'restricted' ? 'badge-warning' : 'badge-info'); ?>">
                                    <?php echo ucfirst($forest['status']); ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($forest['created_by_name'] ?? 'N/A'); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="?edit=<?php echo $forest['id']; ?>" class="btn" style="padding: 0.3rem 0.8rem; font-size: 0.85rem;">✏️ Edit</a>
                                    <a href="?delete=<?php echo $forest['id']; ?>" class="btn btn-danger" style="padding: 0.3rem 0.8rem; font-size: 0.85rem;" 
                                       onclick="return confirm('Are you sure you want to delete this forest?');">🗑️ Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div style="text-align: center; padding: 3rem; color: var(--text-light);">
            <div style="font-size: 4rem; margin-bottom: 1rem;">🌲</div>
            <p style="font-size: 1.2rem;">No forests found.</p>
            <p>Start by adding your first forest!</p>
        </div>
    <?php endif; ?>
</div>
<?php include '../includes/footer.php'; ?>

