<?php
// Start processing logic before any HTML output
require_once '../config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$service = $conn->query("SELECT * FROM services WHERE id = $id")->fetch_assoc();

if(!$service) {
    header('Location: services.php');
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_service'])) {
    $title = $_POST['title'];
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
    $short = $_POST['short_description'];
    $full = $_POST['full_description'];
    $price = $_POST['price'];
    
    $stmt = $conn->prepare("UPDATE services SET title=?, slug=?, short_description=?, full_description=?, price=? WHERE id=?");
    if ($stmt) {
        $stmt->bind_param("sssssi", $title, $slug, $short, $full, $price, $id);
        if($stmt->execute()) {
            $stmt->close();
            header("Location: services.php?msg=" . urlencode("Service updated successfully"));
            exit();
        } else {
            $error = "Error updating service: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $error = "Database error.";
    }
}

// Now include header and sidebar
include 'includes/header.php'; 
include 'includes/sidebar.php';
?>

<main class="main-content">
    <div class="admin-header">
        <h2>Edit <span style="color: var(--accent);">Service</span></h2>
        <a href="services.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back to Services</a>
    </div>

    <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border); max-width: 800px;">
        <?php if(isset($error)) echo '<div style="background: #ef4444; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">'.$error.'</div>'; ?>
        
        <form action="service-edit.php?id=<?php echo $id; ?>" method="POST">
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Service Title</label>
                <input type="text" name="title" value="<?php echo htmlspecialchars($service['title']); ?>" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Starting Price</label>
                <input type="text" name="price" value="<?php echo htmlspecialchars($service['price']); ?>" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Short Description</label>
                <textarea name="short_description" required rows="3" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;"><?php echo htmlspecialchars($service['short_description']); ?></textarea>
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Full Description</label>
                <textarea name="full_description" id="editor" rows="10" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;"><?php echo htmlspecialchars($service['full_description']); ?></textarea>
            </div>
            <button type="submit" name="update_service" class="btn">Update Service</button>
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


