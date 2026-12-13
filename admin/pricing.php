<?php 
include 'includes/header.php'; 
include 'includes/sidebar.php';

// Handle Add Plan
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_plan'])) {
    $plan_name = $_POST['plan_name'];
    $monthly_price = (float)$_POST['monthly_price'];
    $yearly_price = (float)$_POST['yearly_price'];
    $currency = $_POST['currency'];
    $button_text = $_POST['button_text'];
    $is_popular = isset($_POST['is_popular']) ? 1 : 0;
    $display_order = (int)$_POST['display_order'];

    $stmt = $conn->prepare("INSERT INTO pricing_plans (plan_name, monthly_price, yearly_price, currency, button_text, is_popular, display_order) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sddssii", $plan_name, $monthly_price, $yearly_price, $currency, $button_text, $is_popular, $display_order);
    $stmt->execute();
    $stmt->close();
    
    header("Location: pricing.php?msg=" . urlencode("Plan added successfully"));
    exit();
}

// Handle Delete Plan
if(isset($_GET['delete_plan'])) {
    $id = (int)$_GET['delete_plan'];
    
    $stmt1 = $conn->prepare("DELETE FROM pricing_plans WHERE id=?");
    $stmt1->bind_param("i", $id);
    $stmt1->execute();
    $stmt1->close();
    
    $stmt2 = $conn->prepare("DELETE FROM pricing_features WHERE plan_id=?"); // cascade
    $stmt2->bind_param("i", $id);
    $stmt2->execute();
    $stmt2->close();
    
    header("Location: pricing.php?msg=" . urlencode("Plan deleted successfully"));
    exit();
}

// Handle Add Feature
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_feature'])) {
    $plan_id = (int)$_POST['plan_id'];
    $feature_name = $_POST['feature_name'];
    $is_included = isset($_POST['is_included']) ? 1 : 0;
    
    $stmt = $conn->prepare("INSERT INTO pricing_features (plan_id, feature_name, is_included) VALUES (?, ?, ?)");
    $stmt->bind_param("isi", $plan_id, $feature_name, $is_included);
    $stmt->execute();
    $stmt->close();
    
    header("Location: pricing.php?msg=" . urlencode("Feature added successfully"));
    exit();
}

// Handle Delete Feature
if(isset($_GET['delete_feature'])) {
    $id = (int)$_GET['delete_feature'];
    $stmt = $conn->prepare("DELETE FROM pricing_features WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: pricing.php?msg=" . urlencode("Feature deleted successfully"));
    exit();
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

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
        
        <!-- Add Plan Form -->
        <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border);">
            <h3 style="margin-bottom: 20px; color: var(--accent);">Add New Pricing Plan</h3>
            <form action="pricing.php" method="POST">
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Plan Name</label>
                    <input type="text" name="plan_name" required placeholder="e.g. Starter, Pro, Enterprise" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; margin-bottom: 1.5rem;">
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Monthly $</label>
                        <input type="number" step="0.01" name="monthly_price" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Yearly $</label>
                        <input type="number" step="0.01" name="yearly_price" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Currency</label>
                        <input type="text" name="currency" value="$" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 1.5rem;">
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Button Text</label>
                        <input type="text" name="button_text" value="Get Started" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Order</label>
                        <input type="number" name="display_order" value="1" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                    </div>
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: flex; align-items: center; color: var(--text-muted); cursor: pointer;">
                        <input type="checkbox" name="is_popular" style="margin-right: 10px;"> Mark as "Popular" Plan
                    </label>
                </div>
                <button type="submit" name="add_plan" class="btn" style="width: 100%;"><i class="fas fa-plus"></i> Add Plan</button>
            </form>
        </div>

        <!-- Add Feature Form -->
        <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border);">
            <h3 style="margin-bottom: 20px; color: var(--accent);">Add Feature to Plan</h3>
            <form action="pricing.php" method="POST">
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Select Plan</label>
                    <select name="plan_id" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                        <?php
                        $plans = $conn->query("SELECT id, plan_name FROM pricing_plans ORDER BY display_order ASC");
                        while($p = $plans->fetch_assoc()) {
                            echo "<option value='".$p['id']."' style='color:black;'>".htmlspecialchars($p['plan_name'])."</option>";
                        }
                        ?>
                    </select>
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Feature Name</label>
                    <input type="text" name="feature_name" required placeholder="e.g. 5 Pages Website" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: flex; align-items: center; color: var(--text-muted); cursor: pointer;">
                        <input type="checkbox" name="is_included" checked style="margin-right: 10px;"> Is Included (Check for tick mark, uncheck for X mark)
                    </label>
                </div>
                <button type="submit" name="add_feature" class="btn" style="width: 100%;"><i class="fas fa-plus"></i> Add Feature</button>
            </form>
        </div>
    </div>

    <!-- Overview Table -->
    <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border); margin-top: 2rem;">
        <h3 style="margin-bottom: 20px; color: var(--accent);">Current Pricing Plans</h3>
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Plan Name</th>
                        <th>Price (Mo/Yr)</th>
                        <th>Features</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = $conn->query("SELECT * FROM pricing_plans ORDER BY display_order ASC");
                    if($res && $res->num_rows > 0) {
                        while($row = $res->fetch_assoc()) {
                            $is_popular = $row['is_popular'] ? '<span class="badge badge-warning">Popular</span>' : '';
                            
                            echo "<tr>";
                            echo "<td><strong>".htmlspecialchars($row['plan_name'])."</strong></td>";
                            echo "<td>".$row['currency'].$row['monthly_price']." / ".$row['currency'].$row['yearly_price']."</td>";
                            
                            // Get Features
                            $f_res = $conn->query("SELECT * FROM pricing_features WHERE plan_id=".$row['id']." ORDER BY id ASC");
                            $features_html = "<ul style='margin:0; padding-left: 20px; color: var(--text-muted); font-size: 0.9rem;'>";
                            while($f = $f_res->fetch_assoc()) {
                                $icon = $f['is_included'] ? "<i class='fas fa-check' style='color:#10B981;'></i>" : "<i class='fas fa-times' style='color:#ef4444;'></i>";
                                $features_html .= "<li>$icon ".htmlspecialchars($f['feature_name'])." <a href='pricing.php?delete_feature=".$f['id']."' style='color:#ef4444; margin-left: 5px;' title='Remove Feature'><i class='fas fa-trash' style='font-size:0.75rem;'></i></a></li>";
                            }
                            $features_html .= "</ul>";

                            echo "<td>$features_html</td>";
                            echo "<td>$is_popular</td>";
                            echo "<td><a href='pricing.php?delete_plan=".$row['id']."' class='btn btn-outline' style='padding: 5px 10px; border-color: #ef4444; color: #ef4444;' onclick=\"return confirm('Delete this plan and ALL its features?');\"><i class='fas fa-trash'></i> Delete Plan</a></td>";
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

</main>
</div>
</body>
</html>


