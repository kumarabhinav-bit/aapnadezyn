<?php
// Start processing logic before any HTML output
require_once '../config/db.php';
require_once __DIR__ . '/includes/service_helpers.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_service'])) {
    ensureServiceSchema($conn);

    $title = $conn->real_escape_string($_POST['title']);
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
    $short = $conn->real_escape_string($_POST['short_description']);
    $full = $conn->real_escape_string($_POST['full_description']);
    $price = $conn->real_escape_string($_POST['price']);
    $icon = !empty($_POST['icon']) ? $conn->real_escape_string(trim($_POST['icon'])) : '';

    $image = !empty($_POST['image_url']) ? trim($conn->real_escape_string($_POST['image_url'])) : '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $uploaded = uploadServiceSingleImage($_FILES['image'], 'srv', $error);
        if ($uploaded !== '') $image = $uploaded;
    }

    if (!isset($error)) {
        $sql = "INSERT INTO services (title, slug, short_description, full_description, price, icon, image) VALUES ('$title', '$slug', '$short', '$full', '$price', '$icon', '$image')";
        $banner_image = !empty($_POST['banner_image_url']) ? trim($conn->real_escape_string($_POST['banner_image_url'])) : '';
        if (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] == 0) {
            $uploadedBnr = uploadServiceSingleImage($_FILES['banner_image'], 'srv_banner', $error);
            if ($uploadedBnr !== '') $banner_image = $uploadedBnr;
        }
    }

    $extData = buildServiceExtendedData($conn, $error);

    if (!isset($error)) {
        $sql = "INSERT INTO services (title, slug, short_description, full_description, price, icon, image, banner_image, welcome_message, demo_examples, workflow_steps, pricing_plans, approach_title, approach_message)
                VALUES ('$title', '$slug', '$short', '$full', '$price', '$icon', '$image', '$banner_image', '{$extData['welcome_message']}', '{$extData['demo_examples']}', '{$extData['workflow_steps']}', '{$extData['pricing_plans']}', '{$extData['approach_title']}', '{$extData['approach_message']}')";
        if ($conn->query($sql) === TRUE) {
            header("Location: services.php?msg=" . urlencode("Service added successfully"));
            exit();
        } else {
            $error = "Error adding service: " . $conn->error;
        }
    }
}

// Now include header and sidebar
include 'includes/header.php';
include 'includes/sidebar.php';
?>

<main class="main-content">
    <div class="admin-header">
        <h2>Add <span style="color: var(--accent);">Service</span></h2>
        <a href="services.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back to Services</a>
    </div>

    <div
        style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border); max-width: 800px;">
        <?php if (isset($error))
            echo '<div style="background: #ef4444; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">' . $error . '</div>'; ?>

        <form action="service-add.php" method="POST" enctype="multipart/form-data">
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Service Title</label>
                <input type="text" name="title" required
                    style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Service Card Image (Upload Image)</label>
                <div id="preview_wrap_image" style="display: none; margin-bottom: 10px;">
                    <img id="preview_img_image" src="" alt="Card Image Preview" style="max-height: 140px; border-radius: 10px; border: 1px solid var(--glass-border); object-fit: cover;">
                </div>
                <input type="file" name="image" accept="image/*" onchange="previewSelectedImage(this, 'preview_img_image', 'preview_wrap_image')"
                    style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px; margin-bottom: 0.5rem;">
                <input type="text" name="image_url" placeholder="Or paste card image URL (optional)" oninput="previewUrlImage(this.value, 'preview_img_image', 'preview_wrap_image')"
                    style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Service Banner Image (For Service Detail Page)</label>
                <div id="preview_wrap_banner" style="display: none; margin-bottom: 10px;">
                    <img id="preview_img_banner" src="" alt="Banner Image Preview" style="max-height: 140px; border-radius: 10px; border: 1px solid var(--glass-border); object-fit: cover;">
                </div>
                <input type="file" name="banner_image" accept="image/*" onchange="previewSelectedImage(this, 'preview_img_banner', 'preview_wrap_banner')"
                    style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px; margin-bottom: 0.5rem;">
                <input type="text" name="banner_image_url" placeholder="Or paste banner image URL (optional)" oninput="previewUrlImage(this.value, 'preview_img_banner', 'preview_wrap_banner')"
                    style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">FontAwesome Icon Class
                    (e.g. fas fa-laptop-code, fas fa-mobile-alt, fas fa-palette, fas fa-chart-line)</label>
                <input type="text" name="icon" placeholder="fas fa-laptop-code (leave empty to auto-detect)"
                    style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Starting Price (e.g.
                    ₹4,999 or Custom Quote)</label>
                <input type="text" name="price" required
                    style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Short Description (For
                    cards)</label>
                <textarea name="short_description" required rows="3"
                    style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;"></textarea>
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Full Description (HTML
                    allowed)</label>
                <textarea name="full_description" id="editor" rows="10"
                    style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;"></textarea>
            </div>
            <?php renderServiceExtendedFormFields(null); ?>
            <button type="submit" name="add_service" class="btn">Save Service</button>
        </form>
    </div>
</main>
</div>

<script>
function previewSelectedImage(input, imgId, wrapId) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById(imgId).src = e.target.result;
            document.getElementById(wrapId).style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
function previewUrlImage(val, imgId, wrapId) {
    const trimmed = val.trim();
    if (trimmed) {
        document.getElementById(imgId).src = trimmed;
        document.getElementById(wrapId).style.display = 'block';
    } else {
        document.getElementById(wrapId).style.display = 'none';
    }
}
</script>
<!-- Load TinyMCE for a full Microsoft Word-like editing experience -->
<script src="https://cdn.jsdelivr.net/npm/tinymce@6.8.2/tinymce.min.js"></script>
<script>
    tinymce.init({
        selector: '#editor',
        plugins: 'anchor autolink charmap codesample emoticons link lists searchreplace table wordcount',
        toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | align lineheight | forecolor backcolor | numlist bullist indent outdent | table charmap emoticons | removeformat',
        height: 450,
        menubar: true, // File, Edit, View, Insert, Format, Tools, Table
        branding: false,
        promotion: false,
        setup: function (editor) {
            editor.on('change', function () {
                tinymce.triggerSave();
            });
        }
    });
</script>
</body>

</html>