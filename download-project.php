<?php
require_once 'config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($id > 0) {
    // Increment download counter
    $conn->query("UPDATE open_source_projects SET downloads_count = downloads_count + 1 WHERE id = $id");
    
    // Fetch project
    $res = $conn->query("SELECT * FROM open_source_projects WHERE id = $id LIMIT 1");
    if($res && $res->num_rows > 0) {
        $proj = $res->fetch_assoc();
        $target = !empty($proj['download_link']) && $proj['download_link'] !== '#' ? $proj['download_link'] : (!empty($proj['github_link']) && $proj['github_link'] !== '#' ? $proj['github_link'] : 'portfolio.php#open-source-projects');
        header("Location: " . $target);
        exit();
    }
}

header("Location: portfolio.php#open-source-projects");
exit();
