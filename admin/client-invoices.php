<?php 
include 'includes/header.php'; 
include 'includes/sidebar.php';

require_once '../includes/classes/ImgBBUploader.php';

// Handle Add Invoice
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_invoice'])) {
    $user_id = (int)$_POST['user_id'];
    $amount = $_POST['amount'];
    $status = $_POST['status'];
    $upi_id = $_POST['upi_id'] ?? '';
    
    $qr_code_url = $_POST['qr_code_link'] ?? '';
    if(isset($_FILES['qr_code']) && $_FILES['qr_code']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($_FILES['qr_code']['name'], PATHINFO_EXTENSION));
        if(in_array($ext, $allowed)) {
            $tmp_name = $_FILES['qr_code']['tmp_name'];
            $uploader = new ImgBBUploader();
            $uploadedUrl = $uploader->upload($tmp_name);
            if ($uploadedUrl) {
                $qr_code_url = $uploadedUrl;
            } else {
                $error = "Sorry, there was an error uploading your QR code to ImgBB.";
            }
        }
    }

    if (!isset($error)) {
        $stmt = $conn->prepare("INSERT INTO invoices (user_id, amount, upi_id, qr_code_url, status, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
        if ($stmt) {
            $stmt->bind_param("issss", $user_id, $amount, $upi_id, $qr_code_url, $status);
            $stmt->execute();
            $stmt->close();
        }
        header("Location: client-invoices.php?msg=" . urlencode("Invoice assigned successfully"));
        exit();
    }
}

// Handle Delete Invoice
if(isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    $conn->query("DELETE FROM invoices WHERE id=$id");
    header("Location: client-invoices.php?msg=" . urlencode("Invoice deleted successfully"));
    exit();
}
?>

<main class="main-content">
    <div class="admin-header">
        <h2>Client <span style="color: var(--accent);">Invoices</span></h2>
    </div>

    <?php if(isset($_GET['msg'])): ?>
        <div style="background: var(--success); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem;">
        
        <!-- Add Invoice Form -->
        <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border); align-self: start;">
            <h3 style="margin-bottom: 20px; color: var(--accent);">Assign Invoice</h3>
            <form action="client-invoices.php" method="POST" enctype="multipart/form-data">
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Select Client</label>
                    <select name="user_id" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                        <option value="" style="color: black;">-- Select a Client --</option>
                        <?php
                        $clients = $conn->query("SELECT id, name, email FROM users WHERE role = 'user' ORDER BY name ASC");
                        while($client = $clients->fetch_assoc()) {
                            echo '<option value="'.$client['id'].'" style="color: black;">'.htmlspecialchars($client['name']).' ('.htmlspecialchars($client['email']).')</option>';
                        }
                        ?>
                    </select>
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Invoice Amount (e.g. $1,200)</label>
                    <input type="text" name="amount" required placeholder="Amount with currency" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                </div>
                
                <h4 style="margin-bottom: 15px; margin-top: 30px; color: var(--accent);">Payment Options (Optional)</h4>
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">UPI ID</label>
                    <input type="text" name="upi_id" placeholder="e.g. 9876543210@ybl" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">QR Code Image</label>
                    <input type="file" name="qr_code" accept="image/*" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                    <small style="color: var(--text-muted);">Upload a QR Code image, OR provide a link below.</small>
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">QR Code External Link (Alternative)</label>
                    <input type="url" name="qr_code_link" placeholder="https://..." style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Status</label>
                    <select name="status" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                        <option value="Unpaid" style="color: black;">Unpaid</option>
                        <option value="Pending" style="color: black;">Pending</option>
                        <option value="Paid" style="color: black;">Paid</option>
                        <option value="Overdue" style="color: black;">Overdue</option>
                    </select>
                </div>
                <button type="submit" name="add_invoice" class="btn" style="width: 100%;"><i class="fas fa-plus"></i> Assign Invoice</button>
            </form>
        </div>

        <!-- Manage Invoices -->
        <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border);">
            <h3 style="margin-bottom: 20px; color: var(--accent);">Assigned Invoices</h3>
            <div style="overflow-x: auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Client Name</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date Created</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT i.*, u.name as client_name FROM invoices i JOIN users u ON i.user_id = u.id ORDER BY i.id DESC";
                        $res = $conn->query($sql);
                        if($res && $res->num_rows > 0) {
                            while($row = $res->fetch_assoc()) {
                                $status_badge = $row['status'] == 'Paid' ? 'badge-success' : ($row['status'] == 'Unpaid' ? 'badge-danger' : 'badge-warning');
                                echo "<tr>";
                                echo "<td><strong>".htmlspecialchars($row['client_name'])."</strong></td>";
                                echo "<td>".htmlspecialchars($row['amount'])."</td>";
                                echo "<td><span class='badge {$status_badge}'>".htmlspecialchars($row['status'])."</span></td>";
                                echo "<td>".date('M d, Y', strtotime($row['created_at']))."</td>";
                                echo "<td>";
                                echo "<a href='client-invoices.php?delete_id=".$row['id']."' class='btn btn-outline' style='padding: 5px 10px; border-color: #ef4444; color: #ef4444;' onclick=\"return confirm('Delete this invoice?');\"><i class='fas fa-trash'></i></a>";
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' style='text-align:center; color: var(--text-muted);'>No invoices assigned yet.</td></tr>";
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


