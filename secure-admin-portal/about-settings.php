<?php 
include 'includes/header.php'; 
include 'includes/sidebar.php';

// Handle Options Update
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_about'])) {
    $keys = ['about_headline', 'about_story', 'about_mission'];
    $keys_count = count($keys);
    for($i = 0; $i < $keys_count; $i++) {
        $key = $keys[$i];
        if(isset($_POST[$key])) {
            $val = $conn->real_escape_string($_POST[$key]);
            $check = $conn->query("SELECT id FROM options WHERE option_name='$key'");
            if($check->num_rows > 0) {
                $conn->query("UPDATE options SET option_value='$val' WHERE option_name='$key'");
            } else {
                $conn->query("INSERT INTO options (option_name, option_value) VALUES ('$key', '$val')");
            }
        }
    }
    header("Location: about-settings.php?msg=" . urlencode("About settings updated successfully"));
    exit();
}

// Handle Add Team Member
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_team'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $role = $conn->real_escape_string($_POST['role']);
    
    // Handle File Upload
    $image_url = '';
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../uploads/team/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $filename = time() . '_' . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $filename;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if(in_array($imageFileType, $allowed)) {
            if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image_url = 'uploads/team/' . $filename;
            } else {
                $error = "Sorry, there was an error uploading your team member image.";
            }
        } else {
            $error = "Sorry, only JPG, JPEG, PNG & WEBP files are allowed.";
        }
    }
    
    if(!isset($error)) {
        $conn->query("INSERT INTO team (name, role, image) VALUES ('$name', '$role', '$image_url')");
        header("Location: about-settings.php?msg=" . urlencode("Team member added successfully"));
        exit();
    }
}

// Handle Update Team Member
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_team'])) {
    $tid = (int)$_POST['team_id'];
    $name = $conn->real_escape_string($_POST['name']);
    $role = $conn->real_escape_string($_POST['role']);
    $img_sql = '';

    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../uploads/team/";
        if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
        $filename = time() . '_' . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $filename;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if(in_array($imageFileType, $allowed)) {
            if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $new_img = $conn->real_escape_string('uploads/team/' . $filename);
                $img_sql = ", image='$new_img'";
            } else {
                $error = "Sorry, there was an error uploading your team member image.";
            }
        } else {
            $error = "Sorry, only JPG, JPEG, PNG & WEBP files are allowed.";
        }
    }

    if(!isset($error)) {
        $conn->query("UPDATE team SET name='$name', role='$role' $img_sql WHERE id=$tid");
        header("Location: about-settings.php?msg=" . urlencode("Team member updated successfully"));
        exit();
    }
}

$edit_team = null;
if(isset($_GET['edit_team'])) {
    $et_id = (int)$_GET['edit_team'];
    $et_res = $conn->query("SELECT * FROM team WHERE id=$et_id");
    if($et_res && $et_res->num_rows > 0) $edit_team = $et_res->fetch_assoc();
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

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; align-items: start;">
        
        <!-- About Page Content -->
        <div class="admin-accordion open">
            <button type="button" class="admin-accordion-header">
                <span class="acc-title"><i class="fas fa-info-circle"></i> About Page Content</span>
                <i class="fas fa-chevron-down acc-arrow"></i>
            </button>
            <div class="admin-accordion-body">
                <form action="about-settings.php" method="POST">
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
        </div>

        <!-- Team Management -->
        <div class="admin-accordion open">
            <button type="button" class="admin-accordion-header">
                <span class="acc-title"><i class="fas fa-users"></i> Leadership Team</span>
                <i class="fas fa-chevron-down acc-arrow"></i>
            </button>
            <div class="admin-accordion-body">
                <form action="about-settings.php" method="POST" enctype="multipart/form-data" style="margin-bottom: 30px; display: grid; grid-template-columns: 1fr; gap: 15px;">
                    <?php if($edit_team): ?>
                        <input type="hidden" name="team_id" value="<?php echo (int)$edit_team['id']; ?>">
                    <?php endif; ?>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Member Name</label>
                        <input type="text" name="name" value="<?php echo htmlspecialchars($edit_team['name'] ?? ''); ?>" placeholder="e.g. John Doe" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Job Role</label>
                        <input type="text" name="role" value="<?php echo htmlspecialchars($edit_team['role'] ?? ''); ?>" placeholder="e.g. CEO & Founder" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Member Image (JPG, PNG, WEBP)</label>
                        <input type="file" name="image" accept="image/*" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <button type="submit" name="<?php echo $edit_team ? 'update_team' : 'add_team'; ?>" class="btn" style="flex: 1; justify-content: center;"><i class="fas <?php echo $edit_team ? 'fa-save' : 'fa-plus'; ?>"></i> <?php echo $edit_team ? 'Update Member' : 'Add Team Member'; ?></button>
                        <?php if($edit_team): ?>
                            <a href="about-settings.php" class="btn btn-outline">Cancel</a>
                        <?php endif; ?>
                    </div>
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
                                echo "<td style='text-align: center;'>
                                    <div class='action-dropdown'>
                                        <button type='button' class='action-dropdown-btn'>Actions <i class='fas fa-chevron-down'></i></button>
                                        <div class='action-dropdown-menu'>
                                            <a href='about-settings.php?edit_team=".$t['id']."' class='action-dropdown-item'><i class='fas fa-edit'></i> Edit</a>
                                            <a href='about-settings.php?delete_team=".$t['id']."' class='action-dropdown-item danger' onclick=\"return confirm('Are you sure?');\"><i class='fas fa-trash'></i> Delete</a>
                                        </div>
                                    </div>
                                </td>";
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

    </div>
</main>
</div>
</body>
</html>


