<?php 
require_once 'config/db.php';
include 'includes/header.php'; 
?>

<style>
/* =========================================================
   PRICING PAGE DEDICATED STYLES
   ========================================================= */
.pricing-billing-switch-wrapper {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 16px;
    margin: 10px auto 48px;
    position: relative;
    z-index: 5;
}

.pricing-billing-toggle {
    display: inline-flex;
    align-items: center;
    background: rgba(var(--accent-rgb, 113, 42, 226), 0.08);
    backdrop-filter: blur(12px);
    border: 1.5px solid rgba(var(--accent-rgb, 113, 42, 226), 0.2);
    padding: 6px;
    border-radius: 50px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
}

.billing-toggle-option {
    padding: 11px 24px;
    border-radius: 40px;
    font-size: 0.95rem;
    font-weight: 700;
    cursor: pointer;
    border: none;
    background: transparent;
    color: var(--text-muted, #464555);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    align-items: center;
    gap: 8px;
    font-family: inherit;
}

.billing-toggle-option.active {
    background: var(--accent, #712ae2);
    color: #ffffff !important;
    box-shadow: 0 4px 18px rgba(var(--accent-rgb, 113, 42, 226), 0.35);
}

.billing-discount-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    background: linear-gradient(135deg, #10B981, #059669);
    color: #ffffff;
    font-size: 0.72rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 3px 9px;
    border-radius: 20px;
    box-shadow: 0 2px 8px rgba(16, 185, 129, 0.35);
}

.pricing-grid-vip {
    display: grid !important;
    grid-template-columns: repeat(3, 1fr) !important;
    gap: 28px !important;
    align-items: stretch;
    position: relative;
    z-index: 2;
}

@media (max-width: 1024px) {
    .pricing-grid-vip {
        grid-template-columns: 1fr !important;
        max-width: 520px;
        margin: 0 auto;
    }
}

.pricing-card-vip {
    position: relative;
    border-radius: 26px;
    background: var(--bg-white, #ffffff) !important;
    border: 1.5px solid rgba(var(--accent-rgb, 113, 42, 226), 0.14);
    box-shadow: 0 12px 35px -8px rgba(27, 27, 36, 0.08);
    padding: 42px 34px 36px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: all 0.35s cubic-bezier(0.165, 0.84, 0.44, 1);
    text-align: left;
}

.pricing-card-vip:hover {
    transform: translateY(-8px);
    box-shadow: 0 22px 50px -10px rgba(var(--accent-rgb, 113, 42, 226), 0.22);
    border-color: rgba(var(--accent-rgb, 113, 42, 226), 0.38);
}

/* Most Popular Hero Card */
.pricing-card-vip.is-popular {
    background: linear-gradient(180deg, var(--bg-white, #ffffff) 0%, rgba(var(--accent-rgb, 113, 42, 226), 0.04) 100%) !important;
    border: 2.5px solid var(--accent, #712ae2) !important;
    box-shadow: 0 25px 60px -12px rgba(var(--accent-rgb, 113, 42, 226), 0.32);
    transform: scale(1.03);
    z-index: 3;
}

@media (max-width: 1024px) {
    .pricing-card-vip.is-popular {
        transform: none !important;
    }
}

.pricing-card-vip.is-popular:hover {
    transform: scale(1.03) translateY(-8px);
    box-shadow: 0 32px 70px -12px rgba(var(--accent-rgb, 113, 42, 226), 0.45);
}

.popular-glow-backdrop {
    position: absolute;
    top: -40px;
    left: 8%;
    right: 8%;
    height: 120px;
    background: radial-gradient(ellipse at center, rgba(var(--accent-rgb, 113, 42, 226), 0.3) 0%, transparent 70%);
    filter: blur(35px);
    z-index: -1;
    pointer-events: none;
    border-radius: 50%;
}

.popular-floating-badge {
    position: absolute;
    top: -18px;
    left: 50%;
    transform: translateX(-50%);
    background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 60%, #d97706 100%);
    color: #1a162b;
    padding: 7px 22px;
    border-radius: 40px;
    font-size: 0.76rem;
    font-weight: 800;
    letter-spacing: 1.1px;
    text-transform: uppercase;
    box-shadow: 0 6px 18px rgba(245, 158, 11, 0.45), 0 0 0 2px #ffffff;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    white-space: nowrap;
    z-index: 10;
}

.plan-header-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 18px;
}

.plan-tier-icon-wrap {
    width: 52px;
    height: 52px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.35rem;
    transition: transform 0.3s ease;
}

.pricing-card-vip:hover .plan-tier-icon-wrap {
    transform: scale(1.08) rotate(4deg);
}

.plan-tier-icon-starter {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.15), rgba(99, 102, 241, 0.12));
    color: #4f46e5;
    border: 1px solid rgba(99, 102, 241, 0.25);
}

.plan-tier-icon-pro {
    background: linear-gradient(135deg, rgba(var(--accent-rgb, 113, 42, 226), 0.22), rgba(168, 85, 247, 0.18));
    color: var(--accent, #712ae2);
    border: 1px solid rgba(var(--accent-rgb, 113, 42, 226), 0.35);
    box-shadow: 0 4px 15px rgba(var(--accent-rgb, 113, 42, 226), 0.2);
}

.plan-tier-icon-enterprise {
    background: linear-gradient(135deg, rgba(245, 158, 11, 0.16), rgba(217, 119, 6, 0.12));
    color: #d97706;
    border: 1px solid rgba(245, 158, 11, 0.28);
}

.plan-tier-pill {
    font-size: 0.74rem;
    font-weight: 700;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    padding: 4px 12px;
    border-radius: 20px;
    background: rgba(var(--accent-rgb, 113, 42, 226), 0.08);
    color: var(--accent, #712ae2);
    border: 1px solid rgba(var(--accent-rgb, 113, 42, 226), 0.16);
}

.plan-name-title {
    font-size: 1.55rem;
    font-weight: 800;
    color: var(--text-main, #1b1b24);
    margin-bottom: 6px;
    letter-spacing: -0.3px;
    line-height: 1.2;
}

.plan-tagline {
    font-size: 0.92rem;
    color: var(--text-muted, #464555);
    line-height: 1.5;
    min-height: 42px;
    margin-bottom: 20px;
}

.plan-price-block {
    margin-bottom: 24px;
    padding: 16px 0;
    border-top: 1px solid rgba(var(--accent-rgb, 113, 42, 226), 0.12);
    border-bottom: 1px solid rgba(var(--accent-rgb, 113, 42, 226), 0.12);
}

.plan-price-row {
    display: flex;
    align-items: baseline;
    gap: 6px;
}

.plan-currency {
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--accent, #712ae2);
    line-height: 1;
}

.plan-amount {
    font-size: 3.4rem;
    font-weight: 800;
    color: var(--text-main, #1b1b24);
    line-height: 1;
    letter-spacing: -1px;
}

.plan-cycle-text {
    font-size: 0.92rem;
    font-weight: 600;
    color: var(--text-muted, #464555);
}

.plan-yearly-saving-tag {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    margin-top: 8px;
    font-size: 0.8rem;
    font-weight: 700;
    color: #059669;
    background: rgba(16, 185, 129, 0.1);
    padding: 3px 10px;
    border-radius: 20px;
    border: 1px solid rgba(16, 185, 129, 0.2);
}

.plan-features-wrapper {
    flex-grow: 1;
    margin-bottom: 28px;
}

.plan-features-header {
    font-size: 0.74rem;
    font-weight: 800;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    color: var(--text-muted, #464555);
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.plan-features-header::after {
    content: '';
    flex-grow: 1;
    height: 1px;
    background: rgba(var(--accent-rgb, 113, 42, 226), 0.14);
}

.plan-features-list {
    list-style: none !important;
    padding: 0 !important;
    margin: 0 !important;
    display: flex;
    flex-direction: column;
    gap: 13px;
}

.plan-feat-item {
    list-style: none !important;
    list-style-type: none !important;
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
    font-size: 0.94rem;
    color: var(--text-main, #1b1b24);
    line-height: 1.45;
}

.plan-feat-item::before,
.plan-feat-item::marker {
    display: none !important;
    content: "" !important;
}

.plan-feat-item.disabled {
    color: rgba(70, 69, 85, 0.45);
    text-decoration: line-through;
}

.plan-feat-icon {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.68rem;
    flex-shrink: 0;
}

.plan-feat-icon.included {
    background: rgba(16, 185, 129, 0.14);
    color: #059669;
    border: 1px solid rgba(16, 185, 129, 0.3);
}

.plan-feat-icon.excluded {
    background: rgba(239, 68, 68, 0.08);
    color: #ef4444;
    border: 1px solid rgba(239, 68, 68, 0.2);
}

.plan-cta-wrapper {
    margin-top: auto;
}

.btn-plan-premium {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 10px;
    width: 100% !important;
    padding: 16px 24px !important;
    border-radius: 16px !important;
    font-size: 1.02rem;
    font-weight: 700;
    text-align: center;
    text-decoration: none !important;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    cursor: pointer;
    box-sizing: border-box;
}

.btn-plan-popular {
    background: var(--btn-gradient, var(--accent-gradient)) !important;
    color: var(--btn-text, #ffffff) !important;
    border: none !important;
    box-shadow: 0 8px 25px rgba(var(--accent-rgb, 99, 102, 241), 0.35);
}

.btn-plan-popular:hover {
    color: var(--btn-text, #ffffff) !important;
    transform: translateY(-2px);
    box-shadow: 0 14px 34px rgba(var(--accent-rgb, 99, 102, 241), 0.45);
    filter: brightness(1.06);
}

.btn-plan-outline {
    background: rgba(var(--accent-rgb, 113, 42, 226), 0.06) !important;
    color: var(--accent, #712ae2) !important;
    border: 1.5px solid rgba(var(--accent-rgb, 113, 42, 226), 0.28) !important;
}

.btn-plan-outline:hover {
    background: var(--accent, #712ae2) !important;
    color: #ffffff !important;
    border-color: var(--accent, #712ae2) !important;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(var(--accent-rgb, 113, 42, 226), 0.28);
}

.plan-micro-guarantee {
    font-size: 0.78rem;
    color: var(--text-muted, #464555);
    text-align: center;
    margin-top: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}

/* Custom Enterprise Banner */
.pricing-enterprise-banner {
    margin-top: 60px;
    padding: 36px 45px;
    border-radius: 24px;
    background: linear-gradient(135deg, rgba(var(--accent-rgb, 113, 42, 226), 0.08) 0%, var(--bg-white, #ffffff) 100%) !important;
    border: 1.5px solid rgba(var(--accent-rgb, 113, 42, 226), 0.2);
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.04);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 30px;
    flex-wrap: wrap;
    text-align: left;
}

.pricing-trust-badges-vip {
    margin-top: 55px;
    display: grid !important;
    grid-template-columns: repeat(4, 1fr) !important;
    gap: 20px;
}

@media (max-width: 991px) {
    .pricing-trust-badges-vip {
        grid-template-columns: repeat(2, 1fr) !important;
    }
}

@media (max-width: 576px) {
    .pricing-trust-badges-vip {
        grid-template-columns: 1fr !important;
    }
}

.trust-badge-vip-item {
    background: var(--bg-white, #ffffff) !important;
    border: 1px solid rgba(var(--accent-rgb, 113, 42, 226), 0.14);
    border-radius: 18px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.02);
    transition: transform 0.3s ease;
    text-align: left;
}

.trust-badge-vip-item:hover {
    transform: translateY(-3px);
    border-color: rgba(var(--accent-rgb, 113, 42, 226), 0.32);
}

.trust-badge-vip-icon {
    width: 44px;
    height: 44px;
    border-radius: 14px;
    background: rgba(var(--accent-rgb, 113, 42, 226), 0.1);
    color: var(--accent, #712ae2);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    flex-shrink: 0;
}
</style>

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
<section class="section" style="background: var(--bg-secondary); padding: 80px 0 100px;">
    <div class="container">
        
        <!-- Billing Cycle Toggle Switch -->
        <div class="pricing-billing-switch-wrapper">
            <div class="pricing-billing-toggle">
                <button type="button" class="billing-toggle-option active" id="billing-toggle-monthly" onclick="setBilling('monthly')">
                    <i class="far fa-calendar-alt"></i> Monthly Billing
                </button>
                <button type="button" class="billing-toggle-option" id="billing-toggle-yearly" onclick="setBilling('yearly')">
                    <i class="fas fa-bolt"></i> Annual Billing
                    <span class="billing-discount-badge"><i class="fas fa-fire"></i> Save 20%</span>
                </button>
            </div>
        </div>

        <div class="pricing-grid-vip">
            <?php
            $plans_sql = "SELECT * FROM pricing_plans ORDER BY id ASC";
            $plans_res = $conn->query($plans_sql);
            
            if($plans_res && $plans_res->num_rows > 0) {
                while($plan = $plans_res->fetch_assoc()) {
                    $is_rec = !empty($plan['is_recommended']) || !empty($plan['is_popular']);
                    $plan_name = $plan['name'] ?? $plan['plan_name'] ?? 'Plan';
                    
                    $plan_desc = $plan['description'] ?? '';
                    if(empty($plan_desc)) {
                        if(stripos($plan_name, 'starter') !== false) {
                            $plan_desc = 'Perfect for small businesses getting started online with essential tools.';
                        } elseif(stripos($plan_name, 'pro') !== false) {
                            $plan_desc = 'For scaling businesses requiring advanced power, high speed, and priority support.';
                        } else {
                            $plan_desc = 'Full-scale custom digital infrastructure tailored for enterprise organizations.';
                        }
                    }
                    
                    $curr = $plan['currency'] ?? '$';
                    $m_price = !empty($plan['monthly_price']) ? (float)$plan['monthly_price'] : 29;
                    $y_price = !empty($plan['yearly_price']) ? (float)$plan['yearly_price'] : round($m_price * 10);
                    $y_monthly = round($y_price / 12);
                    $savings = round(($m_price * 12) - $y_price);
                    if($savings < 0) $savings = round($m_price * 2);

                    // Determine Tier Icon & Badging
                    $name_lower = strtolower($plan_name);
                    if(strpos($name_lower, 'starter') !== false || $plan['id'] == 1) {
                        $tier_icon = 'fas fa-paper-plane';
                        $icon_wrap_class = 'plan-tier-icon-starter';
                        $tier_pill = 'Starter Tier';
                    } elseif(strpos($name_lower, 'pro') !== false || $plan['id'] == 2) {
                        $tier_icon = 'fas fa-rocket';
                        $icon_wrap_class = 'plan-tier-icon-pro';
                        $tier_pill = 'Growth Tier';
                    } else {
                        $tier_icon = 'fas fa-crown';
                        $icon_wrap_class = 'plan-tier-icon-enterprise';
                        $tier_pill = 'Scale Tier';
                    }

                    $btn_label = !empty($plan['button_text']) ? $plan['button_text'] : ($is_rec ? 'Get Started Pro' : 'Choose ' . $plan_name);
            ?>
            <div class="pricing-card-vip <?php echo $is_rec ? 'is-popular' : ''; ?>">
                <?php if($is_rec): ?>
                    <div class="popular-glow-backdrop"></div>
                    <div class="popular-floating-badge">
                        <i class="fas fa-crown"></i> MOST POPULAR CHOICE
                    </div>
                <?php endif; ?>

                <div>
                    <div class="plan-header-top">
                        <div class="plan-tier-icon-wrap <?php echo $icon_wrap_class; ?>">
                            <i class="<?php echo $tier_icon; ?>"></i>
                        </div>
                        <span class="plan-tier-pill"><?php echo $tier_pill; ?></span>
                    </div>

                    <h3 class="plan-name-title"><?php echo htmlspecialchars($plan_name); ?></h3>
                    <p class="plan-tagline"><?php echo htmlspecialchars($plan_desc); ?></p>

                    <div class="plan-price-block">
                        <div class="plan-price-row">
                            <span class="plan-currency"><?php echo htmlspecialchars($curr); ?></span>
                            <span class="plan-amount" data-monthly="<?php echo $m_price; ?>" data-yearly="<?php echo $y_monthly; ?>"><?php echo $m_price; ?></span>
                            <span class="plan-cycle-text">/ month</span>
                        </div>
                        <div class="plan-yearly-saving-tag" style="display: none;">
                            <i class="fas fa-check-circle"></i> Save <?php echo $curr . $savings; ?>/yr (billed <?php echo $curr . $y_price; ?>)
                        </div>
                    </div>

                    <div class="plan-features-wrapper">
                        <div class="plan-features-header">WHAT'S INCLUDED</div>
                        <ul class="plan-features-list">
                            <?php
                            $pid = $plan['id'];
                            $features_res = $conn->query("SELECT * FROM pricing_features WHERE plan_id = $pid ORDER BY id ASC");
                            if($features_res && $features_res->num_rows > 0) {
                                while($feat = $features_res->fetch_assoc()) {
                                    $included = ($feat['is_included'] == 1);
                            ?>
                                <li class="plan-feat-item <?php echo $included ? '' : 'disabled'; ?>">
                                    <span class="plan-feat-icon <?php echo $included ? 'included' : 'excluded'; ?>">
                                        <i class="<?php echo $included ? 'fas fa-check' : 'fas fa-times'; ?>"></i>
                                    </span>
                                    <span><?php echo htmlspecialchars($feat['feature_name']); ?></span>
                                </li>
                            <?php
                                }
                            } else {
                                echo '<li class="plan-feat-item" style="color: var(--text-muted);">Features being customized.</li>';
                            }
                            ?>
                        </ul>
                    </div>
                </div>

                <div class="plan-cta-wrapper">
                    <a href="contact.php?plan=<?php echo urlencode($plan_name); ?>" class="btn-plan-premium <?php echo $is_rec ? 'btn-plan-popular' : 'btn-plan-outline'; ?>">
                        <span><?php echo htmlspecialchars($btn_label); ?></span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <div class="plan-micro-guarantee">
                        <i class="fas fa-shield-alt" style="color: var(--accent);"></i> 14-day money-back guarantee • No risk
                    </div>
                </div>
            </div>
            <?php
                }
            } else {
                // Fallback placeholder plans if DB is empty
                $placeholder_plans = [
                    ['name' => 'Starter', 'm_price' => 29, 'y_price' => 290, 'desc' => 'Perfect for small businesses getting started online with essential tools.', 'features' => [['name' => '5 Pages Responsive Website', 'inc' => 1], ['name' => 'Basic SEO Setup', 'inc' => 1], ['name' => 'Contact Form Integration', 'inc' => 1], ['name' => 'Priority Support', 'inc' => 0]], 'rec' => false],
                    ['name' => 'Professional', 'm_price' => 79, 'y_price' => 790, 'desc' => 'For scaling businesses requiring advanced power, high speed, and priority support.', 'features' => [['name' => 'Up to 15 Pages Website', 'inc' => 1], ['name' => 'Advanced SEO & Analytics', 'inc' => 1], ['name' => 'E-Commerce / Payment Gateway', 'inc' => 1], ['name' => '24/7 Priority Support', 'inc' => 1]], 'rec' => true],
                    ['name' => 'Enterprise', 'm_price' => 199, 'y_price' => 1990, 'desc' => 'Full-scale custom digital infrastructure tailored for enterprise organizations.', 'features' => [['name' => 'Unlimited Custom Pages', 'inc' => 1], ['name' => 'Custom Web App / API Development', 'inc' => 1], ['name' => 'Dedicated Project Manager', 'inc' => 1], ['name' => 'SLA & 99.9% Uptime Guarantee', 'inc' => 1]], 'rec' => false],
                ];
                foreach ($placeholder_plans as $idx => $p) {
                    $is_rec = $p['rec'];
                    $curr = '$';
                    $m_price = $p['m_price'];
                    $y_price = $p['y_price'];
                    $y_monthly = round($y_price / 12);
                    $savings = round(($m_price * 12) - $y_price);
                    $tier_icon = ($idx == 0) ? 'fas fa-paper-plane' : (($idx == 1) ? 'fas fa-rocket' : 'fas fa-crown');
                    $icon_wrap_class = ($idx == 0) ? 'plan-tier-icon-starter' : (($idx == 1) ? 'plan-tier-icon-pro' : 'plan-tier-icon-enterprise');
                    $tier_pill = ($idx == 0) ? 'Starter Tier' : (($idx == 1) ? 'Growth Tier' : 'Scale Tier');
            ?>
            <div class="pricing-card-vip <?php echo $is_rec ? 'is-popular' : ''; ?>">
                <?php if($is_rec): ?>
                    <div class="popular-glow-backdrop"></div>
                    <div class="popular-floating-badge">
                        <i class="fas fa-crown"></i> MOST POPULAR CHOICE
                    </div>
                <?php endif; ?>

                <div>
                    <div class="plan-header-top">
                        <div class="plan-tier-icon-wrap <?php echo $icon_wrap_class; ?>">
                            <i class="<?php echo $tier_icon; ?>"></i>
                        </div>
                        <span class="plan-tier-pill"><?php echo $tier_pill; ?></span>
                    </div>

                    <h3 class="plan-name-title"><?php echo htmlspecialchars($p['name']); ?></h3>
                    <p class="plan-tagline"><?php echo htmlspecialchars($p['desc']); ?></p>

                    <div class="plan-price-block">
                        <div class="plan-price-row">
                            <span class="plan-currency"><?php echo htmlspecialchars($curr); ?></span>
                            <span class="plan-amount" data-monthly="<?php echo $m_price; ?>" data-yearly="<?php echo $y_monthly; ?>"><?php echo $m_price; ?></span>
                            <span class="plan-cycle-text">/ month</span>
                        </div>
                        <div class="plan-yearly-saving-tag" style="display: none;">
                            <i class="fas fa-check-circle"></i> Save <?php echo $curr . $savings; ?>/yr (billed <?php echo $curr . $y_price; ?>)
                        </div>
                    </div>

                    <div class="plan-features-wrapper">
                        <div class="plan-features-header">WHAT'S INCLUDED</div>
                        <ul class="plan-features-list">
                            <?php foreach($p['features'] as $feat): ?>
                                <li class="plan-feat-item <?php echo $feat['inc'] ? '' : 'disabled'; ?>">
                                    <span class="plan-feat-icon <?php echo $feat['inc'] ? 'included' : 'excluded'; ?>">
                                        <i class="<?php echo $feat['inc'] ? 'fas fa-check' : 'fas fa-times'; ?>"></i>
                                    </span>
                                    <span><?php echo htmlspecialchars($feat['name']); ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <div class="plan-cta-wrapper">
                    <a href="contact.php?plan=<?php echo urlencode($p['name']); ?>" class="btn-plan-premium <?php echo $is_rec ? 'btn-plan-popular' : 'btn-plan-outline'; ?>">
                        <span><?php echo $is_rec ? 'Get Started Pro' : 'Choose ' . $p['name']; ?></span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <div class="plan-micro-guarantee">
                        <i class="fas fa-shield-alt" style="color: var(--accent);"></i> 14-day money-back guarantee • No risk
                    </div>
                </div>
            </div>
            <?php
                }
            }
            ?>
        </div>

        <!-- Custom Enterprise Solutions Banner -->
        <div class="pricing-enterprise-banner">
            <div style="max-width: 620px;">
                <span style="display: inline-flex; align-items: center; gap: 6px; background: rgba(var(--accent-rgb), 0.1); color: var(--accent); padding: 5px 16px; border-radius: 20px; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; margin-bottom: 12px;">
                    <i class="fas fa-building"></i> Custom Enterprise Solutions
                </span>
                <h3 style="font-size: 1.65rem; font-weight: 800; margin-bottom: 8px; color: var(--text-main);">Need custom high-volume architecture or a dedicated pod?</h3>
                <p style="color: var(--text-muted); font-size: 0.95rem; margin: 0; line-height: 1.6;">
                    We build mission-critical enterprise platforms, distributed cloud setups, custom ERP/CRM integrations, and white-glove SLA guarantees for high-growth companies.
                </p>
            </div>
            <div style="flex-shrink: 0;">
                <a href="contact.php?plan=Enterprise-Custom" class="btn btn-primary" style="padding: 15px 32px; font-weight: 700; border-radius: 14px; display: inline-flex; align-items: center; gap: 10px; box-shadow: 0 8px 25px rgba(var(--accent-rgb), 0.35);">
                    <span>Talk to Solution Architect</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <!-- Trust Badges VIP Grid -->
        <div class="pricing-trust-badges-vip">
            <div class="trust-badge-vip-item">
                <div class="trust-badge-vip-icon"><i class="fas fa-lock"></i></div>
                <div>
                    <h4 style="font-size: 1rem; font-weight: 700; margin: 0 0 3px;">Bank-Grade Security</h4>
                    <p style="font-size: 0.82rem; color: var(--text-muted); margin: 0;">256-bit encrypted checkout</p>
                </div>
            </div>
            <div class="trust-badge-vip-item">
                <div class="trust-badge-vip-icon"><i class="fas fa-undo-alt"></i></div>
                <div>
                    <h4 style="font-size: 1rem; font-weight: 700; margin: 0 0 3px;">Risk-Free Guarantee</h4>
                    <p style="font-size: 0.82rem; color: var(--text-muted); margin: 0;">100% money-back in 14 days</p>
                </div>
            </div>
            <div class="trust-badge-vip-item">
                <div class="trust-badge-vip-icon"><i class="fas fa-bolt"></i></div>
                <div>
                    <h4 style="font-size: 1rem; font-weight: 700; margin: 0 0 3px;">Instant Kickoff</h4>
                    <p style="font-size: 0.82rem; color: var(--text-muted); margin: 0;">Rapid onboarding within 24h</p>
                </div>
            </div>
            <div class="trust-badge-vip-item">
                <div class="trust-badge-vip-icon"><i class="fas fa-headset"></i></div>
                <div>
                    <h4 style="font-size: 1rem; font-weight: 700; margin: 0 0 3px;">24/7 Dedicated Support</h4>
                    <p style="font-size: 0.82rem; color: var(--text-muted); margin: 0;">Direct access to senior tech team</p>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- FAQ Section -->
<section class="section" style="padding: 90px 0;">
    <div class="container">
        <div class="faq-header-wrap">
            <span class="faq-badge"><i class="fas fa-comments"></i> Got Questions?</span>
            <h2 class="section-title" style="margin-bottom: 0.75rem;">Frequently Asked <span>Questions</span></h2>
            <p style="color: var(--text-muted); font-size: 1.02rem; margin: 0;">Everything you need to know about our plans, billing, and support.</p>
        </div>
        <div style="max-width: 840px; margin: 0 auto;">
            <?php
            $faqs_res = $conn->query("SELECT * FROM faqs WHERE is_active = 1 ORDER BY display_order ASC");
            $faqList = [];
            if ($faqs_res && $faqs_res->num_rows > 0) {
                while ($r = $faqs_res->fetch_assoc()) $faqList[] = ['q' => $r['question'], 'a' => $r['answer']];
            } else {
                $faqList = [
                    ['q' => 'Do you offer custom pricing for large projects?', 'a' => 'Absolutely! Every business is unique. Contact us and we\'ll create a custom quote tailored to your specific needs and budget.'],
                    ['q' => 'What\'s included in the support period?', 'a' => 'Support includes bug fixes, minor content updates, and technical assistance. Major feature additions are billed separately.'],
                    ['q' => 'How long does a typical project take?', 'a' => 'A basic website takes 1-2 weeks, while complex projects may take 4-8 weeks. We\'ll give you a detailed timeline after discussing your requirements.'],
                    ['q' => 'Do I own the website after it\'s built?', 'a' => 'Yes! Once the project is fully paid, you own 100% of the website code, design, and all assets.'],
                    ['q' => 'Can I upgrade my plan later?', 'a' => 'Of course! You can always upgrade your plan or add additional features as your business grows. We\'re here for the long term.'],
                ];
            }
            foreach ($faqList as $idx => $faq):
                $num = str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT);
                $isFirst = ($idx === 0);
            ?>
            <div class="faq-card <?php echo $isFirst ? 'active' : ''; ?>">
                <div class="faq-question">
                    <div class="faq-q-left">
                        <span class="faq-num-badge"><?php echo $num; ?></span>
                        <span><?php echo htmlspecialchars($faq['q']); ?></span>
                    </div>
                    <span class="faq-toggle-circle">
                        <i class="fas fa-chevron-down faq-icon"></i>
                    </span>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-inner">
                        <div class="faq-answer-content">
                            <?php echo htmlspecialchars($faq['a']); ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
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
function setBilling(mode) {
    const monthlyBtn = document.getElementById('billing-toggle-monthly');
    const yearlyBtn = document.getElementById('billing-toggle-yearly');
    const amounts = document.querySelectorAll('.plan-amount');
    const cycles = document.querySelectorAll('.plan-cycle-text');
    const badges = document.querySelectorAll('.plan-yearly-saving-tag');

    if(mode === 'yearly') {
        if(monthlyBtn) monthlyBtn.classList.remove('active');
        if(yearlyBtn) yearlyBtn.classList.add('active');
        amounts.forEach(el => {
            const yr = el.getAttribute('data-yearly');
            if(yr) el.textContent = yr;
        });
        cycles.forEach(el => {
            el.textContent = '/ month, billed annually';
        });
        badges.forEach(el => {
            el.style.display = 'inline-flex';
        });
    } else {
        if(yearlyBtn) yearlyBtn.classList.remove('active');
        if(monthlyBtn) monthlyBtn.classList.add('active');
        amounts.forEach(el => {
            const mo = el.getAttribute('data-monthly');
            if(mo) el.textContent = mo;
        });
        cycles.forEach(el => {
            el.textContent = '/ month';
        });
        badges.forEach(el => {
            el.style.display = 'none';
        });
    }
}

document.addEventListener('DOMContentLoaded', function() {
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

<?php include 'includes/footer.php'; ?>
