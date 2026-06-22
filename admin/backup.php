<?php 
include 'includes/header.php'; 
include 'includes/sidebar.php';

$backup_dir = __DIR__ . '/backups/';
if(!is_dir($backup_dir)) {
    mkdir($backup_dir, 0777, true);
}

// Handle Create Backup
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_backup'])) {
    $db_host = 'localhost';
    $db_user = 'root';
    $db_pass = '';
    $db_name = 'aapna_dezyn';
    
    $date = date('Y-m-d_H-i-s');
    $filename = "backup_{$db_name}_{$date}.sql";
    $filepath = $backup_dir . $filename;
    
    // Command for XAMPP Windows
    $command = "C:\\xampp\\mysql\\bin\\mysqldump.exe --user={$db_user} --password={$db_pass} --host={$db_host} {$db_name} > \"{$filepath}\"";
    
    // Execute
    system($command, $output);
    
    if(file_exists($filepath)) {
        header("Location: backup.php?msg=" . urlencode("Database backup created successfully"));
    } else {
        header("Location: backup.php?err=" . urlencode("Failed to create backup. Ensure mysqldump path is correct."));
    }
    exit();
}

// Handle Delete Backup
if(isset($_GET['delete_file'])) {
    $file = basename($_GET['delete_file']);
    $filepath = $backup_dir . $file;
    if(file_exists($filepath)) {
        unlink($filepath);
        header("Location: backup.php?msg=" . urlencode("Backup deleted successfully"));
        exit();
    }
}
?>

<main class="main-content">
    <div class="admin-header">
        <h2>Database <span style="color: var(--accent);">Backup & Restore</span></h2>
    </div>

    <?php if(isset($_GET['msg'])): ?>
        <div style="background: var(--success); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </div>
    <?php endif; ?>
    <?php if(isset($_GET['err'])): ?>
        <div style="background: rgba(239, 68, 68, 0.2); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.5); padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo htmlspecialchars($_GET['err']); ?>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem;">
        
        <!-- Create Backup -->
        <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border); align-self: start;">
            <h3 style="margin-bottom: 20px; color: var(--accent);">Create Backup</h3>
            <p style="color: var(--text-muted); margin-bottom: 20px;">Click the button below to instantly generate a full SQL backup of your entire CMS database. This is highly recommended before making major changes.</p>
            <form action="backup.php" method="POST">
                <button type="submit" name="create_backup" class="btn" style="width: 100%;"><i class="fas fa-database"></i> Create New Backup</button>
            </form>
        </div>

        <!-- Manage Backups -->
        <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border);">
            <h3 style="margin-bottom: 20px; color: var(--accent);">Available Backups</h3>
            <div style="overflow-x: auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>File Name</th>
                            <th>Size</th>
                            <th>Date Created</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $files = array_diff(scandir($backup_dir), array('.', '..'));
                        rsort($files); // Newest first
                        
                        if(count($files) > 0) {
                            foreach($files as $file) {
                                if(pathinfo($file, PATHINFO_EXTENSION) == 'sql') {
                                    $size = round(filesize($backup_dir . $file) / 1024, 2) . ' KB';
                                    $date = date("M d, Y H:i:s", filemtime($backup_dir . $file));
                                    
                                    echo "<tr>";
                                    echo "<td><strong>".htmlspecialchars($file)."</strong></td>";
                                    echo "<td>".$size."</td>";
                                    echo "<td>".$date."</td>";
                                    echo "<td>
                                        <a href='backups/".htmlspecialchars($file)."' download class='btn btn-outline' style='padding: 5px 10px; border-color: #10B981; color: #10B981; margin-right: 5px;' title='Download'><i class='fas fa-download'></i></a>
                                        <a href='backup.php?delete_file=".urlencode($file)."' class='btn btn-outline' style='padding: 5px 10px; border-color: #ef4444; color: #ef4444;' onclick=\"return confirm('Delete this backup?');\" title='Delete'><i class='fas fa-trash'></i></a>
                                    </td>";
                                    echo "</tr>";
                                }
                            }
                        } else {
                            echo "<tr><td colspan='4' style='text-align:center; color: var(--text-muted);'>No backups found.</td></tr>";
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

