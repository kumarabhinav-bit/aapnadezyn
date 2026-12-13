<?php 
include 'includes/header.php'; 
include 'includes/sidebar.php';
?>

<main class="main-content">
    <div class="admin-header">
        <h2>Dashboard <span style="color: var(--accent);">Overview</span></h2>
        <div>
            Welcome back, <strong style="color: var(--accent);"><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>
        </div>
    </div>
    
    <?php
    $leads_count = $conn->query("SELECT COUNT(*) as total FROM leads")->fetch_assoc()['total'];
    $users_count = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='user'")->fetch_assoc()['total'];
    $proj_count = $conn->query("SELECT COUNT(*) as total FROM projects")->fetch_assoc()['total'];
    $new_leads_count = $conn->query("SELECT COUNT(*) as total FROM leads WHERE status='New'")->fetch_assoc()['total'];
    ?>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; margin-bottom: 3rem;">
        <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border); text-align: center;">
            <i class="fas fa-users" style="font-size: 2.5rem; color: var(--accent); margin-bottom: 15px;"></i>
            <h3 style="font-size: 2rem;"><?php echo $users_count; ?></h3>
            <p style="color: var(--text-muted);">Registered Users</p>
        </div>
        <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border); text-align: center;">
            <i class="fas fa-envelope-open-text" style="font-size: 2.5rem; color: #10B981; margin-bottom: 15px;"></i>
            <h3 style="font-size: 2rem;"><?php echo $leads_count; ?></h3>
            <p style="color: var(--text-muted);">Total Leads</p>
        </div>
        <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border); text-align: center;">
            <i class="fas fa-bell" style="font-size: 2.5rem; color: #F59E0B; margin-bottom: 15px;"></i>
            <h3 style="font-size: 2rem;"><?php echo $new_leads_count; ?></h3>
            <p style="color: var(--text-muted);">New Unread Leads</p>
        </div>
        <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border); text-align: center;">
            <i class="fas fa-project-diagram" style="font-size: 2.5rem; color: #3B82F6; margin-bottom: 15px;"></i>
            <h3 style="font-size: 2rem;"><?php echo $proj_count; ?></h3>
            <p style="color: var(--text-muted);">Active Projects</p>
        </div>
    </div>

    <!-- Dashboard Analytics Graph -->
    <?php
    $conn->query("CREATE TABLE IF NOT EXISTS site_analytics (
        id INT AUTO_INCREMENT PRIMARY KEY,
        page_url VARCHAR(255) NOT NULL,
        visitor_ip VARCHAR(45) DEFAULT NULL,
        device_type VARCHAR(20) DEFAULT 'Desktop',
        referrer VARCHAR(255) DEFAULT 'Direct',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    $dashLabels = [];
    $dashViews = [];
    $dashLeads = [];
    $dvMap = [];
    $dlMap = [];
    $dvRes = $conn->query("SELECT DATE(created_at) as d, COUNT(*) as c FROM site_analytics WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 13 DAY) GROUP BY DATE(created_at)");
    if ($dvRes) while ($r = $dvRes->fetch_assoc()) $dvMap[$r['d']] = (int)$r['c'];
    $dlRes = $conn->query("SELECT DATE(created_at) as d, COUNT(*) as c FROM leads WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 13 DAY) GROUP BY DATE(created_at)");
    if ($dlRes) while ($r = $dlRes->fetch_assoc()) $dlMap[$r['d']] = (int)$r['c'];
    for ($i = 13; $i >= 0; $i--) {
        $dk = date('Y-m-d', strtotime("-$i days"));
        $dashLabels[] = date('M d', strtotime($dk));
        $dashViews[] = $dvMap[$dk] ?? 0;
        $dashLeads[] = $dlMap[$dk] ?? 0;
    }
    ?>
    <div style="background: var(--bg-secondary); padding: 28px; border-radius: 16px; border: 1px solid var(--glass-border); margin-bottom: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; flex-wrap: wrap; gap: 10px;">
            <h3 style="margin: 0;"><i class="fas fa-chart-line" style="color: var(--accent); margin-right: 8px;"></i> 14-Day Traffic & Leads Overview</h3>
            <a href="analytics.php" class="btn btn-outline" style="padding: 6px 14px; font-size: 0.85rem;">Full Analytics <i class="fas fa-arrow-right"></i></a>
        </div>
        <div style="height: 260px; position: relative;">
            <canvas id="dashboardOverviewChart"></canvas>
        </div>
    </div>

    <!-- Recent Leads -->
    <div style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h3 style="margin: 0;">Recent Leads</h3>
            <a href="leads.php" style="color: var(--accent);">View All</a>
        </div>
        
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Service</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $leads_sql = "SELECT * FROM leads ORDER BY created_at DESC LIMIT 5";
                    $leads_res = $conn->query($leads_sql);
                    if($leads_res && $leads_res->num_rows > 0) {
                        while($row = $leads_res->fetch_assoc()) {
                            $statusClass = 'badge-primary';
                            if($row['status'] == 'New') $statusClass = 'badge-warning';
                            if($row['status'] == 'Converted') $statusClass = 'badge-success';
                            
                            echo '<tr>';
                            echo '<td>' . htmlspecialchars($row['name']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['email']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['service']) . '</td>';
                            echo '<td><span class="badge '.$statusClass.'">' . htmlspecialchars($row['status']) . '</span></td>';
                            echo '<td>' . date('M d, Y', strtotime($row['created_at'])) . '</td>';
                            echo '</tr>';
                        }
                    } else {
                        echo '<tr><td colspan="5" style="text-align: center; color: var(--text-muted);">No leads found.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const dashCtx = document.getElementById('dashboardOverviewChart').getContext('2d');
const dashGrad = dashCtx.createLinearGradient(0, 0, 0, 240);
dashGrad.addColorStop(0, 'rgba(99, 102, 241, 0.35)');
dashGrad.addColorStop(1, 'rgba(99, 102, 241, 0.0)');
const dashMuted = getComputedStyle(document.documentElement).getPropertyValue('--text-muted').trim() || '#94a3b8';

new Chart(dashCtx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($dashLabels); ?>,
        datasets: [
            {
                label: 'Page Views',
                data: <?php echo json_encode($dashViews); ?>,
                borderColor: '#6366f1',
                backgroundColor: dashGrad,
                fill: true,
                tension: 0.4,
                borderWidth: 2.5,
                pointRadius: 3,
                pointHoverRadius: 6
            },
            {
                label: 'Leads',
                data: <?php echo json_encode($dashLeads); ?>,
                borderColor: '#10B981',
                backgroundColor: 'rgba(16, 185, 129, 0.12)',
                fill: true,
                tension: 0.4,
                borderWidth: 2.5,
                pointRadius: 3,
                pointHoverRadius: 6
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        plugins: { legend: { labels: { color: dashMuted, usePointStyle: true } } },
        scales: {
            x: { ticks: { color: dashMuted }, grid: { display: false } },
            y: { beginAtZero: true, ticks: { color: dashMuted, precision: 0 }, grid: { color: 'rgba(148,163,184,0.12)' } }
        }
    }
});
</script>
</body>
</html>

