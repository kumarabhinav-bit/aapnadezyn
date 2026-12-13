<?php 
include 'includes/header.php'; 
include 'includes/sidebar.php';

// Handle Options Update
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_seo'])) {
    $keys = ['seo_title', 'seo_description', 'seo_keywords', 'seo_og_image'];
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

    <div style="max-width: 860px;">
        <form action="seo.php" method="POST">
            <div class="admin-accordion open">
                <button type="button" class="admin-accordion-header">
                    <span class="acc-title"><i class="fas fa-search"></i> Global Meta Information</span>
                    <i class="fas fa-chevron-down acc-arrow"></i>
                </button>
                <div class="admin-accordion-body">
                    <p style="color: var(--text-muted); margin-bottom: 20px;">These settings control how your website appears on Google Search results and social media link previews.</p>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Global Site Title (Appended to page names)</label>
                        <input type="text" name="seo_title" value="<?php echo htmlspecialchars($options['seo_title'] ?? 'Aapna Dezyn | Premium Digital Solutions'); ?>" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                    </div>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Global Meta Description</label>
                        <textarea name="seo_description" rows="3" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;"><?php echo htmlspecialchars($options['seo_description'] ?? 'Expert web design, development, and digital marketing services to scale your business.'); ?></textarea>
                        <small style="color: var(--text-muted);">Keep it between 150-160 characters for best Google results.</small>
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Meta Keywords (Comma separated)</label>
                        <input type="text" name="seo_keywords" value="<?php echo htmlspecialchars($options['seo_keywords'] ?? 'web design, digital marketing, seo, development'); ?>" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                    </div>
                </div>
            </div>

            <div class="admin-accordion">
                <button type="button" class="admin-accordion-header">
                    <span class="acc-title"><i class="fas fa-share-alt"></i> Social Media OpenGraph</span>
                    <i class="fas fa-chevron-down acc-arrow"></i>
                </button>
                <div class="admin-accordion-body">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Default OG:Image URL (Used when links are shared on WhatsApp/Facebook)</label>
                    <input type="text" name="seo_og_image" value="<?php echo htmlspecialchars($options['seo_og_image'] ?? 'assets/images/og-default.jpg'); ?>" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                </div>
            </div>

            <button type="submit" name="update_seo" class="btn"><i class="fas fa-save"></i> Save SEO Settings</button>
        </form>
    </div>
</main>
</div>
</body>
</html>


