<?php 
include 'includes/header.php'; 
include 'includes/sidebar.php';
require_once '../includes/classes/ImgBBUploader.php';

// Handle Add Testimonial
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_testimonial'])) {
    $client_name = $_POST['client_name'];
    $company = $_POST['company'];
    $rating = (int)$_POST['rating'];
    $review_text = $_POST['review_text'];
    
    // Simple image upload handling
    $image_url = 'assets/images/testimonials/default.jpg'; // default placeholder
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $tmp_name = $_FILES["image"]["tmp_name"];
        $imageFileType = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
        
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if(in_array($imageFileType, $allowed)) {
            $uploader = new ImgBBUploader();
            $uploadedUrl = $uploader->upload($tmp_name);
            if ($uploadedUrl) {
                $image_url = $uploadedUrl;
            }
        }
    }

    $stmt = $conn->prepare("INSERT INTO testimonials (client_name, company, rating, review_text, image_url) VALUES (?, ?, ?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("ssiss", $client_name, $company, $rating, $review_text, $image_url);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: testimonials.php?msg=" . urlencode("Testimonial added successfully"));
    exit();
}

// Handle Delete Testimonial
if(isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM testimonials WHERE id=?");
    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: testimonials.php?msg=" . urlencode("Testimonial deleted successfully"));
    exit();
}

// Handle Toggle Active
if(isset($_GET['toggle_id'])) {
    $id = (int)$_GET['toggle_id'];
    $stmt = $conn->prepare("UPDATE testimonials SET is_active = NOT is_active WHERE id=?");
    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: testimonials.php");
    exit();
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

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem;">
        
        <!-- Add Testimonial Form -->
        <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border); align-self: start;">
            <h3 style="margin-bottom: 20px; color: var(--accent);">Add New Testimonial</h3>
            <form action="testimonials.php" method="POST" enctype="multipart/form-data">
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Client Name</label>
                    <input type="text" name="client_name" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Company / Role</label>
                    <input type="text" name="company" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Rating (1-5)</label>
                    <input type="number" name="rating" min="1" max="5" value="5" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Review Text</label>
                    <textarea name="review_text" rows="4" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;"></textarea>
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Client Photo (Optional)</label>
                    <input type="file" name="image" accept="image/*" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                </div>
                <button type="submit" name="add_testimonial" class="btn" style="width: 100%;"><i class="fas fa-plus"></i> Add Testimonial</button>
            </form>
        </div>

        <!-- Manage Testimonials -->
        <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border);">
            <h3 style="margin-bottom: 20px; color: var(--accent);">All Testimonials</h3>
            <div style="overflow-x: auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Review</th>
                            <th>Rating</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = $conn->query("SELECT * FROM testimonials ORDER BY created_at DESC");
                        if($res && $res->num_rows > 0) {
                            while($row = $res->fetch_assoc()) {
                                $status_badge = $row['is_active'] ? '<span class="badge badge-success">Visible</span>' : '<span class="badge badge-warning">Hidden</span>';
                                $rating_stars = str_repeat('<i class="fas fa-star" style="color:#F59E0B; font-size: 0.8rem;"></i>', $row['rating']);
                                
                                echo "<tr>";
                                echo "<td><strong>".htmlspecialchars($row['client_name'])."</strong><br><small style='color:var(--text-muted);'>".htmlspecialchars($row['company'])."</small></td>";
                                echo "<td><div style='max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;' title='".htmlspecialchars($row['review_text'])."'>".htmlspecialchars($row['review_text'])."</div></td>";
                                echo "<td>".$rating_stars."</td>";
                                echo "<td><a href='testimonials.php?toggle_id=".$row['id']."'>".$status_badge."</a></td>";
                                echo "<td><a href='testimonials.php?delete_id=".$row['id']."' class='btn btn-outline' style='padding: 5px 10px; border-color: #ef4444; color: #ef4444;' onclick=\"return confirm('Delete this testimonial?');\"><i class='fas fa-trash'></i></a></td>";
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
</main>
</div>
</body>
</html>


