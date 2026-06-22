<?php
ob_start();
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
require_once '../config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Aapna Dezyn</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            animation: none !important;
            transform: none !important;
            filter: none !important;
            perspective: none !important;
            contain: none !important;
        }
        .admin-layout {
            display: flex;
            min-height: 100vh;
            transform: none !important;
            filter: none !important;
            perspective: none !important;
            contain: none !important;
        }
        .sidebar {
            width: 250px !important;
            background: var(--bg-secondary) !important;
            border-right: 1px solid rgba(255,255,255,0.05) !important;
            display: flex !important;
            flex-direction: column !important;
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            height: 100vh !important;
            z-index: 1000 !important;
        }
        .main-content {
            flex: 1;
            margin-left: 250px;
            background: var(--bg-primary);
            padding: 30px;
        }
        .sidebar-logo {
            padding: 20px;
            font-size: 1.5rem;
            font-weight: 700;
            border-bottom: 1px solid var(--glass-border);
            color: var(--text-main);
            text-align: center;
        }
        .sidebar-logo span { color: var(--accent); }
        .sidebar-menu {
            list-style: none;
            padding: 10px 0;
            flex: 1;
        }
        .sidebar-menu li a {
            display: flex;
            align-items: center;
            padding: 8px 20px;
            color: var(--text-muted);
            font-size: 0.9rem;
            transition: all 0.3s;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sidebar-menu li a:hover, .sidebar-menu li a.active {
            background: rgba(var(--accent-rgb), 0.1);
            color: var(--accent);
            border-left: 4px solid var(--accent);
        }
        .sidebar-menu li a i {
            margin-right: 15px;
            width: 20px;
            text-align: center;
        }
        .menu-heading {
            color: rgba(255,255,255,0.4);
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            padding: 12px 25px 3px;
            font-weight: 700;
        }
        /* Custom Scrollbar for Sidebar Menu List */
        .sidebar-menu-scroll {
            scrollbar-width: thin;
            scrollbar-color: rgba(113, 42, 226, 0.2) transparent;
        }
        .sidebar-menu-scroll::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar-menu-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
        .sidebar-menu-scroll::-webkit-scrollbar-thumb {
            background: rgba(var(--accent-rgb), 0.2);
            border-radius: 10px;
        }
        .sidebar-menu-scroll::-webkit-scrollbar-thumb:hover {
            background: rgba(var(--accent-rgb), 0.4);
        }
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--glass-border);
            margin-bottom: 30px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            background: var(--bg-secondary);
            border-radius: 8px;
            overflow: hidden;
        }
        .data-table th {
            padding: 15px;
            color: var(--accent);
            border-bottom: 1px solid var(--glass-border);
        }
        .data-table td {
            padding: 15px;
            color: var(--text-main);
            border-bottom: 1px solid var(--glass-border);
        }
        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .badge-success { background: rgba(16, 185, 129, 0.2); color: #10B981; }
        .badge-warning { background: rgba(245, 158, 11, 0.2); color: #F59E0B; }
        .badge-primary { background: rgba(37, 99, 235, 0.2); color: #3B82F6; }

        /* Mobile & Tablet Responsiveness for Admin Panel */
        @media (max-width: 992px) {
            .sidebar {
                left: -250px;
                transition: left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }
            .sidebar.active {
                left: 0;
                box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            }
            .main-content {
                margin-left: 0 !important;
                padding: 80px 15px 30px !important; /* Add top padding to clear fixed toggle */
            }
            .admin-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            .admin-header .btn {
                width: 100%;
                text-align: center;
            }
            /* Mobile Sidebar Toggle Hamburger Button */
            .mobile-admin-toggle {
                display: flex !important;
                align-items: center;
                justify-content: center;
                width: 45px;
                height: 45px;
                background: var(--bg-secondary);
                border: 1px solid var(--glass-border);
                border-radius: 8px;
                color: var(--text-main);
                font-size: 1.25rem;
                cursor: pointer;
                position: fixed;
                top: 15px;
                left: 15px;
                z-index: 1002;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
                transition: all 0.3s ease;
            }
            .mobile-admin-toggle:hover {
                color: var(--accent);
                transform: scale(1.05);
            }
            /* Sidebar overlay for clicking outside to close */
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 0; left: 0; right: 0; bottom: 0;
                background: rgba(0, 0, 0, 0.4);
                backdrop-filter: blur(4px);
                z-index: 1000;
            }
            .sidebar-overlay.active {
                display: block;
            }
            .data-table {
                display: block;
                width: 100%;
                overflow-x: auto;
                white-space: nowrap;
                -webkit-overflow-scrolling: touch;
            }
            /* Form columns stack on mobile */
            div[style*="grid-template-columns"] {
                grid-template-columns: 1fr !important;
                gap: 20px !important;
            }
        }

        /* CKEditor Word-like Premium Styling & Dark Mode Text Visibility Fix */
        .ck-editor__editable {
            min-height: 300px !important;
            background-color: #ffffff !important;
            border-radius: 0 0 8px 8px !important;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.05) !important;
            border-color: var(--glass-border) !important;
        }
        .ck-editor__editable, 
        .ck-editor__editable * {
            color: #1a1a1a !important;
            font-family: 'Plus Jakarta Sans', Arial, sans-serif !important;
            text-align: left !important;
        }
        .ck-editor__editable .ck-placeholder::before {
            color: #888888 !important;
        }
        .ck.ck-editor__main>.ck-editor__editable:not(.ck-focused) {
            border-color: var(--glass-border) !important;
        }
        .ck.ck-editor__main>.ck-editor__editable.ck-focused {
            border-color: var(--accent) !important;
            box-shadow: 0 0 0 3px rgba(var(--accent-rgb), 0.15) !important;
            outline: none !important;
        }
        /* Style CKEditor Toolbar to look premium and match Word */
        .ck.ck-toolbar {
            background-color: #f8fafc !important;
            border-color: var(--glass-border) !important;
            border-radius: 8px 8px 0 0 !important;
            padding: 5px 10px !important;
        }
        .ck.ck-toolbar * {
            color: #334155 !important;
        }
    </style>
</head>
<body>
<div class="mobile-admin-toggle" id="admin-sidebar-toggle" style="display: none;">
    <i class="fas fa-bars"></i>
</div>
<div class="sidebar-overlay" id="admin-sidebar-overlay"></div>
<div class="admin-layout">
<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.getElementById('admin-sidebar-toggle');
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.getElementById('admin-sidebar-overlay');
    
    if (toggle && sidebar && overlay) {
        function toggleSidebar() {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
            const icon = toggle.querySelector('i');
            if (sidebar.classList.contains('active')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        }
        
        toggle.addEventListener('click', toggleSidebar);
        overlay.addEventListener('click', toggleSidebar);
    }
});
</script>


