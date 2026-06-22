<?php 
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once 'config/db.php';
$user_id = $_SESSION['user_id'];

// Handle sending message
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_message'])) {
    $msg = $_POST['message_text'];
    if(!empty($msg)) {
        $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message, created_at) VALUES (?, 0, ?, NOW())");
        if ($stmt) {
            $stmt->bind_param("is", $user_id, $msg);
            $stmt->execute();
            $stmt->close();
        }
        header("Location: dashboard.php?msg=" . urlencode("Message sent successfully"));
        exit();
    }
}

include 'includes/header.php'; 
?>

<section class="section" style="padding-top: 150px;">
    <div class="container">
        <h2 style="margin-bottom: 2rem;">Welcome, <span style="color: var(--accent);"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span></h2>
        
        <?php if(isset($_GET['msg'])): ?>
            <div style="background: var(--success); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <?php echo htmlspecialchars($_GET['msg']); ?>
            </div>
        <?php endif; ?>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
            
            <!-- Active Projects -->
            <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border);">
                <h3 style="margin-bottom: 1.5rem; border-bottom: 1px solid var(--glass-border); padding-bottom: 10px;">Your Projects</h3>
                <?php
                $proj_sql = "SELECT title, status, deadline FROM projects WHERE client_id = $user_id";
                $proj_res = $conn->query($proj_sql);
                if($proj_res && $proj_res->num_rows > 0) {
                    while($row = $proj_res->fetch_assoc()) {
                        echo '<div style="margin-bottom: 15px; padding: 15px; background: var(--glass-bg); border-radius: 8px;">';
                        echo '<h4 style="margin-bottom: 5px;">' . htmlspecialchars($row['title']) . '</h4>';
                        echo '<p style="font-size: 0.9rem; color: var(--text-muted);">Status: <span style="color: var(--accent);">' . htmlspecialchars($row['status']) . '</span></p>';
                        echo '<p style="font-size: 0.9rem; color: var(--text-muted);">Deadline: ' . htmlspecialchars($row['deadline']) . '</p>';
                        echo '</div>';
                    }
                } else {
                    echo '<p style="color: var(--text-muted);">No active projects found.</p>';
                }
                ?>
            </div>

            <!-- Invoices -->
            <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border);">
                <h3 style="margin-bottom: 1.5rem; border-bottom: 1px solid var(--glass-border); padding-bottom: 10px;">Invoices</h3>
                <?php
                $inv_sql = "SELECT amount, status, created_at, upi_id, qr_code_url FROM invoices WHERE user_id = $user_id ORDER BY id DESC";
                $inv_res = $conn->query($inv_sql);
                if($inv_res && $inv_res->num_rows > 0) {
                    while($row = $inv_res->fetch_assoc()) {
                        $statusColor = $row['status'] == 'Paid' ? 'var(--success)' : ($row['status'] == 'Unpaid' ? '#ef4444' : 'var(--accent)');
                        echo '<div style="margin-bottom: 15px; padding: 15px; background: var(--glass-bg); border-radius: 8px;">';
                        echo '<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">';
                        echo '<div>';
                        echo '<h4 style="margin-bottom: 5px; font-size: 1.2rem;">' . htmlspecialchars($row['amount']) . '</h4>';
                        echo '<p style="font-size: 0.8rem; color: var(--text-muted);">' . date('M d, Y', strtotime($row['created_at'])) . '</p>';
                        echo '</div>';
                        echo '<span style="padding: 5px 10px; border-radius: 20px; font-size: 0.8rem; background: ' . $statusColor . '; color: var(--text-main);">' . htmlspecialchars($row['status']) . '</span>';
                        echo '</div>';
                        
                        // Show payment details if present and status is not Paid
                        if($row['status'] != 'Paid' && (!empty($row['upi_id']) || !empty($row['qr_code_url']))) {
                            echo '<div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid var(--glass-border);">';
                            echo '<p style="font-size: 0.9rem; margin-bottom: 10px;"><strong>Payment Options:</strong></p>';
                            
                            echo '<div style="display: flex; gap: 10px; flex-wrap: wrap;">';
                            if(!empty($row['upi_id'])) {
                                $clean_amount = preg_replace('/[^0-9.]/', '', $row['amount']);
                                if(empty($clean_amount)) $clean_amount = '0.00';
                                $upi_link = "upi://pay?pa=" . urlencode($row['upi_id']) . "&pn=AapnaDezyn&am=" . $clean_amount . "&cu=INR";
                                echo '<a href="' . $upi_link . '" class="btn" style="padding: 5px 15px; font-size: 0.9rem;"><i class="fas fa-paper-plane"></i> Pay Now (UPI)</a>';
                            }
                            if(!empty($row['qr_code_url'])) {
                                echo '<a href="' . htmlspecialchars($row['qr_code_url']) . '" target="_blank" class="btn btn-outline" style="padding: 5px 15px; font-size: 0.9rem;"><i class="fas fa-qrcode"></i> View QR Code</a>';
                            }
                            echo '</div>';
                            echo '</div>';
                        }
                        echo '</div>';
                    }
                } else {
                    echo '<p style="color: var(--text-muted);">No invoices found.</p>';
                }
                ?>
            </div>
            
        </div>

        <!-- Messaging System -->
        <div style="margin-top: 2rem; background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border);">
            <h3 style="margin-bottom: 1.5rem; border-bottom: 1px solid var(--glass-border); padding-bottom: 10px;"><i class="fas fa-comments" style="color: var(--accent);"></i> Direct Messages</h3>
            
            <div style="max-height: 400px; overflow-y: auto; padding-right: 10px; margin-bottom: 20px; display: flex; flex-direction: column; gap: 15px;">
                <?php
                $msg_sql = "SELECT m.*, u.name as sender_name FROM messages m LEFT JOIN users u ON m.sender_id = u.id WHERE m.sender_id = $user_id OR m.receiver_id = $user_id ORDER BY m.created_at ASC";
                $msg_res = $conn->query($msg_sql);
                if($msg_res && $msg_res->num_rows > 0) {
                    while($row = $msg_res->fetch_assoc()) {
                        $is_me = ($row['sender_id'] == $user_id);
                        $align = $is_me ? 'align-self: flex-end; background: var(--accent); color: white;' : 'align-self: flex-start; background: var(--glass-bg); color: var(--text-main);';
                        $sender = $is_me ? 'You' : 'Admin';
                        
                        echo '<div style="max-width: 80%; padding: 10px 15px; border-radius: 12px; ' . $align . '">';
                        echo '<p style="font-size: 0.8rem; margin-bottom: 5px; opacity: 0.8;"><strong>' . $sender . '</strong> &bull; ' . date('M d, H:i', strtotime($row['created_at'])) . '</p>';
                        echo '<p style="margin: 0; font-size: 0.95rem;">' . nl2br(htmlspecialchars($row['message'])) . '</p>';
                        echo '</div>';
                    }
                } else {
                    echo '<p style="color: var(--text-muted); text-align: center;">No messages yet. Send a message to the admin below.</p>';
                }
                ?>
            </div>

            <form action="dashboard.php" method="POST" style="display: flex; gap: 10px;">
                <textarea name="message_text" rows="2" placeholder="Type your message here..." required style="flex-grow: 1; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px; resize: none; font-family: var(--font-body);"></textarea>
                <button type="submit" name="send_message" class="btn" style="padding: 0 20px; display: flex; align-items: center; justify-content: center;"><i class="fas fa-paper-plane"></i></button>
            </form>
        </div>



