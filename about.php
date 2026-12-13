<?php include 'includes/header.php'; ?>

<!-- Glowing Aurora background blobs -->
<div class="aurora-blob aurora-1"></div>
<div class="aurora-blob aurora-2"></div>

<!-- Page Hero Section -->
<section style="padding: 180px 0 100px; position: relative; overflow: hidden; background: linear-gradient(180deg, rgba(var(--accent-rgb), 0.08) 0%, transparent 100%); text-align: center;">
    <!-- Glowing background aura -->
    <div style="position: absolute; top: -10%; left: 50%; transform: translateX(-50%); width: 600px; height: 300px; background: radial-gradient(circle, rgba(var(--accent-rgb), 0.12) 0%, transparent 70%); filter: blur(50px); pointer-events: none; z-index: -1;"></div>
    
    <div class="container" style="position: relative; z-index: 2;">
        <span style="background: rgba(var(--accent-rgb), 0.08); color: var(--accent); border: 1px solid rgba(var(--accent-rgb), 0.15); padding: 8px 18px; border-radius: 30px; font-size: 0.85rem; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; display: inline-block; margin-bottom: 1.5rem; box-shadow: 0 4px 15px rgba(var(--accent-rgb), 0.04);">
            Our Journey
        </span>
        <h1 style="font-size: 4rem; font-weight: 800; line-height: 1.15; margin-bottom: 1.5rem; letter-spacing: -1px; background: linear-gradient(135deg, var(--text-main) 40%, var(--accent)); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent;">
            Discover Who We Are
        </h1>
        <p style="color: var(--text-muted); max-width: 650px; margin: 0 auto; font-size: 1.25rem; line-height: 1.6;">
            A premier creative force and technology partner, transforming bold ideas into high-performance digital realities since day one.
        </p>
    </div>
</section>

<!-- Company Introduction & Mission Section -->
<section class="section" style="padding-top: 50px;">
    <div class="container">
        <div style="display: flex; flex-wrap: wrap; gap: 4rem; align-items: center;">
            <!-- Left Side: Headline & Narrative -->
            <div style="flex: 1.2; min-width: 320px;">
                <span style="color: var(--accent); font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; font-size: 0.9rem; display: block; margin-bottom: 10px;">Our Narrative</span>
                <h2 style="font-size: 2.85rem; font-weight: 800; line-height: 1.2; margin-bottom: 1.5rem; color: var(--text-main);">
                    <?php echo htmlspecialchars($global_settings['about_headline'] ?? 'Who We Are'); ?>
                </h2>
                <div style="color: var(--text-muted); margin-bottom: 2.5rem; line-height: 1.8; font-size: 1.1rem; white-space: pre-wrap;"><?php echo htmlspecialchars($global_settings['about_story'] ?? 'Aapna Dezyn is a premium digital marketing and web development agency committed to helping businesses thrive in the digital age.'); ?></div>
                <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                    <a href="contact.php" class="btn" style="padding: 0.9rem 2rem; font-size: 1.05rem;">Work With Us <i class="fas fa-arrow-right" style="margin-left: 10px; font-size: 0.9rem;"></i></a>
                    <a href="portfolio.php" class="btn btn-outline" style="padding: 0.9rem 2rem; font-size: 1.05rem;">Explore Projects</a>
                </div>
            </div>
            
            <!-- Right Side: Beautiful 3D Offset Card Stacking -->
            <div style="flex: 1; min-width: 320px; position: relative;">
                <div style="position: relative; padding: 20px;">
                    <!-- Glowing blob behind -->
                    <div style="position: absolute; top: 10%; right: 10%; width: 250px; height: 250px; background: rgba(var(--accent-rgb), 0.15); border-radius: 50%; filter: blur(60px); z-index: -1;"></div>
                    
                    <!-- Main Mission Card -->
                    <div style="background: var(--glass-bg); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); padding: 40px; border-radius: 24px; border: 1px solid var(--glass-border); box-shadow: 0 20px 40px rgba(0,0,0,0.05); position: relative; z-index: 2; margin-bottom: 30px; transition: transform 0.3s ease;" class="feature-card">
                        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 1.5rem;">
                            <div style="width: 48px; height: 48px; background: rgba(var(--accent-rgb), 0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-bullseye" style="font-size: 1.25rem; color: var(--accent);"></i>
                            </div>
                            <h3 style="margin: 0; font-size: 1.5rem; font-weight: 700; color: var(--text-main);">Our Mission</h3>
                        </div>
                        <p style="color: var(--text-muted); line-height: 1.7; margin: 0; font-size: 1.05rem;"><?php echo htmlspecialchars($global_settings['about_mission'] ?? 'To empower brands with cutting-edge digital solutions that create lasting impacts and drive sustainable business growth.'); ?></p>
                    </div>
                    
                    <!-- Trust Card Staggered Below -->
                    <div style="background: linear-gradient(135deg, rgba(var(--accent-rgb), 0.06) 0%, transparent 100%); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); padding: 25px 35px; border-radius: 24px; border: 1px solid rgba(var(--accent-rgb), 0.08); box-shadow: 0 10px 30px rgba(0,0,0,0.02); display: flex; align-items: center; gap: 20px; margin-left: 30px; transition: transform 0.3s ease;" class="feature-card">
                        <div style="width: 42px; height: 42px; background: rgba(var(--accent-rgb), 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i class="fas fa-shield-alt" style="font-size: 1.15rem; color: var(--accent);"></i>
                        </div>
                        <div>
                            <h4 style="margin: 0 0 4px; font-size: 1.15rem; font-weight: 700; color: var(--text-main);">Guaranteed Trust</h4>
                            <p style="color: var(--text-muted); margin: 0; font-size: 0.9rem; line-height: 1.4;">ISO 9001:2015 certified workflows and premium execution standards.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Core Pillars & Values Section -->
<section class="section" style="padding: 100px 0; position: relative;">
    <div class="container" style="position: relative; z-index: 2;">
        <div style="text-align: center; margin-bottom: 5rem;">
            <span style="background: rgba(var(--accent-rgb), 0.08); color: var(--accent); border: 1px solid rgba(var(--accent-rgb), 0.15); padding: 8px 18px; border-radius: 30px; font-size: 0.85rem; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; display: inline-block; margin-bottom: 1rem; box-shadow: 0 4px 15px rgba(var(--accent-rgb), 0.04);">
                Our Philosophy
            </span>
            <h2 style="font-size: 3rem; font-weight: 800; color: var(--text-main); line-height: 1.2; margin-bottom: 1rem;">
                The Pillars of Our <span style="color: var(--accent);">Excellence</span>
            </h2>
            <p style="color: var(--text-muted); max-width: 600px; margin: 0 auto; font-size: 1.15rem; line-height: 1.6;">
                Every project we undertake is driven by a deep commitment to our foundational values.
            </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
            <!-- Pillar 1 -->
            <div class="value-card">
                <div class="value-icon">
                    <i class="fas fa-lightbulb" style="font-size: 1.4rem; color: var(--accent); transition: color 0.3s ease;"></i>
                </div>
                <h3 style="font-size: 1.35rem; font-weight: 700; color: var(--text-main); margin-bottom: 0.8rem;">Infinite Innovation</h3>
                <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.6; margin: 0;">
                    We constantly push conventional boundaries to develop and deploy elegant, future-proof digital architectures.
                </p>
            </div>

            <!-- Pillar 2 -->
            <div class="value-card">
                <div class="value-icon">
                    <i class="fas fa-handshake" style="font-size: 1.4rem; color: var(--accent); transition: color 0.3s ease;"></i>
                </div>
                <h3 style="font-size: 1.35rem; font-weight: 700; color: var(--text-main); margin-bottom: 0.8rem;">Unwavering Integrity</h3>
                <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.6; margin: 0;">
                    Complete transparency and dedicated collaborative focus define every phase of our client relationships.
                </p>
            </div>

            <!-- Pillar 3 -->
            <div class="value-card">
                <div class="value-icon">
                    <i class="fas fa-crosshairs" style="font-size: 1.4rem; color: var(--accent); transition: color 0.3s ease;"></i>
                </div>
                <h3 style="font-size: 1.35rem; font-weight: 700; color: var(--text-main); margin-bottom: 0.8rem;">Absolute Precision</h3>
                <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.6; margin: 0;">
                    Fine-tuning every pixel, optimizing every database query, and polishing transitions to achieve flawless runtime speed.
                </p>
            </div>

            <!-- Pillar 4 -->
            <div class="value-card">
                <div class="value-icon">
                    <i class="fas fa-users" style="font-size: 1.4rem; color: var(--accent); transition: color 0.3s ease;"></i>
                </div>
                <h3 style="font-size: 1.35rem; font-weight: 700; color: var(--text-main); margin-bottom: 0.8rem;">Human-Centric</h3>
                <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.6; margin: 0;">
                    Designing meaningful relationships and interfaces that deeply engage audiences and inspire authentic loyalty.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Beautiful Dashboard Statistics Widget Grid -->
<section style="padding: 100px 0; position: relative; overflow: hidden; background: radial-gradient(circle at bottom right, rgba(var(--accent-rgb), 0.06), transparent 60%);">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 2rem;">
            <!-- Stat 1 -->
            <div style="background: var(--glass-bg); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border: 1px solid var(--glass-border); padding: 40px 30px; border-radius: 24px; text-align: center; box-shadow: 0 4px 30px rgba(0,0,0,0.02); transition: all 0.3s ease;" class="stat-card">
                <div style="width: 60px; height: 60px; background: rgba(var(--accent-rgb), 0.08); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                    <i class="fas fa-briefcase" style="font-size: 1.5rem; color: var(--accent);"></i>
                </div>
                <h3 style="font-size: 3.25rem; font-weight: 800; background: linear-gradient(135deg, var(--text-main) 30%, var(--accent)); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 0.5rem; line-height: 1.2;">
                    <span class="counter" data-target="<?php echo htmlspecialchars($global_settings['stat_1_number'] ?? '500'); ?>">0</span>+
                </h3>
                <p style="color: var(--text-muted); font-size: 0.95rem; font-weight: 600; text-transform: uppercase; letter-spacing: 1.5px; margin: 0;">
                    <?php echo htmlspecialchars($global_settings['stat_1_text'] ?? 'Projects Delivered'); ?>
                </p>
            </div>
            
            <!-- Stat 2 -->
            <div style="background: var(--glass-bg); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border: 1px solid var(--glass-border); padding: 40px 30px; border-radius: 24px; text-align: center; box-shadow: 0 4px 30px rgba(0,0,0,0.02); transition: all 0.3s ease;" class="stat-card">
                <div style="width: 60px; height: 60px; background: rgba(var(--accent-rgb), 0.08); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                    <i class="fas fa-smile" style="font-size: 1.5rem; color: var(--accent);"></i>
                </div>
                <h3 style="font-size: 3.25rem; font-weight: 800; background: linear-gradient(135deg, var(--text-main) 30%, var(--accent)); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 0.5rem; line-height: 1.2;">
                    <span class="counter" data-target="<?php echo htmlspecialchars($global_settings['stat_2_number'] ?? '200'); ?>">0</span>+
                </h3>
                <p style="color: var(--text-muted); font-size: 0.95rem; font-weight: 600; text-transform: uppercase; letter-spacing: 1.5px; margin: 0;">
                    <?php echo htmlspecialchars($global_settings['stat_2_text'] ?? 'Happy Clients'); ?>
                </p>
            </div>
            
            <!-- Stat 3 -->
            <div style="background: var(--glass-bg); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border: 1px solid var(--glass-border); padding: 40px 30px; border-radius: 24px; text-align: center; box-shadow: 0 4px 30px rgba(0,0,0,0.02); transition: all 0.3s ease;" class="stat-card">
                <div style="width: 60px; height: 60px; background: rgba(var(--accent-rgb), 0.08); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                    <i class="fas fa-history" style="font-size: 1.5rem; color: var(--accent);"></i>
                </div>
                <h3 style="font-size: 3.25rem; font-weight: 800; background: linear-gradient(135deg, var(--text-main) 30%, var(--accent)); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 0.5rem; line-height: 1.2;">
                    <span class="counter" data-target="<?php echo htmlspecialchars($global_settings['stat_3_number'] ?? '5'); ?>">0</span>+
                </h3>
                <p style="color: var(--text-muted); font-size: 0.95rem; font-weight: 600; text-transform: uppercase; letter-spacing: 1.5px; margin: 0;">
                    <?php echo htmlspecialchars($global_settings['stat_3_text'] ?? 'Years Active'); ?>
                </p>
            </div>
            
            <!-- Stat 4 -->
            <div style="background: var(--glass-bg); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border: 1px solid var(--glass-border); padding: 40px 30px; border-radius: 24px; text-align: center; box-shadow: 0 4px 30px rgba(0,0,0,0.02); transition: all 0.3s ease;" class="stat-card">
                <div style="width: 60px; height: 60px; background: rgba(var(--accent-rgb), 0.08); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                    <i class="fas fa-award" style="font-size: 1.5rem; color: var(--accent);"></i>
                </div>
                <h3 style="font-size: 3.25rem; font-weight: 800; background: linear-gradient(135deg, var(--text-main) 30%, var(--accent)); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 0.5rem; line-height: 1.2;">
                    <span class="counter" data-target="99">0</span>%
                </h3>
                <p style="color: var(--text-muted); font-size: 0.95rem; font-weight: 600; text-transform: uppercase; letter-spacing: 1.5px; margin: 0;">
                    Client Retention
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Journey Timeline Section -->
<section class="section" style="padding: 100px 0; background: linear-gradient(180deg, transparent 0%, rgba(var(--accent-rgb), 0.04) 50%, transparent 100%); position: relative; overflow: hidden;">
    <!-- Starlight mesh inside section -->
    <div style="position: absolute; width: 300px; height: 300px; background: rgba(var(--accent-rgb), 0.05); border-radius: 50%; filter: blur(50px); top: 30%; left: -10%; pointer-events: none; z-index: 0;"></div>
    
    <div class="container" style="position: relative; z-index: 2;">
        <div style="text-align: center; margin-bottom: 5rem;">
            <span style="background: rgba(var(--accent-rgb), 0.08); color: var(--accent); border: 1px solid rgba(var(--accent-rgb), 0.15); padding: 8px 18px; border-radius: 30px; font-size: 0.85rem; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; display: inline-block; margin-bottom: 1rem; box-shadow: 0 4px 15px rgba(var(--accent-rgb), 0.04);">
                Our Progress
            </span>
            <h2 style="font-size: 3rem; font-weight: 800; color: var(--text-main); line-height: 1.2; margin-bottom: 1rem;">
                Evolution of <span style="color: var(--accent);">Success</span>
            </h2>
            <p style="color: var(--text-muted); max-width: 600px; margin: 0 auto; font-size: 1.15rem; line-height: 1.6;">
                Tracing our history from a dynamic creative agency to a global tech powerhouse.
            </p>
        </div>

        <div class="timeline-container">
            <div class="timeline-line"></div>

            <!-- Milestone 1 -->
            <div class="timeline-item">
                <div class="timeline-badge">2021</div>
                <div class="timeline-content">
                    <span style="color: var(--accent); font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1.5px; display: block; margin-bottom: 0.5rem;">Inception & Vision</span>
                    <h3 style="font-size: 1.4rem; font-weight: 700; color: var(--text-main); margin-bottom: 0.8rem;">Launching the Craft</h3>
                    <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.6; margin: 0;">
                        Aapna Dezyn was established with a singular focus: delivering superior user interfaces and high-performance digital products for local startups and small brands.
                    </p>
                </div>
            </div>

            <!-- Milestone 2 -->
            <div class="timeline-item">
                <div class="timeline-badge">2023</div>
                <div class="timeline-content">
                    <span style="color: var(--accent); font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1.5px; display: block; margin-bottom: 0.5rem;">Global Scale</span>
                    <h3 style="font-size: 1.4rem; font-weight: 700; color: var(--text-main); margin-bottom: 0.8rem;">Expanding Horizon</h3>
                    <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.6; margin: 0;">
                        We expanded our service catalog, welcoming enterprise partners from multiple countries while scaling code standards and security workflows.
                    </p>
                </div>
            </div>

            <!-- Milestone 3 -->
            <div class="timeline-item">
                <div class="timeline-badge">2026</div>
                <div class="timeline-content">
                    <span style="color: var(--accent); font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1.5px; display: block; margin-bottom: 0.5rem;">The AI Era</span>
                    <h3 style="font-size: 1.4rem; font-weight: 700; color: var(--text-main); margin-bottom: 0.8rem;">Automated & Cognitive</h3>
                    <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.6; margin: 0;">
                        Today, we pioneer advanced agent integrations, high-speed custom CMS layouts, and real-time analytics.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Meet Our Leadership (Team) Section -->
<section class="section" style="padding-bottom: 120px;">
    <div class="container text-center" style="text-align: center;">
        <span style="color: var(--accent); font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; font-size: 0.9rem; display: block; margin-bottom: 10px;">Our Visionaries</span>
        <h2 class="section-title" style="font-size: 3rem; font-weight: 800; margin-bottom: 1rem; color: var(--text-main);">Meet Our <span style="color: var(--accent);">Leadership</span></h2>
        <p style="color: var(--text-muted); margin-bottom: 4rem; max-width: 600px; margin-left: auto; margin-right: auto; font-size: 1.15rem; line-height: 1.6;">Our team of visionary creators, strategists, and technologists is dedicated to your success.</p>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2.5rem;">
            <?php
            $team_res = $conn->query("SELECT * FROM team ORDER BY id ASC");
            if($team_res && $team_res->num_rows > 0):
                while($member = $team_res->fetch_assoc()):
            ?>
            <div style="background: var(--glass-bg); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); padding: 40px 30px; border-radius: 24px; border: 1px solid var(--glass-border); transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1); box-shadow: 0 4px 20px rgba(0,0,0,0.02); position: relative; overflow: hidden;" class="team-card">
                <!-- Decorative card corner glow -->
                <div style="position: absolute; top: 0; right: 0; width: 80px; height: 80px; background: radial-gradient(circle at top right, rgba(var(--accent-rgb), 0.1), transparent 70%); pointer-events: none;"></div>
                
                <!-- Circular Profile Photo -->
                <div style="position: relative; width: 120px; height: 120px; margin: 0 auto 2rem; overflow: hidden; border-radius: 50%; border: 3px solid var(--accent); box-shadow: 0 8px 24px rgba(var(--accent-rgb), 0.2);">
                    <?php if(!empty($member['image'])): ?>
                        <img src="<?php echo htmlspecialchars($member['image']); ?>" alt="<?php echo htmlspecialchars($member['name']); ?>" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease;" class="team-img">
                    <?php else: ?>
                        <div style="width: 100%; height: 100%; background: rgba(var(--accent-rgb), 0.08); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-user" style="font-size: 3rem; color: var(--accent);"></i>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Text info -->
                <h3 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 0.4rem; color: var(--text-main);"><?php echo htmlspecialchars($member['name']); ?></h3>
                <p style="color: var(--accent); font-weight: 600; font-size: 0.95rem; margin-bottom: 2rem; text-transform: uppercase; letter-spacing: 1px;"><?php echo htmlspecialchars($member['role']); ?></p>
                
                <!-- Hover Social Badges -->
                <div style="display: flex; justify-content: center; gap: 15px;" class="team-socials">
                    <a href="#" style="width: 38px; height: 38px; border-radius: 50%; background: rgba(var(--accent-rgb), 0.06); display: flex; align-items: center; justify-content: center; color: var(--accent); border: 1px solid var(--glass-border); transition: all 0.3s ease;" class="social-icon"><i class="fab fa-linkedin-in" style="font-size: 0.95rem;"></i></a>
                    <a href="#" style="width: 38px; height: 38px; border-radius: 50%; background: rgba(var(--accent-rgb), 0.06); display: flex; align-items: center; justify-content: center; color: var(--accent); border: 1px solid var(--glass-border); transition: all 0.3s ease;" class="social-icon"><i class="fab fa-twitter" style="font-size: 0.95rem;"></i></a>
                    <a href="mailto:info@aapnadezyn.com" style="width: 38px; height: 38px; border-radius: 50%; background: rgba(var(--accent-rgb), 0.06); display: flex; align-items: center; justify-content: center; color: var(--accent); border: 1px solid var(--glass-border); transition: all 0.3s ease;" class="social-icon"><i class="far fa-envelope" style="font-size: 0.95rem;"></i></a>
                </div>
            </div>
            <?php 
                endwhile;
            else:
                echo "<p style='grid-column: 1/-1; color: var(--text-muted);'>No team members listed yet.</p>";
            endif;
            ?>
        </div>
    </div>
</section>

<!-- Scoped Custom Styling & Smooth Hover Effects -->
<style>
/* Custom premium keyframe animations for floating auras */
@keyframes meshFloat1 {
    0% { transform: translate(0, 0) scale(1) rotate(0deg); }
    33% { transform: translate(30px, -50px) scale(1.1) rotate(120deg); }
    66% { transform: translate(-20px, 20px) scale(0.95) rotate(240deg); }
    100% { transform: translate(0, 0) scale(1) rotate(360deg); }
}
@keyframes meshFloat2 {
    0% { transform: translate(0, 0) scale(1.1) rotate(360deg); }
    50% { transform: translate(-40px, 40px) scale(0.9) rotate(180deg); }
    100% { transform: translate(0, 0) scale(1.1) rotate(0deg); }
}

.aurora-blob {
    position: fixed;
    border-radius: 50%;
    filter: blur(120px);
    opacity: 0.08;
    pointer-events: none;
    z-index: 0;
}
.aurora-1 {
    top: 10%;
    left: 5%;
    width: 450px;
    height: 450px;
    background: radial-gradient(circle, var(--accent) 0%, transparent 70%);
    animation: meshFloat1 25s infinite alternate ease-in-out;
}
.aurora-2 {
    bottom: 20%;
    right: 5%;
    width: 500px;
    height: 500px;
    background: radial-gradient(circle, rgba(var(--accent-rgb), 0.8) 0%, transparent 70%);
    animation: meshFloat2 30s infinite alternate ease-in-out;
}

/* Core Values Card Styling */
.value-card {
    background: var(--glass-bg);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border: 1px solid var(--glass-border);
    border-radius: 24px;
    padding: 35px 30px;
    text-align: left;
    transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 10px 30px rgba(0,0,0,0.02);
    position: relative;
    overflow: hidden;
}
.value-card::before {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: 24px;
    padding: 1px;
    background: linear-gradient(135deg, rgba(var(--accent-rgb), 0.3), transparent 70%);
    -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor;
    mask-composite: exclude;
    pointer-events: none;
}
.value-card:hover {
    transform: translateY(-8px);
    border-color: rgba(var(--accent-rgb), 0.35) !important;
    box-shadow: 0 20px 40px rgba(var(--accent-rgb), 0.12) !important;
}
.value-icon {
    width: 56px;
    height: 56px;
    background: rgba(var(--accent-rgb), 0.06);
    border: 1px solid rgba(var(--accent-rgb), 0.15);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1.5rem;
    transition: all 0.4s ease;
}
.value-icon i {
    transition: color 0.3s ease;
}
.value-card:hover .value-icon {
    background: var(--accent);
    transform: scale(1.1) rotate(5deg);
    box-shadow: 0 8px 20px rgba(var(--accent-rgb), 0.25);
}
.value-card:hover .value-icon i {
    color: #ffffff !important;
}

/* Timeline Showcase Styling */
.timeline-container {
    position: relative;
    max-width: 1000px;
    margin: 50px auto 0;
    padding: 20px 0;
}
.timeline-line {
    position: absolute;
    left: 50%;
    top: 0;
    bottom: 0;
    width: 2px;
    background: linear-gradient(to bottom, rgba(var(--accent-rgb), 0.05), var(--accent) 15%, var(--accent) 85%, rgba(var(--accent-rgb), 0.05));
    transform: translateX(-50%);
    z-index: 1;
}
.timeline-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
    margin-bottom: 60px;
    position: relative;
    z-index: 2;
}
.timeline-item:last-child {
    margin-bottom: 0;
}
.timeline-badge {
    position: absolute;
    left: 50%;
    width: 48px;
    height: 48px;
    background: var(--bg-secondary);
    border: 3px solid var(--accent);
    color: var(--text-main);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.95rem;
    transform: translateX(-50%);
    box-shadow: 0 0 0 8px var(--bg-primary), 0 4px 15px rgba(var(--accent-rgb), 0.2);
    z-index: 3;
    transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
}
.timeline-item:hover .timeline-badge {
    background: var(--accent);
    color: #ffffff;
    box-shadow: 0 0 0 12px var(--bg-primary), 0 0 25px var(--accent);
    transform: translateX(-50%) scale(1.15);
}
.timeline-content {
    width: 44%;
    background: var(--glass-bg);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border: 1px solid var(--glass-border);
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 4px 30px rgba(0,0,0,0.02);
    transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
}
.timeline-item:nth-child(even) .timeline-content {
    margin-left: auto;
}
.timeline-item:hover .timeline-content {
    transform: translateY(-5px);
    border-color: rgba(var(--accent-rgb), 0.3) !important;
    box-shadow: 0 15px 35px rgba(var(--accent-rgb), 0.08) !important;
}

@media (max-width: 768px) {
    .timeline-line {
        left: 30px;
    }
    .timeline-item {
        flex-direction: column;
        align-items: flex-start;
        padding-left: 70px;
    }
    .timeline-badge {
        left: 30px;
        transform: translateX(-50%);
    }
    .timeline-item:hover .timeline-badge {
        transform: translateX(-50%) scale(1.1);
    }
    .timeline-content {
        width: 100%;
    }
    .timeline-item:nth-child(even) .timeline-content {
        margin-left: 0;
    }
}

.stat-card:hover {
    transform: translateY(-8px);
    border-color: rgba(var(--accent-rgb), 0.3) !important;
    box-shadow: 0 15px 40px rgba(var(--accent-rgb), 0.1) !important;
}
.feature-card:hover {
    transform: translateY(-6px);
    border-color: rgba(var(--accent-rgb), 0.25) !important;
}
.team-card:hover {
    transform: translateY(-8px);
    border-color: var(--accent) !important;
    box-shadow: 0 20px 45px rgba(var(--accent-rgb), 0.18) !important;
}
.team-card:hover .team-img {
    transform: scale(1.08);
}
.social-icon:hover {
    background: var(--accent) !important;
    color: #ffffff !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(var(--accent-rgb), 0.25);
}
</style>

<?php include 'includes/footer.php'; ?>


