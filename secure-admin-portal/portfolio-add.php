<?php
// Start processing logic before any HTML output
require_once '../config/db.php';

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_portfolio'])) {
    $title = trim($conn->real_escape_string($_POST['title'] ?? ''));
    $category = trim($conn->real_escape_string($_POST['category'] ?? ''));
    $tech_stack = trim($conn->real_escape_string($_POST['tech_stack'] ?? ''));
    $client = trim($conn->real_escape_string($_POST['client'] ?? ''));
    $description = trim($conn->real_escape_string($_POST['description'] ?? ''));
    $link = trim($conn->real_escape_string($_POST['link'] ?? ''));
    $github_link = trim($conn->real_escape_string($_POST['github_link'] ?? ''));
    
    // Ensure upload directory exists
    $target_dir = "../uploads/portfolio/";
    if(!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Handle Project Thumbnail Image Upload or direct URL
    $image_url = '';
    if(!empty($_POST['image_url_custom'])) {
        $image_url = trim($conn->real_escape_string($_POST['image_url_custom']));
    }
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $clean_img_name = preg_replace('/[^a-zA-Z0-9._-]/', '', basename($_FILES["image"]["name"]));
        $filename = 'thumb_' . time() . '_' . $clean_img_name;
        $target_file = $target_dir . $filename;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];
        if(in_array($imageFileType, $allowed)) {
            if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image_url = 'uploads/portfolio/' . $filename;
            } else {
                $error = "Failed to upload project thumbnail.";
            }
        } else {
            $error = "Thumbnail must be JPG, JPEG, PNG, WEBP, or SVG.";
        }
    }

    // Handle Project Banner Image Upload or direct URL
    $banner_url = '';
    if(!empty($_POST['banner_url_custom'])) {
        $banner_url = trim($conn->real_escape_string($_POST['banner_url_custom']));
    }
    if(isset($_FILES['banner']) && $_FILES['banner']['error'] == 0) {
        $clean_bnr_name = preg_replace('/[^a-zA-Z0-9._-]/', '', basename($_FILES["banner"]["name"]));
        $filename = 'banner_' . time() . '_' . $clean_bnr_name;
        $target_file = $target_dir . $filename;
        $bannerFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];
        if(in_array($bannerFileType, $allowed)) {
            if(move_uploaded_file($_FILES["banner"]["tmp_name"], $target_file)) {
                $banner_url = 'uploads/portfolio/' . $filename;
            } else {
                $error = "Failed to upload project banner.";
            }
        } else {
            $error = "Banner must be JPG, JPEG, PNG, WEBP, or SVG.";
        }
    }

    if(empty($title)) {
        $error = "Project title is required.";
    }

    if(empty($error)) {
        $sql = "INSERT INTO portfolio (title, category, tech_stack, image_url, banner_url, client, description, link, github_link) 
                VALUES ('$title', '$category', '$tech_stack', '$image_url', '$banner_url', '$client', '$description', '$link', '$github_link')";
        if($conn->query($sql) === TRUE) {
            header("Location: portfolio.php?msg=" . urlencode("Project added successfully!"));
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
            <h2>Add New <span style="color: var(--accent);">Project</span></h2>
            <p style="color: var(--text-muted); font-size: 0.95rem; margin-top: 4px;">Create and showcase a project with complete control over links, banner, and details.</p>
        </div>
        <a href="portfolio.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back to Portfolio</a>
    </div>

    <!-- Notice Box for Admin Control -->
    <div style="background: rgba(var(--accent-rgb), 0.08); border: 1px solid rgba(var(--accent-rgb), 0.25); border-radius: 12px; padding: 18px 22px; margin-bottom: 25px; display: flex; gap: 15px; align-items: flex-start;">
        <div style="color: var(--accent); font-size: 1.4rem; margin-top: 2px;">
            <i class="fas fa-sliders-h"></i>
        </div>
        <div style="font-size: 0.92rem; line-height: 1.5; color: var(--text-main);">
            <strong>Full Flexibility & Link Controls:</strong> 
            Aapko code direct upload karne ki koi zaroorat nahi hai. Aap chahein toh <strong>sirf Live Product Link</strong> add kar sakte hain, <strong>sirf GitHub Link</strong> add kar sakte hain, ya <strong>dono add kar sakte hain</strong>. Frontend par automatically wahi buttons display honge jo aapne set kiye hain.
        </div>
    </div>

    <div style="background: var(--bg-secondary); padding: 32px; border-radius: 16px; border: 1px solid var(--glass-border); max-width: 900px; box-shadow: 0 10px 30px rgba(0,0,0,0.04);">
        <?php if(!empty($error)): ?>
            <div style="background: #ef4444; color: white; padding: 14px 18px; border-radius: 10px; margin-bottom: 24px; font-weight: 500;">
                <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form action="portfolio-add.php" method="POST" enctype="multipart/form-data">
            
            <!-- Row 1: Title and Category -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--text-main);">Project Title <span style="color:#ef4444;">*</span></label>
                    <input type="text" name="title" placeholder="e.g. Apani Dukaan E-Commerce Platform" required style="width: 100%; padding: 12px 14px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px; font-size: 0.95rem;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--text-main);">Category <span style="color:#ef4444;">*</span></label>
                    <select name="category" required style="width: 100%; padding: 12px 14px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px; font-size: 0.95rem;">
                        <?php
                        $cat_list = $conn->query("SELECT name FROM portfolio_categories ORDER BY name ASC");
                        if($cat_list && $cat_list->num_rows > 0) {
                            while($cat_row = $cat_list->fetch_assoc()) {
                                echo '<option value="' . htmlspecialchars($cat_row['name']) . '" style="color:black;">' . htmlspecialchars($cat_row['name']) . '</option>';
                            }
                        } else {
                            echo '<option value="Web Design" style="color:black;">Web Design</option>';
                            echo '<option value="App Development" style="color:black;">App Development</option>';
                            echo '<option value="Branding" style="color:black;">Branding</option>';
                            echo '<option value="Full Stack Web" style="color:black;">Full Stack Web</option>';
                        }
                        ?>
                    </select>
                </div>
            </div>

            <!-- Row 2: Tech Stack & Client Name -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--text-main);">Technologies / Tech Stack</label>
                    <input type="text" name="tech_stack" placeholder="e.g. PHP, MySQL, JavaScript, Bootstrap" style="width: 100%; padding: 12px 14px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px; font-size: 0.95rem;">
                    <small style="color: var(--text-muted); font-size: 0.8rem; display: block; margin-top: 4px;">Separate with commas (e.g. PHP, React, Tailwind, MySQL)</small>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--text-main);">Client / Organization Name</label>
                    <input type="text" name="client" placeholder="e.g. Apani Dukaan Retail / Internal Project" style="width: 100%; padding: 12px 14px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px; font-size: 0.95rem;">
                </div>
            </div>

            <!-- Row 3: Image (Thumbnail) & Banner -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-bottom: 1.5rem; background: var(--bg-primary); padding: 18px; border-radius: 12px; border: 1px solid var(--glass-border);">
                <div>
                    <label style="display: block; margin-bottom: 0.4rem; font-weight: 600; color: var(--text-main);">
                        <i class="fas fa-image" style="color: var(--accent); margin-right: 5px;"></i> Project Thumbnail Image
                    </label>
                    <input type="file" name="image" accept="image/*" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px; font-size: 0.88rem; margin-bottom: 8px;">
                    <input type="text" name="image_url_custom" placeholder="Or enter image URL (optional)" style="width: 100%; padding: 10px 12px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px; font-size: 0.88rem;">
                    <small style="color: var(--text-muted); font-size: 0.8rem; display: block; margin-top: 4px;">Recommended: 600x400 or 800x600 px</small>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.4rem; font-weight: 600; color: var(--text-main);">
                        <i class="fas fa-panorama" style="color: #10b981; margin-right: 5px;"></i> Project Banner Image (Optional)
                    </label>
                    <input type="file" name="banner" accept="image/*" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px; font-size: 0.88rem; margin-bottom: 8px;">
                    <input type="text" name="banner_url_custom" placeholder="Or enter banner URL (optional)" style="width: 100%; padding: 10px 12px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px; font-size: 0.88rem;">
                    <small style="color: var(--text-muted); font-size: 0.8rem; display: block; margin-top: 4px;">Recommended: 1200x500 or 1920x600 px</small>
                </div>
            </div>

            <!-- Row 4: Link Controls Section (Product Link & GitHub Link) -->
            <div style="background: rgba(var(--accent-rgb), 0.04); border: 1px solid rgba(var(--accent-rgb), 0.15); border-radius: 12px; padding: 20px; margin-bottom: 1.5rem;">
                <h4 style="margin: 0 0 12px 0; font-size: 1.05rem; display: flex; align-items: center; gap: 8px; color: var(--text-main);">
                    <i class="fas fa-link" style="color: var(--accent);"></i> Project Links & URL Control
                </h4>
                <p style="color: var(--text-muted); font-size: 0.86rem; margin-bottom: 16px;">
                    Admin control: Chahein toh sirf Product link dein, sirf GitHub link dein, dono dein ya dono khali chhor dein.
                </p>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 18px;">
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--text-main);">
                            <i class="fas fa-globe" style="color: #10b981; margin-right: 5px;"></i> Product / Live Demo Link <span style="font-weight: 400; color: var(--text-muted); font-size: 0.82rem;">(Optional)</span>
                        </label>
                        <input type="url" name="link" placeholder="https://example.com/live-demo" style="width: 100%; padding: 12px 14px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px; font-size: 0.92rem;">
                        <small style="color: var(--text-muted); font-size: 0.78rem; display: block; margin-top: 4px;">Displays 'Live Demo' or 'Live Site' button</small>
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--text-main);">
                            <i class="fab fa-github" style="color: var(--text-main); margin-right: 5px;"></i> GitHub Repository Link <span style="font-weight: 400; color: var(--text-muted); font-size: 0.82rem;">(Optional)</span>
                        </label>
                        <input type="url" name="github_link" placeholder="https://github.com/username/project-repo" style="width: 100%; padding: 12px 14px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px; font-size: 0.92rem;">
                        <small style="color: var(--text-muted); font-size: 0.78rem; display: block; margin-top: 4px;">Displays 'GitHub' button linking to source code</small>
                    </div>
                </div>
            </div>

            <!-- Row 5: Detailed Description -->
            <div style="margin-bottom: 1.8rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: var(--text-main);">
                    Project Information & Detailed Description
                </label>
                <textarea name="description" id="editor" rows="6" style="width: 100%; padding: 12px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;"></textarea>
                <small style="color: var(--text-muted); font-size: 0.8rem; display: block; margin-top: 5px;">Include project overview, key features, business impact, and architecture details.</small>
            </div>

            <!-- Submit Button -->
            <div style="display: flex; gap: 12px; align-items: center;">
                <button type="submit" name="add_portfolio" class="btn" style="padding: 12px 32px; font-weight: 600; font-size: 1rem;">
                    <i class="fas fa-save" style="margin-right: 8px;"></i> Save & Publish Project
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
