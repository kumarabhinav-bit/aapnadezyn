<?php 
include 'includes/header.php'; 
include 'includes/sidebar.php';
require_once '../includes/classes/ImgBBUploader.php';

$media_dir = '../assets/images/';

// Handle Upload
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['upload_media'])) {
    if(isset($_FILES['media_file']) && $_FILES['media_file']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'];
        if(in_array($_FILES['media_file']['type'], $allowed_types)) {
            $tmp_name = $_FILES["media_file"]["tmp_name"];
            
            $uploader = new ImgBBUploader();
            $uploadedUrl = $uploader->upload($tmp_name);
            
            if ($uploadedUrl) {
                // Since this is a general media library and ImgBB doesn't have a simple way to browse all past uploads via just an API key,
                // we should store these links somewhere in the DB if we want a gallery.
                // For now, we will save the URL in the database in a new table `media_library` if we have one.
                // Wait, if there's no `media_library` table, let's just create it on the fly or save the link to `options` or just redirect to show the link.
                // Let's create the `media_library` table if it doesn't exist and insert the URL.
                $conn->query("CREATE TABLE IF NOT EXISTS media_library (id INT AUTO_INCREMENT PRIMARY KEY, url VARCHAR(255) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
                
                $stmt = $conn->prepare("INSERT INTO media_library (url) VALUES (?)");
                $stmt->bind_param("s", $uploadedUrl);
                $stmt->execute();
                $stmt->close();
                
                header("Location: media.php?msg=" . urlencode("File uploaded successfully to ImgBB!"));
                exit();
            } else {
                $error = "Failed to upload file to ImgBB.";
            }
        } else {
            $error = "Invalid file type. Only JPG, PNG, GIF, WEBP, and SVG are allowed.";
        }
    } else {
        $error = "No file selected or an error occurred during upload.";
    }
}

// Handle Delete
if(isset($_GET['delete_file'])) {
    $file = basename($_GET['delete_file']);
    $filepath = $media_dir . $file;
    if(file_exists($filepath) && is_file($filepath)) {
        unlink($filepath);
        header("Location: media.php?msg=" . urlencode("File deleted successfully"));
        exit();
    }
}
?>

<main class="main-content">
    <div class="admin-header">
        <h2>Media <span style="color: var(--accent);">Library</span></h2>
    </div>

    <?php if(isset($_GET['msg'])): ?>
        <div style="background: var(--success); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </div>
    <?php endif; ?>
    <?php if(isset($error)): ?>
        <div style="background: rgba(239, 68, 68, 0.2); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.5); padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border); margin-bottom: 30px;">
        <h3 style="margin-bottom: 20px; color: var(--accent);">Upload New File</h3>
        <form action="media.php" method="POST" enctype="multipart/form-data" style="display: flex; gap: 15px; align-items: center;">
            <input type="file" name="media_file" required accept="image/*" style="padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px; flex: 1;">
            <button type="submit" name="upload_media" class="btn"><i class="fas fa-upload"></i> Upload</button>
        </form>
    </div>

    <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border);">
            <h3 style="margin-bottom: 20px; color: var(--accent);">Uploaded Assets (ImgBB)</h3>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 20px;">
            <?php
            // Ensure table exists just in case
            $conn->query("CREATE TABLE IF NOT EXISTS media_library (id INT AUTO_INCREMENT PRIMARY KEY, url VARCHAR(255) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
            
            $media_res = $conn->query("SELECT * FROM media_library ORDER BY created_at DESC");
            if($media_res && $media_res->num_rows > 0) {
                while($media_row = $media_res->fetch_assoc()) {
                    $url = $media_row['url'];
                    echo "<div style='background: rgba(0,0,0,0.2); border: 1px solid var(--glass-border); border-radius: 8px; overflow: hidden; position: relative; group;'>
                            <div style='height: 120px; background-image: url(\"{$url}\"); background-size: cover; background-position: center;'></div>
                            <div style='padding: 10px; font-size: 0.8rem; word-break: break-all; color: var(--text-muted);'>ImgBB Image</div>
                            <div style='padding: 0 10px 10px; display: flex; justify-content: space-between;'>
                                <input type='text' value='".htmlspecialchars($url)."' readonly style='font-size: 0.7rem; padding: 2px 5px; width: 70%; background: #000; color: #fff; border: none;'>
                            </div>
                          </div>";
                }
            } else {
                echo "<p style='color: var(--text-muted); grid-column: 1 / -1;'>No ImgBB images found.</p>";
            }
            ?>
        </div>
        
        <h3 style="margin-bottom: 20px; margin-top: 30px; color: var(--accent);">Legacy Local Assets (assets/images/)</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 20px;">
            <?php
            if(file_exists($media_dir)) {
                $files = array_diff(scandir($media_dir), array('.', '..'));
                $image_files = [];
                foreach($files as $file) {
                    if(is_file($media_dir . $file)) {
                        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                        if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'])) {
                            $image_files[] = $file;
                        }
                    }
                }
                
                if(count($image_files) > 0) {
                    foreach($image_files as $file) {
                        $url = '../assets/images/' . $file;
                        echo "<div style='background: rgba(0,0,0,0.2); border: 1px solid var(--glass-border); border-radius: 8px; overflow: hidden; position: relative; group;'>
                                <div style='height: 120px; background-image: url(\"{$url}\"); background-size: cover; background-position: center;'></div>
                                <div style='padding: 10px; font-size: 0.8rem; word-break: break-all; color: var(--text-muted);'>".htmlspecialchars($file)."</div>
                                <div style='padding: 0 10px 10px; display: flex; justify-content: space-between;'>
                                    <input type='text' value='assets/images/".htmlspecialchars($file)."' readonly style='font-size: 0.7rem; padding: 2px 5px; width: 70%; background: #000; color: #fff; border: none;'>
                                    <a href='media.php?delete_file=".urlencode($file)."' style='color: #ef4444;' onclick=\"return confirm('Delete this image permanently?');\"><i class='fas fa-trash'></i></a>
                                </div>
                              </div>";
                    }
                } else {
                    echo "<p style='color: var(--text-muted); grid-column: 1 / -1;'>No legacy local images found in the gallery.</p>";
                }
            }
            ?>
        </div>
    </div>
</main>
</div>
</body>
</html>


