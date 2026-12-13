<?php 
include 'includes/header.php'; 
include 'includes/sidebar.php';
?>

<main class="main-content">
    <div class="admin-header">
        <h2>Leads <span style="color: var(--accent);">Management</span></h2>
    </div>
    
    <?php if(isset($_GET['msg'])): ?>
        <div style="background: var(--success); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </div>
    <?php endif; ?>

    <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border);">
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>Details</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $leads_sql = "SELECT * FROM leads ORDER BY created_at DESC";
                    $leads_res = $conn->query($leads_sql);
                    if($leads_res && $leads_res->num_rows > 0) {
                        while($row = $leads_res->fetch_assoc()) {
                            $statusClass = 'badge-primary';
                            if($row['status'] == 'New') $statusClass = 'badge-warning';
                            if($row['status'] == 'Converted') $statusClass = 'badge-success';
                            
                            echo '<tr>';
                            echo '<td><strong>' . htmlspecialchars($row['name']) . '</strong><br><small style="color:var(--text-muted)">' . date('M d, Y', strtotime($row['created_at'])) . '</small></td>';
                            echo '<td><a href="mailto:' . htmlspecialchars($row['email']) . '" style="color:var(--accent)">' . htmlspecialchars($row['email']) . '</a><br>' . htmlspecialchars($row['phone']) . '</td>';
                            echo '<td><span style="color:var(--accent)">' . htmlspecialchars($row['service']) . '</span><br>' . htmlspecialchars($row['budget']) . '</td>';
                            echo '<td>
                                <button type="button" class="btn btn-outline" style="padding: 5px 10px; font-size: 0.8rem;" onclick="viewMessage('.$row['id'].')"><i class="fas fa-eye"></i> View</button>
                                <div id="msgData_'.$row['id'].'" style="display:none;">'.htmlspecialchars($row['message']).'</div>
                                <div id="msgName_'.$row['id'].'" style="display:none;">'.htmlspecialchars($row['name']).'</div>
                            </td>';
                            echo '<td><span class="badge '.$statusClass.'">' . htmlspecialchars($row['status']) . '</span></td>';
                            echo '<td>
                                <form action="lead-action.php" method="POST" style="display:flex; gap:10px; align-items:center;">
                                    <input type="hidden" name="lead_id" value="'.$row['id'].'">
                                    <select name="status" style="padding: 5px; border-radius: 4px; background: rgba(255,255,255,0.1); color: var(--text-main); border: 1px solid rgba(255,255,255,0.2);">
                                        <option value="New" '.($row['status']=='New'?'selected':'').'>New</option>
                                        <option value="Replied" '.($row['status']=='Replied'?'selected':'').'>Replied</option>
                                        <option value="Converted" '.($row['status']=='Converted'?'selected':'').'>Converted</option>
                                    </select>
                                    <button type="submit" name="update_lead" class="btn" style="padding: 5px 10px; font-size: 0.8rem;">Update</button>
                                    <a href="mailto:' . htmlspecialchars($row['email']) . '?subject=Re: Your Inquiry for ' . urlencode($row['service']) . '" class="btn btn-outline" style="padding: 5px 10px; font-size: 0.8rem;" title="Reply via Email Client"><i class="fas fa-reply"></i></a>
                                    <button type="submit" name="delete_lead" class="btn" style="padding: 5px 10px; font-size: 0.8rem; background: #ef4444;" onclick="return confirm(\'Are you sure you want to delete this lead?\')"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>';
                            echo '</tr>';
                        }
                    } else {
                        echo '<tr><td colspan="6" style="text-align: center; color: var(--text-muted);">No leads found.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Message Modal -->
    <div id="messageModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); z-index:9999; align-items:center; justify-content:center;">
        <div style="background:var(--bg-secondary); padding:30px; border-radius:16px; border: 1px solid var(--glass-border); width:90%; max-width:600px; position:relative;">
            <button onclick="closeModal()" style="position:absolute; top:20px; right:20px; background:none; border:none; color: var(--text-main); font-size:1.5rem; cursor:pointer;"><i class="fas fa-times"></i></button>
            <h3 style="margin-bottom:20px; color:var(--accent);">Message from <span id="modalClientName"></span></h3>
            <div id="modalMessageContent" style="background: var(--glass-bg); padding:20px; border-radius:8px; line-height:1.6; font-size:1rem; min-height:100px;"></div>
        </div>
    </div>

</main>
</div>
<script>
function viewMessage(id) {
    document.getElementById('modalClientName').innerText = document.getElementById('msgName_' + id).innerText;
    document.getElementById('modalMessageContent').innerHTML = document.getElementById('msgData_' + id).innerText.replace(/\n/g, "<br>");
    document.getElementById('messageModal').style.display = 'flex';
    
    // Mark as read via AJAX
    fetch('mark_lead_read.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'lead_id=' + id
    });
}

function closeModal() {
    document.getElementById('messageModal').style.display = 'none';
    window.location.reload(); // Reload to update the red dot badge in sidebar
}
</script>
</body>
</html>


