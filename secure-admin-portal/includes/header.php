<?php
ob_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: login.php");
    exit();
}
require_once dirname(__DIR__, 2) . '/config/db.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Aapna Dezyn</title>
    <link rel="icon" type="image/svg+xml" href="../assets/images/favicon.svg">
    <link rel="shortcut icon" href="../assets/images/favicon.svg">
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
            border-right: 1px solid var(--glass-border) !important;
            display: flex !important;
            flex-direction: column !important;
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            height: 100vh !important;
            z-index: 1000 !important;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
        }

        .main-content {
            flex: 1;
            margin-left: 250px;
            background: var(--bg-primary);
            padding: 30px;
            min-height: 100vh;
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1), padding 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body.sidebar-collapsed .sidebar {
            width: 72px !important;
            transform: none !important;
        }

        body.sidebar-collapsed .main-content {
            margin-left: 72px !important;
            padding-left: 30px !important;
        }

        body.sidebar-collapsed .sidebar-logo {
            justify-content: center !important;
            padding: 16px 10px !important;
        }

        body.sidebar-collapsed .sidebar-logo a {
            display: none !important;
        }

        body.sidebar-collapsed #sidebar-hide-toggle i {
            transform: rotate(180deg);
        }

        body.sidebar-collapsed .menu-heading {
            display: none !important;
        }

        body.sidebar-collapsed .sidebar-menu li a {
            justify-content: center;
            padding: 10px 0;
            margin: 4px 10px;
            font-size: 0;
        }

        body.sidebar-collapsed .sidebar-menu li a i {
            margin-right: 0;
            font-size: 1.05rem;
            width: auto;
        }

        body.sidebar-collapsed .sidebar-footer-actions {
            grid-template-columns: 1fr;
            padding: 10px;
        }

        body.sidebar-collapsed .sidebar-footer-btn {
            font-size: 0;
            padding: 9px 0;
        }

        body.sidebar-collapsed .sidebar-footer-btn i {
            font-size: 0.95rem;
        }

        .sidebar-logo {
            padding: 20px;
            font-size: 1.5rem;
            font-weight: 700;
            border-bottom: 1px solid var(--glass-border);
            color: var(--text-main);
            text-align: center;
        }

        .sidebar-logo span {
            color: var(--accent);
        }

        .sidebar-menu {
            list-style: none;
            padding: 8px 0 14px;
            flex: 1;
        }

        .sidebar-menu li a {
            display: flex;
            align-items: center;
            margin: 2px 12px;
            padding: 8px 12px;
            border-radius: 10px;
            color: var(--text-muted);
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.2s ease;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sidebar-menu li a:hover {
            background: rgba(var(--accent-rgb), 0.08);
            color: var(--text-main);
        }

        .sidebar-menu li a.active {
            background: rgba(var(--accent-rgb), 0.14);
            color: var(--accent);
            font-weight: 600;
            box-shadow: inset 0 0 0 1px rgba(var(--accent-rgb), 0.22);
        }

        .sidebar-menu li a i {
            margin-right: 11px;
            width: 18px;
            text-align: center;
            font-size: 0.88rem;
            opacity: 0.85;
        }

        .sidebar-menu li a.active i {
            opacity: 1;
        }

        .menu-heading {
            color: var(--text-muted);
            opacity: 0.65;
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            padding: 14px 20px 5px;
            font-weight: 700;
        }

        .sidebar-footer-actions {
            padding: 12px 14px;
            background: var(--bg-secondary);
            border-top: 1px solid var(--glass-border);
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }

        .sidebar-footer-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 10px;
            font-size: 0.78rem;
            font-weight: 600;
            border-radius: 9px;
            text-decoration: none;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .sidebar-footer-btn.view-site {
            background: rgba(var(--accent-rgb), 0.08);
            color: var(--text-main);
            border: 1px solid var(--glass-border);
        }

        .sidebar-footer-btn.view-site:hover {
            background: rgba(var(--accent-rgb), 0.16);
            border-color: var(--accent);
            color: var(--accent);
        }

        .sidebar-footer-btn.logout-btn {
            background: rgba(239, 68, 68, 0.12);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.25);
        }

        .sidebar-footer-btn.logout-btn:hover {
            background: #ef4444;
            color: #ffffff;
            border-color: #ef4444;
        }

        /* Hide Scrollbar for Sidebar Menu List while keeping scroll active */
        .sidebar-menu-scroll {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .sidebar-menu-scroll::-webkit-scrollbar {
            display: none;
        }

        /* Section-wise Collapsible Dropdowns (Accordions) for Admin Pages */
        .admin-accordion {
            background: var(--bg-secondary);
            border: 1px solid var(--glass-border);
            border-radius: 14px;
            margin-bottom: 16px;
            overflow: hidden;
            transition: border-color 0.2s ease;
        }
        .admin-accordion.open {
            border-color: rgba(var(--accent-rgb), 0.3);
        }
        .admin-accordion-header {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 22px;
            background: rgba(var(--accent-rgb), 0.04);
            border: none;
            color: var(--text-main);
            font-size: 1.05rem;
            font-weight: 700;
            cursor: pointer;
            text-align: left;
            font-family: inherit;
            transition: background 0.2s ease;
        }
        .admin-accordion-header:hover {
            background: rgba(var(--accent-rgb), 0.09);
        }
        .admin-accordion-header .acc-title {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--accent);
        }
        .admin-accordion-header .acc-arrow {
            font-size: 0.85rem;
            color: var(--text-muted);
            transition: transform 0.25s ease;
        }
        .admin-accordion.open .admin-accordion-header .acc-arrow {
            transform: rotate(180deg);
            color: var(--accent);
        }
        .admin-accordion-body {
            display: none;
            padding: 22px;
            border-top: 1px solid var(--glass-border);
        }
        .admin-accordion.open .admin-accordion-body {
            display: block;
        }

        /* Compact Table Action & Status Dropdowns */
        .action-dropdown {
            position: relative;
            display: inline-block;
        }
        .action-dropdown-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            font-size: 0.8rem;
            font-weight: 600;
            border-radius: 8px;
            border: 1px solid var(--glass-border);
            background: rgba(var(--accent-rgb), 0.08);
            color: var(--text-main);
            cursor: pointer;
            transition: all 0.18s ease;
            white-space: nowrap;
        }
        .action-dropdown-btn:hover {
            background: rgba(var(--accent-rgb), 0.16);
            border-color: var(--accent);
            color: var(--accent);
        }
        .action-dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            top: calc(100% + 6px);
            min-width: 165px;
            background: var(--bg-white);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            padding: 6px;
            box-shadow: 0 14px 35px rgba(0, 0, 0, 0.18);
            z-index: 999;
        }
        .action-dropdown.open .action-dropdown-menu {
            display: block;
        }
        .action-dropdown-item {
            display: flex;
            align-items: center;
            gap: 8px;
            width: 100%;
            padding: 8px 10px;
            font-size: 0.82rem;
            font-weight: 500;
            color: var(--text-main);
            background: transparent;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            text-align: left;
            transition: background 0.15s ease, color 0.15s ease;
        }
        .action-dropdown-item:hover {
            background: rgba(var(--accent-rgb), 0.1);
            color: var(--accent);
        }
        .action-dropdown-item.danger {
            color: #ef4444;
        }
        .action-dropdown-item.danger:hover {
            background: rgba(239, 68, 68, 0.12);
            color: #ef4444;
        }
        .action-dropdown-item.success {
            color: #10B981;
        }
        .action-dropdown-item.warning {
            color: #F59E0B;
        }
        .data-table {
            overflow: visible !important;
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

        .badge-success {
            background: rgba(16, 185, 129, 0.2);
            color: #10B981;
        }

        .badge-warning {
            background: rgba(245, 158, 11, 0.2);
            color: #F59E0B;
        }

        .badge-primary {
            background: rgba(37, 99, 235, 0.2);
            color: #3B82F6;
        }

        /* Mobile & Tablet Responsiveness for Admin Panel */
        @media (max-width: 992px) {
            .sidebar {
                left: -250px;
                transition: left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .sidebar.active {
                left: 0;
                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            }

            .main-content {
                margin-left: 0 !important;
                padding: 80px 15px 30px !important;
                /* Add top padding to clear fixed toggle */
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
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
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

        /* Desktop Sidebar Toggle Visibility */
        @media (min-width: 993px) {
            .mobile-admin-toggle {
                display: none !important;
            }

        }

        /* CKEditor Word-like Premium Styling & Dark Mode Text Visibility Fix */
        .ck-editor__editable {
            min-height: 300px !important;
            background-color: #ffffff !important;
            border-radius: 0 0 8px 8px !important;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.05) !important;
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
    <div class="mobile-admin-toggle" id="admin-sidebar-toggle" title="Toggle Sidebar (Ctrl+B)">
        <i class="fas fa-bars"></i>
    </div>
    <div class="sidebar-overlay" id="admin-sidebar-overlay"></div>
    <div class="admin-layout">
        <script>
            (function () {
                // Apply saved collapsed state immediately before render
                if (localStorage.getItem('admin_sidebar_collapsed') === '1' && window.innerWidth > 992) {
                    document.body.classList.add('sidebar-collapsed');
                }
            })();

            document.addEventListener('DOMContentLoaded', function () {
                const toggleBtn = document.getElementById('admin-sidebar-toggle');
                const hideBtn = document.getElementById('sidebar-hide-toggle');
                const sidebar = document.querySelector('.sidebar');
                const overlay = document.getElementById('admin-sidebar-overlay');

                function toggleAdminSidebar() {
                    if (!sidebar) return;
                    if (window.innerWidth <= 992) {
                        sidebar.classList.toggle('active');
                        if (overlay) overlay.classList.toggle('active');
                        const icon = toggleBtn ? toggleBtn.querySelector('i') : null;
                        if (icon) {
                            if (sidebar.classList.contains('active')) {
                                icon.className = 'fas fa-times';
                            } else {
                                icon.className = 'fas fa-bars';
                            }
                        }
                    } else {
                        document.body.classList.toggle('sidebar-collapsed');
                        const isCollapsed = document.body.classList.contains('sidebar-collapsed');
                        localStorage.setItem('admin_sidebar_collapsed', isCollapsed ? '1' : '0');
                    }
                }

                if (toggleBtn) toggleBtn.addEventListener('click', toggleAdminSidebar);
                if (hideBtn) hideBtn.addEventListener('click', toggleAdminSidebar);
                if (overlay) {
                    overlay.addEventListener('click', function () {
                        sidebar.classList.remove('active');
                        overlay.classList.remove('active');
                        if (toggleBtn) toggleBtn.querySelector('i').className = 'fas fa-bars';
                    });
                }

                // Shortcut: Ctrl+B or Cmd+B to toggle sidebar
                document.addEventListener('keydown', function (e) {
                    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'b') {
                        e.preventDefault();
                        toggleAdminSidebar();
                    }
                });

                // Section-wise Accordion Dropdown Toggle
                document.addEventListener('click', function (e) {
                    const header = e.target.closest('.admin-accordion-header');
                    if (header) {
                        const acc = header.closest('.admin-accordion');
                        if (acc) acc.classList.toggle('open');
                    }

                    // Compact Table Action Dropdown Toggle
                    const actBtn = e.target.closest('.action-dropdown-btn');
                    if (actBtn) {
                        e.stopPropagation();
                        const wrap = actBtn.closest('.action-dropdown');
                        const wasOpen = wrap.classList.contains('open');
                        document.querySelectorAll('.action-dropdown.open').forEach(el => el.classList.remove('open'));
                        if (!wasOpen) wrap.classList.add('open');
                    } else if (!e.target.closest('.action-dropdown-menu')) {
                        document.querySelectorAll('.action-dropdown.open').forEach(el => el.classList.remove('open'));
                    }
                });

                // Auto-open accordion if a required field inside is invalid on form submit
                document.addEventListener('invalid', function (e) {
                    const acc = e.target.closest('.admin-accordion');
                    if (acc && !acc.classList.contains('open')) {
                        acc.classList.add('open');
                    }
                }, true);
            });
        </script>