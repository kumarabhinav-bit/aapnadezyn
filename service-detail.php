<?php
require_once 'config/db.php';

// Fetch service details based on slug
$slug = isset($_GET['slug']) ? $conn->real_escape_string($_GET['slug']) : '';
$service = null;

if ($slug) {
    $sql = "SELECT * FROM services WHERE slug = '$slug'";
    $res = $conn->query($sql);
    if ($res && $res->num_rows > 0) {
        $service = $res->fetch_assoc();
    }
}

// Fallback logic if DB doesn't have the service yet
if (!$service) {
    $title = ucwords(str_replace('-', ' ', $slug));
    if (!$title) $title = "Premium Service";

    $service = [
        'title'             => $title,
        'short_description' => "High-quality $title tailored for your business needs.",
        'full_description'  => "<p>We offer industry-leading $title to help you achieve your goals. Our team of experts works closely with you to understand your requirements and deliver a solution that exceeds your expectations.</p><br><h3>Key Features</h3><ul><li>Customized Strategy</li><li>Dedicated Support</li><li>Performance Tracking</li><li>Scalable Solutions</li></ul>",
        'price'             => 'Custom Quote',
        'image'             => '',
        'banner_image'      => '',
        'welcome_message'   => '',
        'demo_examples'     => '',
        'workflow_steps'    => '',
        'pricing_plans'     => '',
        'approach_title'    => '',
        'approach_message'  => '',
    ];
}

// Parse JSON fields with smart defaults
$srvTitle = $service['title'];
$welcomeMsg = !empty($service['welcome_message'])
    ? $service['welcome_message']
    : "Welcome to our $srvTitle Studio — tailored digital craft designed to elevate your brand and accelerate growth.";

$demos = !empty($service['demo_examples']) ? json_decode($service['demo_examples'], true) : [];
if (!is_array($demos)) $demos = [];

// Fallback to portfolio items if no custom demos were added for this service yet
if (empty($demos)) {
    $safeWord = $conn->real_escape_string(explode(' ', trim($srvTitle))[0] ?? '');
    $portSql = "SELECT title, description, image_url, link FROM portfolio WHERE category LIKE '%$safeWord%' OR title LIKE '%$safeWord%' ORDER BY id DESC LIMIT 3";
    $portRes = $conn->query($portSql);
    if (!$portRes || $portRes->num_rows === 0) {
        $portRes = $conn->query("SELECT title, description, image_url, link FROM portfolio ORDER BY id DESC LIMIT 3");
    }
    if ($portRes && $portRes->num_rows > 0) {
        while ($p = $portRes->fetch_assoc()) {
            $demoLink = (!empty($p['link']) && $p['link'] !== '#') ? $p['link'] : '';
            $demos[] = [
                'title'       => $p['title'],
                'description' => substr(strip_tags($p['description']), 0, 120) . '...',
                'image'       => $p['image_url'],
                'demo_url'    => $demoLink,
            ];
        }
    }
}

$steps = !empty($service['workflow_steps']) ? json_decode($service['workflow_steps'], true) : [];
if (!is_array($steps) || empty($steps)) {
    $steps = [
        ['title' => 'Discovery & Strategy', 'description' => "We understand your goals, audience, and exact requirements for $srvTitle.", 'icon' => 'fas fa-lightbulb'],
        ['title' => 'Design & Prototype', 'description' => 'We craft clean wireframes and visual concepts aligned with your brand identity.', 'icon' => 'fas fa-pencil-ruler'],
        ['title' => 'Build & Quality Check', 'description' => 'Our specialists execute with precision and test every detail thoroughly.', 'icon' => 'fas fa-cogs'],
        ['title' => 'Launch & Growth', 'description' => 'We deliver on time and provide ongoing support so your results keep growing.', 'icon' => 'fas fa-rocket'],
    ];
}

$plans = !empty($service['pricing_plans']) ? json_decode($service['pricing_plans'], true) : [];
if (!is_array($plans)) $plans = [];

$approachTitle = !empty($service['approach_title'])
    ? $service['approach_title']
    : "Ready to Transform Your Business with $srvTitle?";
$approachMsg = !empty($service['approach_message'])
    ? $service['approach_message']
    : "Let's turn your vision into reality. Share your requirements below and our experts will get back to you within 24 hours with a personalized roadmap and quote.";

$detailBanner = !empty($service['banner_image']) ? $service['banner_image'] : ($service['image'] ?? '');

include 'includes/header.php';
?>

<style>
.srv-welcome-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 18px;
    border-radius: 50px;
    background: rgba(var(--accent-rgb), 0.12);
    border: 1px solid rgba(var(--accent-rgb), 0.25);
    color: var(--accent);
    font-weight: 600;
    font-size: 0.92rem;
    margin-bottom: 1.5rem;
    max-width: 780px;
}
.srv-banner-frame {
    margin: 2.5rem auto 0;
    max-width: 1000px;
    border-radius: 22px;
    overflow: hidden;
    border: 1px solid var(--glass-border);
    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.12);
}
.srv-banner-frame img {
    width: 100%;
    max-height: 440px;
    object-fit: cover;
    display: block;
}
.srv-demo-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}
.srv-demo-card {
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    border-radius: 18px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.srv-demo-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 18px 40px rgba(var(--accent-rgb), 0.12);
}
.srv-demo-thumb {
    width: 100%;
    height: 210px;
    object-fit: cover;
    display: block;
    background: rgba(var(--accent-rgb), 0.06);
}
.srv-workflow-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 1.75rem;
    position: relative;
}
.srv-step-card {
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    border-radius: 18px;
    padding: 28px 24px;
    position: relative;
    transition: transform 0.3s ease, border-color 0.3s ease;
}
.srv-step-card:hover {
    transform: translateY(-5px);
    border-color: var(--accent);
}
.srv-step-num {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    border-radius: 12px;
    background: var(--accent);
    color: #ffffff;
    font-weight: 800;
    font-size: 1rem;
    margin-bottom: 1rem;
    box-shadow: 0 8px 20px rgba(var(--accent-rgb), 0.3);
}
.srv-pricing-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 2rem;
    align-items: stretch;
}
.srv-price-card {
    background: var(--bg-white);
    border: 1.5px solid var(--glass-border);
    border-radius: 22px;
    padding: 34px 28px;
    display: flex;
    flex-direction: column;
    position: relative;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.srv-price-card.popular {
    border-color: var(--accent);
    box-shadow: 0 20px 50px rgba(var(--accent-rgb), 0.16);
}
.srv-popular-tag {
    position: absolute;
    top: -13px;
    right: 24px;
    background: var(--accent);
    color: #fff;
    font-size: 0.75rem;
    font-weight: 700;
    padding: 4px 14px;
    border-radius: 20px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.srv-feature-list {
    list-style: none;
    margin: 1.5rem 0 2rem;
    padding: 0;
    flex-grow: 1;
}
.srv-feature-list li {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 10px;
    color: var(--text-muted);
    font-size: 0.95rem;
}
.srv-feature-list li i {
    color: var(--success);
    margin-top: 4px;
}
</style>

<!-- 1. Welcome Message & Hero Banner -->
<section style="padding: 150px 0 80px; background: radial-gradient(circle at top, rgba(var(--accent-rgb), 0.12), var(--bg-primary)); text-align: center; border-bottom: 1px solid var(--glass-border);">
    <div class="container">
        <div class="srv-welcome-badge">
            <i class="fas fa-sparkles"></i>
            <span><?php echo htmlspecialchars($welcomeMsg); ?></span>
        </div>
        <h1 style="font-size: clamp(2.2rem, 4.5vw, 3.5rem); margin-bottom: 1rem;">
            <?php echo htmlspecialchars($srvTitle); ?>
        </h1>
        <p style="color: var(--text-muted); max-width: 680px; margin: 0 auto 2rem; font-size: 1.15rem;">
            <?php echo htmlspecialchars($service['short_description']); ?>
        </p>
        <div style="display: flex; gap: 14px; justify-content: center; flex-wrap: wrap;">
            <a href="#pricing" class="btn">View Pricing</a>
            <a href="#inquiry" class="btn btn-outline">Get Free Quote</a>
        </div>

        <?php if (!empty($detailBanner)): ?>
            <div class="srv-banner-frame">
                <img src="<?php echo htmlspecialchars($detailBanner); ?>" alt="<?php echo htmlspecialchars($srvTitle); ?>">
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- 2. About the Service -->
<section class="section" style="background-color: var(--bg-primary);">
    <div class="container">
        <div style="display: flex; flex-wrap: wrap; gap: 3.5rem; align-items: flex-start;">
            <div style="flex: 2; min-width: 300px;">
                <h2 style="font-size: 2.2rem; margin-bottom: 1.5rem;">About This <span style="color: var(--accent);">Service</span></h2>
                <div style="color: var(--text-muted); line-height: 1.85; font-size: 1.08rem;">
                    <?php echo $service['full_description']; ?>
                </div>
            </div>

            <div style="flex: 1; min-width: 280px; position: sticky; top: 110px;">
                <div style="background: var(--bg-secondary); padding: 30px; border-radius: 18px; border: 1px solid var(--glass-border); margin-bottom: 1.5rem;">
                    <h3 style="margin-bottom: 0.6rem; font-size: 1.35rem;">Starting From</h3>
                    <div style="font-size: 2.1rem; font-weight: 800; color: var(--accent); margin-bottom: 1.25rem;">
                        <?php echo htmlspecialchars($service['price']); ?>
                    </div>
                    <a href="#pricing" class="btn" style="width: 100%; text-align: center; margin-bottom: 10px;">See Full Packages</a>
                    <a href="#inquiry" class="btn btn-outline" style="width: 100%; text-align: center;">Request Custom Quote</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. Examples & Demos Built by Us -->
<?php if (!empty($demos)): ?>
<section class="section" style="background-color: var(--bg-secondary);">
    <div class="container">
        <div style="text-align: center; max-width: 650px; margin: 0 auto 3rem;">
            <h2 style="font-size: 2.3rem; margin-bottom: 0.75rem;">Examples & <span style="color: var(--accent);">Live Demos</span></h2>
            <p style="color: var(--text-muted);">Explore real-world work and interactive demos we have crafted for our clients.</p>
        </div>
        <div class="srv-demo-grid">
            <?php foreach ($demos as $demo): ?>
                <div class="srv-demo-card">
                    <?php if (!empty($demo['image'])): ?>
                        <img src="<?php echo htmlspecialchars($demo['image']); ?>" alt="<?php echo htmlspecialchars($demo['title']); ?>" class="srv-demo-thumb">
                    <?php else: ?>
                        <div class="srv-demo-thumb" style="display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-laptop-code" style="font-size: 3rem; color: var(--accent); opacity: 0.6;"></i>
                        </div>
                    <?php endif; ?>
                    <div style="padding: 24px; display: flex; flex-direction: column; flex-grow: 1;">
                        <h3 style="font-size: 1.25rem; margin-bottom: 0.6rem;"><?php echo htmlspecialchars($demo['title']); ?></h3>
                        <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 1.25rem; flex-grow: 1;">
                            <?php echo htmlspecialchars($demo['description']); ?>
                        </p>
                        <?php if (!empty($demo['demo_url'])): ?>
                            <a href="<?php echo htmlspecialchars($demo['demo_url']); ?>" target="_blank" class="btn btn-outline" style="width: 100%; text-align: center;">
                                <i class="fas fa-external-link-alt"></i> View Live Demo
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 4. How It Works (Visual Step-by-Step Process) -->
<section class="section" style="background-color: var(--bg-primary);">
    <div class="container">
        <div style="text-align: center; max-width: 650px; margin: 0 auto 3rem;">
            <h2 style="font-size: 2.3rem; margin-bottom: 0.75rem;">How It <span style="color: var(--accent);">Works</span></h2>
            <p style="color: var(--text-muted);">A clear, transparent step-by-step workflow from your first idea to final launch.</p>
        </div>
        <div class="srv-workflow-grid">
            <?php foreach ($steps as $i => $step): ?>
                <div class="srv-step-card">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
                        <div class="srv-step-num"><?php echo str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT); ?></div>
                        <i class="<?php echo htmlspecialchars($step['icon'] ?? 'fas fa-check-circle'); ?>" style="font-size: 1.6rem; color: var(--accent); opacity: 0.8;"></i>
                    </div>
                    <h3 style="font-size: 1.2rem; margin-bottom: 0.6rem;"><?php echo htmlspecialchars($step['title']); ?></h3>
                    <p style="color: var(--text-muted); font-size: 0.94rem; margin: 0;">
                        <?php echo htmlspecialchars($step['description']); ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 5. Dedicated Service Pricing -->
<section id="pricing" class="section" style="background-color: var(--bg-secondary);">
    <div class="container">
        <div style="text-align: center; max-width: 650px; margin: 0 auto 3rem;">
            <h2 style="font-size: 2.3rem; margin-bottom: 0.75rem;">Transparent <span style="color: var(--accent);">Pricing</span></h2>
            <p style="color: var(--text-muted);">Choose the package that best fits your business goals for <?php echo htmlspecialchars($srvTitle); ?>.</p>
        </div>

        <?php if (!empty($plans)): ?>
            <div class="srv-pricing-grid">
                <?php foreach ($plans as $plan): ?>
                    <div class="srv-price-card <?php echo !empty($plan['is_popular']) ? 'popular' : ''; ?>">
                        <?php if (!empty($plan['is_popular'])): ?>
                            <span class="srv-popular-tag">Most Popular</span>
                        <?php endif; ?>
                        <h3 style="font-size: 1.35rem; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($plan['name']); ?></h3>
                        <div style="display: flex; align-items: baseline; gap: 8px; margin-bottom: 0.5rem;">
                            <span style="font-size: 2.2rem; font-weight: 800; color: var(--accent);"><?php echo htmlspecialchars($plan['price']); ?></span>
                            <?php if (!empty($plan['billing'])): ?>
                                <span style="color: var(--text-muted); font-size: 0.9rem;">/ <?php echo htmlspecialchars($plan['billing']); ?></span>
                            <?php endif; ?>
                        </div>
                        <ul class="srv-feature-list">
                            <?php foreach (($plan['features'] ?? []) as $feat): ?>
                                <li><i class="fas fa-check-circle"></i> <span><?php echo htmlspecialchars($feat); ?></span></li>
                            <?php endforeach; ?>
                        </ul>
                        <a href="#inquiry"
                           onclick="selectServicePlan('<?php echo htmlspecialchars(addslashes($plan['name'] . ' (' . $plan['price'] . ')')); ?>')"
                           class="btn <?php echo !empty($plan['is_popular']) ? '' : 'btn-outline'; ?>"
                           style="width: 100%; text-align: center;">
                            Choose <?php echo htmlspecialchars($plan['name']); ?>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="max-width: 520px; margin: 0 auto; text-align: center;" class="srv-price-card popular">
                <h3 style="font-size: 1.5rem; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($srvTitle); ?> Package</h3>
                <div style="font-size: 2.5rem; font-weight: 800; color: var(--accent); margin: 0.75rem 0;">
                    <?php echo htmlspecialchars($service['price']); ?>
                </div>
                <p style="color: var(--text-muted); margin-bottom: 1.5rem;">Tailored pricing based on your exact features, timeline, and business scale.</p>
                <a href="#inquiry" class="btn" style="width: 100%; text-align: center;">Get Personalized Quote</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- 6. Final Client Approach Message & Inquiry Form -->
<section id="inquiry" class="section" style="background-color: var(--bg-primary);">
    <div class="container">
        <div style="max-width: 760px; margin: 0 auto 3rem; text-align: center; background: linear-gradient(135deg, rgba(var(--accent-rgb), 0.12), rgba(var(--accent-rgb), 0.03)); padding: 40px 30px; border-radius: 22px; border: 1px solid rgba(var(--accent-rgb), 0.22);">
            <h2 style="font-size: 2.1rem; margin-bottom: 0.85rem;"><?php echo htmlspecialchars($approachTitle); ?></h2>
            <p style="color: var(--text-muted); font-size: 1.05rem; margin: 0; line-height: 1.7;">
                <?php echo htmlspecialchars($approachMsg); ?>
            </p>
        </div>

        <div style="max-width: 620px; margin: 0 auto; background: var(--bg-secondary); padding: 40px; border-radius: 20px; border: 1px solid var(--glass-border);">
            <h3 style="text-align: center; font-size: 1.6rem; margin-bottom: 0.5rem;">Start Your <span style="color: var(--accent);"><?php echo htmlspecialchars($srvTitle); ?></span> Project</h3>
            <p style="text-align: center; color: var(--text-muted); margin-bottom: 2rem;">Fill out the form below and we will reach out shortly.</p>

            <?php
            if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_service_lead'])) {
                $name = $conn->real_escape_string($_POST['name']);
                $email = $conn->real_escape_string($_POST['email']);
                $phone = $conn->real_escape_string($_POST['phone']);
                $srv = $conn->real_escape_string($_POST['service']);
                $budget = $conn->real_escape_string($_POST['budget']);
                $message = $conn->real_escape_string($_POST['message']);

                $sql = "INSERT INTO leads (name, email, phone, service, budget, message) VALUES ('$name', '$email', '$phone', '$srv', '$budget', '$message')";

                if ($conn->query($sql) === TRUE) {
                    echo '<div style="background: var(--success); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">Inquiry submitted successfully! We will contact you soon.</div>';
                } else {
                    echo '<div style="background: #ef4444; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">Error submitting inquiry.</div>';
                }
            }
            ?>

            <form action="service-detail.php?slug=<?php echo urlencode($slug); ?>#inquiry" method="POST">
                <input type="hidden" name="service" value="<?php echo htmlspecialchars($srvTitle); ?>">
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
                    <select name="budget" id="service-budget-select" class="form-control" required style="appearance: none; color: var(--text-muted);">
                        <option value="">Select Budget / Package</option>
                        <?php foreach ($plans as $plan): ?>
                            <?php $planOpt = $plan['name'] . ' (' . $plan['price'] . ')'; ?>
                            <option value="<?php echo htmlspecialchars($planOpt); ?>"><?php echo htmlspecialchars($planOpt); ?></option>
                        <?php endforeach; ?>
                        <option value="Under ₹10,000">Under ₹10,000</option>
                        <option value="₹10,000 - ₹30,000">₹10,000 - ₹30,000</option>
                        <option value="₹30,000 - ₹1,00,000">₹30,000 - ₹1,00,000</option>
                        <option value="₹1,00,000 - ₹5,00,000">₹1,00,000 - ₹5,00,000</option>
                        <option value="₹5,00,000+">₹5,00,000+</option>
                    </select>
                </div>
                <div class="form-group">
                    <textarea name="message" class="form-control" rows="4" placeholder="Briefly describe your project..." required></textarea>
                </div>
                <button type="submit" name="submit_service_lead" class="btn" style="width: 100%;">Submit Inquiry</button>
            </form>
        </div>
    </div>
</section>

<script>
function selectServicePlan(planLabel) {
    const sel = document.getElementById('service-budget-select');
    if (sel) {
        sel.value = planLabel;
    }
}
</script>

<?php include 'includes/footer.php'; ?>
