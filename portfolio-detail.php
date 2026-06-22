<?php 
include 'includes/header.php'; 

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $conn->prepare("SELECT * FROM portfolio WHERE id = ?");
$project = null;
if ($stmt) {
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $project = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

if(!$project) {
    echo "<script>window.location.href='portfolio.php';</script>";
    exit();
}
?>

<!-- Hero Section -->
<section class="page-hero" style="padding-top: 150px; padding-bottom: 80px; text-align: center; background: linear-gradient(135deg, rgba(var(--accent-rgb), 0.1) 0%, transparent 100%);">
    <div class="container">
        <span style="color: var(--accent); font-weight: 600; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 15px; display: inline-block;">
            <?php echo htmlspecialchars($project['category']); ?>
        </span>
        <h1 style="font-size: 3rem; margin-bottom: 20px;"><?php echo htmlspecialchars($project['title']); ?></h1>
        <p style="color: var(--text-muted); max-width: 600px; margin: 0 auto; font-size: 1.2rem;">
            A deep dive into our work with <?php echo htmlspecialchars($project['client']); ?>.
        </p>
    </div>
</section>

<!-- Project Details Section -->
<section class="section">
    <div class="container">
        <div class="portfolio-detail-grid">
            
            <!-- Left: Main Image & Description -->
            <div>
                <?php $img_src = empty($project['image_url']) ? 'assets/images/portfolio/placeholder.jpg' : $project['image_url']; ?>
                <img src="<?php echo htmlspecialchars($img_src); ?>" style="width: 100%; border-radius: 16px; margin-bottom: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
                
                <h3 style="font-size: 2rem; margin-bottom: 20px;">Project Overview</h3>
                <div style="color: var(--text-muted); line-height: 1.8; font-size: 1.1rem;">
                    <?php echo $project['description']; ?>
                </div>
            </div>

            <!-- Right: Project Meta Data -->
            <div>
                <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border); position: sticky; top: 100px;">
                    <h4 style="margin-bottom: 20px; color: var(--accent); font-size: 1.2rem;">Project Info</h4>
                    
                    <div style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid var(--glass-border);">
                        <strong style="display: block; margin-bottom: 5px; color: var(--text-muted); font-size: 0.9rem;">Client Name</strong>
                        <span><?php echo htmlspecialchars($project['client']); ?></span>
                    </div>

                    <div style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid var(--glass-border);">
                        <strong style="display: block; margin-bottom: 5px; color: var(--text-muted); font-size: 0.9rem;">Category</strong>
                        <span><?php echo htmlspecialchars($project['category']); ?></span>
                    </div>

                    <?php if(!empty($project['link'])): ?>
                    <div style="margin-top: 25px; text-align: center;">
                        <a href="<?php echo htmlspecialchars($project['link']); ?>" target="_blank" class="btn" style="display: inline-block; padding: 10px 25px; font-size: 0.9rem; text-decoration: none; width: auto;">View Live Project <i class="fas fa-external-link-alt" style="margin-left: 8px; font-size: 0.8rem;"></i></a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="section" style="background: var(--bg-secondary); text-align: center;">
    <div class="container">
        <h2 style="font-size: 2.5rem; margin-bottom: 20px;">Ready to start your own project?</h2>
        <p style="color: var(--text-muted); margin-bottom: 30px; max-width: 600px; margin-left: auto; margin-right: auto;">
            Let's work together to build something amazing. Contact us today for a free consultation.
        </p>
        <a href="contact.php" class="btn">Get a Free Quote</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

