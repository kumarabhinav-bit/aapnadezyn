<?php 
include 'includes/header.php'; 
include 'includes/sidebar.php';

// Handle Options Update
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_security'])) {
    $keys = ['force_https', 'enable_recaptcha', 'recaptcha_site_key', 'recaptcha_secret_key'];
    
    $stmt_check = $conn->prepare("SELECT id FROM options WHERE option_name=?");
    $stmt_update = $conn->prepare("UPDATE options SET option_value=? WHERE option_name=?");
    $stmt_insert = $conn->prepare("INSERT INTO options (option_name, option_value) VALUES (?, ?)");

    foreach($keys as $key) {
        $val = isset($_POST[$key]) ? $_POST[$key] : '0';
        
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
    
    header("Location: security.php?msg=" . urlencode("Security Settings updated successfully"));
    exit();
}

// Fetch current options
$options = [];
$res = $conn->query("SELECT * FROM options WHERE option_name IN ('force_https', 'enable_recaptcha', 'recaptcha_site_key', 'recaptcha_secret_key')");
if($res) {
    while($row = $res->fetch_assoc()) {
        $options[$row['option_name']] = $row['option_value'];
    }
}
?>

<main class="main-content">
    <div class="admin-header">
        <h2>Security <span style="color: var(--accent);">Settings</span></h2>
    </div>

    <?php if(isset($_GET['msg'])): ?>
        <div style="background: var(--success); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </div>
    <?php endif; ?>

    <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border); max-width: 800px;">
        <form action="security.php" method="POST">
            <h3 style="margin-bottom: 20px; color: var(--accent);">Global Security Toggles</h3>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: flex; align-items: center; color: var(--text-main); cursor: pointer;">
                    <input type="checkbox" name="force_https" value="1" <?php echo ($options['force_https'] ?? '0') == '1' ? 'checked' : ''; ?> style="margin-right: 10px;"> Force HTTPS (SSL) Redirect
                </label>
                <small style="color: var(--text-muted); display: block; margin-top: 5px; margin-left: 25px;">Ensure your site has an active SSL certificate before enabling this, otherwise you will break the site.</small>
            </div>

            <h3 style="margin-bottom: 20px; margin-top: 40px; color: var(--accent);">Spam Protection (reCAPTCHA v3)</h3>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: flex; align-items: center; color: var(--text-main); cursor: pointer;">
                    <input type="checkbox" name="enable_recaptcha" value="1" <?php echo ($options['enable_recaptcha'] ?? '0') == '1' ? 'checked' : ''; ?> style="margin-right: 10px;"> Enable Google reCAPTCHA on Contact Forms
                </label>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Site Key</label>
                <input type="text" name="recaptcha_site_key" value="<?php echo htmlspecialchars($options['recaptcha_site_key'] ?? ''); ?>" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Secret Key</label>
                <input type="password" name="recaptcha_secret_key" value="<?php echo htmlspecialchars($options['recaptcha_secret_key'] ?? ''); ?>" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
            </div>

            <button type="submit" name="update_security" class="btn"><i class="fas fa-shield-alt"></i> Save Security Settings</button>
        </form>
    </div>
</main>
</div>
</body>
</html>


