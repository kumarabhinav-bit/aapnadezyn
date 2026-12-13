<?php 
include 'includes/header.php'; 
include 'includes/sidebar.php';

// Handle Form Submission
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_home'])) {
    $keys = ['hero_title', 'hero_subtitle', 'hero_cta_text', 'hero_cta_link', 'stat_1_number', 'stat_1_text', 'stat_2_number', 'stat_2_text', 'stat_3_number', 'stat_3_text'];
    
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
    header("Location: home-settings.php?msg=" . urlencode("Home settings updated successfully"));
    exit();
}

// Fetch current options
$options = [];
$res = $conn->query("SELECT * FROM options WHERE option_name IN ('hero_title', 'hero_subtitle', 'hero_cta_text', 'hero_cta_link', 'stat_1_number', 'stat_1_text', 'stat_2_number', 'stat_2_text', 'stat_3_number', 'stat_3_text')");
if($res) {
    while($row = $res->fetch_assoc()) {
        $options[$row['option_name']] = $row['option_value'];
    }
}
?>

<main class="main-content">
    <div class="admin-header">
        <h2>Home <span style="color: var(--accent);">Management</span></h2>
    </div>

    <?php if(isset($_GET['msg'])): ?>
        <div style="background: var(--success); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </div>
    <?php endif; ?>

    <div style="max-width: 860px;">
        <form action="home-settings.php" method="POST">
            <div class="admin-accordion open">
                <button type="button" class="admin-accordion-header">
                    <span class="acc-title"><i class="fas fa-star"></i> Hero Section</span>
                    <i class="fas fa-chevron-down acc-arrow"></i>
                </button>
                <div class="admin-accordion-body">
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Hero Title</label>
                        <input type="text" name="hero_title" value="<?php echo htmlspecialchars($options['hero_title'] ?? 'Transform Your Business Into A Powerful Digital Brand'); ?>" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;" required>
                    </div>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Hero Subtitle</label>
                        <textarea name="hero_subtitle" rows="3" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;" required><?php echo htmlspecialchars($options['hero_subtitle'] ?? 'Premium web design, development, and digital marketing services to help your brand stand out and convert leads into loyal customers.'); ?></textarea>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Primary Button Text</label>
                            <input type="text" name="hero_cta_text" value="<?php echo htmlspecialchars($options['hero_cta_text'] ?? 'Start Project'); ?>" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Primary Button Link</label>
                            <input type="text" name="hero_cta_link" value="<?php echo htmlspecialchars($options['hero_cta_link'] ?? '#contact'); ?>" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                        </div>
                    </div>
                </div>
            </div>

            <div class="admin-accordion">
                <button type="button" class="admin-accordion-header">
                    <span class="acc-title"><i class="fas fa-chart-bar"></i> Statistics Counters</span>
                    <i class="fas fa-chevron-down acc-arrow"></i>
                </button>
                <div class="admin-accordion-body">
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
                        <div style="background: rgba(255,255,255,0.02); padding: 15px; border-radius: 8px;">
                            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Stat 1 Number</label>
                            <input type="number" name="stat_1_number" value="<?php echo htmlspecialchars($options['stat_1_number'] ?? '500'); ?>" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px; margin-bottom: 10px;">
                            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Stat 1 Text</label>
                            <input type="text" name="stat_1_text" value="<?php echo htmlspecialchars($options['stat_1_text'] ?? 'Projects Delivered'); ?>" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                        </div>
                        <div style="background: rgba(255,255,255,0.02); padding: 15px; border-radius: 8px;">
                            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Stat 2 Number</label>
                            <input type="number" name="stat_2_number" value="<?php echo htmlspecialchars($options['stat_2_number'] ?? '200'); ?>" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px; margin-bottom: 10px;">
                            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Stat 2 Text</label>
                            <input type="text" name="stat_2_text" value="<?php echo htmlspecialchars($options['stat_2_text'] ?? 'Happy Clients'); ?>" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                        </div>
                        <div style="background: rgba(255,255,255,0.02); padding: 15px; border-radius: 8px;">
                            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Stat 3 Number</label>
                            <input type="number" name="stat_3_number" value="<?php echo htmlspecialchars($options['stat_3_number'] ?? '5'); ?>" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px; margin-bottom: 10px;">
                            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Stat 3 Text</label>
                            <input type="text" name="stat_3_text" value="<?php echo htmlspecialchars($options['stat_3_text'] ?? 'Years Experience'); ?>" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" name="update_home" class="btn"><i class="fas fa-save"></i> Save Home Settings</button>
        </form>
    </div>
</main>
</div>
</body>
</html>


