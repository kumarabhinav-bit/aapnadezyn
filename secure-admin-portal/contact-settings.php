<?php 
include 'includes/header.php'; 
include 'includes/sidebar.php';

// Handle Options Update
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_contact'])) {
    $keys = ['contact_email', 'contact_phone', 'contact_address', 'business_hours', 'map_iframe'];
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
    header("Location: contact-settings.php?msg=" . urlencode("Contact settings updated successfully"));
    exit();
}

// Fetch current options
$options = [];
$res = $conn->query("SELECT * FROM options WHERE option_name IN ('contact_email', 'contact_phone', 'contact_address', 'business_hours', 'map_iframe')");
if($res) {
    while($row = $res->fetch_assoc()) {
        $options[$row['option_name']] = $row['option_value'];
    }
}
?>

<main class="main-content">
    <div class="admin-header">
        <h2>Contact <span style="color: var(--accent);">Management</span></h2>
    </div>

    <?php if(isset($_GET['msg'])): ?>
        <div style="background: var(--success); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </div>
    <?php endif; ?>

    <div style="max-width: 860px;">
        <form action="contact-settings.php" method="POST">
            <div class="admin-accordion open">
                <button type="button" class="admin-accordion-header">
                    <span class="acc-title"><i class="fas fa-address-card"></i> Primary Contact Details</span>
                    <i class="fas fa-chevron-down acc-arrow"></i>
                </button>
                <div class="admin-accordion-body">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div style="margin-bottom: 1.5rem;">
                            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Email Address</label>
                            <input type="email" name="contact_email" value="<?php echo htmlspecialchars($options['contact_email'] ?? 'hello@aapnadezyn.com'); ?>" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                        </div>
                        <div style="margin-bottom: 1.5rem;">
                            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Phone Number</label>
                            <input type="text" name="contact_phone" value="<?php echo htmlspecialchars($options['contact_phone'] ?? '+1 234 567 8900'); ?>" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                        </div>
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Office Address</label>
                        <input type="text" name="contact_address" value="<?php echo htmlspecialchars($options['contact_address'] ?? '123 Innovation Drive, Tech City, 10010'); ?>" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                    </div>
                    
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Business Hours</label>
                        <input type="text" name="business_hours" value="<?php echo htmlspecialchars($options['business_hours'] ?? 'Mon - Fri: 9:00 AM - 6:00 PM'); ?>" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                    </div>
                </div>
            </div>

            <div class="admin-accordion">
                <button type="button" class="admin-accordion-header">
                    <span class="acc-title"><i class="fas fa-map-marked-alt"></i> Location Map</span>
                    <i class="fas fa-chevron-down acc-arrow"></i>
                </button>
                <div class="admin-accordion-body">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Google Maps Embed Code (src URL)</label>
                    <textarea name="map_iframe" rows="3" placeholder="https://www.google.com/maps/embed?pb=..." style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;"><?php echo htmlspecialchars($options['map_iframe'] ?? ''); ?></textarea>
                    <small style="color: var(--text-muted);">Only paste the URL from the 'src' attribute inside the iframe tag.</small>
                </div>
            </div>

            <button type="submit" name="update_contact" class="btn"><i class="fas fa-save"></i> Save Contact Info</button>
        </form>
    </div>
</main>
</div>
</body>
</html>


