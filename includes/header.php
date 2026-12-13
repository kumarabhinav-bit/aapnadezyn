<?php
if (!empty($_SERVER['PATH_INFO'])) {
    include __DIR__ . '/../404.php';
    exit();
}
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';

// Fetch Global Options
$global_settings = [];
$settings_res = $conn->query("SELECT * FROM options");
if ($settings_res) {
    while ($row = $settings_res->fetch_assoc()) {
        $global_settings[$row['option_name']] = $row['option_value'];
    }
}

// Maintenance Mode Check (Allows logged-in Admin & Localhost when enabled)
$is_maintenance = ($global_settings['maintenance_mode'] ?? '0') === '1';
$allow_local    = ($global_settings['maintenance_allow_local'] ?? '1') === '1';
$is_admin_user  = (($_SESSION['user_role'] ?? '') === 'admin');
$remote_ip      = $_SERVER['REMOTE_ADDR'] ?? '';
$http_host      = $_SERVER['HTTP_HOST'] ?? '';
$is_local_req   = in_array($remote_ip, ['127.0.0.1', '::1'], true) || stripos($http_host, 'localhost') === 0;
$current_script = basename($_SERVER['PHP_SELF'] ?? '');

if ($is_maintenance && !$is_admin_user && !($allow_local && $is_local_req) && $current_script !== 'login.php') {
    http_response_code(503);
    $mTitle = htmlspecialchars($global_settings['maintenance_title'] ?? "We'll Be Back Soon!");
    $mMsg   = htmlspecialchars($global_settings['maintenance_message'] ?? 'Our website is currently undergoing scheduled maintenance and upgrades. Thank you for your patience!');
    $mSite  = htmlspecialchars($global_settings['site_name'] ?? 'Aapna Dezyn');
    $mAccent = htmlspecialchars($global_settings['primary_accent_color'] ?? '#6366f1');
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>' . $mSite . ' - Under Maintenance</title>'
        . '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">'
        . '<style>body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:#060914;color:#f8fafc;font-family:Inter,system-ui,sans-serif;padding:24px;text-align:center;}'
        . '.m-box{max-width:560px;background:#0d1326;border:1px solid rgba(255,255,255,0.1);border-radius:24px;padding:48px 36px;box-shadow:0 25px 60px rgba(0,0,0,0.45);}'
        . '.m-icon{width:76px;height:76px;margin:0 auto 22px;border-radius:20px;display:flex;align-items:center;justify-content:center;background:rgba(99,102,241,0.14);color:' . $mAccent . ';font-size:2rem;}'
        . 'h1{margin:0 0 14px;font-size:2rem;}p{color:#94a3b8;line-height:1.7;margin:0;font-size:1.05rem;}</style></head>'
        . '<body><div class="m-box"><div class="m-icon"><i class="fas fa-tools"></i></div><h1>' . $mTitle . '</h1><p>' . $mMsg . '</p></div></body></html>';
    exit();
}

// Lightweight Automatic Page View Tracking
if (empty($_SESSION['analytics_table_ready'])) {
    $conn->query("CREATE TABLE IF NOT EXISTS site_analytics (
        id INT AUTO_INCREMENT PRIMARY KEY,
        page_url VARCHAR(255) NOT NULL,
        visitor_ip VARCHAR(45) DEFAULT NULL,
        device_type VARCHAR(20) DEFAULT 'Desktop',
        referrer VARCHAR(255) DEFAULT 'Direct',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    $_SESSION['analytics_table_ready'] = true;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $reqPath = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: 'index.php');
    $reqQuery = $_SERVER['QUERY_STRING'] ?? '';
    $trackedUrl = $conn->real_escape_string(substr($reqPath . ($reqQuery ? '?' . $reqQuery : ''), 0, 250));
    $visitorIp = $conn->real_escape_string($_SERVER['REMOTE_ADDR'] ?? '');
    $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $device = 'Desktop';
    if (preg_match('/(tablet|ipad|playbook)|(android(?!.*(mobi|opera mini)))/i', $ua)) {
        $device = 'Tablet';
    } elseif (preg_match('/(mobile|android|iphone|ipod|blackberry|opera mini|iemobile)/i', $ua)) {
        $device = 'Mobile';
    }
    $refRaw = $_SERVER['HTTP_REFERER'] ?? '';
    $refHost = $refRaw ? (parse_url($refRaw, PHP_URL_HOST) ?: 'Direct') : 'Direct';
    $refSafe = $conn->real_escape_string(substr($refHost, 0, 250));

    $conn->query("INSERT INTO site_analytics (page_url, visitor_ip, device_type, referrer) VALUES ('$trackedUrl', '$visitorIp', '$device', '$refSafe')");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($global_settings['seo_title'] ?? 'Aapna Dezyn | Premium Digital Agency'); ?>
    </title>
    <link rel="icon" type="image/svg+xml" href="assets/images/favicon.svg">
    <link rel="shortcut icon" href="assets/images/favicon.svg">
    <meta name="description"
        content="<?php echo htmlspecialchars($global_settings['seo_description'] ?? 'Premium web design, mobile apps, and branding services.'); ?>">
    <meta name="keywords"
        content="<?php echo htmlspecialchars($global_settings['seo_keywords'] ?? 'web design, digital agency, app development'); ?>">

    <!-- Canonical URL -->
    <?php
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
    $canonicalUrl = $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
    ?>
    <link rel="canonical" href="<?php echo htmlspecialchars($canonicalUrl); ?>">

    <!-- Open Graph (Facebook / LinkedIn) Meta Tags -->
    <meta property="og:type" content="website">
    <meta property="og:title"
        content="<?php echo htmlspecialchars($global_settings['seo_title'] ?? 'Aapna Dezyn | Premium Digital Agency'); ?>">
    <meta property="og:description"
        content="<?php echo htmlspecialchars($global_settings['seo_description'] ?? 'Premium web design, mobile apps, and branding services.'); ?>">
    <meta property="og:url" content="<?php echo htmlspecialchars($canonicalUrl); ?>">
    <meta property="og:site_name"
        content="<?php echo htmlspecialchars($global_settings['site_name'] ?? 'Aapna Dezyn'); ?>">
    <meta property="og:image"
        content="<?php echo htmlspecialchars($global_settings['seo_og_image'] ?? 'assets/images/og-default.jpg'); ?>">

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title"
        content="<?php echo htmlspecialchars($global_settings['seo_title'] ?? 'Aapna Dezyn | Premium Digital Agency'); ?>">
    <meta name="twitter:description"
        content="<?php echo htmlspecialchars($global_settings['seo_description'] ?? 'Premium web design, mobile apps, and branding services.'); ?>">
    <meta name="twitter:image"
        content="<?php echo htmlspecialchars($global_settings['seo_og_image'] ?? 'assets/images/og-default.jpg'); ?>">

    <!-- Structured Data JSON-LD (Search Engine Rich Snippet) -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "ProfessionalService",
      "name": "<?php echo htmlspecialchars($global_settings['site_name'] ?? 'Aapna Dezyn'); ?>",
      "image": "<?php echo htmlspecialchars($global_settings['seo_og_image'] ?? 'assets/images/og-default.jpg'); ?>",
      "url": "<?php echo htmlspecialchars($protocol . $_SERVER['HTTP_HOST'] . '/aapna/'); ?>",
      "telephone": "<?php echo htmlspecialchars($global_settings['contact_phone'] ?? '+91 98765 43210'); ?>",
      "email": "<?php echo htmlspecialchars($global_settings['contact_email'] ?? 'hello@aapnadezyn.com'); ?>",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "New Delhi",
        "addressLocality": "New Delhi",
        "addressRegion": "Delhi",
        "postalCode": "110001",
        "addressCountry": "IN"
      },
      "priceRange": "$$",
      "sameAs": [
        "https://www.facebook.com/aapnadezyn",
        "https://www.instagram.com/aapnadezyn",
        "https://www.linkedin.com/company/aapnadezyn"
      ]
    }
    </script>

    <link rel="stylesheet"
        href="assets/css/style.css?v=<?php echo file_exists(__DIR__ . '/../assets/css/style.css') ? filemtime(__DIR__ . '/../assets/css/style.css') : time(); ?>">
    <link rel="stylesheet"
        href="assets/css/animations.css?v=<?php echo file_exists(__DIR__ . '/../assets/css/animations.css') ? filemtime(__DIR__ . '/../assets/css/animations.css') : time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <?php
    $accent_hex = !empty($global_settings['primary_accent_color']) ? $global_settings['primary_accent_color'] : '#6366f1';
    $auto_theme = ($global_settings['auto_theme_colors'] ?? '1') === '1';

    $hex = str_replace('#', '', $accent_hex);
    if (strlen($hex) == 3) {
        $r = hexdec(substr($hex, 0, 1) . substr($hex, 0, 1));
        $g = hexdec(substr($hex, 1, 1) . substr($hex, 1, 1));
        $b = hexdec(substr($hex, 2, 1) . substr($hex, 2, 1));
    } else {
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
    }
    $accent_rgb = "$r, $g, $b";

    // RGB <-> HSL Color-Theory Harmony Helpers
    $rgbToHsl = function (int $r, int $g, int $b): array {
        $r /= 255; $g /= 255; $b /= 255;
        $max = max($r, $g, $b); $min = min($r, $g, $b);
        $l = ($max + $min) / 2;
        if ($max === $min) {
            $h = $s = 0;
        } else {
            $d = $max - $min;
            $s = $l > 0.5 ? $d / (2 - $max - $min) : $d / ($max + $min);
            if ($max === $r) $h = ($g - $b) / $d + ($g < $b ? 6 : 0);
            elseif ($max === $g) $h = ($b - $r) / $d + 2;
            else $h = ($r - $g) / $d + 4;
            $h /= 6;
        }
        return [round($h * 360), round($s * 100), round($l * 100)];
    };

    $hslToHex = function (float $h, float $s, float $l): string {
        $h = (($h % 360) + 360) % 360 / 360;
        $s = max(0, min(100, $s)) / 100;
        $l = max(0, min(100, $l)) / 100;
        if ($s == 0) {
            $r = $g = $b = $l;
        } else {
            $hue2rgb = function ($p, $q, $t) {
                if ($t < 0) $t += 1;
                if ($t > 1) $t -= 1;
                if ($t < 1/6) return $p + ($q - $p) * 6 * $t;
                if ($t < 1/2) return $q;
                if ($t < 2/3) return $p + ($q - $p) * (2/3 - $t) * 6;
                return $p;
            };
            $q = $l < 0.5 ? $l * (1 + $s) : $l + $s - $l * $s;
            $p = 2 * $l - $q;
            $r = $hue2rgb($p, $q, $h + 1/3);
            $g = $hue2rgb($p, $q, $h);
            $b = $hue2rgb($p, $q, $h - 1/3);
        }
        return sprintf("#%02x%02x%02x", (int)round($r * 255), (int)round($g * 255), (int)round($b * 255));
    };

    [$hue, $sat, $lig] = $rgbToHsl($r, $g, $b);

    // Auto-compute contrast-safe button text color (YIQ luminance)
    $yiq = (($r * 299) + ($g * 587) + ($b * 114)) / 1000;
    $auto_btn_text = ($yiq >= 165) ? '#0f172a' : '#ffffff';

    // Analogous designer secondary hue (-34 deg shift for vibrant Indigo->Cyan, Purple->Blue, Amber->Rose gradients)
    $accent_sec_auto = $hslToHex($hue - 34, max(68, min(92, $sat)), max(48, min(58, $lig)));

    $is_light = (($global_settings['site_layout_mode'] ?? 'dark') == 'light');

    if ($auto_theme) {
        $accent_sec   = $accent_sec_auto;
        $btn_bg       = $accent_hex;
        $btn_bg_end   = $accent_sec_auto;
        $btn_text     = $auto_btn_text;
        if ($is_light) {
            $bg_primary   = $hslToHex($hue, 30, 98);
            $bg_secondary = $hslToHex($hue, 32, 94);
            $bg_card      = '#ffffff';
            $text_main    = $hslToHex($hue, 26, 10);
            $text_muted   = $hslToHex($hue, 14, 38);
        } else {
            $bg_primary   = $hslToHex($hue, 38, 6);
            $bg_secondary = $hslToHex($hue, 34, 11);
            $bg_card      = $hslToHex($hue, 30, 14);
            $text_main    = $hslToHex($hue, 20, 98);
            $text_muted   = $hslToHex($hue, 16, 65);
        }
    } else {
        $accent_sec   = !empty($global_settings['secondary_accent_color']) ? $global_settings['secondary_accent_color'] : $accent_sec_auto;
        $btn_bg       = !empty($global_settings['button_bg_color']) ? $global_settings['button_bg_color'] : $accent_hex;
        $btn_bg_end   = !empty($global_settings['button_bg_end_color']) ? $global_settings['button_bg_end_color'] : $accent_sec;
        $btn_text     = !empty($global_settings['button_text_color']) ? $global_settings['button_text_color'] : $auto_btn_text;
        $bg_primary   = !empty($global_settings['bg_primary_color']) ? $global_settings['bg_primary_color'] : ($is_light ? '#f8fafc' : '#060914');
        $bg_secondary = !empty($global_settings['bg_secondary_color']) ? $global_settings['bg_secondary_color'] : ($is_light ? '#f1f5f9' : '#0d1326');
        $bg_card      = !empty($global_settings['card_bg_color']) ? $global_settings['card_bg_color'] : ($is_light ? '#ffffff' : '#111827');
        $text_main    = !empty($global_settings['text_main_color']) ? $global_settings['text_main_color'] : ($is_light ? '#0f172a' : '#f8fafc');
        $text_muted   = !empty($global_settings['text_muted_color']) ? $global_settings['text_muted_color'] : ($is_light ? '#475569' : '#94a3b8');
    }
    ?>
    <style>
        :root {
            --accent: <?php echo htmlspecialchars($accent_hex); ?>;
            --accent-rgb: <?php echo $accent_rgb; ?>;
            --accent-secondary: <?php echo htmlspecialchars($accent_sec); ?>;
            --accent-gradient: linear-gradient(135deg, var(--accent) 0%, var(--accent-secondary) 100%);
            --cta-primary: <?php echo htmlspecialchars($btn_bg); ?>;
            --btn-gradient: linear-gradient(135deg, <?php echo htmlspecialchars($btn_bg); ?> 0%, <?php echo htmlspecialchars($btn_bg_end); ?> 100%);
            --btn-text: <?php echo htmlspecialchars($btn_text); ?>;
            --bg-primary: <?php echo htmlspecialchars($bg_primary); ?>;
            --bg-secondary: <?php echo htmlspecialchars($bg_secondary); ?>;
            --text-main: <?php echo htmlspecialchars($text_main); ?>;
            --text-muted: <?php echo htmlspecialchars($text_muted); ?>;
            --bg-white: <?php echo htmlspecialchars($bg_card); ?>;
            <?php if ($is_light): ?>
                --glass-bg: rgba(255, 255, 255, 0.84);
                --glass-bg-hover: rgba(255, 255, 255, 0.96);
                --glass-border: rgba(var(--accent-rgb), 0.14);
            <?php else: ?>
                --glass-bg: rgba(17, 24, 39, 0.72);
                --glass-bg-hover: rgba(30, 41, 59, 0.9);
                --glass-border: rgba(var(--accent-rgb), 0.22);
            <?php endif; ?>
        }
    </style>

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-4XM5B7B6MM"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());

        gtag('config', 'G-4XM5B7B6MM');
    </script>
</head>

<body>
    <?php if ($is_maintenance): ?>
        <div style="position: fixed; bottom: 16px; left: 16px; z-index: 9999; background: #F59E0B; color: #0f172a; padding: 7px 14px; border-radius: 50px; font-size: 0.78rem; font-weight: 700; box-shadow: 0 6px 20px rgba(0,0,0,0.25); display: flex; align-items: center; gap: 6px;">
            <i class="fas fa-tools"></i> Maintenance Mode ON (Local/Admin Preview)
        </div>
    <?php endif; ?>
    <script>
        document.body.classList.add('animations-enabled');
        // Safe progressive enhancement fallback:
        // If animations.js does not load/execute successfully within 1.5 seconds, remove animations-enabled to make all sections visible!
        window.addEventListener('load', function () {
            setTimeout(function () {
                if (!window.animationsInitialized) {
                    console.warn('Animations failed to initialize. Running progressive enhancement fallback to ensure all sections are visible.');
                    document.body.classList.remove('animations-enabled');
                }
            }, 1500);
        });
    </script>

    <header>
        <div class="container">
            <nav class="navbar">
                <a href="index.php" class="logo">Aapna<span>Dezyn</span></a>
                <div class="menu-toggle" id="mobile-menu-btn"
                    style="display: none; font-size: 1.5rem; cursor: pointer; color: var(--text-main);">
                    <i class="fas fa-bars"></i>
                </div>
                <ul class="nav-links" id="nav-links-menu">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About</a></li>
                    <li class="nav-dropdown">
                        <a href="services.php" class="nav-dropdown-toggle">Services <i
                                class="fas fa-chevron-down dropdown-arrow"></i></a>
                        <ul class="dropdown-menu">
                            <?php
                            $nav_srv_res = $conn->query("SELECT title, slug, icon FROM services ORDER BY id ASC");
                            if ($nav_srv_res && $nav_srv_res->num_rows > 0) {
                                while ($srv_item = $nav_srv_res->fetch_assoc()) {
                                    $srv_icon = !empty($srv_item['icon']) ? trim($srv_item['icon']) : '';
                                    if (empty($srv_icon)) {
                                        $srv_icon = 'fas fa-laptop-code';
                                        if (stripos($srv_item['title'], 'app') !== false)
                                            $srv_icon = 'fas fa-mobile-alt';
                                        if (stripos($srv_item['title'], 'design') !== false || stripos($srv_item['title'], 'ui') !== false)
                                            $srv_icon = 'fas fa-palette';
                                        if (stripos($srv_item['title'], 'seo') !== false || stripos($srv_item['title'], 'marketing') !== false || stripos($srv_item['title'], 'growth') !== false)
                                            $srv_icon = 'fas fa-chart-line';
                                    }
                                    if (strpos($srv_icon, 'fa') === false) {
                                        $srv_icon = 'fas fa-' . $srv_icon;
                                    }
                                    echo '<li><a href="service-detail.php?slug=' . htmlspecialchars($srv_item['slug']) . '"><i class="' . htmlspecialchars($srv_icon) . '"></i> ' . htmlspecialchars($srv_item['title']) . '</a></li>';
                                }
                            } else {
                                $nav_placeholders = [
                                    ['icon' => 'fas fa-laptop-code', 'title' => 'Website Development', 'slug' => 'website-development'],
                                    ['icon' => 'fas fa-mobile-alt', 'title' => 'App Development', 'slug' => 'app-development'],
                                    ['icon' => 'fas fa-paint-brush', 'title' => 'UI/UX Design', 'slug' => 'ui-ux-design'],
                                    ['icon' => 'fas fa-chart-line', 'title' => 'SEO & Marketing', 'slug' => 'seo-marketing'],
                                    ['icon' => 'fas fa-video', 'title' => 'Video Editing', 'slug' => 'video-editing'],
                                    ['icon' => 'fas fa-bullhorn', 'title' => 'Social Media Management', 'slug' => 'social-media']
                                ];
                                foreach ($nav_placeholders as $np) {
                                    echo '<li><a href="service-detail.php?slug=' . $np['slug'] . '"><i class="' . $np['icon'] . '"></i> ' . $np['title'] . '</a></li>';
                                }
                            }
                            ?>
                        <li class="dropdown-divider"></li>
                        <li class="dropdown-footer-bar">
                            <a href="services.php" class="dropdown-view-all"><i class="fas fa-th-large"></i> All Services</a>
                            <a href="contact.php" class="dropdown-cta-pill">Get Quote</a>
                        </li>
                    </ul>
                </li>
                <li><a href="portfolio.php">Portfolio</a></li>
                <li><a href="pricing.php">Pricing</a></li>
                <?php if (($global_settings['show_store_menu'] ?? '1') == '1'): ?>
                    <li><a href="<?php echo htmlspecialchars($global_settings['store_link'] ?? '#'); ?>" target="_blank" style="color: var(--accent); font-weight: bold;"><i class="fas fa-store"></i> AapaniDukaan</a></li>
                <?php endif; ?>
                <li><a href="contact.php">Contact</a></li>
            </ul>
            <div class="nav-actions" id="nav-actions-menu">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php" class="btn btn-outline">Dashboard</a>
                    <a href="logout.php" class="btn">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline">Login</a>
                    <a href="contact.php" class="btn">Get Free Quote</a>
                <?php endif; ?>
            </div>
        </nav>
    </div>
</header>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const mobileBtn = document.getElementById('mobile-menu-btn');
            const navLinks = document.getElementById('nav-links-menu');
            const navActions = document.getElementById('nav-actions-menu');

            if (mobileBtn) {
                mobileBtn.addEventListener('click', () => {
                    navLinks.classList.toggle('active');
                    navActions.classList.toggle('active');

                    const icon = mobileBtn.querySelector('i');
                    if (navLinks.classList.contains('active')) {
                        icon.classList.remove('fa-bars');
                        icon.classList.add('fa-times');
                    } else {
                        icon.classList.remove('fa-times');
                        icon.classList.add('fa-bars');
                    }
                });
            }

            // Automatically set the active class for the navigation menu (from the user mockup image dot)
            const currentPath = window.location.pathname.split('/').pop() || 'index.php';
            const menuLinks = document.querySelectorAll('#nav-links-menu > li > a');
            menuLinks.forEach(link => {
                const href = link.getAttribute('href');
                if (href === currentPath || (currentPath === 'service-detail.php' && href === 'services.php')) {
                    link.classList.add('active');
                }
            });

            // Mobile dropdown toggle for Services
            const dropdownToggle = document.querySelector('.nav-dropdown-toggle');
            if (dropdownToggle) {
                dropdownToggle.addEventListener('click', (e) => {
                    if (window.innerWidth <= 768) {
                        e.preventDefault();
                        dropdownToggle.closest('.nav-dropdown').classList.toggle('open');
                    }
                });
            }
        });
    </script>