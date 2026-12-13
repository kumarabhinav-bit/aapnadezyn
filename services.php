<?php
require_once 'config/db.php';
include 'includes/header.php';
?>

<!-- Page Header -->
<section
    style="padding: 150px 0 80px; background: radial-gradient(circle at top, rgba(var(--accent-rgb), 0.1), var(--bg-primary)); text-align: center;">
    <div class="container">
        <h1 style="font-size: 3rem; margin-bottom: 1rem;">Our <span style="color: var(--accent);">Services</span></h1>
        <p style="color: var(--text-muted); max-width: 600px; margin: 0 auto;">Comprehensive digital solutions tailored
            to accelerate your business growth.</p>
    </div>
</section>

<!-- Services Grid -->
<section class="section">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
            <?php
            $srv_sql = "SELECT * FROM services ORDER BY id ASC";
            $srv_res = $conn->query($srv_sql);

            if ($srv_res && $srv_res->num_rows > 0) {
                while ($row = $srv_res->fetch_assoc()) {
                    echo '<div class="service-card" style="background: var(--glass-bg); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border); text-align: center; transition: transform 0.3s ease; display: flex; flex-direction: column;">';
                    $srv_image = !empty($row['image']) ? trim($row['image']) : '';
                    if (!empty($srv_image)) {
                        echo '<div class="service-card-img-wrap"><img src="' . htmlspecialchars($srv_image) . '" alt="' . htmlspecialchars($row['title']) . '" class="service-card-img"></div>';
                    } else {
                        $icon = !empty($row['icon']) ? trim($row['icon']) : '';
                        if (empty($icon)) {
                            $icon = 'fas fa-laptop-code';
                            if (stripos($row['title'], 'app') !== false)
                                $icon = 'fas fa-mobile-alt';
                            if (stripos($row['title'], 'design') !== false || stripos($row['title'], 'ui') !== false)
                                $icon = 'fas fa-palette';
                            if (stripos($row['title'], 'seo') !== false || stripos($row['title'], 'marketing') !== false || stripos($row['title'], 'growth') !== false)
                                $icon = 'fas fa-chart-line';
                        }
                        if (strpos($icon, 'fa') === false) {
                            $icon = 'fas fa-' . $icon;
                        }
                        echo '<i class="' . $icon . '" style="font-size: 3rem; color: var(--accent); margin-bottom: 1.5rem;"></i>';
                    }

                    echo '<h3 style="font-size: 1.5rem; margin-bottom: 1rem;">' . htmlspecialchars($row['title']) . '</h3>';
                    echo '<p style="color: var(--text-muted); margin-bottom: 1.5rem; flex-grow: 1;">' . htmlspecialchars($row['short_description']) . '</p>';
                    echo '<div style="font-weight: 600; color: var(--text-main); margin-bottom: 1.5rem;">Starting at ' . htmlspecialchars($row['price']) . '</div>';
                    echo '<a href="service-detail.php?slug=' . htmlspecialchars($row['slug']) . '" class="btn btn-outline" style="width: 100%;">View Details</a>';
                    echo '</div>';
                }
            } else {
                // Show placeholders
                $placeholders = [
                    ['icon' => 'fa-laptop-code', 'title' => 'Website Development', 'desc' => 'High-performance, secure, and modern websites custom built for your brand.', 'price' => '₹40,999', 'slug' => 'website-development'],
                    ['icon' => 'fa-mobile-alt', 'title' => 'App Development', 'desc' => 'Engaging iOS and Android mobile applications designed to provide seamless experiences.', 'price' => '₹84,999', 'slug' => 'app-development'],
                    ['icon' => 'fa-paint-brush', 'title' => 'UI/UX Design', 'desc' => 'Stunning, intuitive, and conversion-focused interfaces that captivate your audience.', 'price' => '₹24,999', 'slug' => 'ui-ux-design'],
                    ['icon' => 'fa-chart-line', 'title' => 'SEO & Marketing', 'desc' => 'Data-driven marketing strategies to rank higher, get more traffic, and boost your sales.', 'price' => '₹32,999', 'slug' => 'seo-marketing'],
                    ['icon' => 'fa-video', 'title' => 'Video Editing', 'desc' => 'Professional video editing services for social media, YouTube, and corporate presentations.', 'price' => '₹15,999', 'slug' => 'video-editing'],
                    ['icon' => 'fa-bullhorn', 'title' => 'Social Media Management', 'desc' => 'Build a loyal community and drive engagement across all major social media platforms.', 'price' => '₹39,999/mo', 'slug' => 'social-media']
                ];

                foreach ($placeholders as $p) {
                    echo '<div class="service-card" style="background: var(--glass-bg); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); padding: 40px; border-radius: 16px; border: 1px solid var(--glass-border); text-align: center; transition: transform 0.3s ease;">';
                    echo '<i class="fas ' . $p['icon'] . '" style="font-size: 3rem; color: var(--accent); margin-bottom: 1.5rem;"></i>';
                    echo '<h3 style="font-size: 1.5rem; margin-bottom: 1rem;">' . $p['title'] . '</h3>';
                    echo '<p style="color: var(--text-muted); margin-bottom: 1.5rem;">' . $p['desc'] . '</p>';
                    echo '<div style="font-weight: 600; color: var(--text-main); margin-bottom: 1.5rem;">Starting at ' . $p['price'] . '</div>';
                    echo '<a href="service-detail.php?slug=' . $p['slug'] . '" class="btn btn-outline" style="width: 100%;">View Details</a>';
                    echo '</div>';
                }
            }
            ?>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section style="background-color: var(--cta-primary); padding: 80px 0; text-align: center;">
    <div class="container">
        <h2 style="font-size: 2.5rem; margin-bottom: 1rem; color: var(--text-main);">Not sure which service you need?</h2>
        <p style="color: var(--text-muted); margin-bottom: 2rem; max-width: 600px; margin-left: auto; margin-right: auto;">Book a free consultation call with our experts to discuss your business goals.</p>
        <a href="contact.php" class="btn" style="background: #ffffff !important; color: var(--cta-primary) !important; font-weight: 700;">Book Consultation</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>