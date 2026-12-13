<?php
/**
 * Shared helpers for Service Add/Edit in Admin Panel:
 * - Auto-migrates required columns on `services` table
 * - Handles image uploads safely
 * - Builds JSON payloads for demo_examples, workflow_steps, pricing_plans
 * - Renders reusable dynamic form builders
 */

function ensureServiceSchema(mysqli $conn): void {
    $columns = [
        'banner_image'     => "ALTER TABLE services ADD COLUMN banner_image VARCHAR(255) DEFAULT NULL AFTER image",
        'welcome_message'  => "ALTER TABLE services ADD COLUMN welcome_message TEXT DEFAULT NULL AFTER banner_image",
        'demo_examples'    => "ALTER TABLE services ADD COLUMN demo_examples LONGTEXT DEFAULT NULL AFTER welcome_message",
        'workflow_steps'   => "ALTER TABLE services ADD COLUMN workflow_steps LONGTEXT DEFAULT NULL AFTER demo_examples",
        'pricing_plans'    => "ALTER TABLE services ADD COLUMN pricing_plans LONGTEXT DEFAULT NULL AFTER workflow_steps",
        'approach_title'   => "ALTER TABLE services ADD COLUMN approach_title VARCHAR(255) DEFAULT NULL AFTER pricing_plans",
        'approach_message' => "ALTER TABLE services ADD COLUMN approach_message TEXT DEFAULT NULL AFTER approach_title",
    ];

    foreach ($columns as $col => $alterSql) {
        $res = $conn->query("SHOW COLUMNS FROM services LIKE '$col'");
        if ($res && $res->num_rows === 0) {
            $conn->query($alterSql);
        }
    }
}

function uploadServiceSingleImage(array $file, string $prefix, ?string &$error): string {
    if (!isset($file['error']) || $file['error'] !== 0) {
        return '';
    }
    $target_dir = "../uploads/services/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    $clean_name = preg_replace('/[^a-zA-Z0-9._-]/', '', basename($file["name"]));
    $filename = $prefix . '_' . time() . '_' . mt_rand(100, 999) . '_' . $clean_name;
    $target_file = $target_dir . $filename;
    $ext = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];

    if (!in_array($ext, $allowed)) {
        $error = "Images must be JPG, JPEG, PNG, WEBP, GIF, or SVG.";
        return '';
    }
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return 'uploads/services/' . $filename;
    }
    $error = "Failed to upload image file.";
    return '';
}

function buildServiceExtendedData(mysqli $conn, ?string &$error, ?array $existing = null): array {
    $welcome_message  = trim($_POST['welcome_message'] ?? '');
    $approach_title   = trim($_POST['approach_title'] ?? '');
    $approach_message = trim($_POST['approach_message'] ?? '');

    // 1. Demo Examples
    $demos = [];
    $demo_titles = $_POST['demo_title'] ?? [];
    $demo_descs  = $_POST['demo_desc'] ?? [];
    $demo_urls   = $_POST['demo_url'] ?? [];
    $demo_imgs   = $_POST['demo_image_existing'] ?? [];

    foreach ($demo_titles as $idx => $dTitle) {
        $dTitle = trim($dTitle);
        $dDesc  = trim($demo_descs[$idx] ?? '');
        $dUrl   = trim($demo_urls[$idx] ?? '');
        $dImg   = trim($demo_imgs[$idx] ?? '');

        if (isset($_FILES['demo_image_file']['name'][$idx]) && $_FILES['demo_image_file']['error'][$idx] === 0) {
            $singleFile = [
                'name'     => $_FILES['demo_image_file']['name'][$idx],
                'type'     => $_FILES['demo_image_file']['type'][$idx],
                'tmp_name' => $_FILES['demo_image_file']['tmp_name'][$idx],
                'error'    => $_FILES['demo_image_file']['error'][$idx],
                'size'     => $_FILES['demo_image_file']['size'][$idx],
            ];
            $uploaded = uploadServiceSingleImage($singleFile, 'srv_demo', $error);
            if ($uploaded !== '') {
                $dImg = $uploaded;
            }
        }

        if ($dTitle !== '' || $dDesc !== '' || $dImg !== '' || $dUrl !== '') {
            $demos[] = [
                'title'       => $dTitle,
                'description' => $dDesc,
                'image'       => $dImg,
                'demo_url'    => $dUrl,
            ];
        }
    }

    // 2. How It Works (Workflow Steps)
    $steps = [];
    $step_titles = $_POST['step_title'] ?? [];
    $step_descs  = $_POST['step_desc'] ?? [];
    $step_icons  = $_POST['step_icon'] ?? [];

    foreach ($step_titles as $idx => $sTitle) {
        $sTitle = trim($sTitle);
        $sDesc  = trim($step_descs[$idx] ?? '');
        $sIcon  = trim($step_icons[$idx] ?? 'fas fa-check-circle');
        if ($sTitle !== '' || $sDesc !== '') {
            $steps[] = [
                'title'       => $sTitle,
                'description' => $sDesc,
                'icon'        => $sIcon ?: 'fas fa-check-circle',
            ];
        }
    }

    // 3. Pricing Plans
    $plans = [];
    $plan_names    = $_POST['plan_name'] ?? [];
    $plan_prices   = $_POST['plan_price'] ?? [];
    $plan_billings = $_POST['plan_billing'] ?? [];
    $plan_features = $_POST['plan_features'] ?? [];
    $plan_popular  = $_POST['plan_popular'] ?? [];

    foreach ($plan_names as $idx => $pName) {
        $pName    = trim($pName);
        $pPrice   = trim($plan_prices[$idx] ?? '');
        $pBilling = trim($plan_billings[$idx] ?? '');
        $pFeatRaw = trim($plan_features[$idx] ?? '');
        $pFeatArr = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $pFeatRaw))));

        if ($pName !== '' || $pPrice !== '') {
            $plans[] = [
                'name'       => $pName,
                'price'      => $pPrice,
                'billing'    => $pBilling,
                'features'   => $pFeatArr,
                'is_popular' => in_array((string)$idx, $plan_popular, true),
            ];
        }
    }

    return [
        'welcome_message'  => $conn->real_escape_string($welcome_message),
        'demo_examples'    => $conn->real_escape_string(json_encode($demos, JSON_UNESCAPED_UNICODE)),
        'workflow_steps'   => $conn->real_escape_string(json_encode($steps, JSON_UNESCAPED_UNICODE)),
        'pricing_plans'    => $conn->real_escape_string(json_encode($plans, JSON_UNESCAPED_UNICODE)),
        'approach_title'   => $conn->real_escape_string($approach_title),
        'approach_message' => $conn->real_escape_string($approach_message),
    ];
}

function renderServiceExtendedFormFields(?array $service = null): void {
    $welcome = $service['welcome_message'] ?? '';
    $approachTitle = $service['approach_title'] ?? '';
    $approachMsg = $service['approach_message'] ?? '';

    $demos = !empty($service['demo_examples']) ? json_decode($service['demo_examples'], true) : [];
    if (!is_array($demos) || empty($demos)) {
        $demos = [['title' => '', 'description' => '', 'image' => '', 'demo_url' => '']];
    }

    $steps = !empty($service['workflow_steps']) ? json_decode($service['workflow_steps'], true) : [];
    if (!is_array($steps) || empty($steps)) {
        $steps = [
            ['title' => 'Discovery & Strategy', 'description' => 'We understand your business goals, target audience, and project requirements.', 'icon' => 'fas fa-lightbulb'],
            ['title' => 'Design & Prototype', 'description' => 'We craft modern UI/UX wireframes and visual concepts tailored to your brand.', 'icon' => 'fas fa-pencil-ruler'],
            ['title' => 'Development & Testing', 'description' => 'Our team builds and rigorously tests every feature for speed and security.', 'icon' => 'fas fa-code'],
            ['title' => 'Launch & Support', 'description' => 'We deploy your project smoothly and provide ongoing support & growth.', 'icon' => 'fas fa-rocket'],
        ];
    }

    $plans = !empty($service['pricing_plans']) ? json_decode($service['pricing_plans'], true) : [];
    if (!is_array($plans) || empty($plans)) {
        $plans = [['name' => 'Starter', 'price' => '', 'billing' => 'One-time', 'features' => [], 'is_popular' => false]];
    }

    $inputStyle = 'width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;';
    $cardStyle  = 'background: rgba(var(--accent-rgb), 0.04); border: 1px solid var(--glass-border); border-radius: 12px; padding: 16px; margin-bottom: 12px; position: relative;';
    ?>

    <!-- 1. Welcome Message -->
    <div class="admin-accordion">
        <button type="button" class="admin-accordion-header">
            <span class="acc-title"><i class="fas fa-hand-sparkles"></i> Welcome Message (Service Page Top Banner)</span>
            <i class="fas fa-chevron-down acc-arrow"></i>
        </button>
        <div class="admin-accordion-body">
            <textarea name="welcome_message" rows="2" placeholder="e.g. Welcome to our Website Development Studio — crafting high-converting digital experiences for your brand." style="<?php echo $inputStyle; ?>"><?php echo htmlspecialchars($welcome); ?></textarea>
        </div>
    </div>

    <!-- 2. Demo Examples -->
    <div class="admin-accordion">
        <button type="button" class="admin-accordion-header">
            <span class="acc-title"><i class="fas fa-laptop-code"></i> Examples & Demos Built by Us</span>
            <i class="fas fa-chevron-down acc-arrow"></i>
        </button>
        <div class="admin-accordion-body">
            <div style="display: flex; justify-content: flex-end; margin-bottom: 0.8rem;">
                <button type="button" class="btn btn-outline" style="padding: 6px 12px; font-size: 0.8rem;" onclick="addDemoRow()">+ Add Demo</button>
            </div>
            <div id="demo-rows-container">
                <?php foreach ($demos as $demo): ?>
                    <div class="demo-row" style="<?php echo $cardStyle; ?>">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 10px;">
                            <input type="text" name="demo_title[]" value="<?php echo htmlspecialchars($demo['title'] ?? ''); ?>" placeholder="Demo Title (e.g. E-Commerce Store Demo)" style="<?php echo $inputStyle; ?>">
                            <input type="text" name="demo_url[]" value="<?php echo htmlspecialchars($demo['demo_url'] ?? ''); ?>" placeholder="Live Demo URL (https://...)" style="<?php echo $inputStyle; ?>">
                        </div>
                        <textarea name="demo_desc[]" rows="2" placeholder="Short description of what we built..." style="<?php echo $inputStyle; ?> margin-bottom: 10px;"><?php echo htmlspecialchars($demo['description'] ?? ''); ?></textarea>
                        <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                            <input type="file" name="demo_image_file[]" accept="image/*" style="flex: 1; min-width: 200px; <?php echo $inputStyle; ?>">
                            <input type="text" name="demo_image_existing[]" value="<?php echo htmlspecialchars($demo['image'] ?? ''); ?>" placeholder="Or paste demo image URL" style="flex: 1; min-width: 200px; <?php echo $inputStyle; ?>">
                            <button type="button" onclick="this.closest('.demo-row').remove()" style="background: #ef4444; color: #fff; border: none; padding: 8px 12px; border-radius: 8px; cursor: pointer;"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- 3. How It Works (Visual Steps) -->
    <div class="admin-accordion">
        <button type="button" class="admin-accordion-header">
            <span class="acc-title"><i class="fas fa-project-diagram"></i> How It Works (Visual Process Steps)</span>
            <i class="fas fa-chevron-down acc-arrow"></i>
        </button>
        <div class="admin-accordion-body">
            <div style="display: flex; justify-content: flex-end; margin-bottom: 0.8rem;">
                <button type="button" class="btn btn-outline" style="padding: 6px 12px; font-size: 0.8rem;" onclick="addStepRow()">+ Add Step</button>
            </div>
            <div id="step-rows-container">
                <?php foreach ($steps as $step): ?>
                    <div class="step-row" style="<?php echo $cardStyle; ?>">
                        <div style="display: grid; grid-template-columns: 1fr 1fr auto; gap: 10px; margin-bottom: 10px; align-items: center;">
                            <input type="text" name="step_title[]" value="<?php echo htmlspecialchars($step['title'] ?? ''); ?>" placeholder="Step Title (e.g. Discovery & Planning)" style="<?php echo $inputStyle; ?>">
                            <input type="text" name="step_icon[]" value="<?php echo htmlspecialchars($step['icon'] ?? 'fas fa-check-circle'); ?>" placeholder="Icon class (e.g. fas fa-lightbulb)" style="<?php echo $inputStyle; ?>">
                            <button type="button" onclick="this.closest('.step-row').remove()" style="background: #ef4444; color: #fff; border: none; padding: 10px 12px; border-radius: 8px; cursor: pointer;"><i class="fas fa-trash"></i></button>
                        </div>
                        <textarea name="step_desc[]" rows="2" placeholder="Explain this step clearly..." style="<?php echo $inputStyle; ?>"><?php echo htmlspecialchars($step['description'] ?? ''); ?></textarea>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- 4. Dedicated Pricing Plans -->
    <div class="admin-accordion">
        <button type="button" class="admin-accordion-header">
            <span class="acc-title"><i class="fas fa-tags"></i> Service Pricing Packages (Shown on Service Page)</span>
            <i class="fas fa-chevron-down acc-arrow"></i>
        </button>
        <div class="admin-accordion-body">
            <div style="display: flex; justify-content: flex-end; margin-bottom: 0.8rem;">
                <button type="button" class="btn btn-outline" style="padding: 6px 12px; font-size: 0.8rem;" onclick="addPlanRow()">+ Add Pricing Plan</button>
            </div>
            <div id="plan-rows-container">
                <?php foreach ($plans as $idx => $plan): ?>
                    <div class="plan-row" style="<?php echo $cardStyle; ?>">
                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr auto; gap: 10px; margin-bottom: 10px; align-items: center;">
                            <input type="text" name="plan_name[]" value="<?php echo htmlspecialchars($plan['name'] ?? ''); ?>" placeholder="Plan Name (e.g. Starter)" style="<?php echo $inputStyle; ?>">
                            <input type="text" name="plan_price[]" value="<?php echo htmlspecialchars($plan['price'] ?? ''); ?>" placeholder="Price (e.g. ₹24,999)" style="<?php echo $inputStyle; ?>">
                            <input type="text" name="plan_billing[]" value="<?php echo htmlspecialchars($plan['billing'] ?? 'One-time'); ?>" placeholder="Billing (e.g. One-time / Monthly)" style="<?php echo $inputStyle; ?>">
                            <button type="button" onclick="this.closest('.plan-row').remove()" style="background: #ef4444; color: #fff; border: none; padding: 10px 12px; border-radius: 8px; cursor: pointer;"><i class="fas fa-trash"></i></button>
                        </div>
                        <textarea name="plan_features[]" rows="3" placeholder="Features (one per line, e.g.&#10;5 Custom Pages&#10;Mobile Responsive&#10;Free 1 Year Support)" style="<?php echo $inputStyle; ?> margin-bottom: 8px;"><?php echo htmlspecialchars(implode("\n", $plan['features'] ?? [])); ?></textarea>
                        <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.85rem; color: var(--text-muted); cursor: pointer;">
                            <input type="checkbox" class="plan-popular-cb" name="plan_popular[]" value="<?php echo $idx; ?>" <?php echo !empty($plan['is_popular']) ? 'checked' : ''; ?>>
                            Mark as Most Popular
                        </label>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- 5. Client Approach Message -->
    <div class="admin-accordion" style="margin-bottom: 1.5rem;">
        <button type="button" class="admin-accordion-header">
            <span class="acc-title"><i class="fas fa-handshake"></i> Final Client Approach Message (Bottom CTA)</span>
            <i class="fas fa-chevron-down acc-arrow"></i>
        </button>
        <div class="admin-accordion-body">
            <input type="text" name="approach_title" value="<?php echo htmlspecialchars($approachTitle); ?>" placeholder="Approach Heading (e.g. Ready to Launch Your Dream Project?)" style="<?php echo $inputStyle; ?> margin-bottom: 10px;">
            <textarea name="approach_message" rows="3" placeholder="Persuasive closing message encouraging the client to get in touch..." style="<?php echo $inputStyle; ?>"><?php echo htmlspecialchars($approachMsg); ?></textarea>
        </div>
    </div>

    <script>
    function addDemoRow() {
        const container = document.getElementById('demo-rows-container');
        const div = document.createElement('div');
        div.className = 'demo-row';
        div.style.cssText = '<?php echo $cardStyle; ?>';
        div.innerHTML = `
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 10px;">
                <input type="text" name="demo_title[]" placeholder="Demo Title (e.g. E-Commerce Store Demo)" style="<?php echo $inputStyle; ?>">
                <input type="text" name="demo_url[]" placeholder="Live Demo URL (https://...)" style="<?php echo $inputStyle; ?>">
            </div>
            <textarea name="demo_desc[]" rows="2" placeholder="Short description of what we built..." style="<?php echo $inputStyle; ?> margin-bottom: 10px;"></textarea>
            <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                <input type="file" name="demo_image_file[]" accept="image/*" style="flex: 1; min-width: 200px; <?php echo $inputStyle; ?>">
                <input type="text" name="demo_image_existing[]" placeholder="Or paste demo image URL" style="flex: 1; min-width: 200px; <?php echo $inputStyle; ?>">
                <button type="button" onclick="this.closest('.demo-row').remove()" style="background: #ef4444; color: #fff; border: none; padding: 8px 12px; border-radius: 8px; cursor: pointer;"><i class="fas fa-trash"></i></button>
            </div>`;
        container.appendChild(div);
    }

    function addStepRow() {
        const container = document.getElementById('step-rows-container');
        const div = document.createElement('div');
        div.className = 'step-row';
        div.style.cssText = '<?php echo $cardStyle; ?>';
        div.innerHTML = `
            <div style="display: grid; grid-template-columns: 1fr 1fr auto; gap: 10px; margin-bottom: 10px; align-items: center;">
                <input type="text" name="step_title[]" placeholder="Step Title" style="<?php echo $inputStyle; ?>">
                <input type="text" name="step_icon[]" value="fas fa-check-circle" placeholder="Icon class (e.g. fas fa-lightbulb)" style="<?php echo $inputStyle; ?>">
                <button type="button" onclick="this.closest('.step-row').remove()" style="background: #ef4444; color: #fff; border: none; padding: 10px 12px; border-radius: 8px; cursor: pointer;"><i class="fas fa-trash"></i></button>
            </div>
            <textarea name="step_desc[]" rows="2" placeholder="Explain this step clearly..." style="<?php echo $inputStyle; ?>"></textarea>`;
        container.appendChild(div);
    }

    function addPlanRow() {
        const container = document.getElementById('plan-rows-container');
        const idx = container.querySelectorAll('.plan-row').length;
        const div = document.createElement('div');
        div.className = 'plan-row';
        div.style.cssText = '<?php echo $cardStyle; ?>';
        div.innerHTML = `
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr auto; gap: 10px; margin-bottom: 10px; align-items: center;">
                <input type="text" name="plan_name[]" placeholder="Plan Name (e.g. Growth)" style="<?php echo $inputStyle; ?>">
                <input type="text" name="plan_price[]" placeholder="Price (e.g. ₹49,999)" style="<?php echo $inputStyle; ?>">
                <input type="text" name="plan_billing[]" value="One-time" placeholder="Billing (e.g. One-time / Monthly)" style="<?php echo $inputStyle; ?>">
                <button type="button" onclick="this.closest('.plan-row').remove()" style="background: #ef4444; color: #fff; border: none; padding: 10px 12px; border-radius: 8px; cursor: pointer;"><i class="fas fa-trash"></i></button>
            </div>
            <textarea name="plan_features[]" rows="3" placeholder="Features (one per line)" style="<?php echo $inputStyle; ?> margin-bottom: 8px;"></textarea>
            <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.85rem; color: var(--text-muted); cursor: pointer;">
                <input type="checkbox" class="plan-popular-cb" name="plan_popular[]" value="${idx}">
                Mark as Most Popular
            </label>`;
        container.appendChild(div);
    }

    // Re-index popular checkboxes on form submit so indices always match plan_name[]
    document.addEventListener('submit', function() {
        document.querySelectorAll('#plan-rows-container .plan-row').forEach((row, i) => {
            const cb = row.querySelector('.plan-popular-cb');
            if (cb) cb.value = i;
        });
    });
    </script>
    <?php
}
