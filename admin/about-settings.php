<?php 
include 'includes/header.php'; 
include 'includes/sidebar.php';
require_once '../includes/classes/ImgBBUploader.php';

// Handle Options Update
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_about'])) {
    $keys = ['about_headline', 'about_story', 'about_mission'];
    $keys_count = count($keys);
    
    // Prepare statements outside loop for efficiency
    $stmt_check = $conn->prepare("SELECT id FROM options WHERE option_name=?");
    $stmt_update = $conn->prepare("UPDATE options SET option_value=? WHERE option_name=?");
    $stmt_insert = $conn->prepare("INSERT INTO options (option_name, option_value) VALUES (?, ?)");

    for($i = 0; $i < $keys_count; $i++) {
        $key = $keys[$i];
        if(isset($_POST[$key])) {
            $val = $_POST[$key];
            
            $stmt_check->bind_param("s", $key);
            $stmt_check->execute();
            $check_res = $stmt_check->get_result();
            
            if($check_res->num_rows > 0) {
                $stmt_update->bind_param("ss", $val, $key);
                $stmt_update->execute();
            } else {
                $stmt_insert->bind_param("ss", $key, $val);
                $stmt_insert->execute();
            }
        }
    }
    header("Location: about-settings.php?msg=" . urlencode("About settings updated successfully"));
    exit();
}

// Handle Add Team Member
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_team'])) {
    $name = $_POST['name'];
    $role = $_POST['role'];
    
    // Handle File Upload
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
                $error = "Sorry, there was an error uploading your team member image to ImgBB.";
            }
        } else {
            $error = "Sorry, only JPG, JPEG, PNG & WEBP files are allowed.";
        }
    }
    
    if(!isset($error)) {
        $stmt = $conn->prepare("INSERT INTO team (name, role, image) VALUES (?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("sss", $name, $role, $image_url);
            $stmt->execute();
            $stmt->close();
        }
        header("Location: about-settings.php?msg=" . urlencode("Team member added successfully"));
        exit();
    }
}

// Handle Delete Team Member
if(isset($_GET['delete_team'])) {
    $id = (int)$_GET['delete_team'];
    
    // Fetch and delete the member's image from disk if it exists
    $member_query = $conn->query("SELECT image FROM team WHERE id=$id");
    if($member_query && $member = $member_query->fetch_assoc()) {
        if(!empty($member['image']) && file_exists("../" . $member['image'])) {
            unlink("../" . $member['image']);
        }
    }
    
    $conn->query("DELETE FROM team WHERE id=$id");
    header("Location: about-settings.php?msg=" . urlencode("Team member deleted successfully"));
    exit();
}

// Fetch current options
$options = [];
$res = $conn->query("SELECT * FROM options WHERE option_name IN ('about_headline', 'about_story', 'about_mission')");
if($res) {
    while($row = $res->fetch_assoc()) {
        $options[$row['option_name']] = $row['option_value'];
    }
}
?>

<main class="main-content">
    <div class="admin-header">
        <h2>About <span style="color: var(--accent);">Management</span></h2>
    </div>

    <?php if(isset($_GET['msg'])): ?>
        <div style="background: var(--success); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </div>
    <?php endif; ?>

    <?php if(isset($error)): ?>
        <div style="background: #ef4444; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
        
        <!-- About Page Content -->
        <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border);">
            <form action="about-settings.php" method="POST">
                <h3 style="margin-bottom: 20px; color: var(--accent);">About Page Content</h3>
                
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Main Headline</label>
                    <input type="text" name="about_headline" value="<?php echo htmlspecialchars($options['about_headline'] ?? 'Who We Are'); ?>" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Company Story</label>
                    <textarea name="about_story" rows="4" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;"><?php echo htmlspecialchars($options['about_story'] ?? 'Aapna Dezyn is a premium digital marketing and web development agency committed to helping businesses thrive in the digital age.'); ?></textarea>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Our Mission</label>
                    <textarea name="about_mission" rows="3" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;"><?php echo htmlspecialchars($options['about_mission'] ?? 'To empower brands with cutting-edge digital solutions that create lasting impacts and drive sustainable business growth.'); ?></textarea>
                </div>

                <button type="submit" name="update_about" class="btn"><i class="fas fa-save"></i> Save Content</button>
            </form>
        </div>

        <!-- Team Management -->
        <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border);">
            <h3 style="margin-bottom: 20px; color: var(--accent);">Leadership Team</h3>
            
            <form action="about-settings.php" method="POST" enctype="multipart/form-data" style="margin-bottom: 30px; display: grid; grid-template-columns: 1fr; gap: 15px;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Member Name</label>
                    <input type="text" name="name" placeholder="e.g. John Doe" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Job Role</label>
                    <input type="text" name="role" placeholder="e.g. CEO & Founder" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Member Image (JPG, PNG, WEBP)</label>
                    <input type="file" name="image" accept="image/*" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                </div>
                <button type="submit" name="add_team" class="btn" style="justify-content: center;"><i class="fas fa-plus"></i> Add Team Member</button>
            </form>

            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">Photo</th>
                        <th>Name</th>
                        <th>Role</th>
                        <th style="width: 80px; text-align: center;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $team_res = $conn->query("SELECT * FROM team ORDER BY id DESC");
                    if($team_res && $team_res->num_rows > 0) {
                        while($t = $team_res->fetch_assoc()) {
                            if(empty($t['image'])) {
                                $img_html = "<div style='width: 40px; height: 40px; border-radius: 50%; background: rgba(var(--accent-rgb), 0.2); display: flex; align-items: center; justify-content: center;'><i class='fas fa-user' style='color: var(--accent); font-size: 1.1rem;'></i></div>";
                            } else {
                                $img_html = "<img src='../".htmlspecialchars($t['image'])."' style='width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 1px solid var(--glass-border);'>";
                            }
                            
                            echo "<tr>";
                            echo "<td>".$img_html."</td>";
                            echo "<td><strong>".htmlspecialchars($t['name'])."</strong></td>";
                            echo "<td>".htmlspecialchars($t['role'])."</td>";
                            echo "<td style='text-align: center;'><a href='about-settings.php?delete_team=".$t['id']."' class='btn btn-outline' style='padding: 5px 10px; border-color: #ef4444; color: #ef4444;' onclick=\"return confirm('Are you sure?');\"><i class='fas fa-trash'></i></a></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' style='text-align:center; color: var(--text-muted);'>No team members added yet.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

    </div>
</main>
</div>
</body>
</html>


