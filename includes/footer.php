<footer>
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <h4><?php echo htmlspecialchars($global_settings['site_name'] ?? 'Aapna Dezyn'); ?></h4>
                <p style="color: var(--text-muted); margin-top: 1rem; margin-bottom: 1rem;"><?php echo htmlspecialchars($global_settings['footer_text'] ?? 'Transforming businesses into powerful digital brands with premium design and cutting-edge technology.'); ?></p>
                <div style="display: flex; gap: 15px;">
                    <?php
                    $social_res = $conn->query("SELECT * FROM social_links ORDER BY id ASC");
                    if($social_res && $social_res->num_rows > 0) {
                        while($s_link = $social_res->fetch_assoc()) {
                            echo '<a href="'.htmlspecialchars($s_link['url']).'" target="_blank" style="color: var(--accent); font-size: 1.2rem;" title="'.htmlspecialchars($s_link['platform']).'"><i class="'.htmlspecialchars($s_link['icon']).'"></i></a>';
                        }
                    }
                    ?>
                </div>
            </div>
            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="portfolio.php">Portfolio</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Services</h4>
                <ul>
                    <?php
                    $footer_services = $conn->query("SELECT slug, title FROM services ORDER BY id DESC LIMIT 4");
                    if($footer_services && $footer_services->num_rows > 0) {
                        while($fs = $footer_services->fetch_assoc()) {
                            echo '<li><a href="service-detail.php?slug='.htmlspecialchars($fs['slug']).'">' . htmlspecialchars($fs['title']) . '</a></li>';
                        }
                    } else {
                        echo '<li><a href="#">Website Development</a></li>';
                    }
                    ?>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Contact Info</h4>
                <ul style="color: var(--text-muted);">
                    <li><i class="fas fa-envelope" style="color: var(--accent); margin-right: 10px;"></i> <?php echo htmlspecialchars($global_settings['contact_email'] ?? 'hello@aapnadezyn.com'); ?></li>
                    <li><i class="fas fa-phone" style="color: var(--accent); margin-right: 10px;"></i> <?php echo htmlspecialchars($global_settings['contact_phone'] ?? '+91 98765 43210'); ?></li>
                    <li><i class="fas fa-map-marker-alt" style="color: var(--accent); margin-right: 10px;"></i> <?php echo htmlspecialchars($global_settings['contact_address'] ?? 'New Delhi, India'); ?></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> Aapna Dezyn. All Rights Reserved.</p>
        </div>
    </div>
</footer>

<script src="assets/js/animations.js"></script>
</body>
</html>
