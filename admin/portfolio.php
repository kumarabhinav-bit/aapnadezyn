<?php 
include 'includes/header.php'; 
include 'includes/sidebar.php';

// Handle Delete
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // Get image to delete
    $img_res = $conn->query("SELECT image_url FROM portfolio WHERE id = $id");
    if($img_res && $img_res->num_rows > 0) {
        $img = $img_res->fetch_assoc()['image_url'];
        if(file_exists("../" . $img) && $img != 'assets/images/portfolio/placeholder.jpg') {
            unlink("../" . $img);
        }
    }
    
    $conn->query("DELETE FROM portfolio WHERE id = $id");
    header("Location: portfolio.php?msg=" . urlencode("Project deleted successfully"));
    exit();
}
?>

<main class="main-content">
    <div class="admin-header">
        <h2>Portfolio <span style="color: var(--accent);">Management</span></h2>
        <a href="portfolio-add.php" class="btn"><i class="fas fa-plus"></i> Add New Project</a>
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
                        <th>Image</th>
                        <th>Project Title</th>
                        <th>Category</th>
                        <th>Client</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = $conn->query("SELECT * FROM portfolio ORDER BY id DESC");
                    if($res && $res->num_rows > 0) {
                        while($row = $res->fetch_assoc()) {
                            $img_src = empty($row['image_url']) ? 'https://placehold.co/100x100/1e293b/ffffff?text=No+Img' : '../' . $row['image_url'];
                            
                            echo '<tr>';
                            echo '<td><img src="'.htmlspecialchars($img_src).'" style="width: 80px; height: 50px; object-fit: cover; border-radius: 4px;"></td>';
                            echo '<td><strong>' . htmlspecialchars($row['title']) . '</strong></td>';
                            echo '<td><span class="badge badge-primary">' . htmlspecialchars($row['category']) . '</span></td>';
                            echo '<td>' . htmlspecialchars($row['client']) . '</td>';
                            echo '<td>
                                <a href="portfolio-edit.php?id='.$row['id'].'" class="btn btn-outline" style="padding: 5px 10px; font-size: 0.8rem;"><i class="fas fa-edit"></i></a>
                                <a href="portfolio.php?delete='.$row['id'].'" class="btn" style="padding: 5px 10px; font-size: 0.8rem; background: #ef4444;" onclick="return confirm(\'Delete this project?\')"><i class="fas fa-trash"></i></a>
                            </td>';
                            echo '</tr>';
                        }
                    } else {
                        echo '<tr><td colspan="5" style="text-align: center; color: var(--text-muted);">No projects found. Add one!</td></tr>';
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

