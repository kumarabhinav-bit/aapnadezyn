<?php
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/db.php';

$error_msg = '';

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);
    
    if($result && $result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $userStatus = $row['status'] ?? 'Active';
        if($userStatus === 'Suspended') {
            $error_msg = 'Your account has been suspended. Please contact support.';
        } elseif($userStatus === 'Deactivated') {
            $error_msg = 'Your account has been deactivated.';
        } elseif(password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            $_SESSION['user_role'] = $row['role'];
            
            if($row['role'] == 'admin') {
                header("Location: secure-admin-portal/index.php");
            } else {
                header("Location: dashboard.php");
            }
            exit();
        } else {
            $error_msg = 'Invalid password.';
        }
    } else {
        $error_msg = 'No account found with that email.';
    }
}

include 'includes/header.php';
?>

<section class="section" style="padding-top: 150px;">
    <div class="container">
        <div style="max-width: 500px; margin: 0 auto; background: var(--bg-secondary); padding: 40px; border-radius: 16px; border: 1px solid var(--glass-border);">
            <h2 style="text-align: center; margin-bottom: 2rem;">Welcome <span style="color: var(--accent);">Back</span></h2>
            
            <?php if(!empty($error_msg)): ?>
                <div style="background: #ef4444; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;"><?php echo htmlspecialchars($error_msg); ?></div>
            <?php endif; ?>
            
            <form action="login.php" method="POST">
                <div class="form-group">
                    <input type="email" name="email" class="form-control" placeholder="Email Address" required>
                </div>
                <div class="form-group">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>
                <button type="submit" name="login" class="btn" style="width: 100%;">Login</button>
            </form>
            <p style="text-align: center; margin-top: 20px; color: var(--text-muted);">Don't have an account? <a href="register.php" style="color: var(--accent);">Register</a></p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

