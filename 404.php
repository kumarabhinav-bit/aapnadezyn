<?php
http_response_code(404);
require_once __DIR__ . '/config/db.php';

$global_settings = [];
$settings_res = $conn->query("SELECT * FROM options");
if ($settings_res) {
    while ($row = $settings_res->fetch_assoc()) {
        $global_settings[$row['option_name']] = $row['option_value'];
    }
}

$siteName = $global_settings['site_name'] ?? 'Aapna Dezyn';
$accent   = !empty($global_settings['primary_accent_color']) ? $global_settings['primary_accent_color'] : '#6366f1';
$isLight  = (($global_settings['site_layout_mode'] ?? 'dark') === 'light');
$bgColor  = $isLight ? '#f8fafc' : '#060914';
$cardBg   = $isLight ? '#ffffff' : '#0d1326';
$textMain = $isLight ? '#0f172a' : '#f8fafc';
$textMuted = $isLight ? '#475569' : '#94a3b8';
$border   = $isLight ? 'rgba(15, 23, 42, 0.08)' : 'rgba(255, 255, 255, 0.1)';
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found | <?php echo htmlspecialchars($siteName); ?></title>
    <link rel="icon" type="image/svg+xml" href="<?php echo htmlspecialchars($basePath); ?>assets/images/favicon.svg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: <?php echo htmlspecialchars($bgColor); ?>;
            color: <?php echo htmlspecialchars($textMain); ?>;
            font-family: 'Inter', system-ui, sans-serif;
            padding: 24px;
            text-align: center;
        }
        .error-card {
            max-width: 560px;
            width: 100%;
            background: <?php echo htmlspecialchars($cardBg); ?>;
            border: 1px solid <?php echo $border; ?>;
            border-radius: 24px;
            padding: 48px 34px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.16);
        }
        .error-code {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(4.5rem, 12vw, 6.5rem);
            font-weight: 800;
            line-height: 1;
            margin-bottom: 12px;
            color: <?php echo htmlspecialchars($accent); ?>;
        }
        h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.75rem;
            margin-bottom: 12px;
        }
        p {
            color: <?php echo htmlspecialchars($textMuted); ?>;
            font-size: 1rem;
            line-height: 1.65;
            margin-bottom: 28px;
        }
        .error-actions {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .btn-primary, .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 22px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.92rem;
            text-decoration: none;
            transition: transform 0.2s ease, opacity 0.2s ease;
        }
        .btn-primary {
            background: <?php echo htmlspecialchars($accent); ?>;
            color: #ffffff;
        }
        .btn-secondary {
            border: 1.5px solid <?php echo $border; ?>;
            color: <?php echo htmlspecialchars($textMain); ?>;
        }
        .btn-primary:hover, .btn-secondary:hover {
            transform: translateY(-2px);
            opacity: 0.92;
        }
    </style>
</head>
<body>
    <div class="error-card">
        <div class="error-code">404</div>
        <h1>Oops! Page Not Found</h1>
        <p>The URL you requested does not exist or may have been moved. Please check the web address or return to the homepage.</p>
        <div class="error-actions">
            <a href="<?php echo htmlspecialchars($basePath); ?>index.php" class="btn-primary"><i class="fas fa-home"></i> Back to Home</a>
            <a href="<?php echo htmlspecialchars($basePath); ?>services.php" class="btn-secondary"><i class="fas fa-laptop-code"></i> Our Services</a>
            <a href="<?php echo htmlspecialchars($basePath); ?>contact.php" class="btn-secondary"><i class="fas fa-envelope"></i> Contact Us</a>
        </div>
    </div>
</body>
</html>
