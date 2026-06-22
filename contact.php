<?php include 'includes/header.php'; ?>

<!-- Page Header -->
<section style="padding: 150px 0 80px; background: radial-gradient(circle at top, rgba(var(--accent-rgb), 0.1), var(--bg-primary)); text-align: center;">
    <div class="container">
        <h1 style="font-size: 3rem; margin-bottom: 1rem;"><span style="color: var(--accent);">Contact</span> Us</h1>
        <p style="color: var(--text-muted); max-width: 600px; margin: 0 auto;">Have a project in mind? Let's discuss how we can help you achieve your digital goals.</p>
    </div>
</section>

<!-- Contact Form Section -->
<section class="section">
    <div class="container">
        <div style="display: flex; flex-wrap: wrap; gap: 4rem;">
            <!-- Contact Info -->
            <div style="flex: 1; min-width: 300px;">
                <h2 style="margin-bottom: 1.5rem;">Get In <span style="color: var(--accent);">Touch</span></h2>
                <p style="color: var(--text-muted); margin-bottom: 2rem;">Fill out the form and our team will get back to you within 24 hours.</p>
                
                <div style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 1rem;">
                    <div style="width: 50px; height: 50px; background: rgba(var(--accent-rgb), 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-map-marker-alt" style="color: var(--accent); font-size: 1.2rem;"></i>
                    </div>
                    <div>
                        <h4 style="margin-bottom: 0.2rem;">Our Location</h4>
                        <p style="color: var(--text-muted); font-size: 0.9rem;"><?php echo htmlspecialchars($global_settings['contact_address'] ?? '123 Innovation Drive, Tech City, 10010'); ?></p>
                    </div>
                </div>
                
                <div style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 1rem;">
                    <div style="width: 50px; height: 50px; background: rgba(var(--accent-rgb), 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-phone" style="color: var(--accent); font-size: 1.2rem;"></i>
                    </div>
                    <div>
                        <h4 style="margin-bottom: 0.2rem;">Phone Number</h4>
                        <p style="color: var(--text-muted); font-size: 0.9rem;"><?php echo htmlspecialchars($global_settings['contact_phone'] ?? '+1 234 567 8900'); ?></p>
                    </div>
                </div>
                
                <div style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 1rem;">
                    <div style="width: 50px; height: 50px; background: rgba(var(--accent-rgb), 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-envelope" style="color: var(--accent); font-size: 1.2rem;"></i>
                    </div>
                    <div>
                        <h4 style="margin-bottom: 0.2rem;">Email Address</h4>
                        <p style="color: var(--text-muted); font-size: 0.9rem;"><?php echo htmlspecialchars($global_settings['contact_email'] ?? 'hello@aapnadezyn.com'); ?></p>
                    </div>
                </div>
            </div>
            
            <!-- Form -->
            <div style="flex: 1; min-width: 300px; background: var(--bg-secondary); padding: 40px; border-radius: 16px; border: 1px solid var(--glass-border);">
                <?php
                if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_lead'])) {
                    require_once 'config/db.php';
                    
                    $name = $_POST['name'];
                    $email = $_POST['email'];
                    $phone = $_POST['phone'];
                    $service = $_POST['service'];
                    $budget = $_POST['budget'];
                    $message = $_POST['message'];
                    
                    $stmt = $conn->prepare("INSERT INTO leads (name, email, phone, service, budget, message) VALUES (?, ?, ?, ?, ?, ?)");
                    if ($stmt) {
                        $stmt->bind_param("ssssss", $name, $email, $phone, $service, $budget, $message);
                        if($stmt->execute()) {
                            echo '<div style="background: var(--success); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">Thank you! Your inquiry has been submitted successfully. We will contact you soon.</div>';
                        } else {
                            echo '<div style="background: #ef4444; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">Error: Could not submit your request.</div>';
                        }
                        $stmt->close();
                    } else {
                        echo '<div style="background: #ef4444; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">Database error.</div>';
                    }
                }
                ?>
                <form action="contact.php" method="POST">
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
                        <select name="service" class="form-control" required style="appearance: none; color: var(--text-muted);">
                            <option value="">Select Service Type</option>
                            <?php
                            $srv_list = $conn->query("SELECT title FROM services ORDER BY title ASC");
                            if($srv_list && $srv_list->num_rows > 0) {
                                while($s = $srv_list->fetch_assoc()) {
                                    $sel = (isset($_GET['plan']) || isset($_GET['service'])) && (stripos($s['title'], $_GET['plan'] ?? '') !== false || stripos($s['title'], $_GET['service'] ?? '') !== false) ? 'selected' : '';
                                    echo '<option value="'.htmlspecialchars($s['title']).'" '.$sel.'>'.htmlspecialchars($s['title']).'</option>';
                                }
                            }
                            ?>
                            <option value="Other">Other / Custom</option>
                        </select>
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
                    <button type="submit" name="submit_lead" class="btn" style="width: 100%;">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

