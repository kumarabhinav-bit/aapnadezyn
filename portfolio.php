<?php 
require_once 'config/db.php';
include 'includes/header.php'; 
?>

<!-- Page Header -->
<section style="padding: 140px 0 70px; background: radial-gradient(circle at top, rgba(var(--accent-rgb), 0.12), var(--bg-primary)); text-align: center; position: relative;">
    <div class="container">
        <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(var(--accent-rgb), 0.1); border: 1px solid rgba(var(--accent-rgb), 0.25); color: var(--accent); padding: 6px 18px; border-radius: 50px; font-size: 0.85rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 1.2rem;">
            <i class="fas fa-sparkles"></i> Portfolio & Open Source Hub
        </div>
        <h1 style="font-size: 3.2rem; margin-bottom: 1rem; line-height: 1.2;">Our <span style="color: var(--accent);">Work</span> & Free Projects</h1>
        <p style="color: var(--text-muted); max-width: 680px; margin: 0 auto 2rem; font-size: 1.15rem; line-height: 1.6;">
            Explore our enterprise client projects and access complete, production-grade <strong>open-source systems</strong> ready to run, learn from, and deploy for free.
        </p>
        <div style="display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap;">
            <a href="#client-showcase" class="btn btn-outline" style="padding: 10px 24px; border-radius: 50px; font-weight: 600;">
                <i class="fas fa-briefcase" style="margin-right: 8px;"></i> Client Showcase
            </a>
            <a href="#open-source-projects" class="btn" style="padding: 10px 26px; border-radius: 50px; font-weight: 600; box-shadow: 0 10px 25px rgba(var(--accent-rgb), 0.3);">
                <i class="fas fa-code-branch" style="margin-right: 8px;"></i> Free Open Source Projects
            </a>
        </div>
    </div>
</section>

<!-- ========================================== -->
<!-- 1. FREE & OPEN SOURCE REAL-WORLD PROJECTS  -->
<!-- ========================================== -->
<section id="open-source-projects" class="section" style="padding: 80px 0; background: linear-gradient(180deg, var(--bg-primary) 0%, rgba(var(--accent-rgb), 0.04) 50%, var(--bg-primary) 100%); position: relative;">
    <div class="container">
        
        <!-- Section Title & Intro -->
        <div style="text-align: center; max-width: 800px; margin: 0 auto 3rem;">
            <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(16, 185, 129, 0.12); border: 1px solid rgba(16, 185, 129, 0.3); color: #10B981; padding: 6px 18px; border-radius: 50px; font-size: 0.85rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 1rem;">
                <i class="fas fa-gift"></i> 100% Free & Open Source
            </div>
            <h2 style="font-size: 2.6rem; margin-bottom: 1rem;">
                Real-World <span style="color: var(--accent);">Open-Source</span> Projects
            </h2>
            <p style="color: var(--text-muted); font-size: 1.1rem; line-height: 1.7;">
                Maine developers, students aur businesses ke liye high-performance real-world systems banaye hain jinhe aap <strong>free of cost</strong> access kar sakte hain. Full source code, SQL database, aur live setup guide ke sath download karein!
            </p>
        </div>

        <!-- Filter & Search Controls Bar -->
        <div style="background: var(--glass-bg); backdrop-filter: blur(12px); border: 1px solid var(--glass-border); padding: 18px 24px; border-radius: 16px; margin-bottom: 3rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1.2rem; box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
            
            <!-- Category Filter Buttons -->
            <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;" id="osp-category-filters">
                <span style="font-size: 0.9rem; font-weight: 700; color: var(--text-muted); margin-right: 6px;">Filter:</span>
                <button class="btn osp-filter-btn" data-osp-filter="all" style="padding: 6px 16px; font-size: 0.88rem; border-radius: 30px;">All Projects</button>
                <?php
                // Fetch distinct categories from open_source_projects
                $osp_cats = [];
                $osp_cat_res = $conn->query("SELECT DISTINCT category FROM open_source_projects WHERE status = 'active' ORDER BY category ASC");
                if($osp_cat_res && $osp_cat_res->num_rows > 0) {
                    while($crow = $osp_cat_res->fetch_assoc()) {
                        $osp_cats[] = $crow['category'];
                    }
                } else {
                    $osp_cats = ['Web App', 'ERP & Billing', 'Management', 'Full Stack Web'];
                }
                foreach($osp_cats as $ocat) {
                    echo '<button class="btn btn-outline osp-filter-btn" data-osp-filter="' . htmlspecialchars($ocat) . '" style="padding: 6px 16px; font-size: 0.88rem; border-radius: 30px;">' . htmlspecialchars($ocat) . '</button>';
                }
                ?>
            </div>

            <!-- Instant Search Bar -->
            <div style="position: relative; min-width: 260px; flex-grow: 1; max-width: 380px;">
                <i class="fas fa-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-size: 0.95rem;"></i>
                <input type="text" id="osp-search-input" placeholder="Search by name, tech (e.g. PHP, MySQL)..." style="width: 100%; padding: 10px 14px 10px 38px; border-radius: 30px; border: 1px solid var(--glass-border); background: var(--bg-primary); color: var(--text-main); font-size: 0.9rem; outline: none; transition: border-color 0.2s ease;">
            </div>

        </div>

        <!-- Open Source Projects Grid -->
        <div id="osp-projects-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 2rem;">
            <?php
            $osp_sql = "SELECT * FROM open_source_projects WHERE status = 'active' ORDER BY id DESC";
            $osp_res = $conn->query($osp_sql);

            if($osp_res && $osp_res->num_rows > 0) {
                while($p = $osp_res->fetch_assoc()) {
                    $p_img = empty($p['image_url']) ? 'https://images.unsplash.com/photo-1556742049-0a67c5574f73?w=800&auto=format&fit=crop&q=80' : $p['image_url'];
                    $tech_arr = array_map('trim', explode(',', $p['tech_stack'] ?? 'PHP, MySQL'));
                    $badge = empty($p['badge']) ? 'Free Source Code' : $p['badge'];
                    $version = empty($p['version']) ? 'v1.0' : $p['version'];
                    $license = empty($p['license']) ? 'MIT' : $p['license'];
                    $downloads = (int)($p['downloads_count'] ?? 100);

                    // Setup guide json safe
                    $setup_text = !empty($p['setup_guide']) ? $p['setup_guide'] : "1. Download the ZIP file.\n2. Extract into xampp/htdocs.\n3. Create MySQL DB in phpMyAdmin.\n4. Configure database connection in config.php.\n5. Run in browser at http://localhost/project.";
                    $setup_encoded = htmlspecialchars(json_encode([
                        'title' => $p['title'],
                        'tech' => $p['tech_stack'],
                        'version' => $version,
                        'guide' => $setup_text,
                        'demo' => $p['demo_link'],
                        'github' => $p['github_link'],
                        'download' => 'download-project.php?id=' . $p['id']
                    ]), ENT_QUOTES, 'UTF-8');
            ?>
                    <div class="osp-card" 
                         data-category="<?php echo htmlspecialchars($p['category']); ?>" 
                         data-search="<?php echo htmlspecialchars(strtolower($p['title'] . ' ' . $p['tech_stack'] . ' ' . $p['category'] . ' ' . $p['short_desc'])); ?>">
                        
                        <!-- Image Container with Badges -->
                        <div class="osp-img-wrap">
                            <img src="<?php echo htmlspecialchars($p_img); ?>" alt="<?php echo htmlspecialchars($p['title']); ?>" class="osp-img" loading="lazy">
                            <div class="osp-img-overlay"></div>
                            
                            <!-- Badges -->
                            <div style="position: absolute; top: 14px; left: 14px; display: flex; gap: 6px; z-index: 2;">
                                <span class="osp-badge-free"><i class="fas fa-unlock-alt"></i> <?php echo htmlspecialchars($badge); ?></span>
                            </div>
                            <div style="position: absolute; top: 14px; right: 14px; z-index: 2;">
                                <span class="osp-badge-ver"><?php echo htmlspecialchars($version); ?> &bull; <?php echo htmlspecialchars($license); ?></span>
                            </div>

                            <div style="position: absolute; bottom: 12px; left: 16px; right: 16px; display: flex; justify-content: space-between; align-items: center; z-index: 2; color: white; font-size: 0.8rem; text-shadow: 0 2px 4px rgba(0,0,0,0.8);">
                                <span style="background: rgba(0,0,0,0.6); backdrop-filter: blur(4px); padding: 3px 10px; border-radius: 20px; font-weight: 600;">
                                    <i class="fas fa-tag" style="color: var(--accent); margin-right: 4px;"></i> <?php echo htmlspecialchars($p['category']); ?>
                                </span>
                                <span style="background: rgba(0,0,0,0.6); backdrop-filter: blur(4px); padding: 3px 10px; border-radius: 20px; font-weight: 600;">
                                    <i class="fas fa-download" style="color: #10B981; margin-right: 4px;"></i> <?php echo $downloads; ?>+ Downloads
                                </span>
                            </div>
                        </div>

                        <!-- Card Content -->
                        <div class="osp-card-body">
                            <h3 class="osp-title"><?php echo htmlspecialchars($p['title']); ?></h3>
                            
                            <!-- Tech Stack Pills -->
                            <div class="osp-tech-wrapper">
                                <?php foreach($tech_arr as $t): if(empty($t)) continue; ?>
                                    <span class="osp-tech-pill"><?php echo htmlspecialchars($t); ?></span>
                                <?php endforeach; ?>
                            </div>

                            <!-- Description -->
                            <p class="osp-desc">
                                <?php echo htmlspecialchars($p['short_desc']); ?>
                            </p>

                            <!-- Action Buttons -->
                            <div class="osp-actions" style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
                                <?php if(!empty($p['demo_link']) && $p['demo_link'] !== '#'): ?>
                                    <a href="<?php echo htmlspecialchars($p['demo_link']); ?>" target="_blank" class="btn btn-outline osp-btn-action" style="flex: 1; min-width: 110px; text-align: center;" title="View Live Demo">
                                        <i class="fas fa-external-link-alt" style="margin-right: 4px;"></i> Live Demo
                                    </a>
                                <?php endif; ?>

                                <?php if(!empty($p['github_link']) && $p['github_link'] !== '#'): ?>
                                    <a href="<?php echo htmlspecialchars($p['github_link']); ?>" target="_blank" class="btn osp-btn-action" style="flex: 1; min-width: 110px; text-align: center; font-weight: 600;" title="View on GitHub">
                                        <i class="fab fa-github" style="margin-right: 4px;"></i> GitHub
                                    </a>
                                <?php endif; ?>

                                <?php if(!empty($p['download_link']) && $p['download_link'] !== '#'): ?>
                                    <a href="download-project.php?id=<?php echo $p['id']; ?>" class="btn btn-outline osp-btn-icon" title="Download Code">
                                        <i class="fas fa-download"></i>
                                    </a>
                                <?php endif; ?>

                                <button type="button" class="btn btn-outline osp-btn-icon osp-guide-trigger" data-setup='<?php echo $setup_encoded; ?>' title="Quick Setup Guide & Instructions">
                                    <i class="fas fa-book-open"></i>
                                </button>
                            </div>
                        </div>

                    </div>
            <?php 
                }
            } else {
                echo '<div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px; background: var(--glass-bg); border-radius: 16px; border: 1px dashed var(--glass-border);">';
                echo '<i class="fas fa-box-open" style="font-size: 3rem; color: var(--accent); margin-bottom: 1rem;"></i>';
                echo '<h3 style="font-size: 1.5rem;">New Free Projects Being Added!</h3>';
                echo '<p style="color: var(--text-muted); max-width: 500px; margin: 0 auto;">We are finalizing new open-source code packages. Check back shortly!</p>';
                echo '</div>';
            }
            ?>
        </div>

        <!-- No Results Found State (Hidden by default) -->
        <div id="osp-no-results" style="display: none; text-align: center; padding: 60px 20px; background: var(--glass-bg); border-radius: 16px; border: 1px dashed var(--glass-border); margin-top: 2rem;">
            <i class="fas fa-search" style="font-size: 2.5rem; color: var(--text-muted); margin-bottom: 1rem;"></i>
            <h3 style="font-size: 1.35rem; margin-bottom: 0.5rem;">No matching open source projects found</h3>
            <p style="color: var(--text-muted);">Try searching with different keywords like 'PHP', 'Billing', 'E-Commerce' or select another category.</p>
        </div>

        <!-- Community Callout Box -->
        <div style="margin-top: 4.5rem; background: radial-gradient(circle at right, rgba(var(--accent-rgb), 0.15), var(--bg-secondary)); border: 1px solid var(--glass-border); border-radius: 20px; padding: 40px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 2rem; box-shadow: 0 10px 40px rgba(0,0,0,0.04);">
            <div style="max-width: 650px;">
                <div style="display: inline-flex; align-items: center; gap: 6px; color: var(--accent); font-weight: 700; font-size: 0.85rem; text-transform: uppercase; margin-bottom: 8px;">
                    <i class="fas fa-code-merge"></i> Open for Contributions & Ideas
                </div>
                <h3 style="font-size: 1.8rem; margin-bottom: 0.8rem;">Have a project idea or need a customized solution?</h3>
                <p style="color: var(--text-muted); font-size: 1rem; line-height: 1.6;">
                    All these projects are crafted with clean, modular code. If you need help with installation, adding custom features, or building a dedicated application for your business, reach out to us!
                </p>
            </div>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <a href="contact.php" class="btn" style="padding: 12px 28px; font-weight: 600;">
                    <i class="fas fa-envelope" style="margin-right: 8px;"></i> Request Custom Project
                </a>
                <a href="https://github.com/" target="_blank" class="btn btn-outline" style="padding: 12px 24px; font-weight: 600;">
                    <i class="fab fa-github" style="margin-right: 8px;"></i> Star On GitHub
                </a>
            </div>
        </div>

    </div>
</section>

<!-- ========================================== -->
<!-- 2. CLIENT SHOWCASE & PORTFOLIO             -->
<!-- ========================================== -->
<section id="client-showcase" class="section" style="padding: 90px 0; position: relative;">
    <div class="container">
        
        <div style="text-align: center; max-width: 700px; margin: 0 auto 3rem;">
            <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(var(--accent-rgb), 0.1); border: 1px solid rgba(var(--accent-rgb), 0.25); color: var(--accent); padding: 6px 18px; border-radius: 50px; font-size: 0.85rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 1rem;">
                <i class="fas fa-award"></i> Client Work
            </div>
            <h2 style="font-size: 2.6rem; margin-bottom: 1rem;">Client <span style="color: var(--accent);">Success Stories</span></h2>
            <p style="color: var(--text-muted); font-size: 1.1rem; line-height: 1.6;">Browse our bespoke digital experiences created for clients across e-commerce, tech, SaaS, and corporate brands.</p>
        </div>

        <!-- Filter Options (Dynamic from Database) -->
        <div style="display: flex; justify-content: center; gap: 0.8rem; margin-bottom: 3rem; flex-wrap: wrap;">
            <button class="btn filter-btn" data-filter="all" style="padding: 0.5rem 1.6rem; border-radius: 30px;">All Works</button>
            <?php
            // Fetch categories dynamically from portfolio_categories table
            $cat_res = $conn->query("SELECT name FROM portfolio_categories ORDER BY name ASC");
            $categories = [];
            if($cat_res && $cat_res->num_rows > 0) {
                while($cat_row = $cat_res->fetch_assoc()) {
                    $categories[] = $cat_row['name'];
                }
            } else {
                $categories = ['Web Design', 'App Development', 'Branding', 'Digital Marketing'];
            }
            foreach($categories as $cat) {
                echo '<button class="btn btn-outline filter-btn" data-filter="' . htmlspecialchars($cat) . '" style="padding: 0.5rem 1.6rem; border-radius: 30px;">' . htmlspecialchars($cat) . '</button>';
            }
            ?>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2rem;">
            <?php
            $port_sql = "SELECT * FROM portfolio ORDER BY created_at DESC";
            $port_res = $conn->query($port_sql);
            
            if($port_res && $port_res->num_rows > 0) {
                while($row = $port_res->fetch_assoc()) {
                    $img = empty($row['image_url']) ? (!empty($row['banner_url']) ? $row['banner_url'] : 'https://placehold.co/600x400/1e293b/ffffff?text=Project+Image') : $row['image_url'];
                    $has_live = !empty($row['link']) && $row['link'] !== '#';
                    $has_gh = !empty($row['github_link']) && $row['github_link'] !== '#';
                    $tech_tags = !empty($row['tech_stack']) ? array_filter(array_map('trim', explode(',', $row['tech_stack']))) : [];
                    
                    echo '<div class="portfolio-card portfolio-item-card" data-category="' . htmlspecialchars($row['category']) . '" style="transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1); opacity: 1; transform: scale(1); display: flex; flex-direction: column;">';
                    echo '<a href="portfolio-detail.php?id=' . $row['id'] . '" class="portfolio-img-wrapper">';
                    echo '<div class="portfolio-img" style="background-image: url(\'' . htmlspecialchars($img) . '\'); height: 240px; background-size: cover; background-position: center;"></div>';
                    echo '</a>';
                    echo '<div class="portfolio-content" style="display: flex; flex-direction: column; flex-grow: 1;">';
                    
                    echo '<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">';
                    echo '<span class="portfolio-category">' . htmlspecialchars($row['category']) . '</span>';
                    if(!empty($row['client'])) {
                        echo '<span style="font-size: 0.8rem; color: var(--text-muted);"><i class="fas fa-building" style="margin-right: 4px;"></i>' . htmlspecialchars($row['client']) . '</span>';
                    }
                    echo '</div>';
                    
                    echo '<h3 class="portfolio-title" style="margin: 0.4rem 0 0.6rem; font-size: 1.35rem;"><a href="portfolio-detail.php?id=' . $row['id'] . '" style="color: inherit; text-decoration: none;">' . htmlspecialchars($row['title']) . '</a></h3>';
                    
                    if(!empty($tech_tags)) {
                        echo '<div style="display: flex; flex-wrap: wrap; gap: 5px; margin-bottom: 12px;">';
                        foreach(array_slice($tech_tags, 0, 3) as $tt) {
                            echo '<span style="font-size: 0.74rem; padding: 2px 8px; border-radius: 4px; background: rgba(var(--accent-rgb), 0.08); color: var(--accent); font-weight: 600;">' . htmlspecialchars($tt) . '</span>';
                        }
                        if(count($tech_tags) > 3) {
                            echo '<span style="font-size: 0.74rem; padding: 2px 6px; border-radius: 4px; background: var(--bg-secondary); color: var(--text-muted);">+' . (count($tech_tags) - 3) . '</span>';
                        }
                        echo '</div>';
                    }

                    $clean_desc = strip_tags($row['description']);
                    $truncated = strlen($clean_desc) > 95 ? substr($clean_desc, 0, 95) . '...' : $clean_desc;
                    echo '<p style="color: var(--text-muted); font-size: 0.92rem; margin-bottom: 1.5rem; line-height: 1.5; flex-grow: 1;">' . htmlspecialchars($truncated) . '</p>';
                    
                    echo '<div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap; margin-top: auto; padding-top: 12px; border-top: 1px solid var(--glass-border);">';
                    echo '<a href="portfolio-detail.php?id=' . $row['id'] . '" style="color: var(--accent); font-weight: 600; font-size: 0.88rem; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;">Details <i class="fas fa-arrow-right"></i></a>';
                    
                    echo '<div style="display: flex; gap: 8px; align-items: center;">';
                    if($has_live) {
                        echo '<a href="' . htmlspecialchars($row['link']) . '" target="_blank" style="color: #10b981; background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.25); padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;" title="Live Demo / Product"><i class="fas fa-external-link-alt"></i> Live</a>';
                    }
                    if($has_gh) {
                        echo '<a href="' . htmlspecialchars($row['github_link']) . '" target="_blank" style="color: var(--text-main); background: rgba(255,255,255,0.06); border: 1px solid var(--glass-border); padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;" title="View on GitHub"><i class="fab fa-github"></i> GitHub</a>';
                    }
                    echo '</div>';
                    
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                }
            } else {
                // Show placeholders if database is empty
                for($i = 1; $i <= 3; $i++) {
                    $cat = ($i % 3 == 0) ? 'Branding' : (($i % 2 == 0) ? 'App Development' : 'Web Design');
                    echo '<div class="portfolio-card portfolio-item-card" data-category="' . $cat . '" style="transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1); opacity: 1; transform: scale(1);">';
                    echo '<div class="portfolio-img-wrapper">';
                    echo '<div class="portfolio-img" style="background-image: url(\'https://placehold.co/600x400/111827/06B6D4?text=Project+' . $i . '\'); height: 250px; background-size: cover; background-position: center;"></div>';
                    echo '</div>';
                    echo '<div class="portfolio-content">';
                    echo '<span class="portfolio-category">' . $cat . '</span>';
                    echo '<h3 class="portfolio-title" style="margin: 0.5rem 0; font-size: 1.35rem;">Project Showcase ' . $i . '</h3>';
                    echo '<p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 1.5rem; line-height: 1.5;">A brief description of the project demonstrating our expertise and value delivered.</p>';
                    echo '<a href="#" style="color: var(--accent); font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">View Details <i class="fas fa-arrow-right"></i></a>';
                    echo '</div>';
                    echo '</div>';
                }
            }
            ?>
        </div>
    </div>
</section>

<!-- Call to Action Banner -->
<section style="background-color: var(--cta-primary); padding: 80px 0; text-align: center; color: white;">
    <div class="container">
        <h2 style="font-size: 2.6rem; margin-bottom: 1rem; color: white;">Ready to start your custom project?</h2>
        <p style="color: rgba(255,255,255,0.9); margin-bottom: 2rem; max-width: 620px; margin-left: auto; margin-right: auto; font-size: 1.1rem;">
            Whether you want to implement one of our open-source solutions or build something entirely custom from scratch, our team is here for you.
        </p>
        <div style="display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap;">
            <a href="contact.php" class="btn" style="background: #ffffff !important; color: var(--cta-primary) !important; font-weight: 700; padding: 12px 32px; border-radius: 50px; box-shadow: 0 8px 24px rgba(0,0,0,0.14);">Get a Free Quote</a>
            <a href="pricing.php" class="btn" style="background: rgba(255,255,255,0.16) !important; border: 1.5px solid rgba(255,255,255,0.55); color: #ffffff !important; font-weight: 600; padding: 12px 30px; border-radius: 50px;">View Pricing Plans</a>
        </div>
    </div>
</section>

<!-- ========================================== -->
<!-- 3. INTERACTIVE SETUP GUIDE MODAL           -->
<!-- ========================================== -->
<div id="osp-modal" class="osp-modal-backdrop" style="display: none;">
    <div class="osp-modal-content">
        <button type="button" class="osp-modal-close" id="osp-modal-close-btn" title="Close Setup Guide">&times;</button>
        
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 1.2rem;">
            <div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(var(--accent-rgb), 0.15); display: flex; align-items: center; justify-content: center; color: var(--accent); font-size: 1.4rem;">
                <i class="fas fa-book-open"></i>
            </div>
            <div>
                <h3 id="osp-modal-title" style="margin: 0; font-size: 1.45rem; color: var(--text-main);">Project Setup Guide</h3>
                <span id="osp-modal-meta" style="font-size: 0.85rem; color: var(--text-muted);">Quick Installation Instructions</span>
            </div>
        </div>

        <div style="background: var(--bg-primary); border: 1px solid var(--glass-border); border-radius: 12px; padding: 16px; margin-bottom: 1.5rem;">
            <div style="font-weight: 700; font-size: 0.85rem; color: var(--text-muted); text-transform: uppercase; margin-bottom: 8px;">
                <i class="fas fa-server" style="color: var(--accent); margin-right: 5px;"></i> Recommended Environment
            </div>
            <div style="display: flex; gap: 10px; flex-wrap: wrap; font-size: 0.85rem;">
                <span style="background: var(--bg-secondary); padding: 4px 10px; border-radius: 6px;">PHP 7.4 / 8.0+</span>
                <span style="background: var(--bg-secondary); padding: 4px 10px; border-radius: 6px;">MySQL / MariaDB</span>
                <span style="background: var(--bg-secondary); padding: 4px 10px; border-radius: 6px;">Apache / XAMPP / WAMP</span>
            </div>
        </div>

        <h4 style="font-size: 1rem; margin-bottom: 0.8rem; color: var(--text-main);"><i class="fas fa-list-ol" style="color: var(--accent); margin-right: 6px;"></i> Step-by-Step Instructions:</h4>
        <div id="osp-modal-guide" style="background: #181824; color: #e2e8f0; padding: 18px 20px; border-radius: 12px; font-family: 'Courier New', Courier, monospace; font-size: 0.92rem; line-height: 1.6; white-space: pre-wrap; margin-bottom: 1.5rem; max-height: 250px; overflow-y: auto; border: 1px solid rgba(255,255,255,0.08);"></div>

        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; padding-top: 15px; border-top: 1px solid var(--glass-border);">
            <button type="button" class="btn btn-outline" id="osp-copy-guide-btn" style="padding: 8px 18px; font-size: 0.88rem;">
                <i class="fas fa-copy"></i> Copy Instructions
            </button>
            <div style="display: flex; gap: 10px;">
                <a href="#" id="osp-modal-demo-btn" target="_blank" class="btn btn-outline" style="padding: 8px 18px; font-size: 0.88rem;">Live Demo</a>
                <a href="#" id="osp-modal-download-btn" class="btn" style="padding: 8px 20px; font-size: 0.88rem; font-weight: 600;">Download Code</a>
            </div>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- 4. CUSTOM STYLES & INTERACTIVE SCRIPTS     -->
<!-- ========================================== -->
<style>
/* Open Source Project Cards */
.osp-card {
    background: var(--glass-bg);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    border-radius: 20px;
    border: 1px solid var(--glass-border);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
}

.osp-card:hover {
    transform: translateY(-8px);
    border-color: rgba(var(--accent-rgb), 0.35);
    box-shadow: 0 20px 45px rgba(var(--accent-rgb), 0.12);
    background: var(--glass-bg-hover);
}

.osp-img-wrap {
    height: 210px;
    position: relative;
    overflow: hidden;
    background: #0f172a;
}

.osp-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
}

.osp-card:hover .osp-img {
    transform: scale(1.08);
}

.osp-img-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(0,0,0,0.4) 0%, transparent 40%, rgba(0,0,0,0.85) 100%);
    pointer-events: none;
}

.osp-badge-free {
    background: rgba(16, 185, 129, 0.95);
    color: white;
    font-size: 0.72rem;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 20px;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.35);
}

.osp-badge-ver {
    background: rgba(15, 23, 42, 0.85);
    backdrop-filter: blur(4px);
    color: #f1f5f9;
    font-size: 0.72rem;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 20px;
    border: 1px solid rgba(255, 255, 255, 0.15);
}

.osp-card-body {
    padding: 24px;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
}

.osp-title {
    font-size: 1.32rem;
    font-weight: 700;
    color: var(--text-main);
    margin-bottom: 10px;
    line-height: 1.35;
}

.osp-tech-wrapper {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-bottom: 14px;
}

.osp-tech-pill {
    background: rgba(var(--accent-rgb), 0.08);
    color: var(--accent);
    border: 1px solid rgba(var(--accent-rgb), 0.16);
    padding: 3px 9px;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
}

.osp-desc {
    color: var(--text-muted);
    font-size: 0.93rem;
    line-height: 1.55;
    margin-bottom: 20px;
    flex-grow: 1;
}

.osp-actions {
    display: flex;
    gap: 8px;
    align-items: center;
    margin-top: auto;
    padding-top: 15px;
    border-top: 1px solid var(--glass-border);
}

.osp-btn-action {
    padding: 9px 14px;
    font-size: 0.88rem;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    text-decoration: none;
}

.osp-btn-icon {
    width: 38px;
    height: 38px;
    padding: 0;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.95rem;
    flex-shrink: 0;
    text-decoration: none;
}

/* Modal Styles */
.osp-modal-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.65);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    z-index: 99999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    animation: ospFadeIn 0.25s ease-out;
}

.osp-modal-content {
    background: var(--bg-white);
    color: var(--text-main);
    border-radius: 22px;
    max-width: 650px;
    width: 100%;
    padding: 32px;
    position: relative;
    box-shadow: 0 25px 60px rgba(0,0,0,0.3);
    border: 1px solid var(--glass-border);
    animation: ospSlideUp 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}

.osp-modal-close {
    position: absolute;
    top: 20px;
    right: 20px;
    background: rgba(var(--accent-rgb), 0.08);
    border: none;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    font-size: 1.4rem;
    line-height: 1;
    color: var(--text-main);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
}

.osp-modal-close:hover {
    background: #ef4444;
    color: white;
}

@keyframes ospFadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes ospSlideUp {
    from { transform: translateY(20px) scale(0.96); opacity: 0; }
    to { transform: translateY(0) scale(1); opacity: 1; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // ---------------------------------------------
    // 1. Client Portfolio Filter Script
    // ---------------------------------------------
    const clientFilterButtons = document.querySelectorAll('.filter-btn');
    const clientPortfolioItems = document.querySelectorAll('.portfolio-item-card');

    clientFilterButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            clientFilterButtons.forEach(b => b.classList.add('btn-outline'));
            btn.classList.remove('btn-outline');

            const filterValue = btn.getAttribute('data-filter');

            clientPortfolioItems.forEach(item => {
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

    // ---------------------------------------------
    // 2. Open Source Projects Category & Search Filter
    // ---------------------------------------------
    const ospFilterBtns = document.querySelectorAll('.osp-filter-btn');
    const ospCards = document.querySelectorAll('.osp-card');
    const ospSearchInput = document.getElementById('osp-search-input');
    const ospNoResults = document.getElementById('osp-no-results');
    let activeCategory = 'all';

    function filterOpenSourceProjects() {
        const query = ospSearchInput ? ospSearchInput.value.trim().toLowerCase() : '';
        let visibleCount = 0;

        ospCards.forEach(card => {
            const cardCat = card.getAttribute('data-category');
            const cardSearchData = card.getAttribute('data-search') || '';

            const matchesCategory = (activeCategory === 'all' || cardCat === activeCategory);
            const matchesSearch = (!query || cardSearchData.includes(query));

            if (matchesCategory && matchesSearch) {
                card.style.display = 'flex';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (ospNoResults) {
            ospNoResults.style.display = visibleCount === 0 ? 'block' : 'none';
        }
    }

    ospFilterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            ospFilterBtns.forEach(b => b.classList.add('btn-outline'));
            btn.classList.remove('btn-outline');
            activeCategory = btn.getAttribute('data-osp-filter');
            filterOpenSourceProjects();
        });
    });

    if (ospSearchInput) {
        ospSearchInput.addEventListener('input', filterOpenSourceProjects);
    }

    // ---------------------------------------------
    // 3. Open Source Setup Guide Modal Interaction
    // ---------------------------------------------
    const ospModal = document.getElementById('osp-modal');
    const ospModalCloseBtn = document.getElementById('osp-modal-close-btn');
    const ospModalTitle = document.getElementById('osp-modal-title');
    const ospModalMeta = document.getElementById('osp-modal-meta');
    const ospModalGuide = document.getElementById('osp-modal-guide');
    const ospModalDemoBtn = document.getElementById('osp-modal-demo-btn');
    const ospModalDownloadBtn = document.getElementById('osp-modal-download-btn');
    const ospCopyGuideBtn = document.getElementById('osp-copy-guide-btn');
    const guideTriggers = document.querySelectorAll('.osp-guide-trigger');

    let currentGuideText = '';

    guideTriggers.forEach(btn => {
        btn.addEventListener('click', function() {
            const dataRaw = this.getAttribute('data-setup');
            if (!dataRaw) return;
            try {
                const data = JSON.parse(dataRaw);
                ospModalTitle.textContent = data.title || 'Project Setup Guide';
                ospModalMeta.textContent = (data.version || 'v1.0') + ' • ' + (data.tech || '');
                currentGuideText = data.guide || 'No instructions provided.';
                ospModalGuide.textContent = currentGuideText;

                // Handle Demo button
                if (data.demo && data.demo !== '#') {
                    ospModalDemoBtn.href = data.demo;
                    ospModalDemoBtn.style.display = 'inline-block';
                } else {
                    ospModalDemoBtn.style.display = 'none';
                }

                // Handle Download button
                ospModalDownloadBtn.href = data.download || '#';

                // Show modal
                ospModal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            } catch (e) {
                console.error("Error parsing setup guide JSON", e);
            }
        });
    });

    function closeModal() {
        if (ospModal) {
            ospModal.style.display = 'none';
            document.body.style.overflow = '';
        }
    }

    if (ospModalCloseBtn) {
        ospModalCloseBtn.addEventListener('click', closeModal);
    }

    if (ospModal) {
        ospModal.addEventListener('click', function(e) {
            if (e.target === ospModal) {
                closeModal();
            }
        });
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && ospModal && ospModal.style.display === 'flex') {
            closeModal();
        }
    });

    if (ospCopyGuideBtn) {
        ospCopyGuideBtn.addEventListener('click', function() {
            if (!currentGuideText) return;
            navigator.clipboard.writeText(currentGuideText).then(() => {
                const originalHtml = ospCopyGuideBtn.innerHTML;
                ospCopyGuideBtn.innerHTML = '<i class="fas fa-check" style="color: #10B981;"></i> Copied!';
                setTimeout(() => {
                    ospCopyGuideBtn.innerHTML = originalHtml;
                }, 2000);
            }).catch(err => {
                alert('Copied instructions to clipboard!');
            });
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>
