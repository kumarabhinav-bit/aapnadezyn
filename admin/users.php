<?php 
include 'includes/header.php'; 
include 'includes/sidebar.php';

// Handle Add User
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_user'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if email exists
    $stmt_check = $conn->prepare("SELECT id FROM users WHERE email=?");
    $stmt_check->bind_param("s", $email);
    $stmt_check->execute();
    $check_res = $stmt_check->get_result();
    
    if($check_res->num_rows > 0) {
        $error = "Email already exists!";
    } else {
        $stmt_insert = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt_insert->bind_param("ssss", $name, $email, $password, $role);
        $stmt_insert->execute();
        $stmt_insert->close();
        header("Location: users.php?msg=" . urlencode("User added successfully"));
        exit();
    }
    $stmt_check->close();
}

// Handle Delete User
if(isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    // Prevent deleting the currently logged-in admin
    if($id != $_SESSION['user_id']) {
        $stmt_del = $conn->prepare("DELETE FROM users WHERE id=?");
        $stmt_del->bind_param("i", $id);
        $stmt_del->execute();
        $stmt_del->close();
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
                    <select name="role" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                        <option value="user" style="color: black;">Standard User</option>
                        <option value="admin" style="color: black;">Administrator</option>
                    </select>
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
                            <th>Joined Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = $conn->query("SELECT id, name, email, role, created_at FROM users ORDER BY id DESC");
                        if($res && $res->num_rows > 0) {
                            while($row = $res->fetch_assoc()) {
                                $role_badge = $row['role'] == 'admin' ? '<span class="badge badge-warning">Admin</span>' : '<span class="badge badge-primary">User</span>';
                                
                                echo "<tr>";
                                echo "<td><strong>".htmlspecialchars($row['name'])."</strong></td>";
                                echo "<td>".htmlspecialchars($row['email'])."</td>";
                                echo "<td>".$role_badge."</td>";
                                echo "<td>".date('M d, Y', strtotime($row['created_at']))."</td>";
                                
                                echo "<td>";
                                if($row['id'] != $_SESSION['user_id']) {
                                    echo "<a href='users.php?delete_id=".$row['id']."' class='btn btn-outline' style='padding: 5px 10px; border-color: #ef4444; color: #ef4444;' onclick=\"return confirm('Permanently delete this user?');\"><i class='fas fa-trash'></i></a>";
                                } else {
                                    echo "<span style='color: var(--text-muted); font-size: 0.8rem;'>(You)</span>";
                                }
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' style='text-align:center; color: var(--text-muted);'>No users found.</td></tr>";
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


