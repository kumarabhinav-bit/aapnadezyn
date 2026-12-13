<?php
// Start processing logic before any HTML output
require_once '../config/db.php';
require_once '../includes/classes/ImgBBUploader.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt_proj = $conn->prepare("SELECT * FROM portfolio WHERE id = ?");
$stmt_proj->bind_param("i", $id);
$stmt_proj->execute();
$project = $stmt_proj->get_result()->fetch_assoc();
$stmt_proj->close();

if(!$project) {
    header('Location: portfolio.php');
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_portfolio'])) {
    $title = $_POST['title'];
    $category = $_POST['category'];
    $client = $_POST['client'];
    $description = $_POST['description'];
    $link = $_POST['link'];
    
    $image_url = $project['image_url']; // keep existing by default
    
    // Handle file upload
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $tmp_name = $_FILES["image"]["tmp_name"];
        $imageFileType = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
        
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if(in_array($imageFileType, $allowed)) {
            $uploader = new ImgBBUploader();
            $uploadedUrl = $uploader->upload($tmp_name);
            if ($uploadedUrl) {
                // Not deleting from ImgBB since we don't have their delete API configured, 
                // but we will update the URL
                // If local file existed before, delete it
                if(!empty($project['image_url']) && file_exists("../" . $project['image_url']) && $project['image_url'] != 'assets/images/portfolio/placeholder.jpg') {
                    unlink("../" . $project['image_url']);
                }
                $image_url = $uploadedUrl;
            } else {
                $error = "Sorry, there was an error uploading your image to ImgBB.";
            }
        } else {
            $error = "Sorry, only JPG, JPEG, PNG & WEBP files are allowed.";
        }
    }

    if(!isset($error)) {
        $stmt = $conn->prepare("UPDATE portfolio SET title=?, category=?, image_url=?, client=?, description=?, link=? WHERE id=?");
        if ($stmt) {
            $stmt->bind_param("ssssssi", $title, $category, $image_url, $client, $description, $link, $id);
            if($stmt->execute()) {
                header("Location: portfolio.php?msg=" . urlencode("Project updated successfully"));
                exit();
            } else {
                $error = "Error updating project: " . $stmt->error;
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
        <h2>Edit <span style="color: var(--accent);">Project</span></h2>
        <a href="portfolio.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back to Portfolio</a>
    </div>

    <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border); max-width: 800px;">
        <?php if(isset($error)) echo '<div style="background: #ef4444; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">'.$error.'</div>'; ?>
        
        <form action="portfolio-edit.php?id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Project Title</label>
                <input type="text" name="title" value="<?php echo htmlspecialchars($project['title']); ?>" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Category</label>
                <select name="category" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                    <?php
                    $cat_list = $conn->query("SELECT name FROM portfolio_categories ORDER BY name ASC");
                    if($cat_list && $cat_list->num_rows > 0) {
                        while($cat_row = $cat_list->fetch_assoc()) {
                            $selected = ($project['category'] == $cat_row['name']) ? 'selected' : '';
                            echo '<option value="' . htmlspecialchars($cat_row['name']) . '" style="color:black;" ' . $selected . '>' . htmlspecialchars($cat_row['name']) . '</option>';
                        }
                    } else {
                        echo '<option value="Web Design" style="color:black;">Web Design</option>';
                    }
                    ?>
                </select>
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Current Image</label>
                <?php $img_src = empty($project['image_url']) ? '../assets/images/portfolio/placeholder.jpg' : '../' . $project['image_url']; ?>
                <img src="<?php echo htmlspecialchars($img_src); ?>" style="height: 100px; border-radius: 8px; margin-bottom: 10px; display: block;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Upload New Image (Leaves current image if blank)</label>
                <input type="file" name="image" accept="image/*" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Client Name</label>
                <input type="text" name="client" value="<?php echo htmlspecialchars($project['client']); ?>" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Live Link (Optional)</label>
                <input type="url" name="link" value="<?php echo htmlspecialchars($project['link']); ?>" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Description</label>
                <textarea name="description" id="editor" rows="5" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;"><?php echo htmlspecialchars($project['description']); ?></textarea>
            </div>
            <button type="submit" name="update_portfolio" class="btn">Update Project</button>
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


