<?php 
require_once 'config/db.php';
include 'includes/header.php'; 
?>

<!-- Page Header -->
<section style="padding: 150px 0 90px; position: relative; overflow: hidden; text-align: center; background: var(--bg-primary);">
    <!-- Animated background blobs -->
    <div style="position: absolute; width: 500px; height: 500px; border-radius: 50%; background: rgba(var(--accent-rgb), 0.1); top: -150px; right: -100px; filter: blur(100px); animation: floatBlob 12s ease-in-out infinite alternate; z-index: 0;"></div>
    <div style="position: absolute; width: 400px; height: 400px; border-radius: 50%; background: rgba(var(--accent-rgb), 0.08); bottom: -100px; left: -100px; filter: blur(80px); animation: floatBlob 10s ease-in-out infinite alternate-reverse; z-index: 0;"></div>
    <div class="container" style="position: relative; z-index: 1;">
        <span style="display: inline-block; background: linear-gradient(135deg, rgba(var(--accent-rgb), 0.1), rgba(var(--accent-rgb), 0.05)); color: var(--accent); padding: 6px 20px; border-radius: 30px; font-size: 0.85rem; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; border: 1px solid rgba(var(--accent-rgb), 0.2); margin-bottom: 1.5rem;">Transparent Pricing</span>
        <h1 style="font-size: 3.2rem; margin-bottom: 1rem; line-height: 1.2;">Simple & Transparent <span style="color: var(--accent);">Pricing Plans</span></h1>
        <p style="color: var(--text-muted); max-width: 550px; margin: 0 auto; font-size: 1.1rem; line-height: 1.7;">Choose the right plan for your business needs. No hidden fees, no surprises — just results.</p>
    </div>
</section>

<!-- Pricing Plans -->
<section class="section reveal" style="background: var(--bg-secondary);">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; align-items: start;">
            <?php
            $plans_sql = "SELECT * FROM pricing_plans ORDER BY id ASC";
            $plans_res = $conn->query($plans_sql);
            
            if($plans_res && $plans_res->num_rows > 0) {
                while($plan = $plans_res->fetch_assoc()) {
                    $is_rec = $plan['is_recommended'] == 1;
                    
                    if($is_rec) {
                        $card_style = "padding: 45px 40px; border-radius: 20px; text-align: center; position: relative; background: linear-gradient(145deg, var(--accent), rgba(var(--accent-rgb), 0.8)); border: none; box-shadow: 0 20px 60px rgba(var(--accent-rgb), 0.35); transform: scale(1.05); z-index: 2;";
                        $text_color = "color: white;";
                        $muted_color = "color: rgba(255,255,255,0.75);";
                        $price_color = "color: white;";
                        $li_icon_color = "color: rgba(255,255,255,0.9);";
                        $li_off_color = "color: rgba(255,255,255,0.4);";
                        $badge_style = "position: absolute; top: -16px; left: 50%; transform: translateX(-50%); background: linear-gradient(90deg, #fbbf24, #f59e0b); color: #1b1b24; padding: 6px 20px; border-radius: 30px; font-size: 0.78rem; font-weight: 700; letter-spacing: 1px; white-space: nowrap; box-shadow: 0 4px 15px rgba(251,191,36,0.4);";
                        echo '<div style="'.$card_style.'">';
                        echo '<div style="'.$badge_style.'">⭐ MOST POPULAR</div>';
                    } else {
                        $card_style = "padding: 40px; border-radius: 20px; text-align: center; position: relative; background: var(--bg-main, white); border: 1px solid var(--glass-border); box-shadow: 0 4px 25px rgba(0,0,0,0.06);";
                        $text_color = "color: var(--text-main);";
                        $muted_color = "color: var(--text-muted);";
                        $price_color = "color: var(--accent);";
                        $li_icon_color = "color: var(--success);";
                        $li_off_color = "color: #ef4444; opacity: 0.5;";
                        echo '<div style="'.$card_style.'">';
                    }
                    
                    echo '<h3 style="font-size: 1.4rem; font-weight: 700; margin-bottom: 0.5rem; '.$text_color.'">' . htmlspecialchars($plan['name']) . '</h3>';
                    echo '<p style="font-size: 0.9rem; margin-bottom: 2rem; '.$muted_color.'">' . htmlspecialchars($plan['description']) . '</p>';
                    
                    echo '<div style="margin-bottom: 2rem; padding: 20px 0; border-top: 1px solid '.($is_rec ? 'rgba(255,255,255,0.2)' : 'var(--glass-border)').'; border-bottom: 1px solid '.($is_rec ? 'rgba(255,255,255,0.2)' : 'var(--glass-border)').'">';
                    echo '<div style="font-size: 3rem; font-weight: 800; line-height: 1; '.$price_color.'">' . htmlspecialchars($plan['price']) . '</div>';
                    echo '<div style="font-size: 0.9rem; margin-top: 4px; '.$muted_color.'">per ' . htmlspecialchars($plan['billing_cycle']) . '</div>';
                    echo '</div>';
                    
                    echo '<ul style="list-style: none; text-align: left; margin-bottom: 2.5rem;">';
                    
                    $pid = $plan['id'];
                    $features_res = $conn->query("SELECT * FROM pricing_features WHERE plan_id = $pid ORDER BY id ASC");
                    if($features_res && $features_res->num_rows > 0) {
                        while($feat = $features_res->fetch_assoc()) {
                            if($feat['is_included'] == 1) {
                                echo '<li style="margin-bottom: 12px; display: flex; align-items: center; gap: 10px; font-size: 0.95rem; '.$text_color.'"><span style="width: 20px; height: 20px; border-radius: 50%; background: '.($is_rec ? 'rgba(255,255,255,0.2)' : 'rgba(34,197,94,0.1)').'; display: flex; align-items: center; justify-content: center; flex-shrink: 0;"><i class="fas fa-check" style="font-size: 0.65rem; '.$li_icon_color.'"></i></span>' . htmlspecialchars($feat['feature_name']) . '</li>';
                            } else {
                                echo '<li style="margin-bottom: 12px; display: flex; align-items: center; gap: 10px; font-size: 0.95rem; '.$li_off_color.'"><span style="width: 20px; height: 20px; border-radius: 50%; background: rgba(239,68,68,0.08); display: flex; align-items: center; justify-content: center; flex-shrink: 0;"><i class="fas fa-times" style="font-size: 0.65rem;"></i></span>' . htmlspecialchars($feat['feature_name']) . '</li>';
                            }
                        }
                    } else {
                        echo '<li style="'.$muted_color.'">No features listed.</li>';
                    }
                    echo '</ul>';
                    
                    if($is_rec) {
                        echo '<a href="contact.php?plan=' . urlencode($plan['name']) . '" style="display: block; padding: 14px 24px; border-radius: 12px; font-weight: 700; font-size: 1rem; cursor: pointer; text-decoration: none; background: white; color: var(--accent); border: none; text-align: center; box-shadow: 0 4px 20px rgba(255,255,255,0.3); transition: all 0.3s ease;" onmouseover="this.style.transform=\'translateY(-2px)\'; this.style.boxShadow=\'0 8px 30px rgba(255,255,255,0.4)\';" onmouseout="this.style.transform=\'translateY(0)\'; this.style.boxShadow=\'0 4px 20px rgba(255,255,255,0.3)\';">Get Started — ' . htmlspecialchars($plan['name']) . '</a>';
                    } else {
                        echo '<a href="contact.php?plan=' . urlencode($plan['name']) . '" class="btn btn-outline" style="display: block; text-align: center; padding: 14px 24px; font-size: 1rem;">Choose ' . htmlspecialchars($plan['name']) . '</a>';
                    }
                    
                    echo '</div>';
                }
            } else {
                // Fallback placeholder plans if DB is empty
                $placeholder_plans = [
                    ['name' => 'Starter', 'price' => '₹15,000', 'cycle' => 'project', 'desc' => 'Perfect for small businesses getting started online.', 'features' => ['5-Page Website', 'Responsive Design', 'Basic SEO', '1 Month Support'], 'rec' => false],
                    ['name' => 'Professional', 'price' => '₹35,000', 'cycle' => 'project', 'desc' => 'For growing businesses that need more power.', 'features' => ['15-Page Website', 'Custom Design', 'Advanced SEO', 'E-commerce Ready', '3 Months Support'], 'rec' => true],
                    ['name' => 'Enterprise', 'price' => '₹75,000', 'cycle' => 'project', 'desc' => 'Full-scale digital solutions for large businesses.', 'features' => ['Unlimited Pages', 'Custom Development', 'Priority SEO', 'CRM Integration', '6 Months Support', 'Dedicated Manager'], 'rec' => false],
                ];
                foreach ($placeholder_plans as $p) {
                    $is_rec = $p['rec'];
                    if($is_rec) {
                        echo '<div style="padding: 45px 40px; border-radius: 20px; text-align: center; position: relative; background: linear-gradient(145deg, var(--accent), rgba(var(--accent-rgb), 0.8)); border: none; box-shadow: 0 20px 60px rgba(var(--accent-rgb), 0.35); transform: scale(1.05); z-index: 2;">';
                        echo '<div style="position: absolute; top: -16px; left: 50%; transform: translateX(-50%); background: linear-gradient(90deg, #fbbf24, #f59e0b); color: #1b1b24; padding: 6px 20px; border-radius: 30px; font-size: 0.78rem; font-weight: 700; letter-spacing: 1px; white-space: nowrap; box-shadow: 0 4px 15px rgba(251,191,36,0.4);">⭐ MOST POPULAR</div>';
                        echo '<h3 style="font-size: 1.4rem; font-weight: 700; margin-bottom: 0.5rem; color: white;">'.$p['name'].'</h3>';
                        echo '<p style="font-size: 0.9rem; margin-bottom: 2rem; color: rgba(255,255,255,0.75);">'.$p['desc'].'</p>';
                        echo '<div style="margin-bottom: 2rem; padding: 20px 0; border-top: 1px solid rgba(255,255,255,0.2); border-bottom: 1px solid rgba(255,255,255,0.2);">';
                        echo '<div style="font-size: 3rem; font-weight: 800; color: white;">'.$p['price'].'</div>';
                        echo '<div style="font-size: 0.9rem; color: rgba(255,255,255,0.75);">per '.$p['cycle'].'</div></div>';
                        echo '<ul style="list-style: none; text-align: left; margin-bottom: 2.5rem;">';
                        foreach ($p['features'] as $f) {
                            echo '<li style="margin-bottom: 12px; display: flex; align-items: center; gap: 10px; color: white;"><span style="width: 20px; height: 20px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; flex-shrink: 0;"><i class="fas fa-check" style="font-size: 0.65rem;"></i></span>'.$f.'</li>';
                        }
                        echo '</ul>';
                        echo '<a href="contact.php" style="display: block; padding: 14px 24px; border-radius: 12px; font-weight: 700; font-size: 1rem; text-decoration: none; background: white; color: var(--accent); text-align: center; box-shadow: 0 4px 20px rgba(255,255,255,0.3);">Get Started — '.$p['name'].'</a>';
                        echo '</div>';
                    } else {
                        echo '<div style="padding: 40px; border-radius: 20px; text-align: center; background: white; border: 1px solid var(--glass-border); box-shadow: 0 4px 25px rgba(0,0,0,0.06);">';
                        echo '<h3 style="font-size: 1.4rem; font-weight: 700; margin-bottom: 0.5rem;">'.$p['name'].'</h3>';
                        echo '<p style="font-size: 0.9rem; margin-bottom: 2rem; color: var(--text-muted);">'.$p['desc'].'</p>';
                        echo '<div style="margin-bottom: 2rem; padding: 20px 0; border-top: 1px solid var(--glass-border); border-bottom: 1px solid var(--glass-border);">';
                        echo '<div style="font-size: 3rem; font-weight: 800; color: var(--accent);">'.$p['price'].'</div>';
                        echo '<div style="font-size: 0.9rem; color: var(--text-muted);">per '.$p['cycle'].'</div></div>';
                        echo '<ul style="list-style: none; text-align: left; margin-bottom: 2.5rem;">';
                        foreach ($p['features'] as $f) {
                            echo '<li style="margin-bottom: 12px; display: flex; align-items: center; gap: 10px;"><span style="width: 20px; height: 20px; border-radius: 50%; background: rgba(34,197,94,0.1); display: flex; align-items: center; justify-content: center; flex-shrink: 0;"><i class="fas fa-check" style="font-size: 0.65rem; color: var(--success);"></i></span>'.$f.'</li>';
                        }
                        echo '</ul>';
                        echo '<a href="contact.php" class="btn btn-outline" style="display: block; text-align: center; padding: 14px 24px; font-size: 1rem;">Choose '.$p['name'].'</a>';
                        echo '</div>';
                    }
                }
            }
            ?>
        </div>

        <!-- Trust Badges -->
        <div class="reveal" style="margin-top: 4rem; display: flex; justify-content: center; flex-wrap: wrap; gap: 2rem;">
            <div style="display: flex; align-items: center; gap: 10px; color: var(--text-muted);">
                <i class="fas fa-lock" style="color: var(--accent); font-size: 1.2rem;"></i>
                <span>Secure Payments</span>
            </div>
            <div style="display: flex; align-items: center; gap: 10px; color: var(--text-muted);">
                <i class="fas fa-undo" style="color: var(--accent); font-size: 1.2rem;"></i>
                <span>Money-Back Guarantee</span>
            </div>
            <div style="display: flex; align-items: center; gap: 10px; color: var(--text-muted);">
                <i class="fas fa-headset" style="color: var(--accent); font-size: 1.2rem;"></i>
                <span>24/7 Support</span>
            </div>
            <div style="display: flex; align-items: center; gap: 10px; color: var(--text-muted);">
                <i class="fas fa-certificate" style="color: var(--accent); font-size: 1.2rem;"></i>
                <span>Premium Quality</span>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="section reveal">
    <div class="container">
        <h2 class="section-title">Frequently Asked <span>Questions</span></h2>
        <div style="max-width: 800px; margin: 0 auto;">
            <?php
            $faqs_res = $conn->query("SELECT * FROM faqs WHERE is_active = 1 ORDER BY display_order ASC");
            if($faqs_res && $faqs_res->num_rows > 0):
                while($faq = $faqs_res->fetch_assoc()):
            ?>
            <div class="faq-card">
                <div class="faq-question">
                    <div><i class="fas fa-question-circle" style="color: var(--accent); margin-right: 12px;"></i><?php echo htmlspecialchars($faq['question']); ?></div>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        <?php echo htmlspecialchars($faq['answer']); ?>
                    </div>
                </div>
            </div>
            <?php 
                endwhile;
            else:
                // Fallback FAQ items
                $default_faqs = [
                    ['q' => 'Do you offer custom pricing for large projects?', 'a' => 'Absolutely! Every business is unique. Contact us and we\'ll create a custom quote tailored to your specific needs and budget.'],
                    ['q' => 'What\'s included in the support period?', 'a' => 'Support includes bug fixes, minor content updates, and technical assistance. Major feature additions are billed separately.'],
                    ['q' => 'How long does a typical project take?', 'a' => 'A basic website takes 1-2 weeks, while complex projects may take 4-8 weeks. We\'ll give you a detailed timeline after discussing your requirements.'],
                    ['q' => 'Do I own the website after it\'s built?', 'a' => 'Yes! Once the project is fully paid, you own 100% of the website code, design, and all assets.'],
                    ['q' => 'Can I upgrade my plan later?', 'a' => 'Of course! You can always upgrade your plan or add additional features as your business grows. We\'re here for the long term.'],
                ];
                foreach ($default_faqs as $faq):
            ?>
            <div class="faq-card">
                <div class="faq-question">
                    <div><i class="fas fa-question-circle" style="color: var(--accent); margin-right: 12px;"></i><?php echo htmlspecialchars($faq['q']); ?></div>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        <?php echo htmlspecialchars($faq['a']); ?>
                    </div>
                </div>
            </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section style="background: linear-gradient(135deg, var(--accent) 0%, rgba(var(--accent-rgb), 0.75) 100%); padding: 90px 0; text-align: center; position: relative; overflow: hidden;">
    <div style="position: absolute; width: 500px; height: 500px; border-radius: 50%; background: rgba(255,255,255,0.05); top: -200px; right: -100px; filter: blur(60px);"></div>
    <div class="container" style="position: relative; z-index: 1;">
        <h2 style="font-size: 2.5rem; margin-bottom: 1rem; color: white;">Still have questions?</h2>
        <p style="color: rgba(255,255,255,0.8); margin-bottom: 2.5rem; max-width: 550px; margin-left: auto; margin-right: auto; font-size: 1.1rem;">Let's talk about your project. We'll create the perfect plan just for you — absolutely free consultation.</p>
        <a href="contact.php" style="display: inline-block; padding: 16px 40px; background: white; color: var(--accent); border-radius: 50px; font-weight: 700; font-size: 1.05rem; text-decoration: none; box-shadow: 0 8px 30px rgba(0,0,0,0.2); transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 15px 40px rgba(0,0,0,0.3)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 30px rgba(0,0,0,0.2)';">Book Free Consultation <i class="fas fa-arrow-right" style="margin-left: 8px;"></i></a>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const faqQuestions = document.querySelectorAll('.faq-question');
    faqQuestions.forEach(question => {
        question.addEventListener('click', () => {
            const card = question.parentElement;
            const answer = card.querySelector('.faq-answer');
            
            // Check if active
            const isActive = card.classList.contains('active');
            
            // Close all other FAQ cards
            document.querySelectorAll('.faq-card').forEach(otherCard => {
                if (otherCard !== card) {
                    otherCard.classList.remove('active');
                    otherCard.querySelector('.faq-answer').style.maxHeight = '0px';
                }
            });
            
            // Toggle current
            if (isActive) {
                card.classList.remove('active');
                answer.style.maxHeight = '0px';
            } else {
                card.classList.add('active');
                answer.style.maxHeight = answer.scrollHeight + 'px';
            }
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
