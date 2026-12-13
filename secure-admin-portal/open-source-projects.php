<?php 
require_once '../config/db.php';

// Ensure table exists
$conn->query("CREATE TABLE IF NOT EXISTS open_source_projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    category VARCHAR(100) DEFAULT 'Full Stack Web',
    badge VARCHAR(50) DEFAULT 'Free Source Code',
    image_url VARCHAR(500),
    short_desc TEXT,
    tech_stack VARCHAR(255) DEFAULT 'PHP, MySQL, HTML5, CSS3, JS',
    version VARCHAR(50) DEFAULT 'v1.0.0',
    license VARCHAR(50) DEFAULT 'MIT License',
    demo_link VARCHAR(255) DEFAULT '#',
    github_link VARCHAR(255) DEFAULT 'https://github.com/',
    download_link VARCHAR(255) DEFAULT '#',
    setup_guide TEXT,
    downloads_count INT DEFAULT 0,
    status VARCHAR(20) DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Handle Delete Project
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $img_res = $conn->query("SELECT image_url FROM open_source_projects WHERE id = $id");
    if($img_res && $img_res->num_rows > 0) {
        $img = $img_res->fetch_assoc()['image_url'];
        if(!empty($img) && file_exists("../" . $img) && strpos($img, 'uploads/') !== false) {
            unlink("../" . $img);
        }
    }
    $conn->query("DELETE FROM open_source_projects WHERE id = $id");
    header("Location: open-source-projects.php?msg=" . urlencode("Project deleted successfully"));
    exit();
}

// Handle Status Toggle (Quick Action)
if(isset($_GET['toggle_status'])) {
    $id = (int)$_GET['toggle_status'];
    $cur = $conn->query("SELECT status FROM open_source_projects WHERE id = $id")->fetch_assoc();
    if($cur) {
        $new_status = ($cur['status'] == 'active') ? 'draft' : 'active';
        $conn->query("UPDATE open_source_projects SET status = '$new_status' WHERE id = $id");
        header("Location: open-source-projects.php?msg=" . urlencode("Project status updated to " . ucfirst($new_status)));
        exit();
    }
}

// Handle Add Project
$error = '';
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_project'])) {
    $title = trim($conn->real_escape_string($_POST['title']));
    $category = trim($conn->real_escape_string($_POST['category']));
    $badge = trim($conn->real_escape_string($_POST['badge']));
    $tech_stack = trim($conn->real_escape_string($_POST['tech_stack']));
    $version = trim($conn->real_escape_string($_POST['version']));
    $license = trim($conn->real_escape_string($_POST['license']));
    $demo_link = trim($conn->real_escape_string($_POST['demo_link']));
    $github_link = trim($conn->real_escape_string($_POST['github_link']));
    $download_link = trim($conn->real_escape_string($_POST['download_link']));
    $short_desc = trim($conn->real_escape_string($_POST['short_desc']));
    $setup_guide = trim($conn->real_escape_string($_POST['setup_guide']));
    $status = trim($conn->real_escape_string($_POST['status'] ?? 'active'));
    $downloads_count = (int)($_POST['downloads_count'] ?? 100);

    // Default image if none provided
    $image_url = 'https://images.unsplash.com/photo-1556742049-0a67c5574f73?w=800&auto=format&fit=crop&q=80';
    if(!empty($_POST['image_url_custom'])) {
        $image_url = trim($conn->real_escape_string($_POST['image_url_custom']));
    }

    // Handle File Upload
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../uploads/portfolio/";
        if(!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $filename = 'osp_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', basename($_FILES["image"]["name"]));
        $target_file = $target_dir . $filename;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        if(in_array($imageFileType, $allowed)) {
            if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image_url = 'uploads/portfolio/' . $filename;
            } else {
                $error = "Error uploading image to server.";
            }
        } else {
            $error = "Only JPG, PNG, WEBP, and GIF images are allowed.";
        }
    }

    if(empty($title)) {
        $error = "Project title is required.";
    }

    if(empty($error)) {
        $stmt = $conn->prepare("INSERT INTO open_source_projects (title, category, badge, image_url, short_desc, tech_stack, version, license, demo_link, github_link, download_link, setup_guide, downloads_count, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssssssssis", $title, $category, $badge, $image_url, $short_desc, $tech_stack, $version, $license, $demo_link, $github_link, $download_link, $setup_guide, $downloads_count, $status);
        if($stmt->execute()) {
            header("Location: open-source-projects.php?msg=" . urlencode("Real-world open source project published successfully!"));
            exit();
        } else {
            $error = "Database error: " . $conn->error;
        }
    }
}

// Fetch Metrics for KPI Cards
$total_projects = 0;
$active_projects = 0;
$total_downloads = 0;
$categories_count = 0;

$m_query = $conn->query("SELECT 
    COUNT(*) as total, 
    SUM(CASE WHEN status='active' THEN 1 ELSE 0 END) as active,
    SUM(downloads_count) as downloads,
    COUNT(DISTINCT category) as categories
    FROM open_source_projects");
if($m_query && $row = $m_query->fetch_assoc()) {
    $total_projects = (int)$row['total'];
    $active_projects = (int)$row['active'];
    $total_downloads = (int)$row['downloads'];
    $categories_count = (int)$row['categories'];
}

include 'includes/header.php'; 
include 'includes/sidebar.php';
?>

<main class="main-content" style="background: var(--bg-primary); padding: 30px; min-height: 100vh;">
    
    <!-- Top Executive Header -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2rem; flex-wrap: wrap; gap: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--glass-border);">
        <div>
            <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(var(--accent-rgb), 0.1); border: 1px solid rgba(var(--accent-rgb), 0.2); color: var(--accent); padding: 4px 14px; border-radius: 50px; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; margin-bottom: 8px;">
                <i class="fas fa-code-branch"></i> Open Source Repository Hub
            </div>
            <h1 style="font-size: 2.2rem; font-weight: 800; color: var(--text-main); margin: 0; line-height: 1.2;">
                Free Real-World <span style="color: var(--accent);">Projects</span>
            </h1>
            <p style="color: var(--text-muted); font-size: 0.95rem; margin-top: 6px; max-width: 650px;">
                Manage production-grade web systems, source code packages, documentation, and live preview links available for free community download.
            </p>
        </div>

        <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
            <a href="../portfolio.php#open-source-projects" target="_blank" class="btn btn-outline" style="padding: 10px 18px; border-radius: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 8px;">
                <i class="fas fa-arrow-up-right-from-square"></i> View on Website
            </a>
            <button type="button" class="btn" onclick="toggleAddProjectForm()" style="padding: 10px 22px; border-radius: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 8px 20px rgba(var(--accent-rgb), 0.25);">
                <i class="fas fa-plus"></i> <span id="toggle-btn-text">Add New Project</span>
            </button>
        </div>
    </div>

    <!-- Alert Notifications -->
    <?php if(isset($_GET['msg'])): ?>
        <div class="admin-alert-success" style="background: rgba(16, 185, 129, 0.12); border: 1px solid rgba(16, 185, 129, 0.35); color: #10B981; padding: 14px 20px; border-radius: 14px; margin-bottom: 2rem; display: flex; align-items: center; justify-content: space-between; animation: ospFadeIn 0.3s ease;">
            <div style="display: flex; align-items: center; gap: 10px; font-weight: 600;">
                <i class="fas fa-check-circle" style="font-size: 1.25rem;"></i>
                <span><?php echo htmlspecialchars($_GET['msg']); ?></span>
            </div>
            <button type="button" onclick="this.parentElement.style.display='none'" style="background: transparent; border: none; color: #10B981; cursor: pointer; font-size: 1.2rem;">&times;</button>
        </div>
    <?php endif; ?>

    <?php if(!empty($error)): ?>
        <div class="admin-alert-error" style="background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.35); color: #ef4444; padding: 14px 20px; border-radius: 14px; margin-bottom: 2rem; display: flex; align-items: center; gap: 10px; font-weight: 600;">
            <i class="fas fa-exclamation-triangle" style="font-size: 1.25rem;"></i>
            <span><?php echo htmlspecialchars($error); ?></span>
        </div>
    <?php endif; ?>

    <!-- KPI Metric Cards Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.5rem; margin-bottom: 2.5rem;">
        
        <!-- Total Projects -->
        <div class="admin-stat-card">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px;">
                <div>
                    <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Total Projects</span>
                    <h3 style="font-size: 2.1rem; font-weight: 800; color: var(--text-main); margin: 6px 0 0;"><?php echo $total_projects; ?></h3>
                </div>
                <div class="stat-icon-wrap" style="background: rgba(var(--accent-rgb), 0.15); color: var(--accent);">
                    <i class="fas fa-boxes-stacked"></i>
                </div>
            </div>
            <div style="font-size: 0.82rem; color: var(--text-muted); display: flex; align-items: center; gap: 6px;">
                <span style="color: #10B981; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
                    <i class="fas fa-circle" style="font-size: 0.5rem;"></i> <?php echo $active_projects; ?> Active
                </span>
                <span>&bull; <?php echo ($total_projects - $active_projects); ?> Drafts</span>
            </div>
        </div>

        <!-- Community Downloads -->
        <div class="admin-stat-card">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px;">
                <div>
                    <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Total Downloads</span>
                    <h3 style="font-size: 2.1rem; font-weight: 800; color: var(--text-main); margin: 6px 0 0;"><?php echo number_format($total_downloads); ?>+</h3>
                </div>
                <div class="stat-icon-wrap" style="background: rgba(16, 185, 129, 0.15); color: #10B981;">
                    <i class="fas fa-download"></i>
                </div>
            </div>
            <div style="font-size: 0.82rem; color: var(--text-muted); display: flex; align-items: center; gap: 6px;">
                <span style="color: #10B981; font-weight: 600;"><i class="fas fa-arrow-trend-up"></i> Direct ZIP & Cloud</span>
            </div>
        </div>

        <!-- Project Categories -->
        <div class="admin-stat-card">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px;">
                <div>
                    <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Categories</span>
                    <h3 style="font-size: 2.1rem; font-weight: 800; color: var(--text-main); margin: 6px 0 0;"><?php echo $categories_count; ?></h3>
                </div>
                <div class="stat-icon-wrap" style="background: rgba(59, 130, 246, 0.15); color: #3B82F6;">
                    <i class="fas fa-tags"></i>
                </div>
            </div>
            <div style="font-size: 0.82rem; color: var(--text-muted);">
                <span>Web App, ERP, Billing, CRM</span>
            </div>
        </div>

        <!-- Open Source License -->
        <div class="admin-stat-card">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px;">
                <div>
                    <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase;">Distribution</span>
                    <h3 style="font-size: 2.1rem; font-weight: 800; color: var(--text-main); margin: 6px 0 0;">100% Free</h3>
                </div>
                <div class="stat-icon-wrap" style="background: rgba(245, 158, 11, 0.15); color: #F59E0B;">
                    <i class="fas fa-hand-holding-heart"></i>
                </div>
            </div>
            <div style="font-size: 0.82rem; color: var(--text-muted); display: flex; align-items: center; gap: 6px;">
                <span style="color: #10B981; font-weight: 600;"><i class="fas fa-shield-halved"></i> MIT Open License</span>
            </div>
        </div>

    </div>

    <!-- ============================================== -->
    <!-- ADD NEW PROJECT ACCORDION / DRAWER FORM        -->
    <!-- ============================================== -->
    <div id="add-project-card" style="display: none; background: var(--bg-secondary); border: 1px solid var(--glass-border); border-radius: 20px; padding: 35px; margin-bottom: 3rem; box-shadow: 0 15px 45px rgba(0,0,0,0.06); animation: ospSlideDown 0.35s ease;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px solid var(--glass-border);">
            <div>
                <h2 style="font-size: 1.5rem; margin: 0; color: var(--text-main);"><i class="fas fa-plus-circle" style="color: var(--accent); margin-right: 10px;"></i> Publish New Open-Source Project</h2>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 4px;">Fill out the details below to display your real-world system on the public portfolio.</p>
            </div>
            <button type="button" onclick="toggleAddProjectForm()" style="background: rgba(255,255,255,0.06); border: 1px solid var(--glass-border); width: 36px; height: 36px; border-radius: 10px; cursor: pointer; color: var(--text-muted); display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">&times;</button>
        </div>

        <form action="open-source-projects.php" method="POST" enctype="multipart/form-data">
            
            <!-- Row 1: General Info -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; margin-bottom: 20px;">
                <div>
                    <label class="admin-label">Project Title <span style="color: #ef4444;">*</span></label>
                    <input type="text" name="title" required placeholder="e.g. Apani Dukaan - E-Commerce Store" class="admin-input">
                </div>
                <div>
                    <label class="admin-label">Category <span style="color: #ef4444;">*</span></label>
                    <select name="category" required class="admin-input">
                        <option value="Web App">Web App</option>
                        <option value="ERP & Billing">ERP & Billing</option>
                        <option value="Management">Management System</option>
                        <option value="Full Stack Web">Full Stack Web</option>
                        <option value="API & Backend">API & Backend</option>
                        <option value="Mobile / Hybrid">Mobile / Hybrid</option>
                    </select>
                </div>
                <div>
                    <label class="admin-label">Badge Tag</label>
                    <input type="text" name="badge" value="Free Source Code" placeholder="e.g. Featured, 100% Free, New" class="admin-input">
                </div>
                <div>
                    <label class="admin-label">Status</label>
                    <select name="status" class="admin-input">
                        <option value="active">Active (Visible Publicly)</option>
                        <option value="draft">Draft (Hidden)</option>
                    </select>
                </div>
            </div>

            <!-- Row 2: Tech Specs -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; margin-bottom: 20px;">
                <div>
                    <label class="admin-label">Tech Stack (Comma-separated)</label>
                    <input type="text" name="tech_stack" value="PHP 8, MySQL, Bootstrap 5, JavaScript" placeholder="e.g. PHP 8, MySQL, Tailwind, Vue" class="admin-input">
                </div>
                <div>
                    <label class="admin-label">Version</label>
                    <input type="text" name="version" value="v1.0" placeholder="e.g. v1.0.0" class="admin-input">
                </div>
                <div>
                    <label class="admin-label">License</label>
                    <input type="text" name="license" value="MIT License" placeholder="e.g. MIT License, Apache 2.0" class="admin-input">
                </div>
                <div>
                    <label class="admin-label">Initial Downloads Count</label>
                    <input type="number" name="downloads_count" value="150" class="admin-input">
                </div>
            </div>

            <!-- Row 3: Links & Media -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; margin-bottom: 20px;">
                <div>
                    <label class="admin-label"><i class="fas fa-play" style="color: var(--accent); margin-right: 5px;"></i> Live Demo URL</label>
                    <input type="text" name="demo_link" value="http://localhost/..." placeholder="e.g. http://localhost/project/ or live URL" class="admin-input">
                </div>
                <div>
                    <label class="admin-label"><i class="fab fa-github" style="margin-right: 5px;"></i> GitHub Repository URL</label>
                    <input type="url" name="github_link" value="https://github.com/" placeholder="https://github.com/your-username/repo" class="admin-input">
                </div>
                <div>
                    <label class="admin-label"><i class="fas fa-download" style="color: #10B981; margin-right: 5px;"></i> Download ZIP URL / Release</label>
                    <input type="text" name="download_link" value="#" placeholder="Direct .zip link or Google Drive/GitHub release" class="admin-input">
                </div>
            </div>

            <!-- Row 4: Image Upload + Preview -->
            <div style="background: var(--bg-primary); padding: 20px; border-radius: 14px; border: 1px solid var(--glass-border); margin-bottom: 20px; display: grid; grid-template-columns: 140px 1fr 1fr; gap: 20px; align-items: center;">
                <div style="text-align: center;">
                    <span style="font-size: 0.8rem; font-weight: 600; color: var(--text-muted); display: block; margin-bottom: 6px;">Image Preview</span>
                    <img id="add-img-preview" src="https://images.unsplash.com/photo-1556742049-0a67c5574f73?w=800&auto=format&fit=crop&q=80" style="width: 130px; height: 80px; object-fit: cover; border-radius: 10px; border: 1px solid var(--glass-border);">
                </div>
                <div>
                    <label class="admin-label">Upload Image File (JPG, PNG, WEBP)</label>
                    <input type="file" name="image" id="add-img-file" accept="image/*" class="admin-input" style="padding: 9px;" onchange="previewAddFile(this)">
                </div>
                <div>
                    <label class="admin-label">Or Image URL (Unsplash / CDN)</label>
                    <input type="url" name="image_url_custom" id="add-img-url" placeholder="https://images.unsplash.com/..." class="admin-input" oninput="previewAddUrl(this.value)">
                </div>
            </div>

            <!-- Row 5: Short Description -->
            <div style="margin-bottom: 20px;">
                <label class="admin-label">Project Description & Key Features <span style="color: #ef4444;">*</span></label>
                <textarea name="short_desc" required rows="3" class="admin-input" placeholder="Explain the real-world value of this project, key features included, authentication flow, admin controls, and reporting..." style="line-height: 1.6;"></textarea>
            </div>

            <!-- Row 6: Setup Guide with Template Button -->
            <div style="margin-bottom: 25px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                    <label class="admin-label" style="margin: 0;"><i class="fas fa-book-open" style="color: var(--accent); margin-right: 6px;"></i> Step-by-Step Setup Guide (Shown in User Modal)</label>
                    <button type="button" class="btn btn-outline" onclick="insertSetupTemplate()" style="padding: 4px 12px; font-size: 0.78rem; border-radius: 8px;">
                        <i class="fas fa-magic"></i> Insert XAMPP Template
                    </button>
                </div>
                <textarea name="setup_guide" id="add-setup-guide" rows="5" class="admin-input" style="font-family: 'Courier New', monospace; font-size: 0.9rem; line-height: 1.6;" placeholder="1. Extract ZIP into htdocs folder&#10;2. Create database in phpMyAdmin&#10;3. Import database.sql&#10;4. Configure config/db.php&#10;5. Open in browser at http://localhost/project-name"></textarea>
            </div>

            <!-- Submit Button Bar -->
            <div style="display: flex; gap: 15px; align-items: center;">
                <button type="submit" name="add_project" class="btn" style="padding: 12px 32px; font-weight: 700; border-radius: 12px;">
                    <i class="fas fa-cloud-arrow-up" style="margin-right: 8px;"></i> Publish Open Source Project
                </button>
                <button type="button" onclick="toggleAddProjectForm()" class="btn btn-outline" style="padding: 12px 24px; border-radius: 12px;">Cancel</button>
            </div>
        </form>
    </div>

    <!-- ============================================== -->
    <!-- PROJECTS LISTING: TOOLBAR & CONTROLS           -->
    <!-- ============================================== -->
    <div style="background: var(--bg-secondary); border: 1px solid var(--glass-border); border-radius: 20px; padding: 25px 30px; margin-bottom: 1.5rem; box-shadow: 0 4px 25px rgba(0,0,0,0.03);">
        
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1.2rem;">
            
            <!-- Left: Search Box -->
            <div style="position: relative; width: 340px; max-width: 100%;">
                <i class="fas fa-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-size: 0.9rem;"></i>
                <input type="text" id="admin-search-input" placeholder="Search projects, tech stack..." style="width: 100%; padding: 10px 14px 10px 38px; border-radius: 12px; border: 1px solid var(--glass-border); background: var(--bg-primary); color: var(--text-main); font-size: 0.9rem; outline: none;">
            </div>

            <!-- Right: Filter Dropdowns & View Mode -->
            <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                
                <!-- Category Filter -->
                <select id="admin-cat-filter" class="admin-select-sm">
                    <option value="all">All Categories</option>
                    <?php
                    $c_res = $conn->query("SELECT DISTINCT category FROM open_source_projects ORDER BY category ASC");
                    if($c_res) {
                        while($cr = $c_res->fetch_assoc()) {
                            echo '<option value="' . htmlspecialchars($cr['category']) . '">' . htmlspecialchars($cr['category']) . '</option>';
                        }
                    }
                    ?>
                </select>

                <!-- Status Filter -->
                <select id="admin-status-filter" class="admin-select-sm">
                    <option value="all">All Statuses</option>
                    <option value="active">Active Only</option>
                    <option value="draft">Drafts Only</option>
                </select>

                <!-- View Switcher -->
                <div style="display: inline-flex; background: var(--bg-primary); border: 1px solid var(--glass-border); border-radius: 10px; padding: 3px;">
                    <button type="button" id="btn-view-table" class="view-toggle-btn active" title="Table View" onclick="switchView('table')">
                        <i class="fas fa-list"></i>
                    </button>
                    <button type="button" id="btn-view-cards" class="view-toggle-btn" title="Grid Cards View" onclick="switchView('cards')">
                        <i class="fas fa-grip"></i>
                    </button>
                </div>

            </div>

        </div>

    </div>

    <!-- ============================================== -->
    <!-- 1. TABLE VIEW                                  -->
    <!-- ============================================== -->
    <div id="view-table-wrap" style="background: var(--bg-secondary); border: 1px solid var(--glass-border); border-radius: 20px; overflow: hidden; box-shadow: 0 4px 30px rgba(0,0,0,0.03);">
        <div style="overflow-x: auto;">
            <table class="admin-data-table" id="projects-table">
                <thead>
                    <tr>
                        <th style="width: 90px;">Thumbnail</th>
                        <th>Project Title & Version</th>
                        <th>Category & Badge</th>
                        <th>Tech Stack</th>
                        <th style="text-align: center;">Downloads</th>
                        <th style="text-align: center;">Status</th>
                        <th style="text-align: right; width: 170px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $all_sql = "SELECT * FROM open_source_projects ORDER BY id DESC";
                    $all_res = $conn->query($all_sql);

                    if($all_res && $all_res->num_rows > 0) {
                        while($p = $all_res->fetch_assoc()) {
                            $img_src = empty($p['image_url']) ? 'https://placehold.co/120x80/1e293b/ffffff?text=No+Img' : (strpos($p['image_url'], 'http') === 0 ? $p['image_url'] : '../' . $p['image_url']);
                            $tech_tags = array_map('trim', explode(',', $p['tech_stack'] ?? 'PHP, MySQL'));
                            $status_active = ($p['status'] == 'active');

                            $guide_data = htmlspecialchars(json_encode([
                                'title' => $p['title'],
                                'version' => $p['version'],
                                'tech' => $p['tech_stack'],
                                'guide' => $p['setup_guide'] ?? 'No instructions provided.'
                            ]), ENT_QUOTES, 'UTF-8');
                    ?>
                            <tr class="project-row" 
                                data-title="<?php echo htmlspecialchars(strtolower($p['title'])); ?>" 
                                data-category="<?php echo htmlspecialchars($p['category']); ?>" 
                                data-status="<?php echo htmlspecialchars($p['status']); ?>" 
                                data-tech="<?php echo htmlspecialchars(strtolower($p['tech_stack'])); ?>">
                                
                                <!-- Thumbnail -->
                                <td>
                                    <div class="table-img-wrap">
                                        <img src="<?php echo htmlspecialchars($img_src); ?>" alt="Thumb" class="table-img" loading="lazy">
                                    </div>
                                </td>

                                <!-- Title & Meta -->
                                <td>
                                    <div style="font-weight: 700; font-size: 1.05rem; color: var(--text-main); margin-bottom: 4px;">
                                        <?php echo htmlspecialchars($p['title']); ?>
                                    </div>
                                    <div style="display: flex; gap: 8px; align-items: center; font-size: 0.8rem; color: var(--text-muted);">
                                        <span class="badge-soft-accent"><?php echo htmlspecialchars($p['version'] ?? 'v1.0'); ?></span>
                                        <span>&bull;</span>
                                        <span><?php echo htmlspecialchars($p['license'] ?? 'MIT'); ?></span>
                                        <?php if(!empty($p['demo_link']) && $p['demo_link'] !== '#'): ?>
                                            <span>&bull;</span>
                                            <a href="<?php echo htmlspecialchars($p['demo_link']); ?>" target="_blank" style="color: var(--accent); font-weight: 600;" title="Open Live Demo">
                                                <i class="fas fa-play" style="font-size: 0.7rem;"></i> Demo
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>

                                <!-- Category & Badge -->
                                <td>
                                    <span class="tag-pill-primary"><?php echo htmlspecialchars($p['category']); ?></span>
                                    <div style="margin-top: 4px;">
                                        <span class="tag-pill-badge"><?php echo htmlspecialchars($p['badge']); ?></span>
                                    </div>
                                </td>

                                <!-- Tech Stack Chips -->
                                <td>
                                    <div style="display: flex; flex-wrap: wrap; gap: 5px; max-width: 280px;">
                                        <?php foreach(array_slice($tech_tags, 0, 4) as $tt): if(empty($tt)) continue; ?>
                                            <span class="tech-chip-sm"><?php echo htmlspecialchars($tt); ?></span>
                                        <?php endforeach; ?>
                                        <?php if(count($tech_tags) > 4): ?>
                                            <span class="tech-chip-sm" title="<?php echo htmlspecialchars(implode(', ', array_slice($tech_tags, 4))); ?>">+<?php echo count($tech_tags) - 4; ?></span>
                                        <?php endif; ?>
                                    </div>
                                </td>

                                <!-- Downloads Counter -->
                                <td style="text-align: center;">
                                    <div style="font-weight: 700; color: var(--text-main); font-size: 0.95rem; display: inline-flex; align-items: center; gap: 5px;">
                                        <i class="fas fa-download" style="color: #10B981; font-size: 0.85rem;"></i>
                                        <?php echo number_format($p['downloads_count']); ?>
                                    </div>
                                </td>

                                <!-- Status Toggle -->
                                <td style="text-align: center;">
                                    <a href="open-source-projects.php?toggle_status=<?php echo $p['id']; ?>" class="status-pill <?php echo $status_active ? 'active' : 'draft'; ?>" title="Click to toggle status">
                                        <span class="pulse-dot"></span>
                                        <?php echo ucfirst($p['status']); ?>
                                    </a>
                                </td>

                                <!-- Action Buttons -->
                                <td style="text-align: right; white-space: nowrap;">
                                    <button type="button" class="btn-action-icon" onclick="previewGuideModal(<?php echo $guide_data; ?>)" title="Preview Setup Guide">
                                        <i class="fas fa-book-open"></i>
                                    </button>
                                    <a href="open-source-project-edit.php?id=<?php echo $p['id']; ?>" class="btn-action-icon" title="Edit Project">
                                        <i class="fas fa-pen-to-square"></i>
                                    </a>
                                    <a href="open-source-projects.php?delete=<?php echo $p['id']; ?>" class="btn-action-icon btn-danger-hover" onclick="return confirm('Are you sure you want to delete this open-source project? This action cannot be undone.')" title="Delete Project">
                                        <i class="fas fa-trash-can"></i>
                                    </a>
                                </td>
                            </tr>
                    <?php
                        }
                    } else {
                        echo '<tr><td colspan="7" style="text-align: center; padding: 60px 20px; color: var(--text-muted);">';
                        echo '<i class="fas fa-folder-open" style="font-size: 2.5rem; margin-bottom: 12px; color: var(--accent);"></i>';
                        echo '<p style="font-size: 1.1rem; font-weight: 600; margin-bottom: 6px;">No projects found</p>';
                        echo '<p style="font-size: 0.9rem;">Click "+ Add New Project" above to publish your first free open-source project.</p>';
                        echo '</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ============================================== -->
    <!-- 2. CARDS VIEW (GRID)                           -->
    <!-- ============================================== -->
    <div id="view-cards-wrap" style="display: none; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2rem;">
        <?php
        if($all_res && $all_res->num_rows > 0) {
            $all_res->data_seek(0);
            while($p = $all_res->fetch_assoc()) {
                $img_src = empty($p['image_url']) ? 'https://placehold.co/120x80/1e293b/ffffff?text=No+Img' : (strpos($p['image_url'], 'http') === 0 ? $p['image_url'] : '../' . $p['image_url']);
                $tech_tags = array_map('trim', explode(',', $p['tech_stack'] ?? 'PHP, MySQL'));
                $guide_data = htmlspecialchars(json_encode([
                    'title' => $p['title'],
                    'version' => $p['version'],
                    'tech' => $p['tech_stack'],
                    'guide' => $p['setup_guide'] ?? 'No instructions provided.'
                ]), ENT_QUOTES, 'UTF-8');
        ?>
                <div class="admin-project-card project-card-item"
                     data-title="<?php echo htmlspecialchars(strtolower($p['title'])); ?>" 
                     data-category="<?php echo htmlspecialchars($p['category']); ?>" 
                     data-status="<?php echo htmlspecialchars($p['status']); ?>" 
                     data-tech="<?php echo htmlspecialchars(strtolower($p['tech_stack'])); ?>">
                    
                    <div style="position: relative; height: 180px; overflow: hidden; background: #0f172a;">
                        <img src="<?php echo htmlspecialchars($img_src); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        <span style="position: absolute; top: 12px; left: 12px; background: rgba(16, 185, 129, 0.95); color: white; padding: 3px 10px; border-radius: 20px; font-size: 0.72rem; font-weight: 700;">
                            <?php echo htmlspecialchars($p['badge']); ?>
                        </span>
                        <span style="position: absolute; top: 12px; right: 12px; background: rgba(0,0,0,0.7); backdrop-filter: blur(4px); color: white; padding: 3px 10px; border-radius: 20px; font-size: 0.72rem; font-weight: 600;">
                            <?php echo htmlspecialchars($p['version']); ?>
                        </span>
                    </div>

                    <div style="padding: 20px; display: flex; flex-direction: column; flex-grow: 1;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                            <span style="color: var(--accent); font-size: 0.8rem; font-weight: 700; text-transform: uppercase;"><?php echo htmlspecialchars($p['category']); ?></span>
                            <span style="font-size: 0.8rem; color: var(--text-muted);"><i class="fas fa-download" style="color: #10B981;"></i> <?php echo (int)$p['downloads_count']; ?></span>
                        </div>
                        <h4 style="font-size: 1.15rem; margin-bottom: 10px; color: var(--text-main);"><?php echo htmlspecialchars($p['title']); ?></h4>
                        <p style="color: var(--text-muted); font-size: 0.88rem; line-height: 1.5; margin-bottom: 15px; flex-grow: 1;">
                            <?php echo htmlspecialchars(substr($p['short_desc'], 0, 110)) . '...'; ?>
                        </p>
                        
                        <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 15px; border-top: 1px solid var(--glass-border);">
                            <a href="open-source-projects.php?toggle_status=<?php echo $p['id']; ?>" class="status-pill <?php echo $p['status'] == 'active' ? 'active' : 'draft'; ?>" style="font-size: 0.75rem;">
                                <span class="pulse-dot"></span> <?php echo ucfirst($p['status']); ?>
                            </a>
                            <div style="display: flex; gap: 8px;">
                                <a href="open-source-project-edit.php?id=<?php echo $p['id']; ?>" class="btn-action-icon" title="Edit"><i class="fas fa-pen-to-square"></i></a>
                                <a href="open-source-projects.php?delete=<?php echo $p['id']; ?>" class="btn-action-icon btn-danger-hover" onclick="return confirm('Delete this project?')" title="Delete"><i class="fas fa-trash-can"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
        <?php
            }
        }
        ?>
    </div>

    <!-- Empty Search State -->
    <div id="admin-no-results" style="display: none; background: var(--bg-secondary); border: 1px dashed var(--glass-border); border-radius: 16px; padding: 50px 20px; text-align: center; margin-top: 1rem;">
        <i class="fas fa-magnifying-glass" style="font-size: 2rem; color: var(--text-muted); margin-bottom: 10px;"></i>
        <h4 style="font-size: 1.1rem; color: var(--text-main); margin-bottom: 4px;">No matching projects found</h4>
        <p style="color: var(--text-muted); font-size: 0.88rem;">Adjust your keyword or reset category/status filters.</p>
    </div>

</main>

<!-- ============================================== -->
<!-- SETUP GUIDE PREVIEW MODAL                      -->
<!-- ============================================== -->
<div id="admin-preview-modal" class="admin-modal-backdrop" style="display: none;">
    <div class="admin-modal-box">
        <button type="button" class="admin-modal-close" onclick="closeAdminModal()">&times;</button>
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 1.2rem;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(var(--accent-rgb), 0.15); display: flex; align-items: center; justify-content: center; color: var(--accent); font-size: 1.3rem;">
                <i class="fas fa-book-open"></i>
            </div>
            <div>
                <h3 id="preview-modal-title" style="margin: 0; font-size: 1.35rem; color: var(--text-main);">Setup Guide</h3>
                <span id="preview-modal-meta" style="font-size: 0.85rem; color: var(--text-muted);">Public Guide Preview</span>
            </div>
        </div>
        <div id="preview-modal-body" style="background: #141420; color: #38bdf8; padding: 20px; border-radius: 12px; font-family: monospace; font-size: 0.92rem; line-height: 1.6; white-space: pre-wrap; max-height: 320px; overflow-y: auto; border: 1px solid rgba(255,255,255,0.08); margin-bottom: 1.5rem;"></div>
        <div style="display: flex; justify-content: flex-end;">
            <button type="button" class="btn" onclick="closeAdminModal()" style="padding: 8px 24px;">Close Preview</button>
        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- MODERN EXECUTIVE STYLES                        -->
<!-- ============================================== -->
<style>
/* Stat Cards */
.admin-stat-card {
    background: var(--bg-secondary);
    border: 1px solid var(--glass-border);
    border-radius: 18px;
    padding: 22px 24px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
    transition: transform 0.25s ease, border-color 0.25s ease;
}

.admin-stat-card:hover {
    transform: translateY(-4px);
    border-color: rgba(var(--accent-rgb), 0.35);
}

.stat-icon-wrap {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.35rem;
}

/* Form Styles */
.admin-label {
    display: block;
    margin-bottom: 0.45rem;
    font-size: 0.86rem;
    font-weight: 700;
    color: var(--text-main);
    letter-spacing: 0.2px;
}

.admin-input {
    width: 100%;
    padding: 11px 14px;
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    color: var(--text-main);
    border-radius: 12px;
    font-size: 0.92rem;
    outline: none;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
    box-sizing: border-box;
}

.admin-input:focus {
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(var(--accent-rgb), 0.15);
}

.admin-select-sm {
    padding: 9px 14px;
    border-radius: 12px;
    border: 1px solid var(--glass-border);
    background: var(--bg-primary);
    color: var(--text-main);
    font-size: 0.88rem;
    outline: none;
    cursor: pointer;
}

/* View Switcher */
.view-toggle-btn {
    border: none;
    background: transparent;
    color: var(--text-muted);
    padding: 7px 12px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 0.95rem;
    transition: all 0.2s ease;
}

.view-toggle-btn.active {
    background: var(--accent);
    color: white;
}

/* Table Styles */
.admin-data-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
}

.admin-data-table thead th {
    background: rgba(0,0,0,0.03);
    padding: 16px 20px;
    font-size: 0.82rem;
    font-weight: 700;
    color: var(--text-muted);
    text-transform: uppercase;
    letter-spacing: 0.6px;
    border-bottom: 2px solid var(--glass-border);
}

.admin-data-table tbody td {
    padding: 16px 20px;
    border-bottom: 1px solid var(--glass-border);
    vertical-align: middle;
}

.admin-data-table tbody tr:hover {
    background: rgba(var(--accent-rgb), 0.02);
}

.table-img-wrap {
    width: 80px;
    height: 54px;
    border-radius: 10px;
    overflow: hidden;
    border: 1px solid var(--glass-border);
    background: #0f172a;
}

.table-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.table-img-wrap:hover .table-img {
    transform: scale(1.1);
}

/* Badges & Pills */
.badge-soft-accent {
    background: rgba(var(--accent-rgb), 0.1);
    color: var(--accent);
    padding: 2px 8px;
    border-radius: 6px;
    font-weight: 700;
    font-size: 0.75rem;
}

.tag-pill-primary {
    background: rgba(var(--accent-rgb), 0.12);
    color: var(--accent);
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 700;
    display: inline-block;
}

.tag-pill-badge {
    background: rgba(16, 185, 129, 0.12);
    color: #10B981;
    padding: 2px 8px;
    border-radius: 6px;
    font-size: 0.72rem;
    font-weight: 600;
    display: inline-block;
}

.tech-chip-sm {
    background: var(--bg-primary);
    border: 1px solid var(--glass-border);
    color: var(--text-muted);
    padding: 2px 7px;
    border-radius: 6px;
    font-size: 0.72rem;
    font-weight: 600;
}

/* Status Pill with Pulsing Dot */
.status-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 30px;
    font-size: 0.8rem;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.2s ease;
}

.status-pill.active {
    background: rgba(16, 185, 129, 0.14);
    color: #10B981;
    border: 1px solid rgba(16, 185, 129, 0.3);
}

.status-pill.draft {
    background: rgba(245, 158, 11, 0.14);
    color: #F59E0B;
    border: 1px solid rgba(245, 158, 11, 0.3);
}

.pulse-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: currentColor;
    box-shadow: 0 0 6px currentColor;
}

/* Action Icons */
.btn-action-icon {
    width: 35px;
    height: 35px;
    border-radius: 9px;
    border: 1px solid var(--glass-border);
    background: var(--bg-primary);
    color: var(--text-muted);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 0.88rem;
    text-decoration: none;
    transition: all 0.2s ease;
    margin-left: 4px;
}

.btn-action-icon:hover {
    background: var(--accent);
    color: white;
    border-color: var(--accent);
    transform: translateY(-2px);
}

.btn-action-icon.btn-danger-hover:hover {
    background: #ef4444;
    border-color: #ef4444;
    color: white;
}

/* Project Cards in Grid View */
.admin-project-card {
    background: var(--bg-secondary);
    border: 1px solid var(--glass-border);
    border-radius: 20px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: 0 4px 25px rgba(0,0,0,0.03);
    transition: transform 0.3s ease, border-color 0.3s ease;
}

.admin-project-card:hover {
    transform: translateY(-6px);
    border-color: rgba(var(--accent-rgb), 0.35);
}

/* Admin Modal */
.admin-modal-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.65);
    backdrop-filter: blur(6px);
    z-index: 99999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.admin-modal-box {
    background: var(--bg-secondary);
    border: 1px solid var(--glass-border);
    border-radius: 20px;
    max-width: 620px;
    width: 100%;
    padding: 30px;
    position: relative;
    box-shadow: 0 25px 60px rgba(0,0,0,0.4);
    animation: ospSlideDown 0.25s ease-out;
}

.admin-modal-close {
    position: absolute;
    top: 20px;
    right: 20px;
    background: rgba(255,255,255,0.08);
    border: none;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    color: var(--text-main);
    font-size: 1.2rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
}

@keyframes ospSlideDown {
    from { opacity: 0; transform: translateY(-15px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes ospFadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}
</style>

<!-- ============================================== -->
<!-- INTERACTIVE JAVASCRIPT LOGIC                   -->
<!-- ============================================== -->
<script>
// 1. Toggle Add Project Drawer
function toggleAddProjectForm() {
    const formCard = document.getElementById('add-project-card');
    const btnText = document.getElementById('toggle-btn-text');
    if(formCard.style.display === 'none' || formCard.style.display === '') {
        formCard.style.display = 'block';
        btnText.textContent = 'Hide Form';
        formCard.scrollIntoView({ behavior: 'smooth' });
    } else {
        formCard.style.display = 'none';
        btnText.textContent = 'Add New Project';
    }
}

// 2. Image Previews for Add Form
function previewAddFile(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('add-img-preview').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}

function previewAddUrl(url) {
    if(url.trim().length > 10) {
        document.getElementById('add-img-preview').src = url.trim();
    }
}

// 3. Pre-fill Helper Template
function insertSetupTemplate() {
    const template = `1. Download and extract the source ZIP into your htdocs/ directory.
2. Open phpMyAdmin (http://localhost/phpmyadmin) and create a database named 'project_db'.
3. Import the included 'database.sql' file into the new database.
4. Open 'config/db.php' and set your MySQL username and password (default: root / empty).
5. Launch in your browser at http://localhost/project-name.
Default Admin: admin@example.com | Password: password123`;
    document.getElementById('add-setup-guide').value = template;
}

// 4. Switch Table & Cards View
function switchView(mode) {
    const tableWrap = document.getElementById('view-table-wrap');
    const cardsWrap = document.getElementById('view-cards-wrap');
    const btnTable = document.getElementById('btn-view-table');
    const btnCards = document.getElementById('btn-view-cards');

    if(mode === 'table') {
        tableWrap.style.display = 'block';
        cardsWrap.style.display = 'none';
        btnTable.classList.add('active');
        btnCards.classList.remove('active');
        localStorage.setItem('admin_osp_view', 'table');
    } else {
        tableWrap.style.display = 'none';
        cardsWrap.style.display = 'grid';
        btnCards.classList.add('active');
        btnTable.classList.remove('active');
        localStorage.setItem('admin_osp_view', 'cards');
    }
}

// Restore saved view preference
document.addEventListener('DOMContentLoaded', function() {
    const saved = localStorage.getItem('admin_osp_view');
    if(saved === 'cards') {
        switchView('cards');
    }
});

// 5. Real-Time Instant Filtering (Search + Category + Status)
const searchInput = document.getElementById('admin-search-input');
const catFilter = document.getElementById('admin-cat-filter');
const statusFilter = document.getElementById('admin-status-filter');
const noResults = document.getElementById('admin-no-results');

function filterProjects() {
    const query = searchInput ? searchInput.value.trim().toLowerCase() : '';
    const selCat = catFilter ? catFilter.value : 'all';
    const selStatus = statusFilter ? statusFilter.value : 'all';

    const rows = document.querySelectorAll('.project-row');
    const cards = document.querySelectorAll('.project-card-item');

    let visibleCount = 0;

    function checkMatch(elem) {
        const title = elem.getAttribute('data-title') || '';
        const tech = elem.getAttribute('data-tech') || '';
        const cat = elem.getAttribute('data-category') || '';
        const status = elem.getAttribute('data-status') || '';

        const matchQuery = (!query || title.includes(query) || tech.includes(query));
        const matchCat = (selCat === 'all' || cat === selCat);
        const matchStatus = (selStatus === 'all' || status === selStatus);

        return matchQuery && matchCat && matchStatus;
    }

    rows.forEach(r => {
        if(checkMatch(r)) {
            r.style.display = '';
            visibleCount++;
        } else {
            r.style.display = 'none';
        }
    });

    cards.forEach(c => {
        if(checkMatch(c)) {
            c.style.display = 'flex';
        } else {
            c.style.display = 'none';
        }
    });

    if(noResults) {
        noResults.style.display = visibleCount === 0 ? 'block' : 'none';
    }
}

if(searchInput) searchInput.addEventListener('input', filterProjects);
if(catFilter) catFilter.addEventListener('change', filterProjects);
if(statusFilter) statusFilter.addEventListener('change', filterProjects);

// 6. Preview Setup Guide Modal
function previewGuideModal(data) {
    document.getElementById('preview-modal-title').textContent = (data.title || 'Project') + ' Setup Guide';
    document.getElementById('preview-modal-meta').textContent = (data.version || 'v1.0') + ' • ' + (data.tech || '');
    document.getElementById('preview-modal-body').textContent = data.guide || 'No instructions provided.';
    document.getElementById('admin-preview-modal').style.display = 'flex';
}

function closeAdminModal() {
    document.getElementById('admin-preview-modal').style.display = 'none';
}

document.addEventListener('keydown', function(e) {
    if(e.key === 'Escape') closeAdminModal();
});
</script>

</div>
</body>
</html>
