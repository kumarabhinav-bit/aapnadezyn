<?php
include 'includes/header.php';
include 'includes/sidebar.php';

// Ensure analytics table exists even before first public visit
$conn->query("CREATE TABLE IF NOT EXISTS site_analytics (
    id INT AUTO_INCREMENT PRIMARY KEY,
    page_url VARCHAR(255) NOT NULL,
    visitor_ip VARCHAR(45) DEFAULT NULL,
    device_type VARCHAR(20) DEFAULT 'Desktop',
    referrer VARCHAR(255) DEFAULT 'Direct',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Optional: Populate 30-day realistic sample traffic on button click (for localhost preview)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['seed_sample_analytics'])) {
    $samplePages = ['index.php', 'services.php', 'portfolio.php', 'pricing.php', 'contact.php', 'about.php'];
    $srvRes = $conn->query("SELECT slug FROM services LIMIT 5");
    if ($srvRes) {
        while ($s = $srvRes->fetch_assoc()) {
            $samplePages[] = 'service-detail.php?slug=' . $s['slug'];
        }
    }
    $devices = ['Desktop', 'Desktop', 'Desktop', 'Mobile', 'Mobile', 'Tablet'];
    $refs = ['Direct', 'google.com', 'instagram.com', 'linkedin.com', 'Direct'];

    for ($d = 29; $d >= 0; $d--) {
        $hitsToday = mt_rand(12, 48) + (int)((29 - $d) * 0.8);
        for ($h = 0; $h < $hitsToday; $h++) {
            $pg = $conn->real_escape_string($samplePages[array_rand($samplePages)]);
            $ip = '192.168.' . mt_rand(1, 5) . '.' . mt_rand(10, 99);
            $dev = $devices[array_rand($devices)];
            $ref = $refs[array_rand($refs)];
            $ts = date('Y-m-d H:i:s', strtotime("-$d days " . mt_rand(0, 23) . ":" . mt_rand(0, 59) . ":00"));
            $conn->query("INSERT INTO site_analytics (page_url, visitor_ip, device_type, referrer, created_at) VALUES ('$pg', '$ip', '$dev', '$ref', '$ts')");
        }
    }
    header("Location: analytics.php?range=" . urlencode($_GET['range'] ?? '30') . "&seeded=1");
    exit();
}

$range = $_GET['range'] ?? '30';
$days = ($range === '7') ? 7 : (($range === 'all') ? 0 : 30);
$dateFilterAnalytics = $days > 0 ? "WHERE created_at >= DATE_SUB(NOW(), INTERVAL $days DAY)" : "";
$dateFilterLeads     = $days > 0 ? "WHERE created_at >= DATE_SUB(NOW(), INTERVAL $days DAY)" : "";

// KPI Metrics
$totalViews = (int)($conn->query("SELECT COUNT(*) as c FROM site_analytics $dateFilterAnalytics")->fetch_assoc()['c'] ?? 0);
$todayViews = (int)($conn->query("SELECT COUNT(*) as c FROM site_analytics WHERE DATE(created_at) = CURDATE()")->fetch_assoc()['c'] ?? 0);
$uniqueVisitors = (int)($conn->query("SELECT COUNT(DISTINCT visitor_ip) as c FROM site_analytics $dateFilterAnalytics")->fetch_assoc()['c'] ?? 0);
$totalLeads = (int)($conn->query("SELECT COUNT(*) as c FROM leads $dateFilterLeads")->fetch_assoc()['c'] ?? 0);
$newLeads = (int)($conn->query("SELECT COUNT(*) as c FROM leads WHERE status='New'")->fetch_assoc()['c'] ?? 0);
$conversionRate = $uniqueVisitors > 0 ? round(($totalLeads / $uniqueVisitors) * 100, 1) : 0;

$totalUsers = (int)($conn->query("SELECT COUNT(*) as c FROM users WHERE role='user'")->fetch_assoc()['c'] ?? 0);
$totalProjects = (int)($conn->query("SELECT COUNT(*) as c FROM projects")->fetch_assoc()['c'] ?? 0);
$totalServices = (int)($conn->query("SELECT COUNT(*) as c FROM services")->fetch_assoc()['c'] ?? 0);
$totalPortfolio = (int)($conn->query("SELECT COUNT(*) as c FROM portfolio")->fetch_assoc()['c'] ?? 0);

$subTable = $conn->query("SHOW TABLES LIKE 'newsletter_subscribers'");
$totalSubscribers = ($subTable && $subTable->num_rows > 0)
    ? (int)($conn->query("SELECT COUNT(*) as c FROM newsletter_subscribers")->fetch_assoc()['c'] ?? 0)
    : 0;

// Daily Traffic & Leads Trend
$trendDays = $days > 0 ? $days : 30;
$trendLabels = [];
$viewsSeries = [];
$uniqueSeries = [];
$leadsSeries = [];
$viewsMap = [];
$uniqMap = [];
$leadsMap = [];

$vTrendRes = $conn->query("SELECT DATE(created_at) as d, COUNT(*) as c, COUNT(DISTINCT visitor_ip) as u FROM site_analytics WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL " . ($trendDays - 1) . " DAY) GROUP BY DATE(created_at)");
if ($vTrendRes) {
    while ($r = $vTrendRes->fetch_assoc()) {
        $viewsMap[$r['d']] = (int)$r['c'];
        $uniqMap[$r['d']] = (int)$r['u'];
    }
}

$lTrendRes = $conn->query("SELECT DATE(created_at) as d, COUNT(*) as c FROM leads WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL " . ($trendDays - 1) . " DAY) GROUP BY DATE(created_at)");
if ($lTrendRes) {
    while ($r = $lTrendRes->fetch_assoc()) $leadsMap[$r['d']] = (int)$r['c'];
}

for ($i = $trendDays - 1; $i >= 0; $i--) {
    $dateKey = date('Y-m-d', strtotime("-$i days"));
    $trendLabels[] = date('M d', strtotime($dateKey));
    $viewsSeries[] = $viewsMap[$dateKey] ?? 0;
    $uniqueSeries[] = $uniqMap[$dateKey] ?? 0;
    $leadsSeries[] = $leadsMap[$dateKey] ?? 0;
}

// Leads by Service
$serviceLabels = [];
$serviceCounts = [];
$srvLeadRes = $conn->query("SELECT COALESCE(NULLIF(TRIM(service), ''), 'General Inquiry') as srv, COUNT(*) as c FROM leads $dateFilterLeads GROUP BY srv ORDER BY c DESC LIMIT 6");
if ($srvLeadRes) {
    while ($r = $srvLeadRes->fetch_assoc()) {
        $serviceLabels[] = $r['srv'];
        $serviceCounts[] = (int)$r['c'];
    }
}

// Device Breakdown
$deviceLabels = [];
$deviceCounts = [];
$devRes = $conn->query("SELECT device_type, COUNT(*) as c FROM site_analytics $dateFilterAnalytics GROUP BY device_type ORDER BY c DESC");
if ($devRes) {
    while ($r = $devRes->fetch_assoc()) {
        $deviceLabels[] = $r['device_type'];
        $deviceCounts[] = (int)$r['c'];
    }
}

// Top Visited Pages
$topPages = [];
$topRes = $conn->query("SELECT page_url, COUNT(*) as views, COUNT(DISTINCT visitor_ip) as uniq FROM site_analytics $dateFilterAnalytics GROUP BY page_url ORDER BY views DESC LIMIT 8");
if ($topRes) {
    while ($r = $topRes->fetch_assoc()) $topPages[] = $r;
}

// Lead Status Breakdown
$leadStatuses = [];
$stRes = $conn->query("SELECT COALESCE(NULLIF(TRIM(status), ''), 'New') as st, COUNT(*) as c FROM leads GROUP BY st ORDER BY c DESC");
$totalAllLeads = 0;
if ($stRes) {
    while ($r = $stRes->fetch_assoc()) {
        $leadStatuses[] = $r;
        $totalAllLeads += (int)$r['c'];
    }
}
?>

<style>
.analytics-kpi-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
    gap: 1.25rem;
    margin-bottom: 2rem;
}
.analytics-kpi-card {
    background: var(--bg-secondary);
    border: 1px solid var(--glass-border);
    border-radius: 16px;
    padding: 22px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.analytics-kpi-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    color: var(--text-muted);
    font-size: 0.9rem;
    font-weight: 600;
}
.analytics-kpi-icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: rgba(var(--accent-rgb), 0.14);
    color: var(--accent);
    font-size: 1rem;
}
.analytics-kpi-val {
    font-size: 2rem;
    font-weight: 800;
    color: var(--text-main);
    line-height: 1.1;
}
.analytics-kpi-sub {
    font-size: 0.82rem;
    color: var(--text-muted);
}
.analytics-charts-row {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 1.5rem;
    margin-bottom: 1.5rem;
}
.analytics-panel-card {
    background: var(--bg-secondary);
    border: 1px solid var(--glass-border);
    border-radius: 16px;
    padding: 24px;
}
.analytics-panel-card h3 {
    font-size: 1.15rem;
    margin-bottom: 1.25rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.range-pills {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    align-items: center;
}
.range-pill {
    padding: 8px 16px;
    border-radius: 10px;
    font-size: 0.85rem;
    font-weight: 600;
    border: 1px solid var(--glass-border);
    background: var(--bg-secondary);
    color: var(--text-muted);
    text-decoration: none;
    transition: all 0.2s ease;
}
.range-pill.active, .range-pill:hover {
    background: var(--accent);
    border-color: var(--accent);
    color: #fff;
}
@media (max-width: 992px) {
    .analytics-charts-row {
        grid-template-columns: 1fr;
    }
}
</style>

<main class="main-content">
    <div class="admin-header" style="flex-wrap: wrap; gap: 15px;">
        <div>
            <h2 style="margin-bottom: 4px;">Website <span style="color: var(--accent);">Analytics</span></h2>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin: 0;">Real-time visitor traffic, lead conversions, and service performance.</p>
        </div>
        <div class="range-pills">
            <a href="analytics.php?range=7" class="range-pill <?php echo $range === '7' ? 'active' : ''; ?>">Last 7 Days</a>
            <a href="analytics.php?range=30" class="range-pill <?php echo $range === '30' ? 'active' : ''; ?>">Last 30 Days</a>
            <a href="analytics.php?range=all" class="range-pill <?php echo $range === 'all' ? 'active' : ''; ?>">All Time</a>
            <?php if ($totalViews < 15): ?>
                <form method="POST" style="display: inline;">
                    <button type="submit" name="seed_sample_analytics" class="btn btn-outline" style="padding: 8px 14px; font-size: 0.84rem;">
                        <i class="fas fa-magic"></i> Load 30-Day Sample Graph Data
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <?php if (isset($_GET['seeded'])): ?>
        <div style="background: rgba(16, 185, 129, 0.15); border: 1px solid #10B981; color: #10B981; padding: 12px 18px; border-radius: 12px; margin-bottom: 1.5rem;">
            <i class="fas fa-check-circle"></i> 30-day sample traffic data added! Real visitor hits will continue to accumulate automatically.
        </div>
    <?php endif; ?>

    <!-- KPI Cards -->
    <div class="analytics-kpi-grid">
        <div class="analytics-kpi-card">
            <div class="analytics-kpi-top">
                <span>Page Views</span>
                <span class="analytics-kpi-icon"><i class="fas fa-eye"></i></span>
            </div>
            <div class="analytics-kpi-val"><?php echo number_format($totalViews); ?></div>
            <div class="analytics-kpi-sub"><strong style="color: #10B981;"><?php echo number_format($todayViews); ?></strong> views today</div>
        </div>

        <div class="analytics-kpi-card">
            <div class="analytics-kpi-top">
                <span>Unique Visitors</span>
                <span class="analytics-kpi-icon" style="background: rgba(6,182,212,0.15); color: #06b6d4;"><i class="fas fa-user-friends"></i></span>
            </div>
            <div class="analytics-kpi-val"><?php echo number_format($uniqueVisitors); ?></div>
            <div class="analytics-kpi-sub">Distinct visitor IPs</div>
        </div>

        <div class="analytics-kpi-card">
            <div class="analytics-kpi-top">
                <span>Total Inquiries (Leads)</span>
                <span class="analytics-kpi-icon" style="background: rgba(16,185,129,0.15); color: #10B981;"><i class="fas fa-envelope-open-text"></i></span>
            </div>
            <div class="analytics-kpi-val"><?php echo number_format($totalLeads); ?></div>
            <div class="analytics-kpi-sub"><strong style="color: #F59E0B;"><?php echo $newLeads; ?></strong> unread new leads</div>
        </div>

        <div class="analytics-kpi-card">
            <div class="analytics-kpi-top">
                <span>Conversion Rate</span>
                <span class="analytics-kpi-icon" style="background: rgba(245,158,11,0.15); color: #F59E0B;"><i class="fas fa-percentage"></i></span>
            </div>
            <div class="analytics-kpi-val"><?php echo $conversionRate; ?>%</div>
            <div class="analytics-kpi-sub">Visitors to Lead ratio</div>
        </div>

        <div class="analytics-kpi-card">
            <div class="analytics-kpi-top">
                <span>Clients & Projects</span>
                <span class="analytics-kpi-icon" style="background: rgba(59,130,246,0.15); color: #3B82F6;"><i class="fas fa-project-diagram"></i></span>
            </div>
            <div class="analytics-kpi-val"><?php echo number_format($totalUsers); ?> / <?php echo number_format($totalProjects); ?></div>
            <div class="analytics-kpi-sub"><?php echo $totalServices; ?> Services &bull; <?php echo $totalPortfolio; ?> Portfolio</div>
        </div>

        <div class="analytics-kpi-card">
            <div class="analytics-kpi-top">
                <span>Newsletter Subscribers</span>
                <span class="analytics-kpi-icon" style="background: rgba(236,72,153,0.15); color: #EC4899;"><i class="fas fa-paper-plane"></i></span>
            </div>
            <div class="analytics-kpi-val"><?php echo number_format($totalSubscribers); ?></div>
            <div class="analytics-kpi-sub">Active email subscribers</div>
        </div>
    </div>

    <!-- Main Charts Row -->
    <div class="analytics-charts-row">
        <div class="analytics-panel-card">
            <h3>
                <span><i class="fas fa-chart-area" style="color: var(--accent); margin-right: 8px;"></i> Traffic, Visitors & Leads Trend (Last <?php echo $trendDays; ?> Days)</span>
            </h3>
            <div style="height: 320px; position: relative;">
                <canvas id="trafficTrendChart"></canvas>
            </div>
        </div>

        <div class="analytics-panel-card">
            <h3><span><i class="fas fa-mobile-alt" style="color: #06b6d4; margin-right: 8px;"></i> Device Breakdown</span></h3>
            <div style="height: 320px; position: relative; display: flex; align-items: center; justify-content: center;">
                <?php if (!empty($deviceCounts)): ?>
                    <canvas id="deviceChart"></canvas>
                <?php else: ?>
                    <p style="color: var(--text-muted); text-align: center;">No visitor data recorded yet. Click <strong>Load 30-Day Sample Graph Data</strong> or browse your website.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Second Row: Leads by Service & Lead Status -->
    <div class="analytics-charts-row" style="grid-template-columns: 1fr 1fr;">
        <div class="analytics-panel-card">
            <h3><span><i class="fas fa-laptop-code" style="color: var(--accent); margin-right: 8px;"></i> Top Requested Services</span></h3>
            <div style="height: 270px; position: relative;">
                <?php if (!empty($serviceCounts)): ?>
                    <canvas id="serviceLeadsChart"></canvas>
                <?php else: ?>
                    <p style="color: var(--text-muted); text-align: center; padding-top: 80px;">No service inquiries yet.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="analytics-panel-card">
            <h3><span><i class="fas fa-tasks" style="color: #10B981; margin-right: 8px;"></i> Lead Conversion Funnel</span></h3>
            <?php if (!empty($leadStatuses)): ?>
                <div style="display: flex; flex-direction: column; gap: 16px; margin-top: 10px;">
                    <?php foreach ($leadStatuses as $ls):
                        $pct = $totalAllLeads > 0 ? round(($ls['c'] / $totalAllLeads) * 100) : 0;
                        $barColor = '#6366f1';
                        if (stripos($ls['st'], 'new') !== false) $barColor = '#F59E0B';
                        if (stripos($ls['st'], 'convert') !== false) $barColor = '#10B981';
                    ?>
                        <div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 6px; font-size: 0.9rem;">
                                <strong><?php echo htmlspecialchars($ls['st']); ?></strong>
                                <span style="color: var(--text-muted);"><?php echo (int)$ls['c']; ?> leads (<?php echo $pct; ?>%)</span>
                            </div>
                            <div style="width: 100%; height: 10px; background: rgba(148,163,184,0.14); border-radius: 20px; overflow: hidden;">
                                <div style="width: <?php echo $pct; ?>%; height: 100%; background: <?php echo $barColor; ?>; border-radius: 20px;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p style="color: var(--text-muted); text-align: center; padding-top: 80px;">No leads recorded yet.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Top Visited Pages Table -->
    <div class="analytics-panel-card">
        <h3>
            <span><i class="fas fa-fire" style="color: #F59E0B; margin-right: 8px;"></i> Most Visited Pages</span>
            <span style="font-size: 0.85rem; font-weight: 500; color: var(--text-muted);">Live Page Tracking</span>
        </h3>
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Page URL</th>
                        <th>Total Views</th>
                        <th>Unique Visitors</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($topPages)): ?>
                        <?php foreach ($topPages as $tp): ?>
                            <tr>
                                <td><code><?php echo htmlspecialchars($tp['page_url']); ?></code></td>
                                <td><strong><?php echo number_format((int)$tp['views']); ?></strong></td>
                                <td><?php echo number_format((int)$tp['uniq']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="3" style="text-align: center; color: var(--text-muted);">No page views logged yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const trendLabels   = <?php echo json_encode($trendLabels); ?>;
const viewsSeries   = <?php echo json_encode($viewsSeries); ?>;
const uniqueSeries  = <?php echo json_encode($uniqueSeries); ?>;
const leadsSeries   = <?php echo json_encode($leadsSeries); ?>;
const deviceLabels  = <?php echo json_encode($deviceLabels); ?>;
const deviceCounts  = <?php echo json_encode($deviceCounts); ?>;
const serviceLabels = <?php echo json_encode($serviceLabels); ?>;
const serviceCounts = <?php echo json_encode($serviceCounts); ?>;

const mutedColor = getComputedStyle(document.documentElement).getPropertyValue('--text-muted').trim() || '#94a3b8';

// 1. Real SaaS-style Multi-Gradient Line/Area Chart
const trendCanvas = document.getElementById('trafficTrendChart');
const trendCtx = trendCanvas.getContext('2d');

const viewsGrad = trendCtx.createLinearGradient(0, 0, 0, 300);
viewsGrad.addColorStop(0, 'rgba(99, 102, 241, 0.35)');
viewsGrad.addColorStop(1, 'rgba(99, 102, 241, 0.0)');

const uniqGrad = trendCtx.createLinearGradient(0, 0, 0, 300);
uniqGrad.addColorStop(0, 'rgba(6, 182, 212, 0.25)');
uniqGrad.addColorStop(1, 'rgba(6, 182, 212, 0.0)');

const leadsGrad = trendCtx.createLinearGradient(0, 0, 0, 300);
leadsGrad.addColorStop(0, 'rgba(16, 185, 129, 0.28)');
leadsGrad.addColorStop(1, 'rgba(16, 185, 129, 0.0)');

new Chart(trendCtx, {
    type: 'line',
    data: {
        labels: trendLabels,
        datasets: [
            {
                label: 'Page Views',
                data: viewsSeries,
                borderColor: '#6366f1',
                backgroundColor: viewsGrad,
                fill: true,
                tension: 0.4,
                borderWidth: 2.5,
                pointRadius: 2.5,
                pointHoverRadius: 6,
                pointHoverBackgroundColor: '#ffffff',
                pointHoverBorderColor: '#6366f1',
                pointHoverBorderWidth: 2.5
            },
            {
                label: 'Unique Visitors',
                data: uniqueSeries,
                borderColor: '#06b6d4',
                backgroundColor: uniqGrad,
                fill: true,
                tension: 0.4,
                borderWidth: 2,
                pointRadius: 2,
                pointHoverRadius: 5,
                pointHoverBackgroundColor: '#ffffff',
                pointHoverBorderColor: '#06b6d4',
                pointHoverBorderWidth: 2
            },
            {
                label: 'Leads (Inquiries)',
                data: leadsSeries,
                borderColor: '#10B981',
                backgroundColor: leadsGrad,
                fill: true,
                tension: 0.4,
                borderWidth: 2.5,
                pointRadius: 3,
                pointHoverRadius: 6,
                pointHoverBackgroundColor: '#ffffff',
                pointHoverBorderColor: '#10B981',
                pointHoverBorderWidth: 2.5
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            legend: {
                position: 'top',
                align: 'end',
                labels: { color: mutedColor, usePointStyle: true, boxWidth: 8, padding: 16 }
            },
            tooltip: {
                backgroundColor: 'rgba(15, 23, 42, 0.92)',
                titleColor: '#f8fafc',
                bodyColor: '#e2e8f0',
                borderColor: 'rgba(99, 102, 241, 0.35)',
                borderWidth: 1,
                padding: 12,
                cornerRadius: 10
            }
        },
        scales: {
            x: {
                ticks: { color: mutedColor, maxTicksLimit: 10 },
                grid: { display: false }
            },
            y: {
                beginAtZero: true,
                ticks: { color: mutedColor, precision: 0 },
                border: { display: false },
                grid: { color: 'rgba(148,163,184,0.12)', tickLength: 0 }
            }
        }
    }
});

// 2. Device Doughnut Chart
if (document.getElementById('deviceChart')) {
    new Chart(document.getElementById('deviceChart'), {
        type: 'doughnut',
        data: {
            labels: deviceLabels,
            datasets: [{
                data: deviceCounts,
                backgroundColor: ['#6366f1', '#06b6d4', '#F59E0B', '#10B981'],
                borderWidth: 0,
                hoverOffset: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',
            plugins: {
                legend: { position: 'bottom', labels: { color: mutedColor, usePointStyle: true, padding: 16 } },
                tooltip: {
                    backgroundColor: 'rgba(15, 23, 42, 0.92)',
                    padding: 10,
                    cornerRadius: 8
                }
            }
        }
    });
}

// 3. Top Requested Services Bar Chart
if (document.getElementById('serviceLeadsChart')) {
    const barCtx = document.getElementById('serviceLeadsChart').getContext('2d');
    const barGrad = barCtx.createLinearGradient(0, 0, 400, 0);
    barGrad.addColorStop(0, '#6366f1');
    barGrad.addColorStop(1, '#06b6d4');

    new Chart(barCtx, {
        type: 'bar',
        data: {
            labels: serviceLabels,
            datasets: [{
                label: 'Inquiries',
                data: serviceCounts,
                backgroundColor: barGrad,
                borderRadius: 8,
                barThickness: 22
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: { backgroundColor: 'rgba(15, 23, 42, 0.92)', padding: 10, cornerRadius: 8 }
            },
            scales: {
                x: { beginAtZero: true, ticks: { color: mutedColor, precision: 0 }, grid: { color: 'rgba(148,163,184,0.1)' } },
                y: { ticks: { color: mutedColor }, grid: { display: false } }
            }
        }
    });
}
</script>
</body>
</html>
