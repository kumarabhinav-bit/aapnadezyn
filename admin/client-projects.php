<?php 
include 'includes/header.php'; 
include 'includes/sidebar.php';

// Handle Add Project
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_project'])) {
    $client_id = (int)$_POST['client_id'];
    $title = $conn->real_escape_string($_POST['title']);
    $status = $conn->real_escape_string($_POST['status']);
    $deadline = $conn->real_escape_string($_POST['deadline']);

    $conn->query("INSERT INTO projects (client_id, title, status, deadline) VALUES ($client_id, '$title', '$status', '$deadline')");
    header("Location: client-projects.php?msg=" . urlencode("Project assigned successfully"));
    exit();
}

// Handle Delete Project
if(isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    $conn->query("DELETE FROM projects WHERE id=$id");
    header("Location: client-projects.php?msg=" . urlencode("Project deleted successfully"));
    exit();
}
?>

<main class="main-content">
    <div class="admin-header">
        <h2>Client <span style="color: var(--accent);">Projects</span></h2>
    </div>

    <?php if(isset($_GET['msg'])): ?>
        <div style="background: var(--success); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem;">
        
        <!-- Add Project Form -->
        <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border); align-self: start;">
            <h3 style="margin-bottom: 20px; color: var(--accent);">Assign Project</h3>
            <form action="client-projects.php" method="POST">
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Select Client</label>
                    <select name="client_id" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                        <option value="" style="color: black;">-- Select a Client --</option>
                        <?php
                        $clients = $conn->query("SELECT id, name, email FROM users WHERE role = 'user' ORDER BY name ASC");
                        while($client = $clients->fetch_assoc()) {
                            echo '<option value="'.$client['id'].'" style="color: black;">'.htmlspecialchars($client['name']).' ('.htmlspecialchars($client['email']).')</option>';
                        }
                        ?>
                    </select>
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Project Title</label>
                    <input type="text" name="title" required placeholder="e.g. E-Commerce Website" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Status</label>
                    <select name="status" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                        <option value="Not Started" style="color: black;">Not Started</option>
                        <option value="In Progress" style="color: black;">In Progress</option>
                        <option value="In Review" style="color: black;">In Review</option>
                        <option value="Completed" style="color: black;">Completed</option>
                        <option value="On Hold" style="color: black;">On Hold</option>
                    </select>
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Deadline</label>
                    <input type="date" name="deadline" required style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                </div>
                <button type="submit" name="add_project" class="btn" style="width: 100%;"><i class="fas fa-plus"></i> Assign Project</button>
            </form>
        </div>

        <!-- Manage Projects -->
        <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border);">
            <h3 style="margin-bottom: 20px; color: var(--accent);">Assigned Projects</h3>
            <div style="overflow-x: auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Client Name</th>
                            <th>Project Title</th>
                            <th>Status</th>
                            <th>Deadline</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT p.*, u.name as client_name FROM projects p JOIN users u ON p.client_id = u.id ORDER BY p.id DESC";
                        $res = $conn->query($sql);
                        if($res && $res->num_rows > 0) {
                            while($row = $res->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td><strong>".htmlspecialchars($row['client_name'])."</strong></td>";
                                echo "<td>".htmlspecialchars($row['title'])."</td>";
                                echo "<td><span class='badge badge-primary'>".htmlspecialchars($row['status'])."</span></td>";
                                echo "<td>".htmlspecialchars($row['deadline'])."</td>";
                                echo "<td>";
                                echo "<a href='client-projects.php?delete_id=".$row['id']."' class='btn btn-outline' style='padding: 5px 10px; border-color: #ef4444; color: #ef4444;' onclick=\"return confirm('Delete this project?');\"><i class='fas fa-trash'></i></a>";
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' style='text-align:center; color: var(--text-muted);'>No projects assigned yet.</td></tr>";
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


