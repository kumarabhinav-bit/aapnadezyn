<?php 
require_once '../config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$project_res = $conn->query("SELECT * FROM open_source_projects WHERE id = $id");

if(!$project_res || $project_res->num_rows == 0) {
    header("Location: open-source-projects.php");
    exit();
}
$project = $project_res->fetch_assoc();

$error = '';
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_project'])) {
    $title = trim($conn->real_escape_string($_POST['title']));
    $category = trim($conn->real_escape_string($_POST['category']));
    $badge = trim($conn->real_escape_string($_POST['badge']));
    $tech_stack = trim($conn->real_escape_string($_POST['tech_stack']));
    $version = trim($conn->real_escape_string($_POST['version']));
    $license = trim($conn->real_escape_string($_POST['license']));
    $demo_link = trim($conn->real_escape_string($_POST['demo_link']));
    $github_link = trim($conn->real_escape_string($_POST['github_link']));
    $download_link = trim($conn->real_escape_string($_POST['download_link']));
    $short_desc = trim($conn->real_escape_string($_POST['short_desc']));
    $setup_guide = trim($conn->real_escape_string($_POST['setup_guide']));
    $status = trim($conn->real_escape_string($_POST['status'] ?? 'active'));
    $downloads_count = (int)$_POST['downloads_count'];

    // Handle Image
    $image_url = $project['image_url'];
    if(!empty($_POST['image_url_custom'])) {
        $image_url = trim($conn->real_escape_string($_POST['image_url_custom']));
    }

    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../uploads/portfolio/";
        if(!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $filename = 'osp_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', basename($_FILES["image"]["name"]));
        $target_file = $target_dir . $filename;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        if(in_array($imageFileType, $allowed)) {
            if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image_url = 'uploads/portfolio/' . $filename;
            } else {
                $error = "Error uploading project thumbnail image.";
            }
        } else {
            $error = "Only JPG, PNG, WEBP, and GIF images are allowed.";
        }
    }

    if(empty($error)) {
        $stmt = $conn->prepare("UPDATE open_source_projects SET title=?, category=?, badge=?, image_url=?, short_desc=?, tech_stack=?, version=?, license=?, demo_link=?, github_link=?, download_link=?, setup_guide=?, downloads_count=?, status=? WHERE id=?");
        $stmt->bind_param("ssssssssssssisi", $title, $category, $badge, $image_url, $short_desc, $tech_stack, $version, $license, $demo_link, $github_link, $download_link, $setup_guide, $downloads_count, $status, $id);
        if($stmt->execute()) {
            header("Location: open-source-projects.php?msg=" . urlencode("Project '" . $title . "' updated successfully!"));
            exit();
        } else {
            $error = "Database update error: " . $conn->error;
        }
    }
}

include 'includes/header.php'; 
include 'includes/sidebar.php';

$cur_img = empty($project['image_url']) ? 'https://placehold.co/120x80' : (strpos($project['image_url'], 'http') === 0 ? $project['image_url'] : '../' . $project['image_url']);
?>

<main class="main-content" style="background: var(--bg-primary); padding: 30px; min-height: 100vh;">
    
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--glass-border);">
        <div>
            <div style="display: inline-flex; align-items: center; gap: 8px; color: var(--accent); font-size: 0.85rem; font-weight: 700; text-transform: uppercase; margin-bottom: 6px;">
                <i class="fas fa-pen-to-square"></i> Project Editor
            </div>
            <h1 style="font-size: 2.1rem; font-weight: 800; color: var(--text-main); margin: 0;">
                Edit: <span style="color: var(--accent);"><?php echo htmlspecialchars($project['title']); ?></span>
            </h1>
        </div>
        <div>
            <a href="open-source-projects.php" class="btn btn-outline" style="border-radius: 12px; font-weight: 600; padding: 10px 20px;">
                <i class="fas fa-arrow-left" style="margin-right: 6px;"></i> Back to Projects
            </a>
        </div>
    </div>

    <?php if(!empty($error)): ?>
        <div style="background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.35); color: #ef4444; padding: 14px 20px; border-radius: 14px; margin-bottom: 2rem; display: flex; align-items: center; gap: 10px; font-weight: 600;">
            <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <div style="background: var(--bg-secondary); border: 1px solid var(--glass-border); border-radius: 20px; padding: 35px; box-shadow: 0 10px 40px rgba(0,0,0,0.04); max-width: 1000px;">
        <form action="open-source-project-edit.php?id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
            
            <!-- Row 1 -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; margin-bottom: 20px;">
                <div>
                    <label class="admin-label">Project Title *</label>
                    <input type="text" name="title" required value="<?php echo htmlspecialchars($project['title']); ?>" class="admin-input">
                </div>
                <div>
                    <label class="admin-label">Category *</label>
                    <select name="category" required class="admin-input">
                        <?php
                        $cats = ['Web App', 'ERP & Billing', 'Management', 'Full Stack Web', 'API & Backend', 'Mobile / Hybrid'];
                        foreach($cats as $c) {
                            $sel = ($project['category'] == $c) ? 'selected' : '';
                            echo "<option value='$c' $sel>$c</option>";
                        }
                        ?>
                    </select>
                </div>
                <div>
                    <label class="admin-label">Badge Tag</label>
                    <input type="text" name="badge" value="<?php echo htmlspecialchars($project['badge']); ?>" class="admin-input">
                </div>
                <div>
                    <label class="admin-label">Status</label>
                    <select name="status" class="admin-input">
                        <option value="active" <?php echo $project['status'] == 'active' ? 'selected' : ''; ?>>Active (Visible)</option>
                        <option value="draft" <?php echo $project['status'] == 'draft' ? 'selected' : ''; ?>>Draft (Hidden)</option>
                    </select>
                </div>
            </div>

            <!-- Row 2 -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; margin-bottom: 20px;">
                <div>
                    <label class="admin-label">Tech Stack</label>
                    <input type="text" name="tech_stack" value="<?php echo htmlspecialchars($project['tech_stack']); ?>" class="admin-input">
                </div>
                <div>
                    <label class="admin-label">Version</label>
                    <input type="text" name="version" value="<?php echo htmlspecialchars($project['version']); ?>" class="admin-input">
                </div>
                <div>
                    <label class="admin-label">License</label>
                    <input type="text" name="license" value="<?php echo htmlspecialchars($project['license']); ?>" class="admin-input">
                </div>
                <div>
                    <label class="admin-label">Downloads Count</label>
                    <input type="number" name="downloads_count" value="<?php echo (int)$project['downloads_count']; ?>" class="admin-input">
                </div>
            </div>

            <!-- Row 3: Image with Live Preview -->
            <div style="background: var(--bg-primary); padding: 20px; border-radius: 14px; border: 1px solid var(--glass-border); margin-bottom: 20px; display: grid; grid-template-columns: 140px 1fr 1fr; gap: 20px; align-items: center;">
                <div style="text-align: center;">
                    <span style="font-size: 0.8rem; font-weight: 600; color: var(--text-muted); display: block; margin-bottom: 6px;">Current Image</span>
                    <img id="edit-img-preview" src="<?php echo htmlspecialchars($cur_img); ?>" style="width: 130px; height: 80px; object-fit: cover; border-radius: 10px; border: 1px solid var(--glass-border);">
                </div>
                <div>
                    <label class="admin-label">Upload New Thumbnail File</label>
                    <input type="file" name="image" accept="image/*" class="admin-input" style="padding: 9px;" onchange="previewEditFile(this)">
                </div>
                <div>
                    <label class="admin-label">Or Image URL</label>
                    <input type="url" name="image_url_custom" value="<?php echo htmlspecialchars($project['image_url']); ?>" class="admin-input" oninput="previewEditUrl(this.value)">
                </div>
            </div>

            <!-- Row 4: Links -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; margin-bottom: 20px;">
                <div>
                    <label class="admin-label"><i class="fas fa-play" style="color: var(--accent); margin-right: 5px;"></i> Live Demo URL</label>
                    <input type="text" name="demo_link" value="<?php echo htmlspecialchars($project['demo_link']); ?>" class="admin-input">
                </div>
                <div>
                    <label class="admin-label"><i class="fab fa-github" style="margin-right: 5px;"></i> GitHub Link</label>
                    <input type="url" name="github_link" value="<?php echo htmlspecialchars($project['github_link']); ?>" class="admin-input">
                </div>
                <div>
                    <label class="admin-label"><i class="fas fa-download" style="color: #10B981; margin-right: 5px;"></i> Download ZIP Link</label>
                    <input type="text" name="download_link" value="<?php echo htmlspecialchars($project['download_link']); ?>" class="admin-input">
                </div>
            </div>

            <!-- Row 5: Description -->
            <div style="margin-bottom: 20px;">
                <label class="admin-label">Short Description / Key Features *</label>
                <textarea name="short_desc" required rows="3" class="admin-input" style="line-height: 1.6;"><?php echo htmlspecialchars($project['short_desc']); ?></textarea>
            </div>

            <!-- Row 6: Setup Guide -->
            <div style="margin-bottom: 25px;">
                <label class="admin-label"><i class="fas fa-book-open" style="color: var(--accent); margin-right: 6px;"></i> Step-by-Step Setup Guide (Markdown / Plain Text)</label>
                <textarea name="setup_guide" rows="6" class="admin-input" style="font-family: 'Courier New', monospace; font-size: 0.92rem; line-height: 1.6;"><?php echo htmlspecialchars($project['setup_guide']); ?></textarea>
            </div>

            <div style="display: flex; gap: 15px;">
                <button type="submit" name="update_project" class="btn" style="padding: 12px 34px; font-weight: 700; border-radius: 12px;">
                    <i class="fas fa-floppy-disk" style="margin-right: 8px;"></i> Update Project
                </button>
                <a href="open-source-projects.php" class="btn btn-outline" style="padding: 12px 24px; border-radius: 12px;">Cancel</a>
            </div>
        </form>
    </div>
</main>

<style>
.admin-label {
    display: block;
    margin-bottom: 0.45rem;
    font-size: 0.86rem;
    font-weight: 700;
    color: var(--text-main);
}
.admin-input {
    width: 100%;
    padding: 11px 14px;
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    color: var(--text-main);
    border-radius: 12px;
    font-size: 0.92rem;
    outline: none;
    box-sizing: border-box;
}
.admin-input:focus {
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(var(--accent-rgb), 0.15);
}
</style>

<script>
function previewEditFile(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('edit-img-preview').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
function previewEditUrl(url) {
    if(url.trim().length > 10) {
        document.getElementById('edit-img-preview').src = url.trim();
    }
}
</script>

</div>
</body>
</html>
