<?php 
include 'includes/header.php'; 
include 'includes/sidebar.php';

// Handle Admin Reply
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_reply'])) {
    $receiver_id = (int)$_POST['client_id'];
    $msg = $conn->real_escape_string($_POST['reply_message']);
    
    if(!empty($msg) && $receiver_id > 0) {
        $conn->query("INSERT INTO messages (sender_id, receiver_id, message, created_at) VALUES (0, $receiver_id, '$msg', NOW())");
        header("Location: messages.php?client_id=$receiver_id&msg=" . urlencode("Reply sent successfully"));
        exit();
    }
}

// Mark messages as read if a client is selected
$active_client_id = isset($_GET['client_id']) ? (int)$_GET['client_id'] : 0;
if($active_client_id > 0) {
    $conn->query("UPDATE messages SET is_read = 1 WHERE sender_id = $active_client_id AND receiver_id = 0");
}
?>

<main class="main-content">
    <div class="admin-header">
        <h2>Client <span style="color: var(--accent);">Messages</span></h2>
    </div>

    <?php if(isset($_GET['msg'])): ?>
        <div style="background: var(--success); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem; height: 70vh;">
        
        <!-- Clients List -->
        <div style="background: var(--bg-secondary); border-radius: 16px; border: 1px solid var(--glass-border); overflow: hidden; display: flex; flex-direction: column;">
            <div style="padding: 20px; border-bottom: 1px solid var(--glass-border);">
                <h3 style="color: var(--accent); margin: 0;">Inbox</h3>
            </div>
            <div style="overflow-y: auto; flex-grow: 1;">
                <?php
                // Get all users who have sent or received messages
                $clients_sql = "SELECT DISTINCT u.id, u.name, u.email 
                                FROM users u 
                                JOIN messages m ON (u.id = m.sender_id OR u.id = m.receiver_id) 
                                WHERE u.role = 'user' 
                                ORDER BY m.created_at DESC";
                $clients_res = $conn->query($clients_sql);
                
                if($clients_res && $clients_res->num_rows > 0) {
                    $listed_clients = [];
                    while($client = $clients_res->fetch_assoc()) {
                        if(in_array($client['id'], $listed_clients)) continue;
                        $listed_clients[] = $client['id'];
                        
                        // Check for unread messages from this client
                        $unread_sql = "SELECT COUNT(*) as unread FROM messages WHERE sender_id = {$client['id']} AND receiver_id = 0 AND is_read = 0";
                        $unread_res = $conn->query($unread_sql)->fetch_assoc();
                        $unread_badge = $unread_res['unread'] > 0 ? '<span style="background: #ef4444; color: white; border-radius: 50%; width: 20px; height: 20px; display: inline-flex; align-items: center; justify-content: center; font-size: 0.7rem;">'.$unread_res['unread'].'</span>' : '';
                        
                        $is_active = $active_client_id == $client['id'] ? 'background: rgba(37, 99, 235, 0.2); border-left: 4px solid var(--accent);' : 'border-left: 4px solid transparent;';
                        
                        echo '<a href="messages.php?client_id='.$client['id'].'" style="display: flex; justify-content: space-between; align-items: center; padding: 15px 20px; border-bottom: 1px solid var(--glass-border); text-decoration: none; color: var(--text-main); transition: background 0.3s; '.$is_active.'">';
                        echo '<div>';
                        echo '<strong style="display: block;">'.htmlspecialchars($client['name']).'</strong>';
                        echo '<small style="color: var(--text-muted);">'.htmlspecialchars($client['email']).'</small>';
                        echo '</div>';
                        echo $unread_badge;
                        echo '</a>';
                    }
                } else {
                    echo '<div style="padding: 20px; text-align: center; color: var(--text-muted);">No messages found.</div>';
                }
                ?>
            </div>
        </div>

        <!-- Chat Area -->
        <div style="background: var(--bg-secondary); border-radius: 16px; border: 1px solid var(--glass-border); display: flex; flex-direction: column;">
            <?php if($active_client_id > 0): 
                $client_info = $conn->query("SELECT name FROM users WHERE id = $active_client_id")->fetch_assoc();
            ?>
                <div style="padding: 20px; border-bottom: 1px solid var(--glass-border);">
                    <h3 style="margin: 0;">Chat with <span style="color: var(--accent);"><?php echo htmlspecialchars($client_info['name']); ?></span></h3>
                </div>
                
                <div style="flex-grow: 1; overflow-y: auto; padding: 20px; display: flex; flex-direction: column; gap: 15px;">
                    <?php
                    $chat_sql = "SELECT * FROM messages WHERE (sender_id = $active_client_id AND receiver_id = 0) OR (sender_id = 0 AND receiver_id = $active_client_id) ORDER BY created_at ASC";
                    $chat_res = $conn->query($chat_sql);
                    if($chat_res && $chat_res->num_rows > 0) {
                        while($chat = $chat_res->fetch_assoc()) {
                            $is_admin = ($chat['sender_id'] == 0);
                            $align = $is_admin ? 'align-self: flex-end; background: var(--accent); color: white;' : 'align-self: flex-start; background: var(--glass-bg); color: var(--text-main);';
                            $sender = $is_admin ? 'You' : htmlspecialchars($client_info['name']);
                            
                            echo '<div style="max-width: 80%; padding: 10px 15px; border-radius: 12px; ' . $align . '">';
                            echo '<p style="font-size: 0.8rem; margin-bottom: 5px; opacity: 0.8;"><strong>' . $sender . '</strong> &bull; ' . date('M d, H:i', strtotime($chat['created_at'])) . '</p>';
                            echo '<p style="margin: 0; font-size: 0.95rem;">' . nl2br(htmlspecialchars($chat['message'])) . '</p>';
                            echo '</div>';
                        }
                    } else {
                        echo '<p style="text-align: center; color: var(--text-muted); margin-top: auto; margin-bottom: auto;">No messages yet.</p>';
                    }
                    ?>
                </div>
                
                <div style="padding: 20px; border-top: 1px solid var(--glass-border);">
                    <form action="messages.php" method="POST" style="display: flex; gap: 10px;">
                        <input type="hidden" name="client_id" value="<?php echo $active_client_id; ?>">
                        <textarea name="reply_message" rows="2" placeholder="Type your reply here..." required style="flex-grow: 1; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px; resize: none; font-family: var(--font-body);"></textarea>
                        <button type="submit" name="send_reply" class="btn" style="padding: 0 20px; display: flex; align-items: center; justify-content: center;"><i class="fas fa-paper-plane"></i></button>
                    </form>
                </div>
            <?php else: ?>
                <div style="display: flex; align-items: center; justify-content: center; height: 100%; color: var(--text-muted); font-size: 1.2rem;">
                    <p><i class="fas fa-comments"></i> Select a client from the inbox to view messages.</p>
                </div>
            <?php endif; ?>
        </div>
        
    </div>
</main>
</div>
</body>
</html>


