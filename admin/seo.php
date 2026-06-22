<?php 
include 'includes/header.php'; 
include 'includes/sidebar.php';

// Handle Options Update
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_seo'])) {
    $keys = ['seo_title', 'seo_description', 'seo_keywords', 'seo_og_image'];
    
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
    
    header("Location: seo.php?msg=" . urlencode("SEO Settings updated successfully"));
    exit();
}

// Fetch current options
$options = [];
$res = $conn->query("SELECT * FROM options WHERE option_name IN ('seo_title', 'seo_description', 'seo_keywords', 'seo_og_image')");
if($res) {
    while($row = $res->fetch_assoc()) {
        $options[$row['option_name']] = $row['option_value'];
    }
}
?>

<main class="main-content">
    <div class="admin-header">
        <h2>SEO <span style="color: var(--accent);">Settings</span></h2>
    </div>

    <?php if(isset($_GET['msg'])): ?>
        <div style="background: var(--success); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </div>
    <?php endif; ?>

    <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border); max-width: 800px;">
        <form action="seo.php" method="POST">
            <h3 style="margin-bottom: 20px; color: var(--accent);">Global Meta Information</h3>
            <p style="color: var(--text-muted); margin-bottom: 25px;">These settings control how your website appears on Google Search results and social media link previews.</p>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Global Site Title (Appended to page names)</label>
                <input type="text" name="seo_title" value="<?php echo htmlspecialchars($options['seo_title'] ?? 'Aapna Dezyn | Premium Digital Solutions'); ?>" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Global Meta Description</label>
                <textarea name="seo_description" rows="3" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;"><?php echo htmlspecialchars($options['seo_description'] ?? 'Expert web design, development, and digital marketing services to scale your business.'); ?></textarea>
                <small style="color: var(--text-muted);">Keep it between 150-160 characters for best Google results.</small>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Meta Keywords (Comma separated)</label>
                <input type="text" name="seo_keywords" value="<?php echo htmlspecialchars($options['seo_keywords'] ?? 'web design, digital marketing, seo, development'); ?>" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
            </div>

            <h3 style="margin-bottom: 20px; margin-top: 40px; color: var(--accent);">Social Media OpenGraph</h3>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Default OG:Image URL (Used when links are shared on WhatsApp/Facebook)</label>
                <input type="text" name="seo_og_image" value="<?php echo htmlspecialchars($options['seo_og_image'] ?? 'assets/images/og-default.jpg'); ?>" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
            </div>

            <button type="submit" name="update_seo" class="btn"><i class="fas fa-save"></i> Save SEO Settings</button>
        </form>
    </div>
</main>
</div>
</body>
</html>


