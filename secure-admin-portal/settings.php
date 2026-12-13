<?php 
include 'includes/header.php'; 
include 'includes/sidebar.php';

// Handle General Settings Update
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_settings'])) {
    $_POST['show_store_menu'] = isset($_POST['show_store_menu']) ? '1' : '0';
    $_POST['maintenance_mode'] = isset($_POST['maintenance_mode']) ? '1' : '0';
    $_POST['maintenance_allow_local'] = isset($_POST['maintenance_allow_local']) ? '1' : '0';
    $keys = ['site_name', 'footer_text', 'store_link', 'show_store_menu', 'maintenance_mode', 'maintenance_allow_local', 'maintenance_title', 'maintenance_message'];
    foreach($keys as $key) {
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
    header("Location: settings.php?msg=" . urlencode("Settings updated successfully"));
    exit();
}

// Handle Add Social Link
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_social'])) {
    $platform = $conn->real_escape_string($_POST['platform']);
    $icon = $conn->real_escape_string($_POST['icon']);
    $url = $conn->real_escape_string($_POST['url']);
    
    $conn->query("INSERT INTO social_links (platform, icon, url) VALUES ('$platform', '$icon', '$url')");
    header("Location: settings.php?msg=" . urlencode("Social link added successfully"));
    exit();
}

// Handle Update Social Link
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_social'])) {
    $social_id = (int)$_POST['social_id'];
    $platform = $conn->real_escape_string($_POST['platform']);
    $icon = $conn->real_escape_string($_POST['icon']);
    $url = $conn->real_escape_string($_POST['url']);
    
    $conn->query("UPDATE social_links SET platform='$platform', icon='$icon', url='$url' WHERE id=$social_id");
    header("Location: settings.php?msg=" . urlencode("Social link updated successfully"));
    exit();
}

// Handle Delete Social Link
if(isset($_GET['delete_social'])) {
    $id = (int)$_GET['delete_social'];
    $conn->query("DELETE FROM social_links WHERE id = $id");
    header("Location: settings.php?msg=" . urlencode("Social link deleted"));
    exit();
}

$edit_social = null;
if(isset($_GET['edit_social'])) {
    $es_id = (int)$_GET['edit_social'];
    $es_res = $conn->query("SELECT * FROM social_links WHERE id=$es_id");
    if($es_res && $es_res->num_rows > 0) $edit_social = $es_res->fetch_assoc();
}

// Fetch current general options
$settings = [];
$res = $conn->query("SELECT * FROM options WHERE option_name IN ('site_name', 'footer_text', 'store_link', 'show_store_menu', 'maintenance_mode', 'maintenance_allow_local', 'maintenance_title', 'maintenance_message')");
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

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; align-items: start;">
        <!-- Left Column: General Info & Footer -->
        <div>
            <form action="settings.php" method="POST">
                <div class="admin-accordion open">
                    <button type="button" class="admin-accordion-header">
                        <span class="acc-title"><i class="fas fa-globe"></i> General Information</span>
                        <i class="fas fa-chevron-down acc-arrow"></i>
                    </button>
                    <div class="admin-accordion-body">
                        <div style="margin-bottom: 1.5rem;">
                            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Website Name</label>
                            <input type="text" name="site_name" value="<?php echo htmlspecialchars($settings['site_name'] ?? 'Aapna Dezyn'); ?>" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;" required>
                        </div>

                        <div style="margin-bottom: 1.25rem;">
                            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">AapaniDukaan Store URL</label>
                            <input type="url" name="store_link" value="<?php echo htmlspecialchars($settings['store_link'] ?? '#'); ?>" placeholder="https://..." style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                        </div>

                        <div>
                            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; color: var(--text-main); font-weight: 500;">
                                <input type="checkbox" name="show_store_menu" value="1" <?php echo ($settings['show_store_menu'] ?? '1') == '1' ? 'checked' : ''; ?>>
                                Enable AapaniDukaan Menu in Website Header
                            </label>
                            <small style="color: var(--text-muted); display: block; margin-top: 4px; margin-left: 24px;">Uncheck to hide AapaniDukaan completely from navigation without leaving empty space.</small>
                        </div>
                    </div>
                </div>

                <div class="admin-accordion">
                    <button type="button" class="admin-accordion-header">
                        <span class="acc-title"><i class="fas fa-align-left"></i> Footer Content</span>
                        <i class="fas fa-chevron-down acc-arrow"></i>
                    </button>
                    <div class="admin-accordion-body">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Footer Description</label>
                        <textarea name="footer_text" rows="4" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;" required><?php echo htmlspecialchars($settings['footer_text'] ?? 'Transforming businesses into powerful digital brands with premium design and cutting-edge technology.'); ?></textarea>
                    </div>
                </div>

                <div class="admin-accordion <?php echo ($settings['maintenance_mode'] ?? '0') == '1' ? 'open' : ''; ?>">
                    <button type="button" class="admin-accordion-header">
                        <span class="acc-title">
                            <i class="fas fa-tools"></i> Maintenance Mode
                            <?php if(($settings['maintenance_mode'] ?? '0') == '1'): ?>
                                <span class="badge badge-warning" style="font-size: 0.72rem; margin-left: 6px;">Active</span>
                            <?php endif; ?>
                        </span>
                        <i class="fas fa-chevron-down acc-arrow"></i>
                    </button>
                    <div class="admin-accordion-body">
                        <div style="margin-bottom: 1.25rem;">
                            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; color: var(--text-main); font-weight: 600;">
                                <input type="checkbox" name="maintenance_mode" value="1" <?php echo ($settings['maintenance_mode'] ?? '0') == '1' ? 'checked' : ''; ?>>
                                Enable Maintenance Mode (Show Under Maintenance to Public Visitors)
                            </label>
                        </div>
                        <div style="margin-bottom: 1.25rem;">
                            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; color: var(--text-main); font-weight: 500;">
                                <input type="checkbox" name="maintenance_allow_local" value="1" <?php echo ($settings['maintenance_allow_local'] ?? '1') == '1' ? 'checked' : ''; ?>>
                                Allow Localhost & Logged-in Admin to View Full Website
                            </label>
                            <small style="color: var(--text-muted); display: block; margin-top: 4px; margin-left: 24px;">When checked, you can still see and update the website normally on localhost or while logged in as Admin.</small>
                        </div>
                        <div style="margin-bottom: 1.25rem;">
                            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Maintenance Heading</label>
                            <input type="text" name="maintenance_title" value="<?php echo htmlspecialchars($settings['maintenance_title'] ?? "We'll Be Back Soon!"); ?>" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Maintenance Message</label>
                            <textarea name="maintenance_message" rows="3" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;"><?php echo htmlspecialchars($settings['maintenance_message'] ?? 'Our website is currently undergoing scheduled maintenance and upgrades. Thank you for your patience!'); ?></textarea>
                        </div>
                    </div>
                </div>

                <button type="submit" name="update_settings" class="btn"><i class="fas fa-save"></i> Save Global Settings</button>
            </form>
        </div>

        <!-- Right Column: Social Links -->
        <div>
            <div class="admin-accordion open">
                <button type="button" class="admin-accordion-header">
                    <span class="acc-title"><i class="fas <?php echo $edit_social ? 'fa-edit' : 'fa-plus-circle'; ?>"></i> <?php echo $edit_social ? 'Edit Social Link' : 'Add Social Link'; ?></span>
                    <i class="fas fa-chevron-down acc-arrow"></i>
                </button>
                <div class="admin-accordion-body">
                    <form action="settings.php" method="POST">
                        <?php if($edit_social): ?>
                            <input type="hidden" name="social_id" value="<?php echo (int)$edit_social['id']; ?>">
                        <?php endif; ?>
                        <div style="margin-bottom: 1rem;">
                            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Platform Name</label>
                            <input type="text" name="platform" value="<?php echo htmlspecialchars($edit_social['platform'] ?? ''); ?>" placeholder="e.g. Facebook" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;" required>
                        </div>
                        <div style="margin-bottom: 1rem;">
                            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Icon Class (FontAwesome)</label>
                            <input type="text" name="icon" value="<?php echo htmlspecialchars($edit_social['icon'] ?? ''); ?>" placeholder="e.g. fab fa-facebook" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;" required>
                        </div>
                        <div style="margin-bottom: 1.5rem;">
                            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">URL</label>
                            <input type="url" name="url" value="<?php echo htmlspecialchars($edit_social['url'] ?? ''); ?>" placeholder="https://..." style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;" required>
                        </div>
                        <div style="display: flex; gap: 10px;">
                            <button type="submit" name="<?php echo $edit_social ? 'update_social' : 'add_social'; ?>" class="btn"><i class="fas <?php echo $edit_social ? 'fa-save' : 'fa-plus'; ?>"></i> <?php echo $edit_social ? 'Update Link' : 'Add Link'; ?></button>
                            <?php if($edit_social): ?>
                                <a href="settings.php" class="btn btn-outline">Cancel</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>

            <!-- List Existing Links -->
            <div class="admin-accordion open">
                <button type="button" class="admin-accordion-header">
                    <span class="acc-title"><i class="fas fa-share-alt"></i> Manage Social Links</span>
                    <i class="fas fa-chevron-down acc-arrow"></i>
                </button>
                <div class="admin-accordion-body">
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
                                        <div class="action-dropdown">
                                            <button type="button" class="action-dropdown-btn">Actions <i class="fas fa-chevron-down"></i></button>
                                            <div class="action-dropdown-menu">
                                                <a href="settings.php?edit_social='.$link['id'].'" class="action-dropdown-item"><i class="fas fa-edit"></i> Edit</a>
                                                <a href="settings.php?delete_social='.$link['id'].'" class="action-dropdown-item danger" onclick="return confirm(\'Delete this link?\')"><i class="fas fa-trash"></i> Delete</a>
                                            </div>
                                        </div>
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
    </div>
</main>
</div>
</body>
</html>


