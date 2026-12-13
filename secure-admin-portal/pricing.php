<?php 
include 'includes/header.php'; 
include 'includes/sidebar.php';

// Handle Add Plan
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_plan'])) {
    $plan_name = $conn->real_escape_string($_POST['plan_name']);
    $monthly_price = (float)$_POST['monthly_price'];
    $yearly_price = (float)$_POST['yearly_price'];
    $currency = $conn->real_escape_string($_POST['currency']);
    $button_text = $conn->real_escape_string($_POST['button_text']);
    $is_popular = isset($_POST['is_popular']) ? 1 : 0;
    $display_order = (int)$_POST['display_order'];

    $conn->query("INSERT INTO pricing_plans (plan_name, monthly_price, yearly_price, currency, button_text, is_popular, display_order) VALUES ('$plan_name', $monthly_price, $yearly_price, '$currency', '$button_text', $is_popular, $display_order)");
    header("Location: pricing.php?msg=" . urlencode("Plan added successfully"));
    exit();
}

// Handle Update Plan
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_plan'])) {
    $pid = (int)$_POST['plan_id'];
    $plan_name = $conn->real_escape_string($_POST['plan_name']);
    $monthly_price = (float)$_POST['monthly_price'];
    $yearly_price = (float)$_POST['yearly_price'];
    $currency = $conn->real_escape_string($_POST['currency']);
    $button_text = $conn->real_escape_string($_POST['button_text']);
    $is_popular = isset($_POST['is_popular']) ? 1 : 0;
    $display_order = (int)$_POST['display_order'];

    $conn->query("UPDATE pricing_plans SET plan_name='$plan_name', monthly_price=$monthly_price, yearly_price=$yearly_price, currency='$currency', button_text='$button_text', is_popular=$is_popular, display_order=$display_order WHERE id=$pid");
    header("Location: pricing.php?msg=" . urlencode("Plan updated successfully"));
    exit();
}

// Handle Delete Plan
if(isset($_GET['delete_plan'])) {
    $id = (int)$_GET['delete_plan'];
    $conn->query("DELETE FROM pricing_plans WHERE id=$id");
    $conn->query("DELETE FROM pricing_features WHERE plan_id=$id"); // cascade
    header("Location: pricing.php?msg=" . urlencode("Plan deleted successfully"));
    exit();
}

// Handle Add Feature
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_feature'])) {
    $plan_id = (int)$_POST['plan_id'];
    $feature_name = $conn->real_escape_string($_POST['feature_name']);
    $is_included = isset($_POST['is_included']) ? 1 : 0;
    
    $conn->query("INSERT INTO pricing_features (plan_id, feature_name, is_included) VALUES ($plan_id, '$feature_name', $is_included)");
    header("Location: pricing.php?msg=" . urlencode("Feature added successfully"));
    exit();
}

// Handle Update Feature
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_feature'])) {
    $fid = (int)$_POST['feature_id'];
    $plan_id = (int)$_POST['plan_id'];
    $feature_name = $conn->real_escape_string($_POST['feature_name']);
    $is_included = isset($_POST['is_included']) ? 1 : 0;

    $conn->query("UPDATE pricing_features SET plan_id=$plan_id, feature_name='$feature_name', is_included=$is_included WHERE id=$fid");
    header("Location: pricing.php?msg=" . urlencode("Feature updated successfully"));
    exit();
}

// Handle Delete Feature
if(isset($_GET['delete_feature'])) {
    $id = (int)$_GET['delete_feature'];
    $conn->query("DELETE FROM pricing_features WHERE id=$id");
    header("Location: pricing.php?msg=" . urlencode("Feature deleted successfully"));
    exit();
}

$edit_plan = null;
if(isset($_GET['edit_plan'])) {
    $ep_id = (int)$_GET['edit_plan'];
    $ep_res = $conn->query("SELECT * FROM pricing_plans WHERE id=$ep_id");
    if($ep_res && $ep_res->num_rows > 0) $edit_plan = $ep_res->fetch_assoc();
}

$edit_feature = null;
if(isset($_GET['edit_feature'])) {
    $ef_id = (int)$_GET['edit_feature'];
    $ef_res = $conn->query("SELECT * FROM pricing_features WHERE id=$ef_id");
    if($ef_res && $ef_res->num_rows > 0) $edit_feature = $ef_res->fetch_assoc();
}
?>

<main class="main-content">
    <div class="admin-header">
        <h2>Pricing <span style="color: var(--accent);">Management</span></h2>
    </div>

    <?php if(isset($_GET['msg'])): ?>
        <div style="background: var(--success); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; align-items: start;">
        
        <!-- Add / Edit Plan Form -->
        <div class="admin-accordion open">
            <button type="button" class="admin-accordion-header">
                <span class="acc-title"><i class="fas <?php echo $edit_plan ? 'fa-edit' : 'fa-plus-circle'; ?>"></i> <?php echo $edit_plan ? 'Edit Pricing Plan' : 'Add New Pricing Plan'; ?></span>
                <i class="fas fa-chevron-down acc-arrow"></i>
            </button>
            <div class="admin-accordion-body">
                <form action="pricing.php" method="POST">
                    <?php if($edit_plan): ?>
                        <input type="hidden" name="plan_id" value="<?php echo (int)$edit_plan['id']; ?>">
                    <?php endif; ?>
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Plan Name</label>
                        <input type="text" name="plan_name" value="<?php echo htmlspecialchars($edit_plan['plan_name'] ?? ''); ?>" required placeholder="e.g. Starter, Pro, Enterprise" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; margin-bottom: 1.5rem;">
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Monthly</label>
                            <input type="number" step="0.01" name="monthly_price" value="<?php echo htmlspecialchars($edit_plan['monthly_price'] ?? ''); ?>" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Yearly</label>
                            <input type="number" step="0.01" name="yearly_price" value="<?php echo htmlspecialchars($edit_plan['yearly_price'] ?? ''); ?>" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Currency</label>
                            <input type="text" name="currency" value="<?php echo htmlspecialchars($edit_plan['currency'] ?? '₹'); ?>" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 1.5rem;">
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Button Text</label>
                            <input type="text" name="button_text" value="<?php echo htmlspecialchars($edit_plan['button_text'] ?? 'Get Started'); ?>" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Order</label>
                            <input type="number" name="display_order" value="<?php echo htmlspecialchars($edit_plan['display_order'] ?? '1'); ?>" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                        </div>
                    </div>
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: flex; align-items: center; color: var(--text-muted); cursor: pointer;">
                            <input type="checkbox" name="is_popular" <?php echo (!empty($edit_plan['is_popular'])) ? 'checked' : ''; ?> style="margin-right: 10px;"> Mark as "Popular" Plan
                        </label>
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <button type="submit" name="<?php echo $edit_plan ? 'update_plan' : 'add_plan'; ?>" class="btn" style="flex: 1;"><i class="fas <?php echo $edit_plan ? 'fa-save' : 'fa-plus'; ?>"></i> <?php echo $edit_plan ? 'Update Plan' : 'Add Plan'; ?></button>
                        <?php if($edit_plan): ?>
                            <a href="pricing.php" class="btn btn-outline">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- Add / Edit Feature Form -->
        <div class="admin-accordion open">
            <button type="button" class="admin-accordion-header">
                <span class="acc-title"><i class="fas <?php echo $edit_feature ? 'fa-edit' : 'fa-list-check'; ?>"></i> <?php echo $edit_feature ? 'Edit Plan Feature' : 'Add Feature to Plan'; ?></span>
                <i class="fas fa-chevron-down acc-arrow"></i>
            </button>
            <div class="admin-accordion-body">
                <form action="pricing.php" method="POST">
                    <?php if($edit_feature): ?>
                        <input type="hidden" name="feature_id" value="<?php echo (int)$edit_feature['id']; ?>">
                    <?php endif; ?>
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Select Plan</label>
                        <select name="plan_id" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                            <?php
                            $plans = $conn->query("SELECT id, plan_name FROM pricing_plans ORDER BY display_order ASC");
                            while($p = $plans->fetch_assoc()) {
                                $sel = ($edit_feature && $edit_feature['plan_id'] == $p['id']) ? 'selected' : '';
                                echo "<option value='".$p['id']."' style='color:black;' $sel>".htmlspecialchars($p['plan_name'])."</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Feature Name</label>
                        <input type="text" name="feature_name" value="<?php echo htmlspecialchars($edit_feature['feature_name'] ?? ''); ?>" required placeholder="e.g. 5 Pages Website" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                    </div>
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: flex; align-items: center; color: var(--text-muted); cursor: pointer;">
                            <input type="checkbox" name="is_included" <?php echo (!$edit_feature || !empty($edit_feature['is_included'])) ? 'checked' : ''; ?> style="margin-right: 10px;"> Is Included (Check for tick mark, uncheck for X mark)
                        </label>
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <button type="submit" name="<?php echo $edit_feature ? 'update_feature' : 'add_feature'; ?>" class="btn" style="flex: 1;"><i class="fas <?php echo $edit_feature ? 'fa-save' : 'fa-plus'; ?>"></i> <?php echo $edit_feature ? 'Update Feature' : 'Add Feature'; ?></button>
                        <?php if($edit_feature): ?>
                            <a href="pricing.php" class="btn btn-outline">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Overview Table -->
    <div class="admin-accordion open" style="margin-top: 2rem;">
        <button type="button" class="admin-accordion-header">
            <span class="acc-title"><i class="fas fa-tags"></i> Current Pricing Plans</span>
            <i class="fas fa-chevron-down acc-arrow"></i>
        </button>
        <div class="admin-accordion-body">
            <div style="overflow-x: auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Plan Name</th>
                            <th>Price (Mo/Yr)</th>
                            <th>Features</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = $conn->query("SELECT * FROM pricing_plans ORDER BY display_order ASC");
                        if($res && $res->num_rows > 0) {
                            while($row = $res->fetch_assoc()) {
                                $is_popular = $row['is_popular'] ? '<span class="badge badge-warning">Popular</span>' : '<span class="badge" style="background: rgba(148,163,184,0.15); color: var(--text-muted);">Standard</span>';
                                
                                echo "<tr>";
                                echo "<td><strong>".htmlspecialchars($row['plan_name'])."</strong></td>";
                                echo "<td>".$row['currency'].$row['monthly_price']." / ".$row['currency'].$row['yearly_price']."</td>";
                                
                                // Get Features
                                $f_res = $conn->query("SELECT * FROM pricing_features WHERE plan_id=".$row['id']." ORDER BY id ASC");
                                $features_html = "<ul style='margin:0; padding-left: 18px; color: var(--text-muted); font-size: 0.88rem;'>";
                                while($f = $f_res->fetch_assoc()) {
                                    $icon = $f['is_included'] ? "<i class='fas fa-check' style='color:#10B981;'></i>" : "<i class='fas fa-times' style='color:#ef4444;'></i>";
                                    $features_html .= "<li style='margin-bottom:4px;'>$icon ".htmlspecialchars($f['feature_name'])."
                                        <a href='pricing.php?edit_feature=".$f['id']."' style='color:var(--accent); margin-left: 6px;' title='Edit Feature'><i class='fas fa-edit' style='font-size:0.75rem;'></i></a>
                                        <a href='pricing.php?delete_feature=".$f['id']."' style='color:#ef4444; margin-left: 4px;' title='Remove Feature' onclick=\"return confirm('Remove this feature?');\"><i class='fas fa-trash' style='font-size:0.75rem;'></i></a>
                                    </li>";
                                }
                                $features_html .= "</ul>";

                                echo "<td>$features_html</td>";
                                echo "<td>$is_popular</td>";
                                echo "<td>
                                    <div class='action-dropdown'>
                                        <button type='button' class='action-dropdown-btn'>Actions <i class='fas fa-chevron-down'></i></button>
                                        <div class='action-dropdown-menu'>
                                            <a href='pricing.php?edit_plan=".$row['id']."' class='action-dropdown-item'><i class='fas fa-edit'></i> Edit Plan</a>
                                            <a href='pricing.php?delete_plan=".$row['id']."' class='action-dropdown-item danger' onclick=\"return confirm('Delete this plan and ALL its features?');\"><i class='fas fa-trash'></i> Delete Plan</a>
                                        </div>
                                    </div>
                                </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' style='text-align:center; color: var(--text-muted);'>No pricing plans found.</td></tr>";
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


