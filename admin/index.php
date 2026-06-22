<?php 
include 'includes/header.php'; 
include 'includes/sidebar.php';
?>

<main class="main-content">
    <div class="admin-header">
        <h2>Dashboard <span style="color: var(--accent);">Overview</span></h2>
        <div>
            Welcome back, <strong style="color: var(--accent);"><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>
        </div>
    </div>
    
    <?php
    $leads_count = $conn->query("SELECT COUNT(*) as total FROM leads")->fetch_assoc()['total'];
    $users_count = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='user'")->fetch_assoc()['total'];
    $proj_count = $conn->query("SELECT COUNT(*) as total FROM projects")->fetch_assoc()['total'];
    $new_leads_count = $conn->query("SELECT COUNT(*) as total FROM leads WHERE status='New'")->fetch_assoc()['total'];
    ?>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; margin-bottom: 3rem;">
        <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border); text-align: center;">
            <i class="fas fa-users" style="font-size: 2.5rem; color: var(--accent); margin-bottom: 15px;"></i>
            <h3 style="font-size: 2rem;"><?php echo $users_count; ?></h3>
            <p style="color: var(--text-muted);">Registered Users</p>
        </div>
        <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border); text-align: center;">
            <i class="fas fa-envelope-open-text" style="font-size: 2.5rem; color: #10B981; margin-bottom: 15px;"></i>
            <h3 style="font-size: 2rem;"><?php echo $leads_count; ?></h3>
            <p style="color: var(--text-muted);">Total Leads</p>
        </div>
        <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border); text-align: center;">
            <i class="fas fa-bell" style="font-size: 2.5rem; color: #F59E0B; margin-bottom: 15px;"></i>
            <h3 style="font-size: 2rem;"><?php echo $new_leads_count; ?></h3>
            <p style="color: var(--text-muted);">New Unread Leads</p>
        </div>
        <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border); text-align: center;">
            <i class="fas fa-project-diagram" style="font-size: 2.5rem; color: #3B82F6; margin-bottom: 15px;"></i>
            <h3 style="font-size: 2rem;"><?php echo $proj_count; ?></h3>
            <p style="color: var(--text-muted);">Active Projects</p>
        </div>
    </div>

    <!-- Recent Leads -->
    <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h3 style="margin: 0;">Recent Leads</h3>
            <a href="leads.php" style="color: var(--accent);">View All</a>
        </div>
        
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Service</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $leads_sql = "SELECT * FROM leads ORDER BY created_at DESC LIMIT 5";
                    $leads_res = $conn->query($leads_sql);
                    if($leads_res && $leads_res->num_rows > 0) {
                        while($row = $leads_res->fetch_assoc()) {
                            $statusClass = 'badge-primary';
                            if($row['status'] == 'New') $statusClass = 'badge-warning';
                            if($row['status'] == 'Converted') $statusClass = 'badge-success';
                            
                            echo '<tr>';
                            echo '<td>' . htmlspecialchars($row['name']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['email']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['service']) . '</td>';
                            echo '<td><span class="badge '.$statusClass.'">' . htmlspecialchars($row['status']) . '</span></td>';
                            echo '<td>' . date('M d, Y', strtotime($row['created_at'])) . '</td>';
                            echo '</tr>';
                        }
                    } else {
                        echo '<tr><td colspan="5" style="text-align: center; color: var(--text-muted);">No leads found.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</div>
</body>
</html>

