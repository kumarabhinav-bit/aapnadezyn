<?php
// Start processing logic before any HTML output
require_once '../config/db.php';
require_once '../includes/classes/ImgBBUploader.php';

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_portfolio'])) {
    $title = $_POST['title'];
    $category = $_POST['category'];
    $client = $_POST['client'];
    $description = $_POST['description'];
    $link = $_POST['link'];
    
    // Handle file upload
    $image_url = '';
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $tmp_name = $_FILES["image"]["tmp_name"];
        $imageFileType = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
        
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if(in_array($imageFileType, $allowed)) {
            $uploader = new ImgBBUploader();
            $uploadedUrl = $uploader->upload($tmp_name);
            if ($uploadedUrl) {
                $image_url = $uploadedUrl;
            } else {
                $error = "Sorry, there was an error uploading your image to ImgBB.";
            }
        } else {
            $error = "Sorry, only JPG, JPEG, PNG & WEBP files are allowed.";
        }
    }

    if(!isset($error)) {
        $stmt = $conn->prepare("INSERT INTO portfolio (title, category, image_url, client, description, link) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("ssssss", $title, $category, $image_url, $client, $description, $link);
            if($stmt->execute()) {
                header("Location: portfolio.php?msg=" . urlencode("Project added successfully"));
                exit();
            } else {
                $error = "Error adding project: " . $stmt->error;
            }
            $stmt->close();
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
    <div class="admin-header">
        <h2>Add <span style="color: var(--accent);">Project</span></h2>
        <a href="portfolio.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back to Portfolio</a>
    </div>

    <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border); max-width: 800px;">
        <?php if(isset($error)) echo '<div style="background: #ef4444; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">'.$error.'</div>'; ?>
        
        <form action="portfolio-add.php" method="POST" enctype="multipart/form-data">
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Project Title</label>
                <input type="text" name="title" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Category</label>
                <select name="category" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                    <?php
                    $cat_list = $conn->query("SELECT name FROM portfolio_categories ORDER BY name ASC");
                    if($cat_list && $cat_list->num_rows > 0) {
                        while($cat_row = $cat_list->fetch_assoc()) {
                            echo '<option value="' . htmlspecialchars($cat_row['name']) . '" style="color:black;">' . htmlspecialchars($cat_row['name']) . '</option>';
                        }
                    } else {
                        echo '<option value="Web Design" style="color:black;">Web Design</option>';
                    }
                    ?>
                </select>
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Project Image (JPG, PNG, WEBP)</label>
                <input type="file" name="image" accept="image/*" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Client Name</label>
                <input type="text" name="client" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Live Link (Optional)</label>
                <input type="url" name="link" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Description</label>
                <textarea name="description" id="editor" rows="5" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;"></textarea>
            </div>
            <button type="submit" name="add_portfolio" class="btn">Save Project</button>
        </form>
    </div>
</main>
</div>

<!-- Load TinyMCE for a full Microsoft Word-like editing experience -->
<script src="https://cdn.jsdelivr.net/npm/tinymce@6.8.2/tinymce.min.js"></script>
<script>
tinymce.init({
    selector: '#editor',
    plugins: 'anchor autolink charmap codesample emoticons link lists searchreplace table wordcount',
    toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | align lineheight | forecolor backcolor | numlist bullist indent outdent | table charmap emoticons | removeformat',
    height: 450,
    menubar: true, // File, Edit, View, Insert, Format, Tools, Table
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


