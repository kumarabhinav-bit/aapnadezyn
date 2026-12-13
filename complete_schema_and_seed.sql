USE aapna_dezyn;

-- 1. Portfolio Categories Table
CREATE TABLE IF NOT EXISTS portfolio_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Seed default categories
INSERT IGNORE INTO portfolio_categories (name) VALUES 
('Web Design'),
('App Development'),
('Branding'),
('Digital Marketing');

-- 2. Ensure columns in portfolio table
SET @exist := (SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = 'aapna_dezyn' AND table_name = 'portfolio' AND column_name = 'image_url');
SET @sql := IF(@exist = 0, 'ALTER TABLE portfolio ADD COLUMN image_url VARCHAR(255) AFTER category', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @exist := (SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = 'aapna_dezyn' AND table_name = 'portfolio' AND column_name = 'client');
SET @sql := IF(@exist = 0, 'ALTER TABLE portfolio ADD COLUMN client VARCHAR(255) AFTER image_url', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @exist := (SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = 'aapna_dezyn' AND table_name = 'portfolio' AND column_name = 'link');
SET @sql := IF(@exist = 0, 'ALTER TABLE portfolio ADD COLUMN link VARCHAR(255) AFTER description', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @exist := (SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = 'aapna_dezyn' AND table_name = 'portfolio' AND column_name = 'github_link');
SET @sql := IF(@exist = 0, 'ALTER TABLE portfolio ADD COLUMN github_link VARCHAR(255) DEFAULT NULL AFTER link', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @exist := (SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = 'aapna_dezyn' AND table_name = 'portfolio' AND column_name = 'banner_url');
SET @sql := IF(@exist = 0, 'ALTER TABLE portfolio ADD COLUMN banner_url VARCHAR(500) DEFAULT NULL AFTER image_url', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @exist := (SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = 'aapna_dezyn' AND table_name = 'portfolio' AND column_name = 'tech_stack');
SET @sql := IF(@exist = 0, 'ALTER TABLE portfolio ADD COLUMN tech_stack VARCHAR(255) DEFAULT NULL AFTER category', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 3. Ensure is_read column in leads
SET @exist := (SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = 'aapna_dezyn' AND table_name = 'leads' AND column_name = 'is_read');
SET @sql := IF(@exist = 0, 'ALTER TABLE leads ADD COLUMN is_read TINYINT(1) DEFAULT 0 AFTER status', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 4. Ensure upi_id and qr_code_url in invoices
SET @exist := (SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = 'aapna_dezyn' AND table_name = 'invoices' AND column_name = 'upi_id');
SET @sql := IF(@exist = 0, 'ALTER TABLE invoices ADD COLUMN upi_id VARCHAR(255) AFTER amount', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @exist := (SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = 'aapna_dezyn' AND table_name = 'invoices' AND column_name = 'qr_code_url');
SET @sql := IF(@exist = 0, 'ALTER TABLE invoices ADD COLUMN qr_code_url VARCHAR(255) AFTER upi_id', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 5. Messages Table
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 6. Social Links Table
CREATE TABLE IF NOT EXISTS social_links (
    id INT AUTO_INCREMENT PRIMARY KEY,
    platform VARCHAR(100) NOT NULL,
    icon VARCHAR(100) NOT NULL,
    url VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Seed social links
INSERT IGNORE INTO social_links (id, platform, icon, url) VALUES
(1, 'Instagram', 'fab fa-instagram', 'https://instagram.com/aapnadezyn'),
(2, 'LinkedIn', 'fab fa-linkedin', 'https://linkedin.com/company/aapnadezyn'),
(3, 'Twitter', 'fab fa-twitter', 'https://twitter.com/aapnadezyn'),
(4, 'GitHub', 'fab fa-github', 'https://github.com/aapnadezyn');

-- 7. Seed Services if empty
INSERT INTO services (title, slug, short_description, full_description, image, price)
SELECT * FROM (
    SELECT 'Custom Website Development' as title, 'web-development' as slug, 'High-performance modern websites engineered for conversions, speed, and responsiveness across all devices.' as short_description, 'We design and develop bespoke, high-converting websites tailored specifically to your brand identity and goals. From responsive frontends to scalable backends, our websites are built for speed, security, and exceptional user experience.' as full_description, 'assets/images/service-web.jpg' as image, '$499' as price
    UNION ALL
    SELECT 'Mobile App Development', 'app-development', 'Native and cross-platform mobile apps for iOS and Android with sleek UI and seamless performance.', 'Reach your audience on their favorite devices. We build cross-platform mobile applications using modern frameworks that provide native performance, offline capabilities, and intuitive user experiences.', 'assets/images/service-app.jpg', '$899'
    UNION ALL
    SELECT 'UI/UX & Brand Design', 'ui-ux-design', 'Compelling user interfaces, design systems, logos, and identity suites that set your brand apart.', 'Elevate your brand presence with human-centered product design. We craft wireframes, prototypes, modern design systems, and compelling brand collateral that captivates your audience.', 'assets/images/service-ui.jpg', '$349'
    UNION ALL
    SELECT 'SEO & Digital Growth', 'seo-digital-growth', 'Data-driven search engine optimization and digital marketing strategies to maximize organic reach and ROI.', 'Rank higher on Google and convert search intent into customers. Our comprehensive SEO strategies include on-page optimization, technical fixes, content marketing, and performance analytics.', 'assets/images/service-seo.jpg', '$299'
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM services LIMIT 1);

-- 8. Seed Portfolio if empty
INSERT INTO portfolio (title, category, image_url, client, description, link)
SELECT * FROM (
    SELECT 'Apani Dukaan E-Commerce Platform' as title, 'Web Design' as category, 'assets/images/portfolio-1.jpg' as image_url, 'Apani Dukaan' as client, 'A complete multi-vendor e-commerce marketplace featuring seamless checkout, product management, and vendor analytics.' as description, 'http://localhost/apanidukan/' as link
    UNION ALL
    SELECT 'Zenith SaaS Analytics Dashboard' as title, 'App Development' as category, 'assets/images/portfolio-2.jpg' as image_url, 'Zenith Cloud' as client, 'Real-time telemetry and revenue tracking dashboard designed for high-growth tech startups.' as description, '#' as link
    UNION ALL
    SELECT 'Nova Fintech Brand Identity' as title, 'Branding' as category, 'assets/images/portfolio-3.jpg' as image_url, 'Nova Pay' as client, 'Comprehensive visual identity system, including typography, icon sets, and investor presentation kits.' as description, '#' as link
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM portfolio LIMIT 1);

-- 9. Ensure pricing_plans columns & Seed Pricing Plans if empty
CREATE TABLE IF NOT EXISTS pricing_plans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    plan_name VARCHAR(255),
    description TEXT,
    price VARCHAR(50),
    monthly_price DECIMAL(10,2) DEFAULT 0.00,
    yearly_price DECIMAL(10,2) DEFAULT 0.00,
    currency VARCHAR(10) DEFAULT '$',
    billing_cycle VARCHAR(50) DEFAULT 'month',
    button_text VARCHAR(100) DEFAULT 'Get Started',
    is_popular TINYINT(1) DEFAULT 0,
    is_recommended TINYINT(1) DEFAULT 0,
    display_order INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO pricing_plans (id, name, plan_name, description, price, monthly_price, yearly_price, currency, billing_cycle, button_text, is_popular, is_recommended, display_order)
SELECT * FROM (
    SELECT 1 as id, 'Starter' as name, 'Starter' as plan_name, 'Perfect for small businesses getting started online.' as description, '$29' as price, 29.00 as monthly_price, 290.00 as yearly_price, '$' as currency, 'month' as billing_cycle, 'Get Started' as button_text, 0 as is_popular, 0 as is_recommended, 1 as display_order
    UNION ALL
    SELECT 2, 'Professional', 'Professional', 'For growing businesses that need more power.', '$79', 79.00, 790.00, '$', 'month', 'Choose Pro', 1, 1, 2
    UNION ALL
    SELECT 3, 'Enterprise', 'Enterprise', 'Full-scale digital solutions for large businesses.', '$199', 199.00, 1990.00, '$', 'month', 'Contact Us', 0, 0, 3
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM pricing_plans LIMIT 1);

-- Seed Pricing Features if empty
INSERT INTO pricing_features (plan_id, feature_name, is_included)
SELECT * FROM (
    SELECT 1 as plan_id, '5 Pages Responsive Website' as feature_name, 1 as is_included
    UNION ALL SELECT 1, 'Basic SEO Setup', 1
    UNION ALL SELECT 1, 'Contact Form Integration', 1
    UNION ALL SELECT 1, 'Priority Support', 0
    UNION ALL SELECT 2, 'Up to 15 Pages Website', 1
    UNION ALL SELECT 2, 'Advanced SEO & Analytics', 1
    UNION ALL SELECT 2, 'E-Commerce / Payment Gateway', 1
    UNION ALL SELECT 2, '24/7 Priority Support', 1
    UNION ALL SELECT 3, 'Unlimited Custom Pages', 1
    UNION ALL SELECT 3, 'Custom Web App / API Development', 1
    UNION ALL SELECT 3, 'Dedicated Project Manager', 1
    UNION ALL SELECT 3, 'SLA & 99.9% Uptime Guarantee', 1
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM pricing_features LIMIT 1);

-- 10. Seed Global Options
INSERT INTO options (option_name, option_value) VALUES
('site_name', 'Aapna Dezyn'),
('store_link', 'http://localhost/apanidukan/'),
('footer_text', 'Transforming businesses into powerful digital brands with premium design and cutting-edge technology.'),
('contact_email', 'hello@aapnadezyn.com'),
('contact_phone', '+91 98765 43210'),
('contact_address', 'New Delhi, India'),
('primary_accent_color', '#712ae2'),
('site_layout_mode', 'light'),
('hero_title', 'Transform Your Business Into A Powerful Digital Brand'),
('hero_subtitle', 'Premium web design, development, and digital marketing services to help your brand stand out and convert leads into loyal customers.'),
('hero_cta_text', 'Start Project'),
('hero_cta_link', '#contact'),
('stat_1_number', '500'),
('stat_1_text', 'Projects Delivered'),
('stat_2_number', '200'),
('stat_2_text', 'Happy Clients'),
('stat_3_number', '5'),
('stat_3_text', 'Years Experience'),
('seo_title', 'Aapna Dezyn | Premium Digital Agency'),
('seo_description', 'Premium web design, mobile apps, and branding services.'),
('seo_keywords', 'web design, digital agency, app development')
ON DUPLICATE KEY UPDATE option_value=VALUES(option_value);

-- 11. Open Source Community Projects Table
CREATE TABLE IF NOT EXISTS open_source_projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    category VARCHAR(100) DEFAULT 'Full Stack Web',
    badge VARCHAR(50) DEFAULT 'Free Source Code',
    image_url VARCHAR(500),
    short_desc TEXT,
    tech_stack VARCHAR(255) DEFAULT 'PHP, MySQL, HTML5, CSS3, JS',
    version VARCHAR(50) DEFAULT 'v1.0.0',
    license VARCHAR(50) DEFAULT 'MIT License',
    demo_link VARCHAR(255) DEFAULT '#',
    github_link VARCHAR(255) DEFAULT 'https://github.com/',
    download_link VARCHAR(255) DEFAULT '#',
    setup_guide TEXT,
    downloads_count INT DEFAULT 128,
    status VARCHAR(20) DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

