<?php 
require_once 'config/db.php';
include 'includes/header.php'; 
?>

<!-- Page Header -->
<section style="padding: 150px 0 80px; background: radial-gradient(circle at top, rgba(var(--accent-rgb), 0.1), var(--bg-primary)); text-align: center;">
    <div class="container">
        <h1 style="font-size: 3rem; margin-bottom: 1rem;">Our <span style="color: var(--accent);">Portfolio</span></h1>
        <p style="color: var(--text-muted); max-width: 600px; margin: 0 auto;">Explore our latest projects and see how we've helped businesses achieve their digital goals.</p>
    </div>
</section>

<!-- Portfolio Grid -->
<section class="section">
    <div class="container">
        
        <!-- Filter Options (Dynamic from Database) -->
        <div style="display: flex; justify-content: center; gap: 1rem; margin-bottom: 3rem; flex-wrap: wrap;">
            <button class="btn filter-btn" data-filter="all" style="padding: 0.5rem 1.5rem;">All</button>
            <?php
            // Fetch categories dynamically from portfolio_categories table
            $cat_res = $conn->query("SELECT name FROM portfolio_categories ORDER BY name ASC");
            $categories = [];
            if($cat_res && $cat_res->num_rows > 0) {
                while($cat_row = $cat_res->fetch_assoc()) {
                    $categories[] = $cat_row['name'];
                }
            } else {
                $categories = ['Web Design', 'App Development', 'Branding', 'Marketing'];
            }
            foreach($categories as $cat) {
                echo '<button class="btn btn-outline filter-btn" data-filter="' . htmlspecialchars($cat) . '" style="padding: 0.5rem 1.5rem;">' . htmlspecialchars($cat) . '</button>';
            }
            ?>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
            <?php
            $port_sql = "SELECT * FROM portfolio ORDER BY created_at DESC";
            $port_res = $conn->query($port_sql);
            
            if($port_res && $port_res->num_rows > 0) {
                while($row = $port_res->fetch_assoc()) {
                    $img = empty($row['image_url']) ? 'https://placehold.co/600x400/1e293b/ffffff?text=Project+Image' : $row['image_url'];
                    echo '<div class="portfolio-card portfolio-item-card" data-category="' . htmlspecialchars($row['category']) . '" style="transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1); opacity: 1; transform: scale(1);">';
                    echo '<a href="portfolio-detail.php?id=' . $row['id'] . '" class="portfolio-img-wrapper">';
                    echo '<div class="portfolio-img" style="background-image: url(\'' . htmlspecialchars($img) . '\'); height: 250px; background-size: cover; background-position: center;"></div>';
                    echo '</a>';
                    echo '<div class="portfolio-content">';
                    echo '<span class="portfolio-category">' . htmlspecialchars($row['category']) . '</span>';
                    echo '<h3 class="portfolio-title" style="margin: 0.5rem 0; font-size: 1.35rem;"><a href="portfolio-detail.php?id=' . $row['id'] . '" style="color: inherit; text-decoration: none;">' . htmlspecialchars($row['title']) . '</a></h3>';
                    $clean_desc = strip_tags($row['description']);
                    $truncated = strlen($clean_desc) > 100 ? substr($clean_desc, 0, 100) . '...' : $clean_desc;
                    echo '<p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 1.5rem; line-height: 1.5;">' . htmlspecialchars($truncated) . '</p>';
                    echo '<a href="portfolio-detail.php?id=' . $row['id'] . '" style="color: var(--accent); font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">View Details <i class="fas fa-arrow-right"></i></a>';
                    echo '</div>';
                    echo '</div>';
                }
            } else {
                // Show placeholders if database is empty
                for($i = 1; $i <= 6; $i++) {
                    $cat = ($i % 3 == 0) ? 'Branding' : (($i % 2 == 0) ? 'App Development' : 'Web Design');
                    echo '<div class="portfolio-card portfolio-item-card" data-category="' . $cat . '" style="transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1); opacity: 1; transform: scale(1);">';
                    echo '<div class="portfolio-img-wrapper">';
                    echo '<div class="portfolio-img" style="background-image: url(\'https://placehold.co/600x400/111827/06B6D4?text=Project+' . $i . '\'); height: 250px; background-size: cover; background-position: center;"></div>';
                    echo '</div>';
                    echo '<div class="portfolio-content">';
                    echo '<span class="portfolio-category">' . $cat . '</span>';
                    echo '<h3 class="portfolio-title" style="margin: 0.5rem 0; font-size: 1.35rem;">Project Name ' . $i . '</h3>';
                    echo '<p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 1.5rem; line-height: 1.5;">A brief description of the project demonstrating our expertise and the value delivered to the client.</p>';
                    echo '<a href="#" style="color: var(--cta-primary); font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">View Details <i class="fas fa-arrow-right"></i></a>';
                    echo '</div>';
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
        <h2 style="font-size: 2.5rem; margin-bottom: 1rem; color: var(--text-main);">Ready to start your project?</h2>
        <p style="color: var(--text-muted); margin-bottom: 2rem; max-width: 600px; margin-left: auto; margin-right: auto;">Join hundreds of satisfied clients and let us build something amazing together.</p>
        <a href="contact.php" class="btn" style="background-color: white; color: var(--cta-primary); text-decoration: none;">Get a Free Quote</a>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const portfolioItems = document.querySelectorAll('.portfolio-item-card');

    filterButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            // Set all buttons to outlined
            filterButtons.forEach(b => {
                b.classList.add('btn-outline');
            });
            // Make clicked button active by removing its outline (giving it filled background)
            btn.classList.remove('btn-outline');

            const filterValue = btn.getAttribute('data-filter');

            portfolioItems.forEach(item => {
                if (filterValue === 'all' || item.getAttribute('data-category') === filterValue) {
                    item.style.display = 'flex';
                    setTimeout(() => {
                        item.style.opacity = '1';
                        item.style.transform = 'scale(1)';
                    }, 50);
                } else {
                    item.style.opacity = '0';
                    item.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        item.style.display = 'none';
                    }, 300);
                }
            });
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>


