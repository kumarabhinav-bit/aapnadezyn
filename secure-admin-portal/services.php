<?php 
include 'includes/header.php'; 
include 'includes/sidebar.php';

// Handle Delete
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM services WHERE id = $id");
    header("Location: services.php?msg=" . urlencode("Service deleted successfully"));
    exit();
}
?>

<main class="main-content">
    <div class="admin-header">
        <h2>Services <span style="color: var(--accent);">Management</span></h2>
        <a href="service-add.php" class="btn"><i class="fas fa-plus"></i> Add New Service</a>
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
                        <th>Title</th>
                        <th>Short Description</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = $conn->query("SELECT * FROM services ORDER BY id DESC");
                    if($res && $res->num_rows > 0) {
                        while($row = $res->fetch_assoc()) {
                            $thumb_html = '';
                            if(!empty($row['image'])) {
                                $thumb_src = (strpos($row['image'], 'http') === 0) ? $row['image'] : '../' . $row['image'];
                                $thumb_html = '<img src="' . htmlspecialchars($thumb_src) . '" alt="" style="width: 48px; height: 36px; object-fit: cover; border-radius: 6px; vertical-align: middle; margin-right: 10px; border: 1px solid var(--glass-border);">';
                            }
                            echo '<tr>';
                            echo '<td>' . $thumb_html . '<strong>' . htmlspecialchars($row['title']) . '</strong></td>';
                            echo '<td>' . htmlspecialchars(substr($row['short_description'], 0, 80)) . '...</td>';
                            echo '<td><span class="badge badge-primary">' . htmlspecialchars($row['price']) . '</span></td>';
                            echo '<td>
                                <a href="service-edit.php?id='.$row['id'].'" class="btn btn-outline" style="padding: 5px 10px; font-size: 0.8rem;"><i class="fas fa-edit"></i></a>
                                <a href="services.php?delete='.$row['id'].'" class="btn" style="padding: 5px 10px; font-size: 0.8rem; background: #ef4444;" onclick="return confirm(\'Delete this service?\')"><i class="fas fa-trash"></i></a>
                            </td>';
                            echo '</tr>';
                        }
                    } else {
                        echo '<tr><td colspan="4" style="text-align: center; color: var(--text-muted);">No services found. Add one!</td></tr>';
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

