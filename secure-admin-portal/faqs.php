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

// Handle Update FAQ
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_faq'])) {
    $faq_id = (int)$_POST['faq_id'];
    $category = $conn->real_escape_string($_POST['category']);
    $question = $conn->real_escape_string($_POST['question']);
    $answer = $conn->real_escape_string($_POST['answer']);
    $display_order = (int)$_POST['display_order'];

    $conn->query("UPDATE faqs SET category='$category', question='$question', answer='$answer', display_order=$display_order WHERE id=$faq_id");
    header("Location: faqs.php?msg=" . urlencode("FAQ updated successfully"));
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

$edit_faq = null;
if(isset($_GET['edit_id'])) {
    $eid = (int)$_GET['edit_id'];
    $eres = $conn->query("SELECT * FROM faqs WHERE id=$eid");
    if($eres && $eres->num_rows > 0) $edit_faq = $eres->fetch_assoc();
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

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem; align-items: start;">
        
        <!-- Add / Edit FAQ Form -->
        <div class="admin-accordion open">
            <button type="button" class="admin-accordion-header">
                <span class="acc-title"><i class="fas <?php echo $edit_faq ? 'fa-edit' : 'fa-plus-circle'; ?>"></i> <?php echo $edit_faq ? 'Edit FAQ' : 'Add New FAQ'; ?></span>
                <i class="fas fa-chevron-down acc-arrow"></i>
            </button>
            <div class="admin-accordion-body">
                <form action="faqs.php" method="POST">
                    <?php if($edit_faq): ?>
                        <input type="hidden" name="faq_id" value="<?php echo (int)$edit_faq['id']; ?>">
                    <?php endif; ?>
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Category</label>
                        <select name="category" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                            <?php foreach(['General', 'Services', 'Pricing', 'Support'] as $cat): ?>
                                <option value="<?php echo $cat; ?>" style="color: black;" <?php echo ($edit_faq && $edit_faq['category'] == $cat) ? 'selected' : ''; ?>><?php echo $cat; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Question</label>
                        <input type="text" name="question" value="<?php echo htmlspecialchars($edit_faq['question'] ?? ''); ?>" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                    </div>
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Answer</label>
                        <textarea name="answer" rows="4" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;"><?php echo htmlspecialchars($edit_faq['answer'] ?? ''); ?></textarea>
                    </div>
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Display Order (1 is highest)</label>
                        <input type="number" name="display_order" value="<?php echo htmlspecialchars($edit_faq['display_order'] ?? '1'); ?>" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <button type="submit" name="<?php echo $edit_faq ? 'update_faq' : 'add_faq'; ?>" class="btn" style="flex: 1;"><i class="fas <?php echo $edit_faq ? 'fa-save' : 'fa-plus'; ?>"></i> <?php echo $edit_faq ? 'Update FAQ' : 'Add FAQ'; ?></button>
                        <?php if($edit_faq): ?>
                            <a href="faqs.php" class="btn btn-outline">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- Manage FAQs -->
        <div class="admin-accordion open">
            <button type="button" class="admin-accordion-header">
                <span class="acc-title"><i class="fas fa-list"></i> All FAQs</span>
                <i class="fas fa-chevron-down acc-arrow"></i>
            </button>
            <div class="admin-accordion-body">
                <div style="overflow-x: auto;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Category</th>
                                <th>Question</th>
                                <th>Order</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $res = $conn->query("SELECT * FROM faqs ORDER BY category, display_order ASC");
                            if($res && $res->num_rows > 0) {
                                while($row = $res->fetch_assoc()) {
                                    $status_badge = $row['is_active'] ? '<span class="badge badge-success">Visible</span>' : '<span class="badge badge-warning">Hidden</span>';
                                    $toggle_label = $row['is_active'] ? 'Hide FAQ' : 'Show FAQ';
                                    
                                    echo "<tr>";
                                    echo "<td><span class='badge' style='background: rgba(var(--accent-rgb),0.12); color: var(--accent);'>".htmlspecialchars($row['category'])."</span></td>";
                                    echo "<td><strong>".htmlspecialchars($row['question'])."</strong></td>";
                                    echo "<td>".$row['display_order']."</td>";
                                    echo "<td>".$status_badge."</td>";
                                    echo "<td>
                                        <div class='action-dropdown'>
                                            <button type='button' class='action-dropdown-btn'>Actions <i class='fas fa-chevron-down'></i></button>
                                            <div class='action-dropdown-menu'>
                                                <a href='faqs.php?edit_id=".$row['id']."' class='action-dropdown-item'><i class='fas fa-edit'></i> Edit</a>
                                                <a href='faqs.php?toggle_id=".$row['id']."' class='action-dropdown-item'><i class='fas fa-eye'></i> $toggle_label</a>
                                                <a href='faqs.php?delete_id=".$row['id']."' class='action-dropdown-item danger' onclick=\"return confirm('Delete this FAQ?');\"><i class='fas fa-trash'></i> Delete</a>
                                            </div>
                                        </div>
                                    </td>";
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

    </div>
</main>
</div>
</body>
</html>


