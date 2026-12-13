<?php 
include 'includes/header.php'; 
include 'includes/sidebar.php';

// Handle Add Testimonial
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_testimonial'])) {
    $client_name = $conn->real_escape_string($_POST['client_name']);
    $company = $conn->real_escape_string($_POST['company']);
    $rating = (int)$_POST['rating'];
    $review_text = $conn->real_escape_string($_POST['review_text']);
    
    // Simple image upload handling
    $image_url = 'assets/images/testimonials/default.jpg'; // default placeholder
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../assets/images/testimonials/";
        if(!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $file_name = time() . '_' . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $file_name;
        if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_url = 'assets/images/testimonials/' . $file_name;
        }
    }

    $conn->query("INSERT INTO testimonials (client_name, company, rating, review_text, image_url) VALUES ('$client_name', '$company', $rating, '$review_text', '$image_url')");
    header("Location: testimonials.php?msg=" . urlencode("Testimonial added successfully"));
    exit();
}

// Handle Update Testimonial
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_testimonial'])) {
    $tid = (int)$_POST['testimonial_id'];
    $client_name = $conn->real_escape_string($_POST['client_name']);
    $company = $conn->real_escape_string($_POST['company']);
    $rating = (int)$_POST['rating'];
    $review_text = $conn->real_escape_string($_POST['review_text']);

    $image_sql = '';
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../assets/images/testimonials/";
        if(!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $file_name = time() . '_' . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $file_name;
        if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_url = $conn->real_escape_string('assets/images/testimonials/' . $file_name);
            $image_sql = ", image_url='$image_url'";
        }
    }

    $conn->query("UPDATE testimonials SET client_name='$client_name', company='$company', rating=$rating, review_text='$review_text' $image_sql WHERE id=$tid");
    header("Location: testimonials.php?msg=" . urlencode("Testimonial updated successfully"));
    exit();
}

// Handle Delete Testimonial
if(isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    $conn->query("DELETE FROM testimonials WHERE id=$id");
    header("Location: testimonials.php?msg=" . urlencode("Testimonial deleted successfully"));
    exit();
}

// Handle Toggle Active
if(isset($_GET['toggle_id'])) {
    $id = (int)$_GET['toggle_id'];
    $conn->query("UPDATE testimonials SET is_active = NOT is_active WHERE id=$id");
    header("Location: testimonials.php");
    exit();
}

$edit_test = null;
if(isset($_GET['edit_id'])) {
    $eid = (int)$_GET['edit_id'];
    $eres = $conn->query("SELECT * FROM testimonials WHERE id=$eid");
    if($eres && $eres->num_rows > 0) $edit_test = $eres->fetch_assoc();
}
?>

<main class="main-content">
    <div class="admin-header">
        <h2>Testimonials <span style="color: var(--accent);">Management</span></h2>
    </div>

    <?php if(isset($_GET['msg'])): ?>
        <div style="background: var(--success); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem; align-items: start;">
        
        <!-- Add / Edit Testimonial Form -->
        <div class="admin-accordion open">
            <button type="button" class="admin-accordion-header">
                <span class="acc-title"><i class="fas <?php echo $edit_test ? 'fa-edit' : 'fa-plus-circle'; ?>"></i> <?php echo $edit_test ? 'Edit Testimonial' : 'Add New Testimonial'; ?></span>
                <i class="fas fa-chevron-down acc-arrow"></i>
            </button>
            <div class="admin-accordion-body">
                <form action="testimonials.php" method="POST" enctype="multipart/form-data">
                    <?php if($edit_test): ?>
                        <input type="hidden" name="testimonial_id" value="<?php echo (int)$edit_test['id']; ?>">
                    <?php endif; ?>
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Client Name</label>
                        <input type="text" name="client_name" value="<?php echo htmlspecialchars($edit_test['client_name'] ?? ''); ?>" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                    </div>
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Company / Role</label>
                        <input type="text" name="company" value="<?php echo htmlspecialchars($edit_test['company'] ?? ''); ?>" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                    </div>
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Rating (1-5)</label>
                        <input type="number" name="rating" min="1" max="5" value="<?php echo htmlspecialchars($edit_test['rating'] ?? '5'); ?>" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                    </div>
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Review Text</label>
                        <textarea name="review_text" rows="4" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;"><?php echo htmlspecialchars($edit_test['review_text'] ?? ''); ?></textarea>
                    </div>
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Client Photo (Optional)</label>
                        <input type="file" name="image" accept="image/*" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <button type="submit" name="<?php echo $edit_test ? 'update_testimonial' : 'add_testimonial'; ?>" class="btn" style="flex: 1;"><i class="fas <?php echo $edit_test ? 'fa-save' : 'fa-plus'; ?>"></i> <?php echo $edit_test ? 'Update Testimonial' : 'Add Testimonial'; ?></button>
                        <?php if($edit_test): ?>
                            <a href="testimonials.php" class="btn btn-outline">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- Manage Testimonials -->
        <div class="admin-accordion open">
            <button type="button" class="admin-accordion-header">
                <span class="acc-title"><i class="fas fa-star"></i> All Testimonials</span>
                <i class="fas fa-chevron-down acc-arrow"></i>
            </button>
            <div class="admin-accordion-body">
                <div style="overflow-x: auto;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Client</th>
                                <th>Review</th>
                                <th>Rating</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $res = $conn->query("SELECT * FROM testimonials ORDER BY created_at DESC");
                            if($res && $res->num_rows > 0) {
                                while($row = $res->fetch_assoc()) {
                                    $status_badge = $row['is_active'] ? '<span class="badge badge-success">Visible</span>' : '<span class="badge badge-warning">Hidden</span>';
                                    $toggle_label = $row['is_active'] ? 'Hide' : 'Show';
                                    $rating_stars = str_repeat('<i class="fas fa-star" style="color:#F59E0B; font-size: 0.8rem;"></i>', $row['rating']);
                                    
                                    echo "<tr>";
                                    echo "<td><strong>".htmlspecialchars($row['client_name'])."</strong><br><small style='color:var(--text-muted);'>".htmlspecialchars($row['company'])."</small></td>";
                                    echo "<td><div style='max-width: 230px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;' title='".htmlspecialchars($row['review_text'])."'>".htmlspecialchars($row['review_text'])."</div></td>";
                                    echo "<td>".$rating_stars."</td>";
                                    echo "<td>".$status_badge."</td>";
                                    echo "<td>
                                        <div class='action-dropdown'>
                                            <button type='button' class='action-dropdown-btn'>Actions <i class='fas fa-chevron-down'></i></button>
                                            <div class='action-dropdown-menu'>
                                                <a href='testimonials.php?edit_id=".$row['id']."' class='action-dropdown-item'><i class='fas fa-edit'></i> Edit</a>
                                                <a href='testimonials.php?toggle_id=".$row['id']."' class='action-dropdown-item'><i class='fas fa-eye'></i> $toggle_label</a>
                                                <a href='testimonials.php?delete_id=".$row['id']."' class='action-dropdown-item danger' onclick=\"return confirm('Delete this testimonial?');\"><i class='fas fa-trash'></i> Delete</a>
                                            </div>
                                        </div>
                                    </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5' style='text-align:center; color: var(--text-muted);'>No testimonials found.</td></tr>";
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


