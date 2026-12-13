<?php 
include 'includes/header.php'; 
include 'includes/sidebar.php';

// Handle Delete
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // Get image to delete
    $img_res = $conn->query("SELECT image_url, banner_url FROM portfolio WHERE id = $id");
    if($img_res && $img_res->num_rows > 0) {
        $pdata = $img_res->fetch_assoc();
        $img = $pdata['image_url'];
        if(!empty($img) && file_exists("../" . $img) && strpos($img, 'uploads/portfolio/') !== false) {
            @unlink("../" . $img);
        }
        $bnr = $pdata['banner_url'];
        if(!empty($bnr) && file_exists("../" . $bnr) && strpos($bnr, 'uploads/portfolio/') !== false) {
            @unlink("../" . $bnr);
        }
    }
    
    $conn->query("DELETE FROM portfolio WHERE id = $id");
    header("Location: portfolio.php?msg=" . urlencode("Project deleted successfully"));
    exit();
}
?>

<main class="main-content">
    <div class="admin-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2>Project & Portfolio <span style="color: var(--accent);">Management</span></h2>
            <p style="color: var(--text-muted); font-size: 0.95rem; margin-top: 4px;">Manage all projects, banners, product links, and GitHub repositories.</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="../portfolio.php" target="_blank" class="btn btn-outline"><i class="fas fa-external-link-alt"></i> View Public Portfolio</a>
            <a href="portfolio-add.php" class="btn"><i class="fas fa-plus"></i> Add New Project</a>
        </div>
    </div>
    
    <?php if(isset($_GET['msg'])): ?>
        <div style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.4); color: #10b981; padding: 14px 18px; border-radius: 10px; margin-bottom: 24px; font-weight: 500;">
            <i class="fas fa-check-circle" style="margin-right: 8px;"></i> <?php echo htmlspecialchars($_GET['msg']); ?>
        </div>
    <?php endif; ?>

    <!-- Summary Statistics Bar -->
    <?php 
    $total_proj = $conn->query("SELECT COUNT(*) as cnt FROM portfolio")->fetch_assoc()['cnt'];
    $live_link_cnt = $conn->query("SELECT COUNT(*) as cnt FROM portfolio WHERE link IS NOT NULL AND link != '' AND link != '#'")->fetch_assoc()['cnt'];
    $github_link_cnt = $conn->query("SELECT COUNT(*) as cnt FROM portfolio WHERE github_link IS NOT NULL AND github_link != '' AND github_link != '#'")->fetch_assoc()['cnt'];
    ?>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 25px;">
        <div style="background: var(--bg-secondary); border: 1px solid var(--glass-border); padding: 18px; border-radius: 12px; display: flex; align-items: center; gap: 14px;">
            <div style="width: 44px; height: 44px; border-radius: 10px; background: rgba(var(--accent-rgb), 0.12); display: flex; align-items: center; justify-content: center; color: var(--accent); font-size: 1.25rem;">
                <i class="fas fa-briefcase"></i>
            </div>
            <div>
                <span style="display: block; font-size: 1.4rem; font-weight: 700; color: var(--text-main);"><?php echo $total_proj; ?></span>
                <span style="font-size: 0.85rem; color: var(--text-muted);">Total Projects</span>
            </div>
        </div>

        <div style="background: var(--bg-secondary); border: 1px solid var(--glass-border); padding: 18px; border-radius: 12px; display: flex; align-items: center; gap: 14px;">
            <div style="width: 44px; height: 44px; border-radius: 10px; background: rgba(16, 185, 129, 0.12); display: flex; align-items: center; justify-content: center; color: #10b981; font-size: 1.25rem;">
                <i class="fas fa-globe"></i>
            </div>
            <div>
                <span style="display: block; font-size: 1.4rem; font-weight: 700; color: var(--text-main);"><?php echo $live_link_cnt; ?></span>
                <span style="font-size: 0.85rem; color: var(--text-muted);">With Product / Live Link</span>
            </div>
        </div>

        <div style="background: var(--bg-secondary); border: 1px solid var(--glass-border); padding: 18px; border-radius: 12px; display: flex; align-items: center; gap: 14px;">
            <div style="width: 44px; height: 44px; border-radius: 10px; background: rgba(255, 255, 255, 0.08); display: flex; align-items: center; justify-content: center; color: var(--text-main); font-size: 1.25rem;">
                <i class="fab fa-github"></i>
            </div>
            <div>
                <span style="display: block; font-size: 1.4rem; font-weight: 700; color: var(--text-main);"><?php echo $github_link_cnt; ?></span>
                <span style="font-size: 0.85rem; color: var(--text-muted);">With GitHub Link</span>
            </div>
        </div>
    </div>

    <div style="background: var(--bg-secondary); padding: 25px; border-radius: 16px; border: 1px solid var(--glass-border); box-shadow: 0 4px 25px rgba(0,0,0,0.03);">
        <div style="overflow-x: auto;">
            <table class="data-table" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; border-bottom: 1px solid var(--glass-border);">
                        <th style="padding: 12px 14px;">Preview</th>
                        <th style="padding: 12px 14px;">Project Details</th>
                        <th style="padding: 12px 14px;">Category</th>
                        <th style="padding: 12px 14px;">Client</th>
                        <th style="padding: 12px 14px;">Active Links (Control)</th>
                        <th style="padding: 12px 14px; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = $conn->query("SELECT * FROM portfolio ORDER BY id DESC");
                    if($res && $res->num_rows > 0) {
                        while($row = $res->fetch_assoc()) {
                            $img_src = empty($row['image_url']) ? 'https://placehold.co/120x80/1e293b/ffffff?text=No+Img' : (strpos($row['image_url'], 'http') === 0 ? $row['image_url'] : '../' . $row['image_url']);
                            $has_live = !empty($row['link']) && $row['link'] !== '#';
                            $has_gh = !empty($row['github_link']) && $row['github_link'] !== '#';
                            $tech_tags = !empty($row['tech_stack']) ? array_filter(array_map('trim', explode(',', $row['tech_stack']))) : [];
                            
                            echo '<tr style="border-bottom: 1px solid var(--glass-border);">';
                            // Preview Image
                            echo '<td style="padding: 12px 14px; vertical-align: middle;">
                                    <img src="'.htmlspecialchars($img_src).'" style="width: 85px; height: 55px; object-fit: cover; border-radius: 6px; border: 1px solid var(--glass-border);" onerror="this.src=\'https://placehold.co/120x80/1e293b/ffffff?text=Image\'">
                                  </td>';
                            
                            // Project Title & Tech Stack
                            echo '<td style="padding: 12px 14px; vertical-align: middle;">
                                    <div style="font-weight: 700; color: var(--text-main); font-size: 1rem; margin-bottom: 4px;">' . htmlspecialchars($row['title']) . '</div>';
                            if(!empty($tech_tags)) {
                                echo '<div style="display: flex; gap: 4px; flex-wrap: wrap;">';
                                foreach(array_slice($tech_tags, 0, 3) as $tt) {
                                    echo '<span style="font-size: 0.72rem; padding: 2px 7px; border-radius: 4px; background: rgba(var(--accent-rgb), 0.1); color: var(--accent); font-weight: 600;">' . htmlspecialchars($tt) . '</span>';
                                }
                                if(count($tech_tags) > 3) {
                                    echo '<span style="font-size: 0.72rem; padding: 2px 7px; border-radius: 4px; background: var(--bg-primary); color: var(--text-muted);">+' . (count($tech_tags) - 3) . '</span>';
                                }
                                echo '</div>';
                            }
                            echo '</td>';
                            
                            // Category
                            echo '<td style="padding: 12px 14px; vertical-align: middle;">
                                    <span class="badge badge-primary" style="font-size: 0.8rem; padding: 4px 10px; border-radius: 20px;">' . htmlspecialchars($row['category']) . '</span>
                                  </td>';
                            
                            // Client
                            echo '<td style="padding: 12px 14px; vertical-align: middle; color: var(--text-muted); font-size: 0.9rem;">' . htmlspecialchars($row['client'] ?: '—') . '</td>';
                            
                            // Active Links Status
                            echo '<td style="padding: 12px 14px; vertical-align: middle;">';
                            echo '<div style="display: flex; flex-direction: column; gap: 5px;">';
                            if($has_live) {
                                echo '<a href="' . htmlspecialchars($row['link']) . '" target="_blank" style="display: inline-flex; align-items: center; gap: 5px; background: rgba(16, 185, 129, 0.12); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.3); padding: 3px 8px; border-radius: 4px; font-size: 0.75rem; text-decoration: none; width: fit-content; font-weight: 600;">
                                        <i class="fas fa-external-link-alt"></i> Live Demo
                                      </a>';
                            }
                            if($has_gh) {
                                echo '<a href="' . htmlspecialchars($row['github_link']) . '" target="_blank" style="display: inline-flex; align-items: center; gap: 5px; background: rgba(255,255,255,0.08); color: var(--text-main); border: 1px solid var(--glass-border); padding: 3px 8px; border-radius: 4px; font-size: 0.75rem; text-decoration: none; width: fit-content; font-weight: 600;">
                                        <i class="fab fa-github"></i> GitHub Repo
                                      </a>';
                            }
                            if(!$has_live && !$has_gh) {
                                echo '<span style="color: var(--text-muted); font-size: 0.78rem;"><i class="fas fa-lock" style="margin-right: 3px;"></i> No public links</span>';
                            }
                            echo '</div>';
                            echo '</td>';
                            
                            // Actions
                            echo '<td style="padding: 12px 14px; vertical-align: middle; text-align: right;">
                                    <div style="display: flex; gap: 6px; justify-content: flex-end;">
                                        <a href="../portfolio-detail.php?id='.$row['id'].'" target="_blank" class="btn btn-outline" style="padding: 6px 10px; font-size: 0.8rem;" title="View Project on Site"><i class="fas fa-eye"></i></a>
                                        <a href="portfolio-edit.php?id='.$row['id'].'" class="btn btn-outline" style="padding: 6px 10px; font-size: 0.8rem;" title="Edit Project"><i class="fas fa-edit"></i></a>
                                        <a href="portfolio.php?delete='.$row['id'].'" class="btn" style="padding: 6px 10px; font-size: 0.8rem; background: #ef4444;" onclick="return confirm(\'Delete this project?\')" title="Delete Project"><i class="fas fa-trash"></i></a>
                                    </div>
                                  </td>';
                            echo '</tr>';
                        }
                    } else {
                        echo '<tr><td colspan="6" style="text-align: center; padding: 40px; color: var(--text-muted);">No projects found. Click "Add New Project" to create one!</td></tr>';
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
