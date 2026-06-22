<?php include 'includes/header.php'; ?>

<section class="section" style="padding-top: 150px;">
    <div class="container">
        <div style="max-width: 500px; margin: 0 auto; background: var(--bg-secondary); padding: 40px; border-radius: 16px; border: 1px solid var(--glass-border);">
            <h2 style="text-align: center; margin-bottom: 2rem;">Create an <span style="color: var(--accent);">Account</span></h2>
            
            <?php
            if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register'])) {
                require_once 'config/db.php';
                
                $name = $_POST['name'];
                $email = $_POST['email'];
                $phone = $_POST['phone'];
                $password = $_POST['password'];
                $confirm = $_POST['confirm_password'];
                
                if($password !== $confirm) {
                    echo '<div style="background: #ef4444; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">Passwords do not match.</div>';
                } else {
                    // Check if email exists
                    $stmt_check = $conn->prepare("SELECT id FROM users WHERE email = ?");
                    $stmt_check->bind_param("s", $email);
                    $stmt_check->execute();
                    $check_res = $stmt_check->get_result();
                    
                    if($check_res->num_rows > 0) {
                        echo '<div style="background: #ef4444; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">Email already registered.</div>';
                    } else {
                        $hashed = password_hash($password, PASSWORD_BCRYPT);
                        $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, 'user')");
                        if ($stmt) {
                            $stmt->bind_param("ssss", $name, $email, $phone, $hashed);
                            if($stmt->execute()) {
                                echo '<div style="background: var(--success); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">Registration successful. <a href="login.php" style="text-decoration: underline;">Login now</a></div>';
                            } else {
                                echo '<div style="background: #ef4444; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">Error: Registration failed.</div>';
                            }
                            $stmt->close();
                        } else {
                            echo '<div style="background: #ef4444; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">Database error.</div>';
                        }
                    }
                    $stmt_check->close();
                }
            }
            ?>
            
            <form action="register.php" method="POST">
                <div class="form-group">
                    <input type="text" name="name" class="form-control" placeholder="Full Name" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" class="form-control" placeholder="Email Address" required>
                </div>
                <div class="form-group">
                    <input type="text" name="phone" class="form-control" placeholder="Phone Number" required>
                </div>
                <div class="form-group">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>
                <div class="form-group">
                    <input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password" required>
                </div>
                <button type="submit" name="register" class="btn" style="width: 100%;">Register</button>
            </form>
            <p style="text-align: center; margin-top: 20px; color: var(--text-muted);">Already have an account? <a href="login.php" style="color: var(--accent);">Login</a></p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

