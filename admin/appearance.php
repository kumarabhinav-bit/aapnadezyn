<?php 
include 'includes/header.php'; 
include 'includes/sidebar.php';

// Handle Options Update
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_appearance'])) {
    $keys = ['primary_accent_color', 'site_layout_mode'];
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
    header("Location: appearance.php?msg=" . urlencode("Appearance updated successfully"));
    exit();
}

// Fetch current options
$options = [];
$res = $conn->query("SELECT * FROM options WHERE option_name IN ('primary_accent_color', 'site_layout_mode')");
if($res) {
    while($row = $res->fetch_assoc()) {
        $options[$row['option_name']] = $row['option_value'];
    }
}
?>

<main class="main-content">
    <div class="admin-header">
        <h2>Appearance <span style="color: var(--accent);">Management</span></h2>
    </div>

    <?php if(isset($_GET['msg'])): ?>
        <div style="background: var(--success); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </div>
    <?php endif; ?>

    <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border); max-width: 600px;">
        <form action="appearance.php" method="POST">
            <h3 style="margin-bottom: 20px; color: var(--accent);">Theme Settings</h3>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Primary Accent Color</label>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <input type="color" name="primary_accent_color" value="<?php echo htmlspecialchars($options['primary_accent_color'] ?? '#2563EB'); ?>" style="height: 40px; width: 60px; padding: 2px; background: var(--glass-bg); border: 1px solid var(--glass-border); border-radius: 8px;">
                    <span style="color: var(--text-muted);">Choose the main brand color for buttons and highlights.</span>
                </div>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Site Layout Mode</label>
                <select name="site_layout_mode" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                    <option value="dark" <?php echo ($options['site_layout_mode'] ?? 'dark') == 'dark' ? 'selected' : ''; ?> style="color: black;">Dark Mode (Premium & Sleek)</option>
                    <option value="light" <?php echo ($options['site_layout_mode'] ?? '') == 'light' ? 'selected' : ''; ?> style="color: black;">Light Mode (Clean & Minimal)</option>
                </select>
            </div>

            <button type="submit" name="update_appearance" class="btn"><i class="fas fa-paint-brush"></i> Save Appearance</button>
        </form>
    </div>
</main>
</div>
</body>
</html>


