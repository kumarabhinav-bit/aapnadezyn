<?php
header("Content-Type: application/xml; charset=utf-8");
require_once 'config/db.php';

// Base URL of the website
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$domainName = $_SERVER['HTTP_HOST'] . '/aapna/';
$baseUrl = $protocol . $domainName;

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

// 1. Static Pages
$staticPages = [
    'index.php' => '1.0',
    'about.php' => '0.8',
    'services.php' => '0.9',
    'portfolio.php' => '0.8',
    'pricing.php' => '0.8',
    'contact.php' => '0.9'
];

foreach ($staticPages as $page => $priority) {
    echo "  <url>\n";
    echo "    <loc>" . $baseUrl . $page . "</loc>\n";
    echo "    <changefreq>weekly</changefreq>\n";
    echo "    <priority>" . $priority . "</priority>\n";
    echo "  </url>\n";
}

// 2. Dynamic Services
$servicesQuery = $conn->query("SELECT slug FROM services ORDER BY id DESC");
if ($servicesQuery && $servicesQuery->num_rows > 0) {
    while ($service = $servicesQuery->fetch_assoc()) {
        echo "  <url>\n";
        echo "    <loc>" . $baseUrl . "service-detail.php?slug=" . htmlspecialchars($service['slug']) . "</loc>\n";
        echo "    <changefreq>monthly</changefreq>\n";
        echo "    <priority>0.8</priority>\n";
        echo "  </url>\n";
    }
}

// 3. Dynamic Portfolio Items
$portfolioQuery = $conn->query("SELECT id FROM portfolio ORDER BY id DESC");
if ($portfolioQuery && $portfolioQuery->num_rows > 0) {
    while ($proj = $portfolioQuery->fetch_assoc()) {
        echo "  <url>\n";
        echo "    <loc>" . $baseUrl . "portfolio-detail.php?id=" . $proj['id'] . "</loc>\n";
        echo "    <changefreq>monthly</changefreq>\n";
        echo "    <priority>0.7</priority>\n";
        echo "  </url>\n";
    }
}

// 4. Dynamic Blogs (If any exist)
$blogsQuery = $conn->query("SELECT slug FROM blogs ORDER BY id DESC");
if ($blogsQuery && $blogsQuery->num_rows > 0) {
    while ($blog = $blogsQuery->fetch_assoc()) {
        echo "  <url>\n";
        echo "    <loc>" . $baseUrl . "blog-detail.php?slug=" . htmlspecialchars($blog['slug']) . "</loc>\n";
        echo "    <changefreq>weekly</changefreq>\n";
        echo "    <priority>0.8</priority>\n";
        echo "  </url>\n";
    }
}

echo '</urlset>';
?>
