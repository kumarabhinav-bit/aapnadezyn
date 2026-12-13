<?php
// Start processing logic before any HTML output
require_once '../config/db.php';
require_once __DIR__ . '/includes/service_helpers.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$service = $conn->query("SELECT * FROM services WHERE id = $id")->fetch_assoc();

if (!$service) {
    header('Location: services.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_service'])) {
    ensureServiceSchema($conn);

    $title = $conn->real_escape_string($_POST['title']);
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
    $short = $conn->real_escape_string($_POST['short_description']);
    $full = $conn->real_escape_string($_POST['full_description']);
    $price = $conn->real_escape_string($_POST['price']);
    $icon = !empty($_POST['icon']) ? $conn->real_escape_string(trim($_POST['icon'])) : '';

    $image = $service['image'] ?? '';
    if (isset($_POST['image_url']) && trim($_POST['image_url']) !== '') {
        $image = trim($conn->real_escape_string($_POST['image_url']));
    }
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $uploaded = uploadServiceSingleImage($_FILES['image'], 'srv', $error);
        if ($uploaded !== '') $image = $uploaded;
    } else {
        $image = $conn->real_escape_string($image);
    }

    if (!isset($error)) {
        $banner_image = $service['banner_image'] ?? '';
        if (isset($_POST['banner_image_url']) && trim($_POST['banner_image_url']) !== '') {
            $banner_image = trim($conn->real_escape_string($_POST['banner_image_url']));
        }
        if (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] == 0) {
            $uploadedBnr = uploadServiceSingleImage($_FILES['banner_image'], 'srv_banner', $error);
            if ($uploadedBnr !== '') $banner_image = $uploadedBnr;
        } else {
            $banner_image = $conn->real_escape_string($banner_image);
        }
    }

    $extData = buildServiceExtendedData($conn, $error, $service);

    if (!isset($error)) {
        $sql = "UPDATE services SET
                    title='$title',
                    slug='$slug',
                    short_description='$short',
                    full_description='$full',
                    price='$price',
                    icon='$icon',
                    image='$image',
                    banner_image='$banner_image',
                    welcome_message='{$extData['welcome_message']}',
                    demo_examples='{$extData['demo_examples']}',
                    workflow_steps='{$extData['workflow_steps']}',
                    pricing_plans='{$extData['pricing_plans']}',
                    approach_title='{$extData['approach_title']}',
                    approach_message='{$extData['approach_message']}'
                WHERE id=$id";
        if ($conn->query($sql) === TRUE) {
            header("Location: services.php?msg=" . urlencode("Service updated successfully"));
            exit();
        } else {
            $error = "Error updating service: " . $conn->error;
        }
    }
}

// Now include header and sidebar
include 'includes/header.php';
include 'includes/sidebar.php';
?>

<main class="main-content">
    <div class="admin-header">
        <h2>Edit <span style="color: var(--accent);">Service</span></h2>
        <a href="services.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back to Services</a>
    </div>

    <div
        style="background: var(--bg-secondary); padding: 30px; border-radius: 16px; border: 1px solid var(--glass-border); max-width: 800px;">
        <?php if (isset($error))
            echo '<div style="background: #ef4444; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">' . $error . '</div>'; ?>

        <form action="service-edit.php?id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Service Title</label>
                <input type="text" name="title" value="<?php echo htmlspecialchars($service['title']); ?>" required
                    style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Service Card Image</label>
                <?php
                $hasImg = !empty($service['image']);
                $preview_src = $hasImg ? ((strpos($service['image'], 'http') === 0) ? $service['image'] : '../' . $service['image']) : '';
                ?>
                <div id="preview_wrap_image" style="display: <?php echo $hasImg ? 'block' : 'none'; ?>; margin-bottom: 10px;">
                    <img id="preview_img_image" src="<?php echo htmlspecialchars($preview_src); ?>" alt="Current Service Card Image"
                        style="max-height: 140px; border-radius: 10px; border: 1px solid var(--glass-border); object-fit: cover;">
                </div>
                <input type="file" name="image" accept="image/*" onchange="previewSelectedImage(this, 'preview_img_image', 'preview_wrap_image')"
                    style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px; margin-bottom: 0.5rem;">
                <input type="text" name="image_url" value="<?php echo htmlspecialchars($service['image'] ?? ''); ?>"
                    placeholder="Or paste card image URL (optional)" oninput="previewUrlImage(this.value, 'preview_img_image', 'preview_wrap_image')"
                    style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Service Banner Image (For Service Detail Page)</label>
                <?php
                $hasBnr = !empty($service['banner_image']);
                $banner_preview_src = $hasBnr ? ((strpos($service['banner_image'], 'http') === 0) ? $service['banner_image'] : '../' . $service['banner_image']) : '';
                ?>
                <div id="preview_wrap_banner" style="display: <?php echo $hasBnr ? 'block' : 'none'; ?>; margin-bottom: 10px;">
                    <img id="preview_img_banner" src="<?php echo htmlspecialchars($banner_preview_src); ?>" alt="Current Service Banner Image"
                        style="max-height: 140px; border-radius: 10px; border: 1px solid var(--glass-border); object-fit: cover;">
                </div>
                <input type="file" name="banner_image" accept="image/*" onchange="previewSelectedImage(this, 'preview_img_banner', 'preview_wrap_banner')"
                    style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px; margin-bottom: 0.5rem;">
                <input type="text" name="banner_image_url"
                    value="<?php echo htmlspecialchars($service['banner_image'] ?? ''); ?>"
                    placeholder="Or paste banner image URL (optional)" oninput="previewUrlImage(this.value, 'preview_img_banner', 'preview_wrap_banner')"
                    style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">FontAwesome Icon Class
                    (e.g. fas fa-laptop-code, fas fa-mobile-alt, fas fa-palette, fas fa-chart-line)</label>
                <input type="text" name="icon" value="<?php echo htmlspecialchars($service['icon'] ?? ''); ?>"
                    placeholder="fas fa-laptop-code (leave empty to auto-detect)"
                    style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Starting Price</label>
                <input type="text" name="price" value="<?php echo htmlspecialchars($service['price']); ?>" required
                    style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Short
                    Description</label>
                <textarea name="short_description" required rows="3"
                    style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;"><?php echo htmlspecialchars($service['short_description']); ?></textarea>
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-muted);">Full Description</label>
                <textarea name="full_description" id="editor" rows="10"
                    style="width: 100%; padding: 10px; background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-main); border-radius: 8px;"><?php echo htmlspecialchars($service['full_description']); ?></textarea>
            </div>
            <?php renderServiceExtendedFormFields($service); ?>
            <button type="submit" name="update_service" class="btn">Update Service</button>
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