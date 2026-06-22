<?php 
require_once 'config/db.php';

// Fetch service details based on slug
$slug = isset($_GET['slug']) ? $_GET['slug'] : '';
$service = null;

if($slug) {
    $stmt = $conn->prepare("SELECT * FROM services WHERE slug = ?");
    if ($stmt) {
        $stmt->bind_param("s", $slug);
        $stmt->execute();
        $res = $stmt->get_result();
        if($res && $res->num_rows > 0) {
            $service = $res->fetch_assoc();
        }
        $stmt->close();
    }
}

// Fallback logic if DB doesn't have the service yet
if(!$service) {
    // We create a dummy service object based on the slug to ensure the page still looks good for demonstration
    $title = ucwords(str_replace('-', ' ', $slug));
    if(!$title) $title = "Premium Service";
    
    $service = [
        'title' => $title,
        'short_description' => "High-quality $title tailored for your business needs.",
        'full_description' => "<p>We offer industry-leading $title to help you achieve your goals. Our team of experts will work closely with you to understand your requirements and deliver a solution that exceeds your expectations.</p><br><h3>Key Features</h3><ul><li>Customized Strategy</li><li>Dedicated Support</li><li>Performance Tracking</li><li>Scalable Solutions</li></ul>",
        'price' => 'Custom Quote',
        'image' => ''
    ];
}

include 'includes/header.php'; 
?>

<!-- Hero Banner -->
<section style="padding: 180px 0 100px; background: linear-gradient(135deg, var(--bg-primary) 0%, #e0f2fe 100%); text-align: center; border-bottom: 1px solid var(--glass-border);">
    <div class="container">
        <h1 style="font-size: 3.5rem; margin-bottom: 1rem;"><?php echo htmlspecialchars($service['title']); ?></h1>
        <p style="color: var(--text-main); opacity: 0.9; max-width: 600px; margin: 0 auto 2rem; font-size: 1.2rem;">
            <?php echo htmlspecialchars($service['short_description']); ?>
        </p>
        <a href="#inquiry" class="btn" style="font-size: 1.1rem; padding: 1rem 2rem;">Get a Quote</a>
    </div>
</section>

<!-- Service Overview -->
<section class="section" style="background-color: var(--bg-primary);">
    <div class="container">
        <div style="display: flex; flex-wrap: wrap; gap: 4rem; align-items: flex-start;">
            
            <div style="flex: 2; min-width: 300px;">
                <h2 style="font-size: 2.2rem; margin-bottom: 1.5rem;">Service <span style="color: var(--accent);">Overview</span></h2>
                <div style="color: var(--text-muted); line-height: 1.8; font-size: 1.1rem;">
                    <?php echo $service['full_description']; // Echoing without htmlspecialchars to allow HTML tags like <p>, <ul> ?>
                </div>
            </div>
            
            <!-- Sticky Sidebar for Pricing & Quick Inquiry -->
            <div style="flex: 1; min-width: 300px; position: sticky; top: 100px;">
                <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border); margin-bottom: 2rem;">
                    <h3 style="margin-bottom: 1rem; font-size: 1.5rem;">Pricing</h3>
                    <div style="font-size: 2rem; font-weight: 700; color: var(--accent); margin-bottom: 1.5rem;">
                        <?php echo htmlspecialchars($service['price']); ?>
                    </div>
                    <a href="#inquiry" class="btn" style="width: 100%;">Start Project</a>
                </div>
                
                <div style="background: rgba(var(--accent-rgb), 0.1); padding: 30px; border-radius: 16px; border: 1px solid rgba(var(--accent-rgb), 0.2);">
                    <h4 style="margin-bottom: 1rem;">Need Consultation?</h4>
                    <p style="color: var(--text-muted); margin-bottom: 1.5rem; font-size: 0.95rem;">Not sure if this is the right service for you? Talk to our experts.</p>
                    <a href="contact.php" class="btn btn-outline" style="width: 100%;">Contact Us</a>
                </div>
            </div>
            
        </div>
    </div>
</section>

<!-- Inquiry Form Section -->
<section id="inquiry" class="section" style="background-color: var(--bg-secondary);">
    <div class="container">
        <div style="max-width: 600px; margin: 0 auto; background: var(--bg-primary); padding: 40px; border-radius: 16px; border: 1px solid var(--glass-border);">
            <h2 style="text-align: center; margin-bottom: 1rem;">Inquire About <span style="color: var(--accent);"><?php echo htmlspecialchars($service['title']); ?></span></h2>
            <p style="text-align: center; color: var(--text-muted); margin-bottom: 2rem;">Fill out the form below to get a custom quote for this service.</p>
            
            <?php
            if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_service_lead'])) {
                $name = $_POST['name'];
                $email = $_POST['email'];
                $phone = $_POST['phone'];
                $srv = $_POST['service'];
                $budget = $_POST['budget'];
                $message = $_POST['message'];
                
                $stmt = $conn->prepare("INSERT INTO leads (name, email, phone, service, budget, message) VALUES (?, ?, ?, ?, ?, ?)");
                if ($stmt) {
                    $stmt->bind_param("ssssss", $name, $email, $phone, $srv, $budget, $message);
                    if($stmt->execute()) {
                        echo '<div style="background: var(--success); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">Inquiry submitted successfully!</div>';
                    } else {
                        echo '<div style="background: #ef4444; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">Error submitting inquiry.</div>';
                    }
                    $stmt->close();
                } else {
                    echo '<div style="background: #ef4444; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">Database error.</div>';
                }
            }
            ?>
            
            <form action="service-detail.php?slug=<?php echo urlencode($slug); ?>#inquiry" method="POST">
                <input type="hidden" name="service" value="<?php echo htmlspecialchars($service['title']); ?>">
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
                    <select name="budget" class="form-control" required style="appearance: none; color: var(--text-muted);">
                        <option value="">Select Budget</option>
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

<?php include 'includes/footer.php'; ?>


