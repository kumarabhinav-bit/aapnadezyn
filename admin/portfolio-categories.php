<?php
// Start processing logic before any HTML output
require_once '../config/db.php';

// Handle Add Category
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_category'])) {
    $name = trim($_POST['name']);
    if(empty($name)) {
        $error = "Category name cannot be empty.";
    } else {
        $name = $conn->real_escape_string($name);
        // Check if already exists
        $check = $conn->query("SELECT id FROM portfolio_categories WHERE name = '$name'");
        if($check && $check->num_rows > 0) {
            $error = "Category already exists.";
        } else {
            $sql = "INSERT INTO portfolio_categories (name) VALUES ('$name')";
            if($conn->query($sql) === TRUE) {
                header("Location: portfolio-categories.php?msg=" . urlencode("Category added successfully"));
                exit();
            } else {
                $error = "Error adding category: " . $conn->error;
            }
        }
    }
}

// Handle Delete Category
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // Optional: Protect default categories or alert if items are using it
    $cat_res = $conn->query("SELECT name FROM portfolio_categories WHERE id = $id");
    if($cat_res && $cat_res->num_rows > 0) {
        $cat_name = $conn->real_escape_string($cat_res->fetch_assoc()['name']);
        
        // We delete the category
        $conn->query("DELETE FROM portfolio_categories WHERE id = $id");
        
        // Note: For existing portfolio items, we can keep their category or set to default
        header("Location: portfolio-categories.php?msg=" . urlencode("Category deleted successfully"));
        exit();
    }
}

// Now include header and sidebar
include 'includes/header.php'; 
include 'includes/sidebar.php';
?>

<main class="main-content">
    <div class="admin-header">
        <h2>Portfolio <span style="color: var(--accent);">Categories</span></h2>
    </div>
    
    <?php if(isset($error)): ?>
        <div style="background: #ef4444; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <?php if(isset($_GET['msg'])): ?>
        <div style="background: var(--success); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px; align-items: start;">
        
        <!-- Left Column: Add New Category Form -->
        <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border);">
            <h3 style="margin-bottom: 20px; font-size: 1.25rem;">Add New <span style="color: var(--accent);">Category</span></h3>
            
            <form action="portfolio-categories.php" method="POST">
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Category Name</label>
                    <input type="text" name="name" required placeholder="e.g. UI/UX Design" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                </div>
                <button type="submit" name="add_category" class="btn" style="width: 100%;">Add Category</button>
            </form>
        </div>

        <!-- Right Column: Existing Categories List -->
        <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border);">
            <h3 style="margin-bottom: 20px; font-size: 1.25rem;">Existing <span style="color: var(--accent);">Categories</span></h3>
            
            <div style="overflow-x: auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Category Name</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = $conn->query("SELECT * FROM portfolio_categories ORDER BY id DESC");
                        if($res && $res->num_rows > 0) {
                            while($row = $res->fetch_assoc()) {
                                echo '<tr>';
                                echo '<td>' . $row['id'] . '</td>';
                                echo '<td><strong>' . htmlspecialchars($row['name']) . '</strong></td>';
                                echo '<td>' . htmlspecialchars($row['created_at']) . '</td>';
                                echo '<td>
                                    <a href="portfolio-categories.php?delete='.$row['id'].'" class="btn" style="padding: 5px 10px; font-size: 0.8rem; background: #ef4444;" onclick="return confirm(\'Are you sure you want to delete this category?\')"><i class="fas fa-trash"></i> Delete</a>
                                </td>';
                                echo '</tr>';
                            }
                        } else {
                            echo '<tr><td colspan="4" style="text-align: center; color: var(--text-muted);">No categories found. Add one on the left!</td></tr>';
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
