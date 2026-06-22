<?php
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';

// Fetch Global Options
$global_settings = [];
$settings_res = $conn->query("SELECT * FROM options");
if($settings_res) {
    while($row = $settings_res->fetch_assoc()) {
        $global_settings[$row['option_name']] = $row['option_value'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($global_settings['seo_title'] ?? 'Aapna Dezyn | Premium Digital Agency'); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($global_settings['seo_description'] ?? 'Premium web design, mobile apps, and branding services.'); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($global_settings['seo_keywords'] ?? 'web design, digital agency, app development'); ?>">
    
    <!-- Canonical URL -->
    <?php
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
    $canonicalUrl = $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
    ?>
    <link rel="canonical" href="<?php echo htmlspecialchars($canonicalUrl); ?>">

    <!-- Open Graph (Facebook / LinkedIn) Meta Tags -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo htmlspecialchars($global_settings['seo_title'] ?? 'Aapna Dezyn | Premium Digital Agency'); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($global_settings['seo_description'] ?? 'Premium web design, mobile apps, and branding services.'); ?>">
    <meta property="og:url" content="<?php echo htmlspecialchars($canonicalUrl); ?>">
    <meta property="og:site_name" content="<?php echo htmlspecialchars($global_settings['site_name'] ?? 'Aapna Dezyn'); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($global_settings['seo_og_image'] ?? 'assets/images/og-default.jpg'); ?>">

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($global_settings['seo_title'] ?? 'Aapna Dezyn | Premium Digital Agency'); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($global_settings['seo_description'] ?? 'Premium web design, mobile apps, and branding services.'); ?>">
    <meta name="twitter:image" content="<?php echo htmlspecialchars($global_settings['seo_og_image'] ?? 'assets/images/og-default.jpg'); ?>">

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
    
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/animations.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <?php
    $accent_hex = $global_settings['primary_accent_color'] ?? '#2563EB';
    $hex = str_replace('#', '', $accent_hex);
    if(strlen($hex) == 3) {
        $r = hexdec(substr($hex, 0, 1) . substr($hex, 0, 1));
        $g = hexdec(substr($hex, 1, 1) . substr($hex, 1, 1));
        $b = hexdec(substr($hex, 2, 1) . substr($hex, 2, 1));
    } else {
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
    }
    $accent_rgb = "$r, $g, $b";
    ?>
    <style>
        :root {
            --accent: <?php echo htmlspecialchars($accent_hex); ?>;
            --accent-rgb: <?php echo $accent_rgb; ?>;
            <?php if(($global_settings['site_layout_mode'] ?? 'dark') == 'light'): ?>
            --bg-primary: #faf8ff;
            --bg-secondary: #f0ecf9;
            --text-main: #1b1b24;
            --text-muted: #464555;
            --bg-white: #ffffff;
            --glass-bg: rgba(255, 255, 255, 0.85);
            --glass-bg-hover: rgba(255, 255, 255, 0.95);
            --glass-border: rgba(var(--accent-rgb), 0.12);
            <?php else: ?>
            --bg-primary: #071739;
            --bg-secondary: #0b1528;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --bg-white: #0f172a;
            --glass-bg: rgba(15, 23, 42, 0.65);
            --glass-bg-hover: rgba(30, 41, 59, 0.85);
            --glass-border: rgba(var(--accent-rgb), 0.2);
            <?php endif; ?>
        }
    </style>
    
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-4XM5B7B6MM"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-4XM5B7B6MM');
    </script>
</head>
<body>
<script>
    document.body.classList.add('animations-enabled');
    // Safe progressive enhancement fallback:
    // If animations.js does not load/execute successfully within 1.5 seconds, remove animations-enabled to make all sections visible!
    window.addEventListener('load', function() {
        setTimeout(function() {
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
            <div class="menu-toggle" id="mobile-menu-btn" style="display: none; font-size: 1.5rem; cursor: pointer; color: var(--text-main);">
                <i class="fas fa-bars"></i>
            </div>
            <ul class="nav-links" id="nav-links-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="portfolio.php">Portfolio</a></li>
                <li><a href="pricing.php">Pricing</a></li>
                <li><a href="<?php echo htmlspecialchars($global_settings['store_link'] ?? '#'); ?>" target="_blank" style="color: var(--accent); font-weight: bold;"><i class="fas fa-store"></i> AapaniDukaan</a></li>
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
    
    if(mobileBtn) {
        mobileBtn.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            navActions.classList.toggle('active');
            
            const icon = mobileBtn.querySelector('i');
            if(navLinks.classList.contains('active')) {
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
    const menuLinks = document.querySelectorAll('#nav-links-menu li a');
    menuLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href === currentPath) {
            link.classList.add('active');
        }
    });
});
</script>

