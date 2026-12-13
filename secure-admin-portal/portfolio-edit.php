<?php
// Start processing logic before any HTML output
require_once '../config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$project = $conn->query("SELECT * FROM portfolio WHERE id = $id")->fetch_assoc();

if(!$project) {
    header('Location: portfolio.php');
    exit();
}

$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_portfolio'])) {
    $title = trim($conn->real_escape_string($_POST['title'] ?? ''));
    $category = trim($conn->real_escape_string($_POST['category'] ?? ''));
    $tech_stack = trim($conn->real_escape_string($_POST['tech_stack'] ?? ''));
    $client = trim($conn->real_escape_string($_POST['client'] ?? ''));
    $description = trim($conn->real_escape_string($_POST['description'] ?? ''));
    $link = trim($conn->real_escape_string($_POST['link'] ?? ''));
    $github_link = trim($conn->real_escape_string($_POST['github_link'] ?? ''));
    
    $target_dir = "../uploads/portfolio/";
    if(!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Keep existing images by default or custom URL
    $image_url = !empty($_POST['image_url_custom']) ? trim($conn->real_escape_string($_POST['image_url_custom'])) : ($project['image_url'] ?? '');
    $banner_url = !empty($_POST['banner_url_custom']) ? trim($conn->real_escape_string($_POST['banner_url_custom'])) : ($project['banner_url'] ?? '');

    // Handle Thumbnail Image upload
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $clean_name = preg_replace('/[^a-zA-Z0-9._-]/', '', basename($_FILES["image"]["name"]));
        $filename = 'thumb_' . time() . '_' . $clean_name;
        $target_file = $target_dir . $filename;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];
        if(in_array($imageFileType, $allowed)) {
            if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                // Remove old uploaded file if local
                if(!empty($project['image_url']) && file_exists("../" . $project['image_url']) && strpos($project['image_url'], 'uploads/portfolio/') !== false) {
                    @unlink("../" . $project['image_url']);
                }
                $image_url = 'uploads/portfolio/' . $filename;
            } else {
                $error = "Failed to upload new thumbnail image.";
            }
        } else {
            $error = "Thumbnail must be JPG, JPEG, PNG, WEBP, or SVG.";
        }
    }

    // Handle Banner Image upload
    if(isset($_FILES['banner']) && $_FILES['banner']['error'] == 0) {
        $clean_name = preg_replace('/[^a-zA-Z0-9._-]/', '', basename($_FILES["banner"]["name"]));
        $filename = 'banner_' . time() . '_' . $clean_name;
        $target_file = $target_dir . $filename;
        $bannerFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];
        if(in_array($bannerFileType, $allowed)) {
            if(move_uploaded_file($_FILES["banner"]["tmp_name"], $target_file)) {
                if(!empty($project['banner_url']) && file_exists("../" . $project['banner_url']) && strpos($project['banner_url'], 'uploads/portfolio/') !== false) {
                    @unlink("../" . $project['banner_url']);
                }
                $banner_url = 'uploads/portfolio/' . $filename;
            } else {
                $error = "Failed to upload new banner image.";
            }
        } else {
            $error = "Banner must be JPG, JPEG, PNG, WEBP, or SVG.";
        }
    }

    if(empty($title)) {
        $error = "Project title is required.";
    }

    if(empty($error)) {
        $sql = "UPDATE portfolio SET 
                title='$title', 
                category='$category', 
                tech_stack='$tech_stack', 
                image_url='$image_url', 
                banner_url='$banner_url', 
                client='$client', 
                description='$description', 
                link='$link', 
                github_link='$github_link' 
                WHERE id=$id";

        if($conn->query($sql) === TRUE) {
            header("Location: portfolio.php?msg=" . urlencode("Project updated successfully!"));
            exit();
        } else {
            $error = "Database error: " . $conn->error;
        }
    }
}

// Now include header and sidebar
include 'includes/header.php'; 
include 'includes/sidebar.php';
?>

<main class="main-content">
    <div class="admin-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2>Edit <span style="color: var(--accent);">Project</span></h2>
            <p style="color: var(--text-muted); font-size: 0.95rem; margin-top: 4px;">Update project information, links, and banners.</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="../portfolio-detail.php?id=<?php echo $id; ?>" target="_blank" class="btn btn-outline"><i class="fas fa-eye"></i> View on Site</a>
            <a href="portfolio.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back to Portfolio</a>
        </div>
    </div>

    <!-- Notice Box for Admin Control -->
    <div style="background: rgba(var(--accent-rgb), 0.08); border: 1px solid rgba(var(--accent-rgb), 0.25); border-radius: 12px; padding: 18px 22px; margin-bottom: 25px; display: flex; gap: 15px; align-items: flex-start;">
        <div style="color: var(--accent); font-size: 1.4rem; margin-top: 2px;">
            <i class="fas fa-sliders-h"></i>
        </div>
        <div style="font-size: 0.92rem; line-height: 1.5; color: var(--text-main);">
            <strong>Link Controls:</strong> 
            Aap chahein toh sirf <strong>Product Link</strong> rakhein, sirf <strong>GitHub Link</strong> rakhein, ya <strong>dono links</strong> active rakhein. Agar koi link nahi hai toh use empty chhor dein. Frontend par automatically wahi buttons dikhenge jo yahan set hain.
        </div>
    </div>

    <div style="background: var(--bg-secondary); padding: 32px; border-radius: 16px; border: 1px solid var(--glass-border); max-width: 900px; box-shadow: 0 10px 30px rgba(0,0,0,0.04);">
        <?php if(!empty($error)): ?>
            <div style="background: #ef4444; color: white; padding: 14px 18px; border-radius: 10px; margin-bottom: 24px; font-weight: 500;">
                <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form action="portfolio-edit.php?id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
            
            <!-- Row 1: Title and Category -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--text-main);">Project Title <span style="color:#ef4444;">*</span></label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($project['title']); ?>" required style="width: 100%; padding: 12px 14px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px; font-size: 0.95rem;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--text-main);">Category <span style="color:#ef4444;">*</span></label>
                    <select name="category" required style="width: 100%; padding: 12px 14px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px; font-size: 0.95rem;">
                        <?php
                        $cat_list = $conn->query("SELECT name FROM portfolio_categories ORDER BY name ASC");
                        if($cat_list && $cat_list->num_rows > 0) {
                            while($cat_row = $cat_list->fetch_assoc()) {
                                $selected = ($project['category'] == $cat_row['name']) ? 'selected' : '';
                                echo '<option value="' . htmlspecialchars($cat_row['name']) . '" style="color:black;" ' . $selected . '>' . htmlspecialchars($cat_row['name']) . '</option>';
                            }
                        } else {
                            echo '<option value="Web Design" style="color:black;">Web Design</option>';
                            echo '<option value="App Development" style="color:black;">App Development</option>';
                            echo '<option value="Branding" style="color:black;">Branding</option>';
                        }
                        ?>
                    </select>
                </div>
            </div>

            <!-- Row 2: Tech Stack & Client Name -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--text-main);">Technologies / Tech Stack</label>
                    <input type="text" name="tech_stack" value="<?php echo htmlspecialchars($project['tech_stack'] ?? ''); ?>" placeholder="e.g. PHP, MySQL, JavaScript, Bootstrap" style="width: 100%; padding: 12px 14px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px; font-size: 0.95rem;">
                    <small style="color: var(--text-muted); font-size: 0.8rem; display: block; margin-top: 4px;">Separate with commas</small>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--text-main);">Client / Organization Name</label>
                    <input type="text" name="client" value="<?php echo htmlspecialchars($project['client']); ?>" placeholder="e.g. Apani Dukaan / Internal Project" style="width: 100%; padding: 12px 14px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px; font-size: 0.95rem;">
                </div>
            </div>

            <!-- Row 3: Image (Thumbnail) & Banner Previews & Upload -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-bottom: 1.5rem; background: var(--bg-primary); padding: 18px; border-radius: 12px; border: 1px solid var(--glass-border);">
                <!-- Thumbnail -->
                <div>
                    <label style="display: block; margin-bottom: 0.4rem; font-weight: 600; color: var(--text-main);">
                        <i class="fas fa-image" style="color: var(--accent); margin-right: 5px;"></i> Project Thumbnail
                    </label>
                    <?php 
                        $thumb_preview = empty($project['image_url']) ? '../assets/images/portfolio/placeholder.jpg' : (strpos($project['image_url'], 'http') === 0 ? $project['image_url'] : '../' . $project['image_url']);
                    ?>
                    <div style="display: flex; gap: 12px; align-items: center; margin-bottom: 10px;">
                        <img src="<?php echo htmlspecialchars($thumb_preview); ?>" style="width: 100px; height: 65px; object-fit: cover; border-radius: 8px; border: 1px solid var(--glass-border);" onerror="this.src='../assets/images/portfolio/placeholder.jpg'">
                        <span style="font-size: 0.8rem; color: var(--text-muted);">Current thumbnail</span>
                    </div>
                    <label style="font-size: 0.82rem; color: var(--text-muted); display: block; margin-bottom: 4px;">Upload new to replace:</label>
                    <input type="file" name="image" accept="image/*" style="width: 100%; padding: 8px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px; font-size: 0.85rem; margin-bottom: 8px;">
                    <input type="text" name="image_url_custom" value="<?php echo htmlspecialchars($project['image_url'] ?? ''); ?>" placeholder="Or enter direct image URL" style="width: 100%; padding: 8px 12px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px; font-size: 0.85rem;">
                </div>

                <!-- Banner -->
                <div>
                    <label style="display: block; margin-bottom: 0.4rem; font-weight: 600; color: var(--text-main);">
                        <i class="fas fa-panorama" style="color: #10b981; margin-right: 5px;"></i> Project Banner (Optional)
                    </label>
                    <?php 
                        $banner_preview = empty($project['banner_url']) ? '' : (strpos($project['banner_url'], 'http') === 0 ? $project['banner_url'] : '../' . $project['banner_url']);
                    ?>
                    <?php if(!empty($banner_preview)): ?>
                        <div style="display: flex; gap: 12px; align-items: center; margin-bottom: 10px;">
                            <img src="<?php echo htmlspecialchars($banner_preview); ?>" style="width: 120px; height: 65px; object-fit: cover; border-radius: 8px; border: 1px solid var(--glass-border);">
                            <span style="font-size: 0.8rem; color: var(--text-muted);">Current banner</span>
                        </div>
                    <?php else: ?>
                        <div style="font-size: 0.82rem; color: var(--text-muted); margin-bottom: 10px; padding: 6px 0;">No banner set (Thumbnail is used as fallback)</div>
                    <?php endif; ?>
                    <label style="font-size: 0.82rem; color: var(--text-muted); display: block; margin-bottom: 4px;">Upload new banner:</label>
                    <input type="file" name="banner" accept="image/*" style="width: 100%; padding: 8px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px; font-size: 0.85rem; margin-bottom: 8px;">
                    <input type="text" name="banner_url_custom" value="<?php echo htmlspecialchars($project['banner_url'] ?? ''); ?>" placeholder="Or enter direct banner URL" style="width: 100%; padding: 8px 12px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px; font-size: 0.85rem;">
                </div>
            </div>

            <!-- Row 4: Link Controls (Product Link & GitHub Link) -->
            <div style="background: rgba(var(--accent-rgb), 0.04); border: 1px solid rgba(var(--accent-rgb), 0.15); border-radius: 12px; padding: 20px; margin-bottom: 1.5rem;">
                <h4 style="margin: 0 0 12px 0; font-size: 1.05rem; display: flex; align-items: center; gap: 8px; color: var(--text-main);">
                    <i class="fas fa-link" style="color: var(--accent);"></i> Project Links & URL Control
                </h4>
                <p style="color: var(--text-muted); font-size: 0.86rem; margin-bottom: 16px;">
                    Aap chahein toh sirf ek link ya dono links rakh sakte hain. Khali rakhne par koi broken button nahi dikhega.
                </p>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 18px;">
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--text-main);">
                            <i class="fas fa-globe" style="color: #10b981; margin-right: 5px;"></i> Product / Live Demo Link <span style="font-weight: 400; color: var(--text-muted); font-size: 0.82rem;">(Optional)</span>
                        </label>
                        <input type="url" name="link" value="<?php echo htmlspecialchars($project['link'] !== '#' ? $project['link'] : ''); ?>" placeholder="https://example.com/live-demo" style="width: 100%; padding: 12px 14px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px; font-size: 0.92rem;">
                        <small style="color: var(--text-muted); font-size: 0.78rem; display: block; margin-top: 4px;">Displays 'Live Demo' or 'Live Site' button</small>
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--text-main);">
                            <i class="fab fa-github" style="color: var(--text-main); margin-right: 5px;"></i> GitHub Repository Link <span style="font-weight: 400; color: var(--text-muted); font-size: 0.82rem;">(Optional)</span>
                        </label>
                        <input type="url" name="github_link" value="<?php echo htmlspecialchars($project['github_link'] !== '#' ? ($project['github_link'] ?? '') : ''); ?>" placeholder="https://github.com/username/project-repo" style="width: 100%; padding: 12px 14px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px; font-size: 0.92rem;">
                        <small style="color: var(--text-muted); font-size: 0.78rem; display: block; margin-top: 4px;">Displays 'GitHub' button linking to source code</small>
                    </div>
                </div>
            </div>

            <!-- Row 5: Detailed Description -->
            <div style="margin-bottom: 1.8rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--text-main);">
                    Project Information & Detailed Description
                </label>
                <textarea name="description" id="editor" rows="6" style="width: 100%; padding: 12px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;"><?php echo htmlspecialchars($project['description']); ?></textarea>
            </div>

            <!-- Submit Button -->
            <div style="display: flex; gap: 12px; align-items: center;">
                <button type="submit" name="update_portfolio" class="btn" style="padding: 12px 32px; font-weight: 600; font-size: 1rem;">
                    <i class="fas fa-check-circle" style="margin-right: 8px;"></i> Update Project
                </button>
                <a href="portfolio.php" class="btn btn-outline" style="padding: 12px 24px;">Cancel</a>
            </div>
        </form>
    </div>
</main>
</div>

<!-- Load TinyMCE for rich text formatting -->
<script src="https://cdn.jsdelivr.net/npm/tinymce@6.8.2/tinymce.min.js"></script>
<script>
tinymce.init({
    selector: '#editor',
    plugins: 'anchor autolink charmap codesample emoticons link lists searchreplace table wordcount',
    toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | align lineheight | forecolor backcolor | numlist bullist indent outdent | table charmap emoticons | removeformat',
    height: 400,
    menubar: true,
    branding: false,
    promotion: false,
    setup: function (editor) {
        editor.on('change', function () {
            tinymce.triggerSave();
        });
    }
});
</script>
</body>
</html>
