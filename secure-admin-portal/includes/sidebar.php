<?php
$current_page = basename($_SERVER['PHP_SELF']);

// Check for unread messages
$unread_msg_query = $conn->query("SELECT COUNT(*) as cnt FROM messages WHERE receiver_id = 0 AND is_read = 0");
$unread_msgs = $unread_msg_query ? $unread_msg_query->fetch_assoc()['cnt'] : 0;
$msg_badge = $unread_msgs > 0 ? '<span style="background: #ef4444; width: 10px; height: 10px; border-radius: 50%; display: inline-block; margin-left: 10px; box-shadow: 0 0 5px #ef4444;"></span>' : '';

// Check for new leads
$unread_lead_query = $conn->query("SELECT COUNT(*) as cnt FROM leads WHERE is_read = 0");
$unread_leads = $unread_lead_query ? $unread_lead_query->fetch_assoc()['cnt'] : 0;
$lead_badge = $unread_leads > 0 ? '<span style="background: #ef4444; width: 10px; height: 10px; border-radius: 50%; display: inline-block; margin-left: 10px; box-shadow: 0 0 5px #ef4444;"></span>' : '';
?>
<aside class="sidebar" style="overflow: hidden;">
    <div class="sidebar-logo"
        style="background: var(--bg-secondary); border-bottom: 1px solid var(--glass-border); display: flex; align-items: center; justify-content: space-between; padding: 16px 20px;">
        <a href="index.php"
            style="color: var(--text-main); text-decoration: none; font-size: 1.35rem; font-weight: 700;">Admin<span
                style="color: var(--accent);">Panel</span></a>
        <button type="button" id="sidebar-hide-toggle" title="Hide Sidebar (Ctrl+B)"
            style="background: rgba(255,255,255,0.06); border: 1px solid var(--glass-border); color: var(--text-muted); cursor: pointer; width: 34px; height: 34px; border-radius: 8px; display: flex; align-items: center; justify-content: center; transition: all 0.2s ease;">
            <i class="fas fa-angles-left" style="font-size: 0.95rem;"></i>
        </button>
    </div>

    <div class="sidebar-menu-scroll" style="flex: 1; overflow-y: auto; overflow-x: hidden;">
        <ul class="sidebar-menu">
            <li class="menu-heading">Main Overview</li>
            <li><a href="index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>"><i
                        class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="analytics.php" class="<?php echo $current_page == 'analytics.php' ? 'active' : ''; ?>"><i
                        class="fas fa-chart-line"></i> Analytics</a></li>

            <li class="menu-heading">Page Content</li>
            <li><a href="home-settings.php"
                    class="<?php echo $current_page == 'home-settings.php' ? 'active' : ''; ?>"><i
                        class="fas fa-columns"></i> Home Management</a></li>
            <li><a href="about-settings.php"
                    class="<?php echo $current_page == 'about-settings.php' ? 'active' : ''; ?>"><i
                        class="fas fa-info-circle"></i> About Management</a></li>
            <li><a href="contact-settings.php"
                    class="<?php echo $current_page == 'contact-settings.php' ? 'active' : ''; ?>"><i
                        class="fas fa-address-book"></i> Contact Management</a></li>

            <li class="menu-heading">Services & Products</li>
            <li><a href="services.php"
                    class="<?php echo $current_page == 'services.php' || strpos($current_page, 'service-') !== false ? 'active' : ''; ?>"><i
                        class="fas fa-laptop-code"></i> Services Management</a></li>
            <li><a href="portfolio.php"
                    class="<?php echo ($current_page == 'portfolio.php' || $current_page == 'portfolio-add.php' || $current_page == 'portfolio-edit.php') ? 'active' : ''; ?>"><i
                        class="fas fa-briefcase"></i> Portfolio Management</a></li>
            <li><a href="open-source-projects.php"
                    class="<?php echo ($current_page == 'open-source-projects.php' || $current_page == 'open-source-project-edit.php') ? 'active' : ''; ?>"><i
                        class="fas fa-code-branch"></i> Open Source Projects</a></li>
            <li><a href="portfolio-categories.php"
                    class="<?php echo $current_page == 'portfolio-categories.php' ? 'active' : ''; ?>"><i
                        class="fas fa-tags"></i> Portfolio Categories</a></li>
            <li><a href="pricing.php" class="<?php echo $current_page == 'pricing.php' ? 'active' : ''; ?>"><i
                        class="fas fa-tags"></i> Pricing Management</a></li>

            <li class="menu-heading">Audience & CRM</li>
            <li><a href="messages.php" class="<?php echo $current_page == 'messages.php' ? 'active' : ''; ?>"><i
                        class="fas fa-comments"></i> Client Messages <?php echo $msg_badge; ?></a></li>
            <li><a href="client-projects.php"
                    class="<?php echo $current_page == 'client-projects.php' ? 'active' : ''; ?>"><i
                        class="fas fa-project-diagram"></i> Client Projects</a></li>
            <li><a href="client-invoices.php"
                    class="<?php echo $current_page == 'client-invoices.php' ? 'active' : ''; ?>"><i
                        class="fas fa-file-invoice-dollar"></i> Client Invoices</a></li>
            <li><a href="users.php" class="<?php echo $current_page == 'users.php' ? 'active' : ''; ?>"><i
                        class="fas fa-users"></i> Users & Clients</a></li>
            <li><a href="leads.php" class="<?php echo $current_page == 'leads.php' ? 'active' : ''; ?>"><i
                        class="fas fa-envelope"></i> Lead Management <?php echo $lead_badge; ?></a></li>
            <li><a href="testimonials.php" class="<?php echo $current_page == 'testimonials.php' ? 'active' : ''; ?>"><i
                        class="fas fa-star"></i> Testimonials</a></li>
            <li><a href="faqs.php" class="<?php echo $current_page == 'faqs.php' ? 'active' : ''; ?>"><i
                        class="fas fa-question-circle"></i> FAQs</a></li>
            <li><a href="newsletter.php" class="<?php echo $current_page == 'newsletter.php' ? 'active' : ''; ?>"><i
                        class="fas fa-paper-plane"></i> Newsletter</a></li>

            <li class="menu-heading">System & Settings</li>
            <li><a href="media.php" class="<?php echo $current_page == 'media.php' ? 'active' : ''; ?>"><i
                        class="fas fa-images"></i> Media Library</a></li>
            <li><a href="seo.php" class="<?php echo $current_page == 'seo.php' ? 'active' : ''; ?>"><i
                        class="fas fa-search"></i> SEO Settings</a></li>
            <li><a href="appearance.php" class="<?php echo $current_page == 'appearance.php' ? 'active' : ''; ?>"><i
                        class="fas fa-paint-brush"></i> Appearance</a></li>
            <li><a href="security.php" class="<?php echo $current_page == 'security.php' ? 'active' : ''; ?>"><i
                        class="fas fa-shield-alt"></i> Security</a></li>
            <li><a href="backup.php" class="<?php echo $current_page == 'backup.php' ? 'active' : ''; ?>"><i
                        class="fas fa-database"></i> Backup & Restore</a></li>
            <li><a href="settings.php" class="<?php echo $current_page == 'settings.php' ? 'active' : ''; ?>"><i
                        class="fas fa-cog"></i> Admin Settings</a></li>
        </ul>
    </div>

    <div class="sidebar-footer-actions">
        <a href="../index.php" target="_blank" title="View Site" class="sidebar-footer-btn view-site"><i class="fas fa-external-link-alt"></i> View Site</a>
        <a href="logout.php" title="Logout" class="sidebar-footer-btn logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</aside>

<script>
    // Maintain sidebar scroll position across reloads & auto-scroll active link into view
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll('.sidebar-menu li a').forEach(link => {
            if (!link.getAttribute('title')) {
                link.setAttribute('title', link.textContent.trim());
            }
        });
        const scrollContainer = document.querySelector('.sidebar-menu-scroll');
        if (scrollContainer) {
            // Restore scroll position
            const scrollPos = localStorage.getItem('sidebar-scroll-pos');
            if (scrollPos !== null) {
                scrollContainer.scrollTop = parseInt(scrollPos, 10);
            }

            // Save scroll position before leaving page
            window.addEventListener('beforeunload', function () {
                localStorage.setItem('sidebar-scroll-pos', scrollContainer.scrollTop);
            });

            // Premium Auto-Scroll Active Link into view
            const activeLink = scrollContainer.querySelector('a.active');
            if (activeLink) {
                activeLink.scrollIntoView({ block: 'nearest', inline: 'nearest' });
            }
        }
    });
</script>