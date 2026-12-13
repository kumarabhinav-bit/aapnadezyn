<?php
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}

// If already logged in as admin, redirect to admin dashboard
if(isset($_SESSION['user_id']) && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
    header("Location: index.php");
    exit();
}

require_once __DIR__ . '/../config/db.php';

$error_msg = '';

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_login'])) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if(empty($email) || empty($password)) {
        $error_msg = 'Please enter both email and password.';
    } else {
        $stmt = $conn->prepare("SELECT id, name, password, role FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();
        
        if($res && $res->num_rows === 1) {
            $user = $res->fetch_assoc();
            
            // Strictly check for admin role
            if($user['role'] !== 'admin') {
                $error_msg = 'Access Denied: Administrator privileges required.';
            } elseif(password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = 'admin';
                
                header("Location: index.php");
                exit();
            } else {
                $error_msg = 'Invalid email or password.';
            }
        } else {
            $error_msg = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Admin Authentication | Aapna Dezyn</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #0b1120;
            color: #f8fafc;
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 20px;
        }
        .admin-login-card {
            width: 100%;
            max-width: 440px;
            background: #111827;
            border: 1px solid rgba(113, 42, 226, 0.25);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.5);
            position: relative;
            overflow: hidden;
        }
        .admin-login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #712ae2, #9333ea, #3b82f6);
        }
        .logo-wrap {
            text-align: center;
            margin-bottom: 25px;
        }
        .logo-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 56px;
            height: 56px;
            border-radius: 14px;
            background: rgba(113, 42, 226, 0.15);
            border: 1px solid rgba(113, 42, 226, 0.35);
            color: #a855f7;
            font-size: 24px;
            margin-bottom: 12px;
        }
        .title {
            font-size: 1.6rem;
            font-weight: 700;
            color: #ffffff;
            margin: 0 0 6px;
        }
        .subtitle {
            color: #94a3b8;
            font-size: 0.9rem;
            margin: 0;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.88rem;
            font-weight: 500;
            color: #cbd5e1;
        }
        .input-wrap {
            position: relative;
        }
        .input-wrap i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
        }
        .input-control {
            width: 100%;
            padding: 12px 14px 12px 42px;
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 10px;
            color: #f8fafc;
            font-size: 0.95rem;
            outline: none;
            transition: all 0.2s ease;
            box-sizing: border-box;
        }
        .input-control:focus {
            border-color: #712ae2;
            box-shadow: 0 0 0 3px rgba(113, 42, 226, 0.25);
        }
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: #712ae2;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
        }
        .btn-submit:hover {
            background: #5e1fc4;
            transform: translateY(-1px);
            box-shadow: 0 8px 25px rgba(113, 42, 226, 0.4);
        }
        .alert-error {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.4);
            color: #fca5a5;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 0.9rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .security-badge {
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #1e293b;
            text-align: center;
            font-size: 0.8rem;
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }
    </style>
</head>
<body>

<div class="admin-login-card">
    <div class="logo-wrap">
        <div class="logo-badge">
            <i class="fas fa-shield-alt"></i>
        </div>
        <h1 class="title">Admin Portal</h1>
        <p class="subtitle">Authorized Personnel Only</p>
    </div>

    <?php if(!empty($error_msg)): ?>
        <div class="alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <span><?php echo htmlspecialchars($error_msg); ?></span>
        </div>
    <?php endif; ?>

    <form action="login.php" method="POST" autocomplete="off">
        <div class="form-group">
            <label class="form-label">Admin Email</label>
            <div class="input-wrap">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" class="input-control" placeholder="admin@domain.com" required autofocus>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Password</label>
            <div class="input-wrap">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" class="input-control" placeholder="••••••••••••" required>
            </div>
        </div>

        <button type="submit" name="admin_login" class="btn-submit">
            <i class="fas fa-sign-in-alt"></i> Sign In to Portal
        </button>
    </form>

    <div class="security-badge">
        <i class="fas fa-lock"></i>
        <span>Encrypted Management Session</span>
    </div>
</div>

</body>
</html>
