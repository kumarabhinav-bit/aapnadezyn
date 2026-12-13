<?php 
include 'includes/header.php'; 
include 'includes/sidebar.php';

// Handle Delete Subscriber
if(isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    $conn->query("DELETE FROM newsletter_subscribers WHERE id=$id");
    header("Location: newsletter.php?msg=" . urlencode("Subscriber deleted successfully"));
    exit();
}

// Handle Toggle Status
if(isset($_GET['toggle_id'])) {
    $id = (int)$_GET['toggle_id'];
    // get current status
    $res = $conn->query("SELECT status FROM newsletter_subscribers WHERE id=$id");
    if($res && $res->num_rows > 0) {
        $current = $res->fetch_assoc()['status'];
        $new_status = ($current == 'Subscribed') ? 'Unsubscribed' : 'Subscribed';
        $conn->query("UPDATE newsletter_subscribers SET status='$new_status' WHERE id=$id");
    }
    header("Location: newsletter.php");
    exit();
}
?>

<main class="main-content">
    <div class="admin-header">
        <h2>Newsletter <span style="color: var(--accent);">Subscribers</span></h2>
    </div>

    <?php if(isset($_GET['msg'])): ?>
        <div style="background: var(--success); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </div>
    <?php endif; ?>

    <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="color: var(--accent); margin: 0;">Subscriber List</h3>
            <button class="btn btn-outline" onclick="alert('Export to CSV functionality coming soon!')"><i class="fas fa-file-export"></i> Export CSV</button>
        </div>
        
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Email Address</th>
                        <th>Status</th>
                        <th>Subscribed Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = $conn->query("SELECT * FROM newsletter_subscribers ORDER BY subscribed_at DESC");
                    if($res && $res->num_rows > 0) {
                        while($row = $res->fetch_assoc()) {
                            $status_badge = $row['status'] == 'Subscribed' ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-warning">Unsubscribed</span>';
                            
                            echo "<tr>";
                            echo "<td><strong>".htmlspecialchars($row['email'])."</strong></td>";
                            echo "<td><a href='newsletter.php?toggle_id=".$row['id']."' title='Click to toggle'>".$status_badge."</a></td>";
                            echo "<td>".date('M d, Y h:i A', strtotime($row['subscribed_at']))."</td>";
                            
                            echo "<td><a href='newsletter.php?delete_id=".$row['id']."' class='btn btn-outline' style='padding: 5px 10px; border-color: #ef4444; color: #ef4444;' onclick=\"return confirm('Permanently delete this subscriber?');\"><i class='fas fa-trash'></i></a></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' style='text-align:center; color: var(--text-muted);'>No newsletter subscribers yet.</td></tr>";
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

