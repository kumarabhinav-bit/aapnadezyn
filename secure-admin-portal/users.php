<?php 
include 'includes/header.php'; 
include 'includes/sidebar.php';

// Ensure users.status column exists
$u_col = $conn->query("SHOW COLUMNS FROM users LIKE 'status'");
if ($u_col && $u_col->num_rows === 0) {
    $conn->query("ALTER TABLE users ADD COLUMN status VARCHAR(30) DEFAULT 'Active' AFTER role");
}

// Handle User Status Change (Active / Suspended / Deactivated)
if(isset($_GET['set_status']) && isset($_GET['uid'])) {
    $uid = (int)$_GET['uid'];
    $newStatus = $_GET['set_status'];
    if(in_array($newStatus, ['Active', 'Suspended', 'Deactivated']) && $uid != $_SESSION['user_id']) {
        $stSafe = $conn->real_escape_string($newStatus);
        $conn->query("UPDATE users SET status='$stSafe' WHERE id=$uid");
        header("Location: users.php?msg=" . urlencode("User status updated to $newStatus"));
        exit();
    }
}

// Handle Add User
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_user'])) {
    $name = $conn->real_escape_string(trim($_POST['name']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $role = 'user'; // Strictly enforce user role - admin account creation is disabled
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if(isset($_POST['role']) && $_POST['role'] === 'admin') {
        $error = "Security Restriction: Creating new Administrator accounts is disabled.";
    } else {
        // Check if email exists
        $check = $conn->query("SELECT id FROM users WHERE email='$email'");
        if($check && $check->num_rows > 0) {
            $error = "Email already exists!";
        } else {
            $conn->query("INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$password', 'user')");
            header("Location: users.php?msg=" . urlencode("User added successfully"));
            exit();
        }
    }
}

// Handle Delete User
if(isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    // Prevent deleting the currently logged-in admin
    if($id != $_SESSION['user_id']) {
        $conn->query("DELETE FROM users WHERE id=$id");
        header("Location: users.php?msg=" . urlencode("User deleted successfully"));
        exit();
    } else {
        $error = "You cannot delete your own account!";
    }
}
?>

<main class="main-content">
    <div class="admin-header">
        <h2>User <span style="color: var(--accent);">Management</span></h2>
    </div>

    <?php if(isset($_GET['msg'])): ?>
        <div style="background: var(--success); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </div>
    <?php endif; ?>
    <?php if(isset($error)): ?>
        <div style="background: rgba(239, 68, 68, 0.2); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.5); padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem;">
        
        <!-- Add User Form -->
        <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border); align-self: start;">
            <h3 style="margin-bottom: 20px; color: var(--accent);">Add New User</h3>
            <form action="users.php" method="POST">
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Full Name</label>
                    <input type="text" name="name" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Email Address</label>
                    <input type="email" name="email" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Password</label>
                    <input type="password" name="password" required minlength="6" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Account Role</label>
                    <input type="text" value="Standard User (Client)" readonly style="width: 100%; padding: 10px; background: rgba(255,255,255,0.05); border: 1px solid var(--glass-border); color: var(--text-muted); border-radius: 8px; cursor: not-allowed;">
                    <input type="hidden" name="role" value="user">
                    <small style="display: block; margin-top: 6px; color: #a855f7; font-size: 0.8rem;"><i class="fas fa-lock"></i> Admin account creation is permanently disabled.</small>
                </div>
                <button type="submit" name="add_user" class="btn" style="width: 100%;"><i class="fas fa-plus"></i> Create User</button>
            </form>
        </div>

        <!-- Manage Users -->
        <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border);">
            <h3 style="margin-bottom: 20px; color: var(--accent);">System Users</h3>
            <div style="overflow-x: auto;">
                <table class="data-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Joined Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $res = $conn->query("SELECT id, name, email, role, COALESCE(status, 'Active') as status, created_at FROM users ORDER BY id DESC");
                            if($res && $res->num_rows > 0) {
                                while($row = $res->fetch_assoc()) {
                                    $role_badge = $row['role'] == 'admin' ? '<span class="badge badge-warning">Admin</span>' : '<span class="badge badge-primary">User</span>';
                                    $st = $row['status'] ?: 'Active';
                                    $stClass = 'badge-success';
                                    if($st === 'Suspended') $stClass = 'badge-warning';
                                    if($st === 'Deactivated') $stClass = 'badge-danger';
                                    $stStyle = $st === 'Deactivated' ? 'background: rgba(239,68,68,0.18); color: #ef4444;' : '';
                                    $status_badge = "<span class='badge $stClass' style='$stStyle'>" . htmlspecialchars($st) . "</span>";
                                    
                                    echo "<tr>";
                                    echo "<td><strong>".htmlspecialchars($row['name'])."</strong></td>";
                                    echo "<td>".htmlspecialchars($row['email'])."</td>";
                                    echo "<td>".$role_badge."</td>";
                                    echo "<td>".$status_badge."</td>";
                                    echo "<td>".date('M d, Y', strtotime($row['created_at']))."</td>";
                                    
                                    echo "<td>";
                                    if($row['id'] != $_SESSION['user_id']) {
                                        echo "<div class='action-dropdown'>
                                            <button type='button' class='action-dropdown-btn'>Actions <i class='fas fa-chevron-down'></i></button>
                                            <div class='action-dropdown-menu'>
                                                <a href='users.php?uid=".$row['id']."&set_status=Active' class='action-dropdown-item success'><i class='fas fa-check-circle'></i> Activate</a>
                                                <a href='users.php?uid=".$row['id']."&set_status=Suspended' class='action-dropdown-item warning'><i class='fas fa-pause-circle'></i> Suspend</a>
                                                <a href='users.php?uid=".$row['id']."&set_status=Deactivated' class='action-dropdown-item danger'><i class='fas fa-ban'></i> Deactivate</a>
                                                <a href='users.php?delete_id=".$row['id']."' class='action-dropdown-item danger' onclick=\"return confirm('Permanently delete this user?');\"><i class='fas fa-trash'></i> Delete</a>
                                            </div>
                                        </div>";
                                    } else {
                                        echo "<span style='color: var(--text-muted); font-size: 0.8rem;'>(You)</span>";
                                    }
                                    echo "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='6' style='text-align:center; color: var(--text-muted);'>No users found.</td></tr>";
                            }
                            ?>
                        </tbody>
                </table>
            </div>
        </div>

    </div>
</main>
</div>
</body>
</html>


