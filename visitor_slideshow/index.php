<?php
session_start();

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Get flash message if any
$flash = null;
if (!empty($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitor Photo — Welcome</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=DM+Serif+Display&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="page-wrapper">

    <!-- Left decorative panel -->
    <div class="panel-left" aria-hidden="true">
        <div class="panel-overlay"></div>
        <div class="panel-text">
            <span class="panel-eyebrow">Welcome</span>
            <h1 class="panel-heading">Every face<br>tells a story.</h1>
            <p class="panel-sub">Upload your photo and become part of today's slideshow.</p>
        </div>
    </div>

    <!-- Right form panel -->
    <div class="panel-right">
        <div class="form-card">

            <div class="form-header">
                <div class="logo-mark">📸</div>
                <h2>Add Your Photo</h2>
                <p>Your photo will appear on the public display after it is approved.</p>
            </div>

            <!-- Flash message -->
            <?php if ($flash): ?>
            <div class="alert alert--<?php echo $flash['type']; ?>">
                <?php echo $flash['message']; ?>
            </div>
            <?php endif; ?>

            <!-- Upload Form -->
            <form
                id="uploadForm"
                action="upload.php"
                method="POST"
                enctype="multipart/form-data"
                novalidate
            >
                <!-- CSRF token -->
                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?php echo $_SESSION['csrf_token']; ?>"
                >

                <!-- Max file size hint for PHP -->
                <input
                    type="hidden"
                    name="MAX_FILE_SIZE"
                    value="5242880"
                >

                <!-- Visitor Name -->
                <div class="field-group">
                    <label for="visitor_name">
                        Your Name <span class="required">*</span>
                    </label>
                    <input
                        type="text"
                        id="visitor_name"
                        name="visitor_name"
                        placeholder="e.g. Priya Sharma"
                        maxlength="100"
                        autocomplete="name"
                        required
                    >
                    <span class="field-hint">
                        Returning visitor? Use the same name to link your photos together.
                    </span>
                </div>

                <!-- Photo Upload -->
                <div class="field-group">
                    <label>Your Photo <span class="required">*</span></label>
                    <div class="upload-zone" id="uploadZone">
                        <input
                            type="file"
                            id="photo"
                            name="photo"
                            accept=".jpg,.jpeg,.png,.webp"
                            required
                        >
                        <div class="upload-zone__inner" id="uploadPlaceholder">
                            <div class="upload-icon">🖼️</div>
                            <p class="upload-label">Click or drag a photo here</p>
                            <p class="upload-hint">JPG, PNG or WEBP &middot; Max 5 MB</p>
                        </div>
                        <div class="upload-preview" id="previewWrap" style="display:none;">
                            <img id="previewImg" src="" alt="Preview">
                            <button type="button" class="preview-remove" id="removePhoto">
                                &#x2715; Remove
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Consent Checkbox -->
                <div class="field-group field-group--consent">
                    <label class="consent-label">
                        <input
                            type="checkbox"
                            name="consent"
                            id="consent"
                            value="1"
                            required
                        >
                        <span class="consent-box"></span>
                        <span class="consent-text">
                            I agree to have my photo displayed publicly on the event slideshow screen.
                        </span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-submit" id="submitBtn">
                    <span class="btn-text">Upload My Photo</span>
                    <span class="btn-spinner" style="display:none;">
                        Uploading&hellip;
                    </span>
                </button>

            </form>

        </div><!-- /form-card -->

        <footer class="form-footer">
            <a href="slideshow.php" target="_blank">View Live Slideshow &rarr;</a>
        </footer>

    </div><!-- /panel-right -->

</div><!-- /page-wrapper -->

<script src="assets/js/upload.js"></script>

</body>
</html>