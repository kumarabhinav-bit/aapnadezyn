<?php
include 'includes/header.php';
include 'includes/sidebar.php';

// Ensure theme_color_history table exists
$conn->query("CREATE TABLE IF NOT EXISTS theme_color_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    palette_name VARCHAR(120) NOT NULL,
    mode VARCHAR(10) NOT NULL DEFAULT 'dark',
    auto_theme TINYINT(1) NOT NULL DEFAULT 1,
    primary_accent VARCHAR(20) NOT NULL,
    secondary_accent VARCHAR(20) NOT NULL,
    button_bg VARCHAR(20) NOT NULL,
    button_bg_end VARCHAR(20) NOT NULL,
    button_text VARCHAR(20) NOT NULL,
    bg_primary VARCHAR(20) NOT NULL,
    bg_secondary VARCHAR(20) NOT NULL,
    card_bg VARCHAR(20) NOT NULL,
    text_main VARCHAR(20) NOT NULL,
    text_muted VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

function upsertThemeOption(mysqli $conn, string $key, string $val): void {
    $k = $conn->real_escape_string($key);
    $v = $conn->real_escape_string($val);
    $chk = $conn->query("SELECT id FROM options WHERE option_name='$k'");
    if ($chk && $chk->num_rows > 0) {
        $conn->query("UPDATE options SET option_value='$v' WHERE option_name='$k'");
    } else {
        $conn->query("INSERT INTO options (option_name, option_value) VALUES ('$k', '$v')");
    }
}

function computeHslAutoPalette(string $accentHex, bool $isLight): array {
    $hex = ltrim($accentHex, '#');
    if (strlen($hex) === 3) {
        $r = hexdec($hex[0].$hex[0]); $g = hexdec($hex[1].$hex[1]); $b = hexdec($hex[2].$hex[2]);
    } else {
        $r = hexdec(substr($hex, 0, 2)); $g = hexdec(substr($hex, 2, 2)); $b = hexdec(substr($hex, 4, 2));
    }
    $rn = $r / 255; $gn = $g / 255; $bn = $b / 255;
    $max = max($rn, $gn, $bn); $min = min($rn, $gn, $bn);
    $l = ($max + $min) / 2;
    if ($max === $min) {
        $h = $s = 0;
    } else {
        $d = $max - $min;
        $s = $l > 0.5 ? $d / (2 - $max - $min) : $d / ($max + $min);
        if ($max === $rn) $h = ($gn - $bn) / $d + ($gn < $bn ? 6 : 0);
        elseif ($max === $gn) $h = ($bn - $rn) / $d + 2;
        else $h = ($rn - $gn) / $d + 4;
        $h /= 6;
    }
    $hue = round($h * 360); $sat = round($s * 100); $lig = round($l * 100);

    $hslToHex = function (float $hh, float $ss, float $ll): string {
        $hh = (($hh % 360) + 360) % 360 / 360;
        $ss = max(0, min(100, $ss)) / 100;
        $ll = max(0, min(100, $ll)) / 100;
        if ($ss == 0) { $rr = $gg = $bb = $ll; }
        else {
            $h2r = function ($p, $q, $t) {
                if ($t < 0) $t += 1; if ($t > 1) $t -= 1;
                if ($t < 1/6) return $p + ($q - $p) * 6 * $t;
                if ($t < 1/2) return $q;
                if ($t < 2/3) return $p + ($q - $p) * (2/3 - $t) * 6;
                return $p;
            };
            $q = $ll < 0.5 ? $ll * (1 + $ss) : $ll + $ss - $ll * $ss;
            $p = 2 * $ll - $q;
            $rr = $h2r($p, $q, $hh + 1/3); $gg = $h2r($p, $q, $hh); $bb = $h2r($p, $q, $hh - 1/3);
        }
        return sprintf("#%02x%02x%02x", (int)round($rr * 255), (int)round($gg * 255), (int)round($bb * 255));
    };

    $yiq = (($r * 299) + ($g * 587) + ($b * 114)) / 1000;
    $sec = $hslToHex($hue - 34, max(68, min(92, $sat)), max(48, min(58, $lig)));
    return [
        'secondary_accent' => $sec,
        'button_bg'        => $accentHex,
        'button_bg_end'    => $sec,
        'button_text'      => ($yiq >= 165) ? '#0f172a' : '#ffffff',
        'bg_primary'       => $isLight ? $hslToHex($hue, 30, 98) : $hslToHex($hue, 38, 6),
        'bg_secondary'     => $isLight ? $hslToHex($hue, 32, 94) : $hslToHex($hue, 34, 11),
        'card_bg'          => $isLight ? '#ffffff' : $hslToHex($hue, 30, 14),
        'text_main'        => $isLight ? $hslToHex($hue, 26, 10) : $hslToHex($hue, 20, 98),
        'text_muted'       => $isLight ? $hslToHex($hue, 14, 38) : $hslToHex($hue, 16, 65),
    ];
}

// Handle Apply Saved History Combination
if (isset($_GET['apply_history'])) {
    $hid = (int)$_GET['apply_history'];
    $hres = $conn->query("SELECT * FROM theme_color_history WHERE id=$hid");
    if ($hres && $hres->num_rows > 0) {
        $h = $hres->fetch_assoc();
        upsertThemeOption($conn, 'primary_accent_color', $h['primary_accent']);
        upsertThemeOption($conn, 'site_layout_mode', $h['mode']);
        upsertThemeOption($conn, 'auto_theme_colors', (string)$h['auto_theme']);
        upsertThemeOption($conn, 'secondary_accent_color', $h['secondary_accent']);
        upsertThemeOption($conn, 'button_bg_color', $h['button_bg']);
        upsertThemeOption($conn, 'button_bg_end_color', $h['button_bg_end']);
        upsertThemeOption($conn, 'button_text_color', $h['button_text']);
        upsertThemeOption($conn, 'bg_primary_color', $h['bg_primary']);
        upsertThemeOption($conn, 'bg_secondary_color', $h['bg_secondary']);
        upsertThemeOption($conn, 'card_bg_color', $h['card_bg']);
        upsertThemeOption($conn, 'text_main_color', $h['text_main']);
        upsertThemeOption($conn, 'text_muted_color', $h['text_muted']);
        header("Location: appearance.php?msg=" . urlencode("Saved color combination applied: " . $h['palette_name']));
        exit();
    }
}

// Handle Delete History Item
if (isset($_GET['delete_history'])) {
    $hid = (int)$_GET['delete_history'];
    $conn->query("DELETE FROM theme_color_history WHERE id=$hid");
    header("Location: appearance.php?msg=" . urlencode("Color history item removed"));
    exit();
}

$colorKeys = [
    'primary_accent_color',
    'auto_theme_colors',
    'secondary_accent_color',
    'button_bg_color',
    'button_bg_end_color',
    'button_text_color',
    'site_layout_mode',
    'bg_primary_color',
    'bg_secondary_color',
    'card_bg_color',
    'text_main_color',
    'text_muted_color'
];

// Handle Reset to Defaults
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reset_appearance'])) {
    $resetKeys = ['secondary_accent_color', 'button_bg_color', 'button_bg_end_color', 'button_text_color', 'bg_primary_color', 'bg_secondary_color', 'card_bg_color', 'text_main_color', 'text_muted_color'];
    foreach ($resetKeys as $rk) {
        $conn->query("DELETE FROM options WHERE option_name='$rk'");
    }
    upsertThemeOption($conn, 'primary_accent_color', '#6366f1');
    upsertThemeOption($conn, 'auto_theme_colors', '1');
    header("Location: appearance.php?msg=" . urlencode("Colors reset to auto-harmonized default theme"));
    exit();
}

// Handle Options Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_appearance'])) {
    $_POST['auto_theme_colors'] = isset($_POST['auto_theme_colors']) ? '1' : '0';
    $isAutoPost = ($_POST['auto_theme_colors'] === '1');
    $saveKeys = $isAutoPost
        ? ['primary_accent_color', 'site_layout_mode', 'auto_theme_colors']
        : $colorKeys;

    foreach ($saveKeys as $key) {
        if (isset($_POST[$key])) {
            upsertThemeOption($conn, $key, trim($_POST[$key]));
        }
    }

    // Save complete combination to theme_color_history
    $pAccent = trim($_POST['primary_accent_color'] ?? '#6366f1');
    $pMode   = (($_POST['site_layout_mode'] ?? 'dark') === 'light') ? 'light' : 'dark';
    if ($isAutoPost) {
        $snap = computeHslAutoPalette($pAccent, $pMode === 'light');
    } else {
        $snap = [
            'secondary_accent' => trim($_POST['secondary_accent_color'] ?? $pAccent),
            'button_bg'        => trim($_POST['button_bg_color'] ?? $pAccent),
            'button_bg_end'    => trim($_POST['button_bg_end_color'] ?? $pAccent),
            'button_text'      => trim($_POST['button_text_color'] ?? '#ffffff'),
            'bg_primary'       => trim($_POST['bg_primary_color'] ?? '#060914'),
            'bg_secondary'     => trim($_POST['bg_secondary_color'] ?? '#0d1326'),
            'card_bg'          => trim($_POST['card_bg_color'] ?? '#111827'),
            'text_main'        => trim($_POST['text_main_color'] ?? '#f8fafc'),
            'text_muted'       => trim($_POST['text_muted_color'] ?? '#94a3b8'),
        ];
    }

    $lastRes = $conn->query("SELECT primary_accent, mode, auto_theme, button_bg, bg_primary FROM theme_color_history ORDER BY id DESC LIMIT 1");
    $lastRow = ($lastRes && $lastRes->num_rows > 0) ? $lastRes->fetch_assoc() : null;
    $isDup = $lastRow
        && $lastRow['primary_accent'] === $pAccent
        && $lastRow['mode'] === $pMode
        && (int)$lastRow['auto_theme'] === ($isAutoPost ? 1 : 0)
        && $lastRow['button_bg'] === $snap['button_bg']
        && $lastRow['bg_primary'] === $snap['bg_primary'];

    if (!$isDup) {
        $pName = $conn->real_escape_string(($isAutoPost ? 'Auto ' : 'Custom ') . strtoupper($pAccent) . ' (' . ucfirst($pMode) . ')');
        $autoInt = $isAutoPost ? 1 : 0;
        $conn->query("INSERT INTO theme_color_history (palette_name, mode, auto_theme, primary_accent, secondary_accent, button_bg, button_bg_end, button_text, bg_primary, bg_secondary, card_bg, text_main, text_muted)
            VALUES ('$pName', '$pMode', $autoInt, '" . $conn->real_escape_string($pAccent) . "', '" . $conn->real_escape_string($snap['secondary_accent']) . "', '" . $conn->real_escape_string($snap['button_bg']) . "', '" . $conn->real_escape_string($snap['button_bg_end']) . "', '" . $conn->real_escape_string($snap['button_text']) . "', '" . $conn->real_escape_string($snap['bg_primary']) . "', '" . $conn->real_escape_string($snap['bg_secondary']) . "', '" . $conn->real_escape_string($snap['card_bg']) . "', '" . $conn->real_escape_string($snap['text_main']) . "', '" . $conn->real_escape_string($snap['text_muted']) . "')");
    }

    header("Location: appearance.php?msg=" . urlencode("Website colors saved & added to Color History"));
    exit();
}

// Fetch current options
$options = [];
$inList = "'" . implode("','", $colorKeys) . "'";
$res = $conn->query("SELECT * FROM options WHERE option_name IN ($inList)");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $options[$row['option_name']] = $row['option_value'];
    }
}

$isLight = (($options['site_layout_mode'] ?? 'dark') === 'light');
$autoTheme = (($options['auto_theme_colors'] ?? '1') === '1');
$vPrimaryAccent   = $options['primary_accent_color'] ?? '#6366f1';
$vSecondaryAccent = $options['secondary_accent_color'] ?? '#06b6d4';
$vBtnBg           = $options['button_bg_color'] ?? $vPrimaryAccent;
$vBtnBgEnd        = $options['button_bg_end_color'] ?? $vSecondaryAccent;
$vBtnText         = $options['button_text_color'] ?? '#ffffff';
$vBgPrimary       = $options['bg_primary_color'] ?? ($isLight ? '#f8fafc' : '#060914');
$vBgSecondary     = $options['bg_secondary_color'] ?? ($isLight ? '#f1f5f9' : '#0d1326');
$vCardBg          = $options['card_bg_color'] ?? ($isLight ? '#ffffff' : '#111827');
$vTextMain        = $options['text_main_color'] ?? ($isLight ? '#0f172a' : '#f8fafc');
$vTextMuted       = $options['text_muted_color'] ?? ($isLight ? '#475569' : '#94a3b8');

function renderColorPickerRow(string $name, string $label, string $desc, string $value): void {
    ?>
    <div style="display: flex; align-items: center; justify-content: space-between; gap: 15px; padding: 12px 14px; background: rgba(var(--accent-rgb), 0.04); border: 1px solid var(--glass-border); border-radius: 12px; margin-bottom: 12px;">
        <div>
            <div style="font-weight: 600; color: var(--text-main); font-size: 0.94rem;"><?php echo htmlspecialchars($label); ?></div>
            <div style="font-size: 0.8rem; color: var(--text-muted);"><?php echo htmlspecialchars($desc); ?></div>
        </div>
        <div style="display: flex; align-items: center; gap: 8px; flex-shrink: 0;">
            <input type="color" id="picker_<?php echo $name; ?>" value="<?php echo htmlspecialchars($value); ?>"
                   oninput="syncColorInput('<?php echo $name; ?>', this.value)"
                   style="height: 38px; width: 48px; padding: 2px; background: var(--glass-bg); border: 1px solid var(--glass-border); border-radius: 8px; cursor: pointer;">
            <input type="text" name="<?php echo $name; ?>" id="hex_<?php echo $name; ?>" value="<?php echo htmlspecialchars($value); ?>"
                   oninput="syncColorPicker('<?php echo $name; ?>', this.value)"
                   style="width: 88px; padding: 8px; font-family: monospace; font-size: 0.85rem; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
        </div>
    </div>
    <?php
}
?>

<main class="main-content">
    <div class="admin-header" style="flex-wrap: wrap; gap: 12px;">
        <div>
            <h2 style="margin-bottom: 4px;">Appearance & <span style="color: var(--accent);">Color Studio</span></h2>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin: 0;">Customize every color on your website — buttons, backgrounds, cards, and text.</p>
        </div>
        <form method="POST" style="display: inline;">
            <button type="submit" name="reset_appearance" class="btn btn-outline" style="padding: 8px 14px; font-size: 0.85rem;" onclick="return confirm('Reset all colors to default?')">
                <i class="fas fa-undo"></i> Reset Defaults
            </button>
        </form>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div style="background: var(--success); color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </div>
    <?php endif; ?>

    <!-- 1-Click Quick Color Palettes -->
    <div style="background: var(--bg-secondary); padding: 20px 24px; border-radius: 16px; border: 1px solid var(--glass-border); margin-bottom: 24px;">
        <div style="font-weight: 700; margin-bottom: 12px; color: var(--text-main);"><i class="fas fa-swatchbook" style="color: var(--accent); margin-right: 6px;"></i> Quick 1-Click Color Palettes</div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <button type="button" class="btn btn-outline" style="padding: 7px 14px; font-size: 0.82rem;" onclick="applyPreset('#6366f1','#06b6d4','#6366f1','#06b6d4','#ffffff','light','#f8fafc','#f1f5f9','#ffffff','#0f172a','#475569')">Indigo & Cyan (Light)</button>
            <button type="button" class="btn btn-outline" style="padding: 7px 14px; font-size: 0.82rem;" onclick="applyPreset('#712ae2','#ec4899','#712ae2','#ec4899','#ffffff','light','#faf8ff','#f0ecf9','#ffffff','#1b1b24','#464555')">Royal Purple (Light)</button>
            <button type="button" class="btn btn-outline" style="padding: 7px 14px; font-size: 0.82rem;" onclick="applyPreset('#10b981','#06b6d4','#10b981','#059669','#ffffff','dark','#061014','#0b1a20','#10242c','#f8fafc','#94a3b8')">Emerald Dark</button>
            <button type="button" class="btn btn-outline" style="padding: 7px 14px; font-size: 0.82rem;" onclick="applyPreset('#f59e0b','#ef4444','#f59e0b','#ef4444','#ffffff','dark','#0f0a06','#1c140d','#241a11','#fefce8','#d6d3d1')">Sunset Gold Dark</button>
            <button type="button" class="btn btn-outline" style="padding: 7px 14px; font-size: 0.82rem;" onclick="applyPreset('#3b82f6','#6366f1','#3b82f6','#6366f1','#ffffff','dark','#060914','#0d1326','#111827','#f8fafc','#94a3b8')">Midnight Obsidian</button>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 24px; align-items: start;">
        <form action="appearance.php" method="POST">
            <!-- Primary Theme Color (Auto-Harmonized Mode) -->
            <div class="admin-accordion open">
                <button type="button" class="admin-accordion-header">
                    <span class="acc-title"><i class="fas fa-palette"></i> Theme Color (Auto-Harmonizes Entire Site)</span>
                    <i class="fas fa-chevron-down acc-arrow"></i>
                </button>
                <div class="admin-accordion-body">
                    <?php
                    renderColorPickerRow('primary_accent_color', 'Primary Theme Color', 'Changing this automatically tints backgrounds, buttons, gradients, icons, and borders', $vPrimaryAccent);
                    ?>
                    <div style="margin-bottom: 16px;">
                        <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted); font-weight: 600;">Base Layout Mode</label>
                        <select name="site_layout_mode" id="site_layout_mode_sel" onchange="updateLivePreview()" style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
                            <option value="dark" <?php echo ($options['site_layout_mode'] ?? 'dark') == 'dark' ? 'selected' : ''; ?> style="color: black;">Dark Mode</option>
                            <option value="light" <?php echo ($options['site_layout_mode'] ?? '') == 'light' ? 'selected' : ''; ?> style="color: black;">Light Mode</option>
                        </select>
                    </div>
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; padding: 12px 14px; background: rgba(var(--accent-rgb), 0.08); border: 1px solid rgba(var(--accent-rgb), 0.25); border-radius: 10px; color: var(--text-main); font-weight: 600;">
                        <input type="checkbox" name="auto_theme_colors" id="auto_theme_cb" value="1" <?php echo $autoTheme ? 'checked' : ''; ?> onchange="updateLivePreview()">
                        Auto-Harmonize Buttons, Gradients & Background with Theme Color
                    </label>
                    <small style="display: block; margin-top: 6px; color: var(--text-muted);">Keep this checked if you want to change ONLY the Theme Color and have the entire website match automatically. Uncheck to customize individual colors below.</small>

                    <!-- Auto-Generated Palette Swatches -->
                    <div style="margin-top: 14px; padding-top: 12px; border-top: 1px solid var(--glass-border);">
                        <div style="font-size: 0.78rem; font-weight: 600; color: var(--text-muted); margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px;">Auto-Generated Color Palette</div>
                        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                            <div style="display: flex; align-items: center; gap: 6px; font-size: 0.78rem; color: var(--text-muted);"><span id="sw_primary" style="width: 22px; height: 22px; border-radius: 6px; border: 1px solid var(--glass-border); display: inline-block;"></span> Primary</div>
                            <div style="display: flex; align-items: center; gap: 6px; font-size: 0.78rem; color: var(--text-muted);"><span id="sw_secondary" style="width: 22px; height: 22px; border-radius: 6px; border: 1px solid var(--glass-border); display: inline-block;"></span> Secondary</div>
                            <div style="display: flex; align-items: center; gap: 6px; font-size: 0.78rem; color: var(--text-muted);"><span id="sw_bg1" style="width: 22px; height: 22px; border-radius: 6px; border: 1px solid var(--glass-border); display: inline-block;"></span> Page BG</div>
                            <div style="display: flex; align-items: center; gap: 6px; font-size: 0.78rem; color: var(--text-muted);"><span id="sw_bg2" style="width: 22px; height: 22px; border-radius: 6px; border: 1px solid var(--glass-border); display: inline-block;"></span> Section BG</div>
                            <div style="display: flex; align-items: center; gap: 6px; font-size: 0.78rem; color: var(--text-muted);"><span id="sw_card" style="width: 22px; height: 22px; border-radius: 6px; border: 1px solid var(--glass-border); display: inline-block;"></span> Card</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 1: Custom Button & Accent Colors -->
            <div class="admin-accordion <?php echo $autoTheme ? '' : 'open'; ?>">
                <button type="button" class="admin-accordion-header">
                    <span class="acc-title"><i class="fas fa-mouse-pointer"></i> Custom Button & Accent Colors (Optional)</span>
                    <i class="fas fa-chevron-down acc-arrow"></i>
                </button>
                <div class="admin-accordion-body">
                    <?php
                    renderColorPickerRow('secondary_accent_color', 'Secondary Accent Color', 'Gradient secondary color for headings & accents', $vSecondaryAccent);
                    renderColorPickerRow('button_bg_color', 'Button Color (Start)', 'Main CTA button background color', $vBtnBg);
                    renderColorPickerRow('button_bg_end_color', 'Button Gradient (End)', 'Second color for button gradient (keep same for solid)', $vBtnBgEnd);
                    renderColorPickerRow('button_text_color', 'Button Text Color', 'Text color inside primary buttons', $vBtnText);
                    ?>
                </div>
            </div>

            <!-- Section 2: Custom Background & Surface Colors -->
            <div class="admin-accordion">
                <button type="button" class="admin-accordion-header">
                    <span class="acc-title"><i class="fas fa-fill-drip"></i> Custom Background & Card Colors (Optional)</span>
                    <i class="fas fa-chevron-down acc-arrow"></i>
                </button>
                <div class="admin-accordion-body">
                    <?php
                    renderColorPickerRow('bg_primary_color', 'Main Page Background', 'Overall website body background color', $vBgPrimary);
                    renderColorPickerRow('bg_secondary_color', 'Secondary Section Background', 'Alternating sections & footer background', $vBgSecondary);
                    renderColorPickerRow('card_bg_color', 'Card & Box Background', 'Service cards, pricing cards, and dropdown background', $vCardBg);
                    ?>
                </div>
            </div>

            <!-- Section 3: Text Colors -->
            <div class="admin-accordion">
                <button type="button" class="admin-accordion-header">
                    <span class="acc-title"><i class="fas fa-font"></i> Text & Typography Colors</span>
                    <i class="fas fa-chevron-down acc-arrow"></i>
                </button>
                <div class="admin-accordion-body">
                    <?php
                    renderColorPickerRow('text_main_color', 'Main Heading & Text Color', 'Primary titles and body text', $vTextMain);
                    renderColorPickerRow('text_muted_color', 'Muted / Subtitle Text Color', 'Descriptions, captions, and secondary labels', $vTextMuted);
                    ?>
                </div>
            </div>

            <button type="submit" name="update_appearance" class="btn" style="width: 100%; padding: 14px; font-size: 1rem;">
                <i class="fas fa-save"></i> Save All Website Colors
            </button>
        </form>

        <!-- Live Preview Box -->
        <div style="background: var(--bg-secondary); padding: 24px; border-radius: 16px; border: 1px solid var(--glass-border); position: sticky; top: 30px;">
            <h3 style="margin-bottom: 16px; font-size: 1.05rem; color: var(--accent);"><i class="fas fa-eye"></i> Live Website Color Preview</h3>
            <div id="live_preview_bg" style="background: <?php echo htmlspecialchars($vBgPrimary); ?>; padding: 24px; border-radius: 14px; border: 1px solid rgba(148,163,184,0.2);">
                <div id="live_preview_card" style="background: <?php echo htmlspecialchars($vCardBg); ?>; padding: 20px; border-radius: 14px; border: 1px solid rgba(148,163,184,0.18);">
                    <div id="live_preview_title" style="font-size: 1.25rem; font-weight: 800; color: <?php echo htmlspecialchars($vTextMain); ?>; margin-bottom: 8px;">
                        Build Your <span id="live_preview_accent" style="color: <?php echo htmlspecialchars($vPrimaryAccent); ?>;">Digital Brand</span>
                    </div>
                    <p id="live_preview_muted" style="font-size: 0.88rem; color: <?php echo htmlspecialchars($vTextMuted); ?>; margin-bottom: 16px;">
                        Preview how your headings, text, cards, and buttons will look on the live website.
                    </p>
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <span id="live_preview_btn" style="display: inline-block; padding: 9px 18px; border-radius: 10px; font-weight: 600; font-size: 0.85rem; background: linear-gradient(135deg, <?php echo htmlspecialchars($vBtnBg); ?>, <?php echo htmlspecialchars($vBtnBgEnd); ?>); color: <?php echo htmlspecialchars($vBtnText); ?>;">
                            Primary Button
                        </span>
                        <span id="live_preview_outline" style="display: inline-block; padding: 8px 16px; border-radius: 10px; font-weight: 600; font-size: 0.85rem; border: 1.5px solid <?php echo htmlspecialchars($vPrimaryAccent); ?>; color: <?php echo htmlspecialchars($vPrimaryAccent); ?>;">
                            Outline Button
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Saved Color Combination History -->
    <div class="admin-accordion open" style="margin-top: 28px;">
        <button type="button" class="admin-accordion-header">
            <span class="acc-title"><i class="fas fa-history"></i> Saved Color Combination History (1-Click Reuse)</span>
            <i class="fas fa-chevron-down acc-arrow"></i>
        </button>
        <div class="admin-accordion-body">
            <?php
            $histRes = $conn->query("SELECT * FROM theme_color_history ORDER BY id DESC LIMIT 20");
            if ($histRes && $histRes->num_rows > 0):
            ?>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(290px, 1fr)); gap: 14px;">
                    <?php while ($h = $histRes->fetch_assoc()): ?>
                        <div style="background: rgba(var(--accent-rgb), 0.04); border: 1px solid var(--glass-border); border-radius: 12px; padding: 14px; display: flex; flex-direction: column; gap: 10px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px;">
                                <strong style="font-size: 0.9rem; color: var(--text-main);"><?php echo htmlspecialchars($h['palette_name']); ?></strong>
                                <span style="font-size: 0.72rem; color: var(--text-muted);"><?php echo date('M d, h:i A', strtotime($h['created_at'])); ?></span>
                            </div>
                            <div style="display: flex; gap: 6px; align-items: center;">
                                <span title="Primary: <?php echo htmlspecialchars($h['primary_accent']); ?>" style="width: 24px; height: 24px; border-radius: 6px; background: <?php echo htmlspecialchars($h['primary_accent']); ?>; border: 1px solid rgba(148,163,184,0.3);"></span>
                                <span title="Secondary: <?php echo htmlspecialchars($h['secondary_accent']); ?>" style="width: 24px; height: 24px; border-radius: 6px; background: <?php echo htmlspecialchars($h['secondary_accent']); ?>; border: 1px solid rgba(148,163,184,0.3);"></span>
                                <span title="Button: <?php echo htmlspecialchars($h['button_bg']); ?>" style="width: 24px; height: 24px; border-radius: 6px; background: linear-gradient(135deg, <?php echo htmlspecialchars($h['button_bg']); ?>, <?php echo htmlspecialchars($h['button_bg_end']); ?>); border: 1px solid rgba(148,163,184,0.3);"></span>
                                <span title="Page BG: <?php echo htmlspecialchars($h['bg_primary']); ?>" style="width: 24px; height: 24px; border-radius: 6px; background: <?php echo htmlspecialchars($h['bg_primary']); ?>; border: 1px solid rgba(148,163,184,0.3);"></span>
                                <span title="Section BG: <?php echo htmlspecialchars($h['bg_secondary']); ?>" style="width: 24px; height: 24px; border-radius: 6px; background: <?php echo htmlspecialchars($h['bg_secondary']); ?>; border: 1px solid rgba(148,163,184,0.3);"></span>
                                <span title="Card BG: <?php echo htmlspecialchars($h['card_bg']); ?>" style="width: 24px; height: 24px; border-radius: 6px; background: <?php echo htmlspecialchars($h['card_bg']); ?>; border: 1px solid rgba(148,163,184,0.3);"></span>
                            </div>
                            <div style="display: flex; gap: 8px; margin-top: 2px;">
                                <a href="appearance.php?apply_history=<?php echo (int)$h['id']; ?>" class="btn" style="flex: 1; padding: 7px 10px; font-size: 0.8rem; text-align: center;">
                                    <i class="fas fa-check"></i> Apply This
                                </a>
                                <a href="appearance.php?delete_history=<?php echo (int)$h['id']; ?>" class="btn btn-outline" style="padding: 7px 10px; font-size: 0.8rem; border-color: rgba(239,68,68,0.4); color: #ef4444;" onclick="return confirm('Remove this color combination from history?');">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p style="color: var(--text-muted); margin: 0;">No color combinations saved in history yet. Save any theme color above and it will automatically appear here for 1-click reuse.</p>
            <?php endif; ?>
        </div>
    </div>
</main>
</div>

<script>
function syncColorInput(name, val) {
    document.getElementById('hex_' + name).value = val;
    updateLivePreview();
}
function syncColorPicker(name, val) {
    if (/^#[0-9A-Fa-f]{6}$/.test(val)) {
        document.getElementById('picker_' + name).value = val;
        updateLivePreview();
    }
}
function setColorVal(name, val) {
    document.getElementById('picker_' + name).value = val;
    document.getElementById('hex_' + name).value = val;
}
function applyPreset(pAcc, sAcc, bBg, bEnd, bTxt, mode, bg1, bg2, card, txt1, txt2) {
    setColorVal('primary_accent_color', pAcc);
    setColorVal('secondary_accent_color', sAcc);
    setColorVal('button_bg_color', bBg);
    setColorVal('button_bg_end_color', bEnd);
    setColorVal('button_text_color', bTxt);
    document.getElementById('site_layout_mode_sel').value = mode;
    setColorVal('bg_primary_color', bg1);
    setColorVal('bg_secondary_color', bg2);
    setColorVal('card_bg_color', card);
    setColorVal('text_main_color', txt1);
    setColorVal('text_muted_color', txt2);
    updateLivePreview();
}
function rgbToHsl(r, g, b) {
    r /= 255; g /= 255; b /= 255;
    const max = Math.max(r, g, b), min = Math.min(r, g, b);
    let h = 0, s = 0, l = (max + min) / 2;
    if (max !== min) {
        const d = max - min;
        s = l > 0.5 ? d / (2 - max - min) : d / (max + min);
        if (max === r) h = (g - b) / d + (g < b ? 6 : 0);
        else if (max === g) h = (b - r) / d + 2;
        else h = (r - g) / d + 4;
        h /= 6;
    }
    return [Math.round(h * 360), Math.round(s * 100), Math.round(l * 100)];
}

function updateLivePreview() {
    const pAcc = document.getElementById('hex_primary_accent_color').value;
    const isAuto = document.getElementById('auto_theme_cb').checked;
    const isLight = document.getElementById('site_layout_mode_sel').value === 'light';

    let bBg, bEnd, bTxt, bg1, bg2, card, txt1, txt2;
    if (isAuto && /^#[0-9A-Fa-f]{6}$/.test(pAcc)) {
        const r = parseInt(pAcc.slice(1, 3), 16);
        const g = parseInt(pAcc.slice(3, 5), 16);
        const b = parseInt(pAcc.slice(5, 7), 16);
        const yiq = ((r * 299) + (g * 587) + (b * 114)) / 1000;
        const [hue, sat, lig] = rgbToHsl(r, g, b);
        const secHue = ((hue - 34) + 360) % 360;
        const secSat = Math.max(68, Math.min(92, sat));
        const secLig = Math.max(48, Math.min(58, lig));
        bBg = pAcc;
        bEnd = `hsl(${secHue}, ${secSat}%, ${secLig}%)`;
        bTxt = yiq >= 165 ? '#0f172a' : '#ffffff';
        bg1  = isLight ? `hsl(${hue}, 30%, 98%)` : `hsl(${hue}, 38%, 6%)`;
        bg2  = isLight ? `hsl(${hue}, 32%, 94%)` : `hsl(${hue}, 34%, 11%)`;
        card = isLight ? '#ffffff' : `hsl(${hue}, 30%, 14%)`;
        txt1 = isLight ? `hsl(${hue}, 26%, 10%)` : `hsl(${hue}, 20%, 98%)`;
        txt2 = isLight ? `hsl(${hue}, 14%, 38%)` : `hsl(${hue}, 16%, 65%)`;
    } else {
        bBg  = document.getElementById('hex_button_bg_color').value;
        bEnd = document.getElementById('hex_button_bg_end_color').value;
        bTxt = document.getElementById('hex_button_text_color').value;
        bg1  = document.getElementById('hex_bg_primary_color').value;
        bg2  = document.getElementById('hex_bg_secondary_color').value;
        card = document.getElementById('hex_card_bg_color').value;
        txt1 = document.getElementById('hex_text_main_color').value;
        txt2 = document.getElementById('hex_text_muted_color').value;
    }

    document.getElementById('sw_primary').style.background = pAcc;
    document.getElementById('sw_secondary').style.background = bEnd;
    document.getElementById('sw_bg1').style.background = bg1;
    document.getElementById('sw_bg2').style.background = bg2;
    document.getElementById('sw_card').style.background = card;

    document.getElementById('live_preview_bg').style.background = bg1;
    document.getElementById('live_preview_card').style.background = card;
    document.getElementById('live_preview_title').style.color = txt1;
    document.getElementById('live_preview_accent').style.color = pAcc;
    document.getElementById('live_preview_muted').style.color = txt2;
    const btn = document.getElementById('live_preview_btn');
    btn.style.background = `linear-gradient(135deg, ${bBg}, ${bEnd})`;
    btn.style.color = bTxt;
    const out = document.getElementById('live_preview_outline');
    out.style.borderColor = pAcc;
    out.style.color = pAcc;
}
document.addEventListener('DOMContentLoaded', updateLivePreview);
</script>
</body>
</html>
