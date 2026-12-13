<?php 
include 'includes/header.php'; 
include 'includes/sidebar.php';

// Handle Add FAQ
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_faq'])) {
    $category = $conn->real_escape_string($_POST['category']);
    $question = $conn->real_escape_string($_POST['question']);
    $answer = $conn->real_escape_string($_POST['answer']);
    $display_order = (int)$_POST['display_order'];

    $conn->query("INSERT INTO faqs (category, question, answer, display_order) VALUES ('$category', '$question', '$answer', $display_order)");
    header("Location: faqs.php?msg=" . urlencode("FAQ added successfully"));
    exit();
}

// Handle Delete FAQ
if(isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    $conn->query("DELETE FROM faqs WHERE id=$id");
    header("Location: faqs.php?msg=" . urlencode("FAQ deleted successfully"));
    exit();
}

// Handle Toggle Active
if(isset($_GET['toggle_id'])) {
    $id = (int)$_GET['toggle_id'];
    $conn->query("UPDATE faqs SET is_active = NOT is_active WHERE id=$id");
    header("Location: faqs.php");
    exit();
}
?>

<main class="main-content">
    <div class="admin-header">
        <h2>FAQ <span style="color: var(--accent);">Management</span></h2>
    </div>

    <?php if(isset($_GET['msg'])): ?>
        <div style="background: var(--success); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem;">
        
        <!-- Add FAQ Form -->
        <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border); align-self: start;">
            <h3 style="margin-bottom: 20px; color: var(--accent);">Add New FAQ</h3>
            <form action="faqs.php" method="POST">
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Category</label>
                    <select name="category" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                        <option value="General" style="color: black;">General</option>
                        <option value="Services" style="color: black;">Services</option>
                        <option value="Pricing" style="color: black;">Pricing</option>
                        <option value="Support" style="color: black;">Support</option>
                    </select>
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Question</label>
                    <input type="text" name="question" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Answer</label>
                    <textarea name="answer" rows="4" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;"></textarea>
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Display Order (1 is highest)</label>
                    <input type="number" name="display_order" value="1" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                </div>
                <button type="submit" name="add_faq" class="btn" style="width: 100%;"><i class="fas fa-plus"></i> Add FAQ</button>
            </form>
        </div>

        <!-- Manage FAQs -->
        <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border);">
            <h3 style="margin-bottom: 20px; color: var(--accent);">All FAQs</h3>
            <div style="overflow-x: auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Question</th>
                            <th>Order</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = $conn->query("SELECT * FROM faqs ORDER BY category, display_order ASC");
                        if($res && $res->num_rows > 0) {
                            while($row = $res->fetch_assoc()) {
                                $status_badge = $row['is_active'] ? '<span class="badge badge-success">Visible</span>' : '<span class="badge badge-warning">Hidden</span>';
                                
                                echo "<tr>";
                                echo "<td><span class='badge' style='background: rgba(255,255,255,0.1);'>".htmlspecialchars($row['category'])."</span></td>";
                                echo "<td><strong>".htmlspecialchars($row['question'])."</strong></td>";
                                echo "<td>".$row['display_order']."</td>";
                                echo "<td><a href='faqs.php?toggle_id=".$row['id']."'>".$status_badge."</a></td>";
                                echo "<td><a href='faqs.php?delete_id=".$row['id']."' class='btn btn-outline' style='padding: 5px 10px; border-color: #ef4444; color: #ef4444;' onclick=\"return confirm('Delete this FAQ?');\"><i class='fas fa-trash'></i></a></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' style='text-align:center; color: var(--text-muted);'>No FAQs found.</td></tr>";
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


