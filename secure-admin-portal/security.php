<?php 
include 'includes/header.php'; 
include 'includes/sidebar.php';

// Handle Options Update
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_security'])) {
    $keys = ['force_https', 'enable_recaptcha', 'recaptcha_site_key', 'recaptcha_secret_key'];
    foreach($keys as $key) {
        $val = isset($_POST[$key]) ? $conn->real_escape_string($_POST[$key]) : '0';
        $check = $conn->query("SELECT id FROM options WHERE option_name='$key'");
        if($check->num_rows > 0) {
            $conn->query("UPDATE options SET option_value='$val' WHERE option_name='$key'");
        } else {
            $conn->query("INSERT INTO options (option_name, option_value) VALUES ('$key', '$val')");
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

    <div style="max-width: 860px;">
        <form action="security.php" method="POST">
            <div class="admin-accordion open">
                <button type="button" class="admin-accordion-header">
                    <span class="acc-title"><i class="fas fa-lock"></i> Global Security Toggles</span>
                    <i class="fas fa-chevron-down acc-arrow"></i>
                </button>
                <div class="admin-accordion-body">
                    <label style="display: flex; align-items: center; color: var(--text-main); cursor: pointer;">
                        <input type="checkbox" name="force_https" value="1" <?php echo ($options['force_https'] ?? '0') == '1' ? 'checked' : ''; ?> style="margin-right: 10px;"> Force HTTPS (SSL) Redirect
                    </label>
                    <small style="color: var(--text-muted); display: block; margin-top: 5px; margin-left: 25px;">Ensure your site has an active SSL certificate before enabling this, otherwise you will break the site.</small>
                </div>
            </div>

            <div class="admin-accordion">
                <button type="button" class="admin-accordion-header">
                    <span class="acc-title"><i class="fas fa-robot"></i> Spam Protection (reCAPTCHA v3)</span>
                    <i class="fas fa-chevron-down acc-arrow"></i>
                </button>
                <div class="admin-accordion-body">
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: flex; align-items: center; color: var(--text-main); cursor: pointer;">
                            <input type="checkbox" name="enable_recaptcha" value="1" <?php echo ($options['enable_recaptcha'] ?? '0') == '1' ? 'checked' : ''; ?> style="margin-right: 10px;"> Enable Google reCAPTCHA on Contact Forms
                        </label>
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Site Key</label>
                        <input type="text" name="recaptcha_site_key" value="<?php echo htmlspecialchars($options['recaptcha_site_key'] ?? ''); ?>" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Secret Key</label>
                        <input type="password" name="recaptcha_secret_key" value="<?php echo htmlspecialchars($options['recaptcha_secret_key'] ?? ''); ?>" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                    </div>
                </div>
            </div>

            <button type="submit" name="update_security" class="btn"><i class="fas fa-shield-alt"></i> Save Security Settings</button>
        </form>
    </div>
</main>
</div>
</body>
</html>


