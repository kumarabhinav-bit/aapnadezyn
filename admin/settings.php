<?php 
include 'includes/header.php'; 
include 'includes/sidebar.php';

// Handle General Settings Update
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_settings'])) {
    $keys = ['site_name', 'footer_text', 'store_link'];
    
    $stmt_check = $conn->prepare("SELECT id FROM options WHERE option_name=?");
    $stmt_update = $conn->prepare("UPDATE options SET option_value=? WHERE option_name=?");
    $stmt_insert = $conn->prepare("INSERT INTO options (option_name, option_value) VALUES (?, ?)");
    
    foreach($keys as $key) {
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
    
    header("Location: settings.php?msg=" . urlencode("Settings updated successfully"));
    exit();
}

// Handle Add Social Link
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_social'])) {
    $platform = $_POST['platform'];
    $icon = $_POST['icon'];
    $url = $_POST['url'];
    
    $stmt = $conn->prepare("INSERT INTO social_links (platform, icon, url) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $platform, $icon, $url);
    $stmt->execute();
    $stmt->close();
    header("Location: settings.php?msg=" . urlencode("Social link added successfully"));
    exit();
}

// Handle Delete Social Link
if(isset($_GET['delete_social'])) {
    $id = (int)$_GET['delete_social'];
    $stmt = $conn->prepare("DELETE FROM social_links WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: settings.php?msg=" . urlencode("Social link deleted"));
    exit();
}

// Fetch current general options
$settings = [];
$res = $conn->query("SELECT * FROM options WHERE option_name IN ('site_name', 'footer_text', 'store_link')");
if($res) {
    while($row = $res->fetch_assoc()) {
        $settings[$row['option_name']] = $row['option_value'];
    }
}
?>

<main class="main-content">
    <div class="admin-header">
        <h2>Global <span style="color: var(--accent);">Settings</span></h2>
    </div>

    <?php if(isset($_GET['msg'])): ?>
        <div style="background: var(--success); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
        <!-- Left Column: General Info -->
        <div>
            <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border); margin-bottom: 30px;">
                <form action="settings.php" method="POST">
                    <h3 style="margin-bottom: 20px; color: var(--accent);">General Information</h3>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Website Name</label>
                        <input type="text" name="site_name" value="<?php echo htmlspecialchars($settings['site_name'] ?? 'Aapna Dezyn'); ?>" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;" required>
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">AapaniDukaan Store URL</label>
                        <input type="url" name="store_link" value="<?php echo htmlspecialchars($settings['store_link'] ?? '#'); ?>" placeholder="https://..." style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                    </div>

                    <h3 style="margin-bottom: 20px; margin-top: 40px; color: var(--accent);">Footer Content</h3>
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Footer Description</label>
                        <textarea name="footer_text" rows="4" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;" required><?php echo htmlspecialchars($settings['footer_text'] ?? 'Transforming businesses into powerful digital brands with premium design and cutting-edge technology.'); ?></textarea>
                    </div>
                    
                    <button type="submit" name="update_settings" class="btn"><i class="fas fa-save"></i> Save Global Settings</button>
                </form>
            </div>
        </div>

        <!-- Right Column: Social Links -->
        <div>
            <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border); margin-bottom: 30px;">
                <h3 style="margin-bottom: 20px; color: var(--accent);">Add Social Link</h3>
                <form action="settings.php" method="POST">
                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Platform Name</label>
                        <input type="text" name="platform" placeholder="e.g. Facebook" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;" required>
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Icon Class (FontAwesome)</label>
                        <input type="text" name="icon" placeholder="e.g. fab fa-facebook" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;" required>
                    </div>
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">URL</label>
                        <input type="url" name="url" placeholder="https://..." style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;" required>
                    </div>
                    <button type="submit" name="add_social" class="btn"><i class="fas fa-plus"></i> Add Link</button>
                </form>
            </div>

            <!-- List Existing Links -->
            <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border);">
                <h3 style="margin-bottom: 20px; color: var(--accent);">Manage Social Links</h3>
                <table class="data-table" style="width: 100%;">
                    <thead>
                        <tr>
                            <th style="text-align: left; padding: 10px; border-bottom: 1px solid var(--glass-border);">Platform</th>
                            <th style="text-align: right; padding: 10px; border-bottom: 1px solid var(--glass-border);">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $links = $conn->query("SELECT * FROM social_links ORDER BY id ASC");
                        if($links && $links->num_rows > 0) {
                            while($link = $links->fetch_assoc()) {
                                echo '<tr>';
                                echo '<td style="padding: 10px; border-bottom: 1px solid var(--glass-border);"><i class="'.htmlspecialchars($link['icon']).'" style="margin-right: 10px; color: var(--accent);"></i> '.htmlspecialchars($link['platform']).'</td>';
                                echo '<td style="padding: 10px; border-bottom: 1px solid var(--glass-border); text-align: right;">
                                    <a href="settings.php?delete_social='.$link['id'].'" class="btn" style="padding: 5px 10px; font-size: 0.8rem; background: #ef4444;" onclick="return confirm(\'Delete this link?\')"><i class="fas fa-trash"></i></a>
                                </td>';
                                echo '</tr>';
                            }
                        } else {
                            echo '<tr><td colspan="2" style="padding: 10px; text-align: center; color: var(--text-muted);">No social links added yet.</td></tr>';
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


