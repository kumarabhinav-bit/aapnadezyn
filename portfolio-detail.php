<?php 
require_once 'config/db.php';
include 'includes/header.php'; 

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$project_res = $conn->query("SELECT * FROM portfolio WHERE id = $id");
$project = ($project_res && $project_res->num_rows > 0) ? $project_res->fetch_assoc() : null;

if(!$project) {
    echo "<script>window.location.href='portfolio.php';</script>";
    exit();
}

$has_live = !empty($project['link']) && $project['link'] !== '#';
$has_github = !empty($project['github_link']) && $project['github_link'] !== '#';
$tech_arr = !empty($project['tech_stack']) ? array_filter(array_map('trim', explode(',', $project['tech_stack']))) : [];

// Determine banner / showcase image
$showcase_img = !empty($project['banner_url']) ? $project['banner_url'] : (!empty($project['image_url']) ? $project['image_url'] : 'assets/images/portfolio/placeholder.jpg');
$thumb_img = !empty($project['image_url']) ? $project['image_url'] : $showcase_img;
?>

<!-- Project Hero Section -->
<section class="page-hero" style="padding-top: 140px; padding-bottom: 70px; text-align: center; background: radial-gradient(circle at top, rgba(var(--accent-rgb), 0.14), var(--bg-primary)); position: relative;">
    <div class="container">
        
        <!-- Category Badge -->
        <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(var(--accent-rgb), 0.1); border: 1px solid rgba(var(--accent-rgb), 0.25); color: var(--accent); padding: 6px 18px; border-radius: 50px; font-size: 0.85rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 1.2rem;">
            <i class="fas fa-layer-group"></i> <?php echo htmlspecialchars($project['category']); ?>
        </div>

        <h1 style="font-size: 3.2rem; margin-bottom: 1.2rem; line-height: 1.2; font-weight: 800;">
            <?php echo htmlspecialchars($project['title']); ?>
        </h1>

        <?php if(!empty($project['client'])): ?>
            <p style="color: var(--text-muted); max-width: 650px; margin: 0 auto 1.8rem; font-size: 1.15rem; line-height: 1.6;">
                Client: <strong style="color: var(--text-main);"><?php echo htmlspecialchars($project['client']); ?></strong>
            </p>
        <?php endif; ?>

        <!-- Quick Action Buttons in Hero (if links exist) -->
        <?php if($has_live || $has_github): ?>
            <div style="display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap; margin-top: 1rem;">
                <?php if($has_live): ?>
                    <a href="<?php echo htmlspecialchars($project['link']); ?>" target="_blank" class="btn" style="padding: 10px 24px; border-radius: 50px; font-weight: 600; box-shadow: 0 10px 25px rgba(var(--accent-rgb), 0.3);">
                        <i class="fas fa-external-link-alt" style="margin-right: 8px;"></i> Visit Live Project
                    </a>
                <?php endif; ?>

                <?php if($has_github): ?>
                    <a href="<?php echo htmlspecialchars($project['github_link']); ?>" target="_blank" class="btn btn-outline" style="padding: 10px 24px; border-radius: 50px; font-weight: 600; background: rgba(0,0,0,0.4); border-color: var(--glass-border);">
                        <i class="fab fa-github" style="margin-right: 8px;"></i> View on GitHub
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    </div>
</section>

<!-- Project Details Section -->
<section class="section" style="padding: 60px 0 90px;">
    <div class="container">
        <div class="portfolio-detail-grid" style="display: grid; grid-template-columns: 2fr 1fr; gap: 3rem; align-items: start;">
            
            <!-- Left Column: Main Showcase Image / Banner & Deep Overview -->
            <div>
                <!-- Showcase Image / Banner Container -->
                <div style="border-radius: 20px; overflow: hidden; margin-bottom: 2.5rem; box-shadow: 0 20px 50px rgba(0,0,0,0.15); border: 1px solid var(--glass-border); position: relative; background: var(--bg-secondary);">
                    <img src="<?php echo htmlspecialchars($showcase_img); ?>" 
                         alt="<?php echo htmlspecialchars($project['title']); ?>" 
                         style="width: 100%; height: auto; max-height: 520px; object-fit: cover; display: block;"
                         onerror="this.src='https://placehold.co/1200x600/1e293b/ffffff?text=Project+Showcase'">
                </div>
                
                <!-- Project Overview & Description -->
                <div style="background: var(--bg-secondary); border: 1px solid var(--glass-border); border-radius: 20px; padding: 35px; box-shadow: 0 10px 30px rgba(0,0,0,0.03);">
                    <h3 style="font-size: 2rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-file-lines" style="color: var(--accent);"></i> Project Overview
                    </h3>
                    
                    <div class="project-rich-content" style="color: var(--text-muted); line-height: 1.85; font-size: 1.1rem;">
                        <?php 
                        if(!empty($project['description'])) {
                            echo $project['description']; 
                        } else {
                            echo "<p>No detailed description provided for this project.</p>";
                        }
                        ?>
                    </div>
                </div>
            </div>

            <!-- Right Column: Project Meta Sidebar & Controls -->
            <div>
                <div style="background: var(--bg-secondary); padding: 30px; border-radius: 20px; border: 1px solid var(--glass-border); position: sticky; top: 110px; box-shadow: 0 10px 35px rgba(0,0,0,0.04);">
                    <h4 style="margin-bottom: 22px; color: var(--text-main); font-size: 1.3rem; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-info-circle" style="color: var(--accent);"></i> Project Info
                    </h4>
                    
                    <!-- Category -->
                    <div style="margin-bottom: 16px; padding-bottom: 16px; border-bottom: 1px solid var(--glass-border);">
                        <strong style="display: block; margin-bottom: 5px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">Category</strong>
                        <span style="font-weight: 600; color: var(--text-main); font-size: 1.05rem;"><?php echo htmlspecialchars($project['category']); ?></span>
                    </div>

                    <!-- Client Name -->
                    <?php if(!empty($project['client'])): ?>
                    <div style="margin-bottom: 16px; padding-bottom: 16px; border-bottom: 1px solid var(--glass-border);">
                        <strong style="display: block; margin-bottom: 5px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">Client / Brand</strong>
                        <span style="font-weight: 600; color: var(--text-main); font-size: 1.05rem;"><?php echo htmlspecialchars($project['client']); ?></span>
                    </div>
                    <?php endif; ?>

                    <!-- Tech Stack Pills -->
                    <?php if(!empty($tech_arr)): ?>
                    <div style="margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid var(--glass-border);">
                        <strong style="display: block; margin-bottom: 10px; color: var(--text-muted); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">Technologies Used</strong>
                        <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                            <?php foreach($tech_arr as $tech): ?>
                                <span style="background: rgba(var(--accent-rgb), 0.1); border: 1px solid rgba(var(--accent-rgb), 0.2); color: var(--accent); padding: 5px 12px; border-radius: 6px; font-size: 0.82rem; font-weight: 600;">
                                    <?php echo htmlspecialchars($tech); ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Action Buttons (Live Product Link & GitHub Link) -->
                    <div style="margin-top: 25px; display: flex; flex-direction: column; gap: 12px;">
                        
                        <?php if($has_live): ?>
                            <a href="<?php echo htmlspecialchars($project['link']); ?>" target="_blank" class="btn" style="text-align: center; font-weight: 700; padding: 12px 20px; border-radius: 10px; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 4px 15px rgba(var(--accent-rgb), 0.25);">
                                <i class="fas fa-external-link-alt"></i> View Live Demo / Product
                            </a>
                        <?php endif; ?>

                        <?php if($has_github): ?>
                            <a href="<?php echo htmlspecialchars($project['github_link']); ?>" target="_blank" class="btn btn-outline" style="text-align: center; font-weight: 700; padding: 12px 20px; border-radius: 10px; display: flex; align-items: center; justify-content: center; gap: 8px; background: rgba(36, 41, 46, 0.9); color: #fff; border: 1px solid rgba(255,255,255,0.15);">
                                <i class="fab fa-github" style="font-size: 1.1rem;"></i> View GitHub Repository
                            </a>
                        <?php endif; ?>

                        <?php if(!$has_live && !$has_github): ?>
                            <div style="background: var(--bg-primary); padding: 14px; border-radius: 10px; border: 1px dashed var(--glass-border); text-align: center; color: var(--text-muted); font-size: 0.85rem;">
                                <i class="fas fa-shield-alt" style="margin-right: 5px; color: var(--accent);"></i> Proprietary / Enterprise Project
                            </div>
                        <?php endif; ?>

                    </div>

                    <!-- Share / Return Navigation -->
                    <div style="margin-top: 25px; pt-3; border-top: 1px solid var(--glass-border); padding-top: 18px; text-align: center;">
                        <a href="portfolio.php" style="color: var(--text-muted); font-size: 0.9rem; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                            <i class="fas fa-arrow-left"></i> Back to All Projects
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="section" style="background: radial-gradient(circle at center, rgba(var(--accent-rgb), 0.1), var(--bg-secondary)); text-align: center; border-top: 1px solid var(--glass-border);">
    <div class="container">
        <h2 style="font-size: 2.6rem; margin-bottom: 15px;">Looking for a similar custom solution?</h2>
        <p style="color: var(--text-muted); margin-bottom: 30px; max-width: 620px; margin-left: auto; margin-right: auto; font-size: 1.1rem; line-height: 1.6;">
            We architect and build bespoke high-performance websites, custom web apps, and digital experiences tailored to your business goals.
        </p>
        <div style="display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap;">
            <a href="contact.php" class="btn" style="padding: 12px 32px; border-radius: 50px; font-weight: 600;">Get a Free Consultation</a>
            <a href="pricing.php" class="btn btn-outline" style="padding: 12px 28px; border-radius: 50px; font-weight: 600;">Explore Pricing Plans</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
