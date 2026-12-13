<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1><?php echo htmlspecialchars($global_settings['hero_title'] ?? 'Transform Your Business Into A Powerful Digital Brand'); ?>
        </h1>
        <p><?php echo htmlspecialchars($global_settings['hero_subtitle'] ?? 'Premium web design, development, and digital marketing services to help your brand stand out and convert leads into loyal customers.'); ?>
        </p>
        <div class="hero-btns">
            <a href="<?php echo htmlspecialchars($global_settings['hero_cta_link'] ?? '#contact'); ?>"
                class="btn"><?php echo htmlspecialchars($global_settings['hero_cta_text'] ?? 'Start Project'); ?></a>
            <a href="services.php" class="btn btn-outline">Explore Services</a>
        </div>

        <div class="stats-container">
            <div class="stat-item">
                <h3><span class="counter"
                        data-target="<?php echo htmlspecialchars($global_settings['stat_1_number'] ?? '500'); ?>">0</span>+
                </h3>
                <p><?php echo htmlspecialchars($global_settings['stat_1_text'] ?? 'Projects Delivered'); ?></p>
            </div>
            <div class="stat-item">
                <h3><span class="counter"
                        data-target="<?php echo htmlspecialchars($global_settings['stat_2_number'] ?? '200'); ?>">0</span>+
                </h3>
                <p><?php echo htmlspecialchars($global_settings['stat_2_text'] ?? 'Happy Clients'); ?></p>
            </div>
            <div class="stat-item">
                <h3><span class="counter"
                        data-target="<?php echo htmlspecialchars($global_settings['stat_3_number'] ?? '5'); ?>">0</span>+
                </h3>
                <p><?php echo htmlspecialchars($global_settings['stat_3_text'] ?? 'Years Experience'); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Services Preview Section -->
<section id="services" class="section reveal">
    <div class="container">
        <h2 class="section-title">Our <span>Premium Services</span></h2>
        <div class="services-grid">
            <?php
            $services = $conn->query("SELECT * FROM services ORDER BY id DESC LIMIT 3");
            if ($services && $services->num_rows > 0):
                while ($srv = $services->fetch_assoc()):
                    $icon_class = !empty($srv['icon']) ? trim($srv['icon']) : '';
                    if (empty($icon_class)) {
                        $t = strtolower($srv['title']);
                        if (strpos($t, 'web') !== false || strpos($t, 'code') !== false || strpos($t, 'site') !== false) {
                            $icon_class = 'fas fa-laptop-code';
                        } elseif (strpos($t, 'app') !== false || strpos($t, 'mobile') !== false) {
                            $icon_class = 'fas fa-mobile-alt';
                        } elseif (strpos($t, 'design') !== false || strpos($t, 'ui') !== false || strpos($t, 'brand') !== false) {
                            $icon_class = 'fas fa-palette';
                        } elseif (strpos($t, 'seo') !== false || strpos($t, 'growth') !== false || strpos($t, 'market') !== false) {
                            $icon_class = 'fas fa-chart-line';
                        } elseif (strpos($t, 'video') !== false) {
                            $icon_class = 'fas fa-video';
                        } else {
                            $icon_class = 'fas fa-rocket';
                        }
                    }
                    if (strpos($icon_class, 'fa') === false) {
                        $icon_class = 'fas fa-' . $icon_class;
                    }
                    ?>
                    <div class="service-card" style="display: flex; flex-direction: column;">
                        <?php if (!empty($srv['image'])): ?>
                            <div class="service-card-img-wrap">
                                <img src="<?php echo htmlspecialchars($srv['image']); ?>"
                                    alt="<?php echo htmlspecialchars($srv['title']); ?>" class="service-card-img">
                            </div>
                        <?php else: ?>
                            <i class="<?php echo htmlspecialchars($icon_class); ?> service-icon"></i>
                        <?php endif; ?>
                        <h3><?php echo htmlspecialchars($srv['title']); ?></h3>
                        <p style="flex-grow: 1;"><?php echo htmlspecialchars($srv['short_description']); ?></p>
                        <a href="service-detail.php?slug=<?php echo htmlspecialchars($srv['slug']); ?>" class="learn-more">Learn
                            More <i class="fas fa-arrow-right"></i></a>
                    </div>
                    <?php
                endwhile;
            else:
                echo "<p style='grid-column: 1/-1; text-align: center; color: var(--text-muted);'>More services coming soon!</p>";
            endif;
            ?>
        </div>
        <div style="text-align: center; margin-top: 40px;">
            <a href="services.php" class="btn btn-outline">View All Services</a>
        </div>
    </div>
</section>

<!-- Portfolio Preview Section -->
<section class="section reveal"
    style="position: relative; background: radial-gradient(circle at center, rgba(var(--accent-rgb), 0.05), transparent 70%);">
    <div class="container">
        <h2 class="section-title">Latest <span>Projects</span></h2>
        <div class="services-grid">
            <?php
            $projects = $conn->query("SELECT * FROM portfolio ORDER BY id DESC LIMIT 3");
            if ($projects && $projects->num_rows > 0):
                while ($proj = $projects->fetch_assoc()):
                    $img = empty($proj['image_url']) ? (!empty($proj['banner_url']) ? $proj['banner_url'] : 'https://placehold.co/600x400/1e293b/ffffff?text=Project+Image') : $proj['image_url'];
                    $has_live = !empty($proj['link']) && $proj['link'] !== '#';
                    $has_gh = !empty($proj['github_link']) && $proj['github_link'] !== '#';
                    $tech_tags = !empty($proj['tech_stack']) ? array_filter(array_map('trim', explode(',', $proj['tech_stack']))) : [];
                    ?>
                    <div class="portfolio-card reveal-scale" style="display: flex; flex-direction: column;">
                        <div class="portfolio-img-wrapper">
                            <div class="portfolio-img"
                                style="background-image: url('<?php echo htmlspecialchars($img); ?>'); height: 230px;"></div>
                        </div>
                        <div class="portfolio-content" style="display: flex; flex-direction: column; flex-grow: 1;">
                            <div
                                style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                                <span class="portfolio-category"><?php echo htmlspecialchars($proj['category']); ?></span>
                                <?php if (!empty($proj['client'])): ?>
                                    <span
                                        style="font-size: 0.78rem; color: var(--text-muted);"><?php echo htmlspecialchars($proj['client']); ?></span>
                                <?php endif; ?>
                            </div>
                            <h3 class="portfolio-title" style="margin-bottom: 8px;"><a
                                    href="portfolio-detail.php?id=<?php echo $proj['id']; ?>"
                                    style="color: inherit; text-decoration: none;"><?php echo htmlspecialchars($proj['title']); ?></a>
                            </h3>

                            <?php if (!empty($tech_tags)): ?>
                                <div style="display: flex; flex-wrap: wrap; gap: 4px; margin-bottom: 12px;">
                                    <?php foreach (array_slice($tech_tags, 0, 3) as $tt): ?>
                                        <span
                                            style="font-size: 0.72rem; padding: 2px 7px; border-radius: 4px; background: rgba(var(--accent-rgb), 0.08); color: var(--accent); font-weight: 600;"><?php echo htmlspecialchars($tt); ?></span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <div
                                style="display: flex; justify-content: space-between; align-items: center; margin-top: auto; padding-top: 10px; border-top: 1px solid var(--glass-border);">
                                <a href="portfolio-detail.php?id=<?php echo $proj['id']; ?>" class="learn-more">View Project <i
                                        class="fas fa-arrow-right"></i></a>
                                <div style="display: flex; gap: 8px;">
                                    <?php if ($has_live): ?>
                                        <a href="<?php echo htmlspecialchars($proj['link']); ?>" target="_blank"
                                            style="color: #10b981; font-size: 0.85rem;" title="Live Demo"><i
                                                class="fas fa-external-link-alt"></i></a>
                                    <?php endif; ?>
                                    <?php if ($has_gh): ?>
                                        <a href="<?php echo htmlspecialchars($proj['github_link']); ?>" target="_blank"
                                            style="color: var(--text-main); font-size: 0.85rem;" title="GitHub Repo"><i
                                                class="fab fa-github"></i></a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                endwhile;
            else:
                echo "<p style='grid-column: 1/-1; text-align: center; color: var(--text-muted);'>Check back soon for amazing projects.</p>";
            endif;
            ?>
        </div>
        <div style="text-align: center; margin-top: 40px;">
            <a href="portfolio.php" class="btn btn-outline">View Full Portfolio</a>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section style="padding: 80px 0;" class="reveal">
    <div class="container" style="text-align: center;">
        <h2 class="section-title">Why <span>Choose Us?</span></h2>
        <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 2rem;">
            <div class="glass-card"><i class="fas fa-bolt"></i> Fast Delivery</div>
            <div class="glass-card"><i class="fas fa-gem"></i> Premium Quality</div>
            <div class="glass-card"><i class="fas fa-search"></i> SEO Optimized</div>
            <div class="glass-card"><i class="fas fa-mobile"></i> Mobile Responsive</div>
            <div class="glass-card"><i class="fas fa-headset"></i> 24/7 Support</div>
        </div>
    </div>
</section>

<!-- Technologies We Cover Section -->
<section class="tech-section">
    <!-- Circular Overlapping Customer Avatars as per user's request (Image 2) -->
    <div class="avatar-group-container">
        <div class="avatar-showcase">
            <div class="avatar-label">Trusted by Developers</div>
            <div class="avatar-group">
                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&h=100&fit=crop&crop=faces"
                    class="avatar-img" alt="Client Partner">
                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop&crop=faces"
                    class="avatar-img" alt="Client Partner">
                <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop&crop=faces"
                    class="avatar-img" alt="Client Partner">
                <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100&h=100&fit=crop&crop=faces"
                    class="avatar-img" alt="Client Partner">
                <img src="https://images.unsplash.com/photo-1522075469751-3a6694fb2f61?w=100&h=100&fit=crop&crop=faces"
                    class="avatar-img" alt="Client Partner">
                <div class="avatar-badge">+1k</div>
            </div>
        </div>
    </div>

    <div style="text-align: center; margin-bottom: 3.5rem;">
        <h2
            style="text-transform: uppercase; font-size: 1.25rem; font-weight: 700; letter-spacing: 5px; color: var(--text-main); font-family: var(--font-heading); margin-bottom: 0;">
            Technologies We Cover</h2>
    </div>

    <?php
    // Row 1 technologies: Mobile App Dev, Cloud/Platform, OS & Systems
    $row1_techs = [
        ['name' => 'Apple iOS', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/apple/apple-original.svg'],
        ['name' => 'Android', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/android/android-original.svg'],
        ['name' => 'Flutter', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/flutter/flutter-original.svg'],
        ['name' => 'React Native', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/react/react-original.svg'],
        ['name' => 'Kotlin', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/kotlin/kotlin-original.svg'],
        ['name' => 'Swift', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/swift/swift-original.svg'],
        ['name' => 'Dart', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/dart/dart-original.svg'],
        ['name' => 'Java', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/java/java-original.svg'],
        ['name' => 'Ionic', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/ionic/ionic-original.svg'],
        ['name' => 'Firebase', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/firebase/firebase-original.svg'],
        ['name' => 'AWS', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/amazonwebservices/amazonwebservices-original-wordmark.svg'],
        ['name' => 'Google Cloud', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/googlecloud/googlecloud-original.svg'],
        ['name' => 'Google', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/google/google-original.svg'],
        ['name' => 'Linux', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/linux/linux-original.svg'],
        ['name' => 'Windows', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/windows8/windows8-original.svg'],
        ['name' => 'Chrome', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/chrome/chrome-original.svg'],
        ['name' => 'Xcode', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/xcode/xcode-original.svg'],
        ['name' => 'Unity', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/unity/unity-original.svg'],
    ];

    // Row 2 technologies: Web Frontend, Backend, Databases, CMS, E-commerce, Payments & Creative/AI tools
    $row2_techs = [
        ['name' => 'HTML5', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/html5/html5-original.svg'],
        ['name' => 'CSS3', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/css3/css3-original.svg'],
        ['name' => 'JavaScript', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/javascript/javascript-original.svg'],
        ['name' => 'TypeScript', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/typescript/typescript-original.svg'],
        ['name' => 'React.js', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/react/react-original.svg'],
        ['name' => 'Next.js', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/nextjs/nextjs-original.svg'],
        ['name' => 'Vue.js', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/vuejs/vuejs-original.svg'],
        ['name' => 'Angular', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/angular/angular-original.svg'],
        ['name' => 'Tailwind CSS', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/tailwindcss/tailwindcss-original.svg'],
        ['name' => 'Node.js', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/nodejs/nodejs-original.svg'],
        ['name' => 'PHP', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/php/php-original.svg'],
        ['name' => 'Laravel', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/laravel/laravel-original.svg'],
        ['name' => 'MySQL', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/mysql/mysql-original.svg'],
        ['name' => 'MongoDB', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/mongodb/mongodb-original.svg'],
        ['name' => 'PostgreSQL', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/postgresql/postgresql-original.svg'],
        ['name' => 'WordPress', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/wordpress/wordpress-original.svg'],
        ['name' => 'Shopify', 'logo' => 'https://www.vectorlogo.zone/logos/shopify/shopify-icon.svg'],
        ['name' => 'Stripe', 'logo' => 'https://www.vectorlogo.zone/logos/stripe/stripe-icon.svg'],
        ['name' => 'Figma', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/figma/figma-original.svg'],
        ['name' => 'Python AI', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/python/python-original.svg'],
        ['name' => 'TensorFlow', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/tensorflow/tensorflow-original.svg'],
        ['name' => 'PyTorch', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/pytorch/pytorch-original.svg'],
        ['name' => 'OpenCV', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/opencv/opencv-original.svg'],
        ['name' => 'Photoshop', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/photoshop/photoshop-original.svg'],
        ['name' => 'Premiere', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/premierepro/premierepro-original.svg'],
        ['name' => 'After Effects', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/aftereffects/aftereffects-original.svg'],
    ];
    ?>

    <!-- Top sliding track (Right to Left) -->
    <div class="marquee-wrapper">
        <div class="marquee-track marquee-left">
            <?php
            // Render original list + duplicates (rendered 3 times for completely seamless looping)
            for ($k = 0; $k < 3; $k++):
                foreach ($row1_techs as $tech):
                    ?>
                    <div class="tech-logo-card">
                        <div class="tech-logo-circle">
                            <img src="<?php echo htmlspecialchars($tech['logo']); ?>"
                                alt="<?php echo htmlspecialchars($tech['name']); ?>" loading="lazy">
                        </div>
                        <span class="tech-logo-label"><?php echo htmlspecialchars($tech['name']); ?></span>
                    </div>
                    <?php
                endforeach;
            endfor;
            ?>
        </div>
    </div>

    <!-- Bottom sliding track (Left to Right) -->
    <div class="marquee-wrapper" style="margin-top: 2rem;">
        <div class="marquee-track marquee-right">
            <?php
            // Render original list + duplicates (rendered 3 times for completely seamless looping)
            for ($k = 0; $k < 3; $k++):
                foreach ($row2_techs as $tech):
                    ?>
                    <div class="tech-logo-card">
                        <div class="tech-logo-circle">
                            <img src="<?php echo htmlspecialchars($tech['logo']); ?>"
                                alt="<?php echo htmlspecialchars($tech['name']); ?>" loading="lazy">
                        </div>
                        <span class="tech-logo-label"><?php echo htmlspecialchars($tech['name']); ?></span>
                    </div>
                    <?php
                endforeach;
            endfor;
            ?>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="section reveal" style="background-color: var(--bg-secondary);">
    <div class="container">
        <h2 class="section-title">Client <span>Testimonials</span></h2>
        <div class="services-grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));">
            <?php
            $testimonials = $conn->query("SELECT * FROM testimonials WHERE is_active = 1 ORDER BY created_at DESC LIMIT 3");
            if ($testimonials && $testimonials->num_rows > 0):
                while ($test = $testimonials->fetch_assoc()):
                    ?>
                    <div class="testimonial-card">
                        <div class="testimonial-stars">
                            <?php for ($i = 0; $i < $test['rating']; $i++)
                                echo '<i class="fas fa-star"></i>'; ?>
                        </div>
                        <p class="testimonial-text">"<?php echo htmlspecialchars($test['review_text']); ?>"</p>
                        <div class="testimonial-author">
                            <?php $t_img = empty($test['image_url']) ? 'assets/images/user-default.png' : $test['image_url']; ?>
                            <img src="<?php echo htmlspecialchars($t_img); ?>" class="testimonial-avatar">
                            <div class="testimonial-info">
                                <strong><?php echo htmlspecialchars($test['client_name']); ?></strong>
                                <span><?php echo htmlspecialchars($test['company']); ?></span>
                            </div>
                        </div>
                    </div>
                    <?php
                endwhile;
            else:
                echo "<p style='grid-column: 1/-1; text-align: center; color: var(--text-muted);'>No testimonials available yet.</p>";
            endif;
            ?>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="section reveal">
    <div class="container">
        <div class="faq-header-wrap">
            <span class="faq-badge"><i class="fas fa-comments"></i> Got Questions?</span>
            <h2 class="section-title" style="margin-bottom: 0.75rem;">Frequently Asked <span>Questions</span></h2>
            <p style="color: var(--text-muted); font-size: 1.02rem; margin: 0;">Clear answers to common questions about
                our process, pricing, and support.</p>
        </div>
        <div style="max-width: 840px; margin: 0 auto;">
            <?php
            $faqs = $conn->query("SELECT * FROM faqs WHERE is_active = 1 ORDER BY display_order ASC LIMIT 5");
            if ($faqs && $faqs->num_rows > 0):
                $faqIdx = 0;
                while ($faq = $faqs->fetch_assoc()):
                    $faqIdx++;
                    $isFirst = ($faqIdx === 1);
            ?>
            <div class="faq-card <?php echo $isFirst ? 'active' : ''; ?>">
                <div class="faq-question">
                    <div class="faq-q-left">
                        <span class="faq-num-badge"><?php echo str_pad((string)$faqIdx, 2, '0', STR_PAD_LEFT); ?></span>
                        <span><?php echo htmlspecialchars($faq['question']); ?></span>
                    </div>
                    <span class="faq-toggle-circle">
                        <i class="fas fa-chevron-down faq-icon"></i>
                    </span>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        <div class="faq-answer-content">
                            <?php echo htmlspecialchars($faq['answer']); ?>
                        </div>
                    </div>
                </div>
            </div>
                    <?php
                endwhile;
            else:
                echo "<p style='text-align: center; color: var(--text-muted);'>No FAQs available yet.</p>";
            endif;
            ?>
                </div>
            </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const faqQuestions = document.querySelectorAll('.faq-question');
        faqQuestions.forEach(question => {
            question.addEventListener('click', () => {
                const card = question.closest('.faq-card');
                const isActive = card.classList.contains('active');
                document.querySelectorAll('.faq-card').forEach(otherCard => {
                    otherCard.classList.remove('active');
                });
                if (!isActive) {
                    card.classList.add('active');
                }
            });
        });
    });
</script>

<!-- Contact Form Section -->
<section id="contact" class="section reveal" style="background-color: var(--bg-secondary);">
    <div class="container">
        <div class="contact-card">
            <h2 style="text-align: center; margin-bottom: 2rem;">Get Your <span style="color: var(--accent);">Free
                    Quote</span></h2>

            <?php
            if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_lead'])) {
                $name = $conn->real_escape_string($_POST['name']);
                $email = $conn->real_escape_string($_POST['email']);
                $phone = $conn->real_escape_string($_POST['phone']);
                $service = $conn->real_escape_string($_POST['service']);
                $budget = $conn->real_escape_string($_POST['budget']);
                $message = $conn->real_escape_string($_POST['message']);

                $sql = "INSERT INTO leads (name, email, phone, service, budget, message) VALUES ('$name', '$email', '$phone', '$service', '$budget', '$message')";

                if ($conn->query($sql) === TRUE) {
                    echo '<div style="background: var(--success); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">Thank you! Your inquiry has been submitted successfully.</div>';
                } else {
                    echo '<div style="background: #ef4444; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">Error: Could not submit your request.</div>';
                }
            }
            ?>

            <form action="index.php#contact" method="POST">
                <div class="form-group">
                    <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" class="form-control" placeholder="Email Address" required>
                </div>
                <div class="form-group">
                    <input type="text" name="phone" class="form-control" placeholder="Phone Number" required>
                </div>
                <div class="form-group">
                    <select name="service" class="form-control" required
                        style="appearance: none; color: var(--text-muted);">
                        <option value="">Select Service Type</option>
                        <?php
                        $srv_list = $conn->query("SELECT title FROM services ORDER BY title ASC");
                        if ($srv_list) {
                            while ($s = $srv_list->fetch_assoc()) {
                                echo '<option value="' . htmlspecialchars($s['title']) . '">' . htmlspecialchars($s['title']) . '</option>';
                            }
                        }
                        ?>
                        <option value="Other">Other / Custom</option>
                    </select>
                </div>
                <div class="form-group">
                    <select name="budget" class="form-control" required
                        style="appearance: none; color: var(--text-muted);">
                        <option value="">Select Budget</option>
                        <option value="Under ₹10,000">Under ₹10,000</option>
                        <option value="₹10,000 - ₹30,000">₹10,000 - ₹30,000</option>
                        <option value="₹30,000 - ₹1,00,000">₹30,000 - ₹1,00,000</option>
                        <option value="₹1,00,000 - ₹5,00,000">₹1,00,000 - ₹5,00,000</option>
                        <option value="₹5,00,000+">₹5,00,000+</option>
                    </select>
                </div>
                <div class="form-group">
                    <textarea name="message" class="form-control" rows="4"
                        placeholder="Briefly describe your project..." required></textarea>
                </div>
                <button type="submit" name="submit_lead" class="btn" style="width: 100%;">Submit Inquiry</button>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>