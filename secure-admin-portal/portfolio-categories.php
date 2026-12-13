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

// Handle Update Category
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_category'])) {
    $cat_id = (int)$_POST['category_id'];
    $name = trim($_POST['name']);
    if(empty($name)) {
        $error = "Category name cannot be empty.";
    } else {
        $nameSafe = $conn->real_escape_string($name);
        $conn->query("UPDATE portfolio_categories SET name = '$nameSafe' WHERE id = $cat_id");
        header("Location: portfolio-categories.php?msg=" . urlencode("Category updated successfully"));
        exit();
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

$edit_cat = null;
if(isset($_GET['edit'])) {
    $ec_id = (int)$_GET['edit'];
    $ec_res = $conn->query("SELECT * FROM portfolio_categories WHERE id = $ec_id");
    if($ec_res && $ec_res->num_rows > 0) $edit_cat = $ec_res->fetch_assoc();
}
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
        
        <!-- Left Column: Add / Edit Category Form -->
        <div class="admin-accordion open">
            <button type="button" class="admin-accordion-header">
                <span class="acc-title"><i class="fas <?php echo $edit_cat ? 'fa-edit' : 'fa-plus-circle'; ?>"></i> <?php echo $edit_cat ? 'Edit Category' : 'Add New Category'; ?></span>
                <i class="fas fa-chevron-down acc-arrow"></i>
            </button>
            <div class="admin-accordion-body">
                <form action="portfolio-categories.php" method="POST">
                    <?php if($edit_cat): ?>
                        <input type="hidden" name="category_id" value="<?php echo (int)$edit_cat['id']; ?>">
                    <?php endif; ?>
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Category Name</label>
                        <input type="text" name="name" value="<?php echo htmlspecialchars($edit_cat['name'] ?? ''); ?>" required placeholder="e.g. UI/UX Design" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <button type="submit" name="<?php echo $edit_cat ? 'update_category' : 'add_category'; ?>" class="btn" style="flex: 1;"><?php echo $edit_cat ? 'Update Category' : 'Add Category'; ?></button>
                        <?php if($edit_cat): ?>
                            <a href="portfolio-categories.php" class="btn btn-outline">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right Column: Existing Categories List -->
        <div class="admin-accordion open">
            <button type="button" class="admin-accordion-header">
                <span class="acc-title"><i class="fas fa-tags"></i> Existing Categories</span>
                <i class="fas fa-chevron-down acc-arrow"></i>
            </button>
            <div class="admin-accordion-body">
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
                                        <div class="action-dropdown">
                                            <button type="button" class="action-dropdown-btn">Actions <i class="fas fa-chevron-down"></i></button>
                                            <div class="action-dropdown-menu">
                                                <a href="portfolio-categories.php?edit='.$row['id'].'" class="action-dropdown-item"><i class="fas fa-edit"></i> Edit</a>
                                                <a href="portfolio-categories.php?delete='.$row['id'].'" class="action-dropdown-item danger" onclick="return confirm(\'Are you sure you want to delete this category?\')"><i class="fas fa-trash"></i> Delete</a>
                                            </div>
                                        </div>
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

    </div>
</main>
</div>
</body>
</html>
