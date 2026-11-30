<?php
/**
 * register.php — Handles the visitor registration and photo upload form submission.
 * Receives POST data from index.php, validates everything, saves to DB and disk.
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

start_session_safe();

// ── 1. Only accept POST requests ─────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /visitor-slideshow/index.php');
    exit;
}

// ── 2. Verify CSRF token ──────────────────────────────────────
if (!csrf_verify($_POST['csrf_token'] ?? '')) {
    set_flash('error', 'Security check failed. Please try submitting again.');
    header('Location: /visitor-slideshow/index.php');
    exit;
}

// ── 3. Validate visitor name ──────────────────────────────────
$name = clean($_POST['visitor_name'] ?? '');

if ($name === '') {
    set_flash('error', 'Please enter your name.');
    header('Location: /visitor-slideshow/index.php');
    exit;
}

if (mb_strlen($name) > 100) {
    set_flash('error', 'Name must be 100 characters or fewer.');
    header('Location: /visitor-slideshow/index.php');
    exit;
}

// ── 4. Validate consent ───────────────────────────────────────
$consent = isset($_POST['consent']) && $_POST['consent'] === '1' ? 1 : 0;

if ($consent !== 1) {
    set_flash('error', 'You must give consent to display your photo publicly.');
    header('Location: /visitor-slideshow/index.php');
    exit;
}

// ── 5. Validate uploaded file ─────────────────────────────────
if (empty($_FILES['photo']) || $_FILES['photo']['error'] === UPLOAD_ERR_NO_FILE) {
    set_flash('error', 'Please choose a photo to upload.');
    header('Location: /visitor-slideshow/index.php');
    exit;
}

$validation = validate_upload($_FILES['photo']);

if (!$validation['ok']) {
    set_flash('error', $validation['error']);
    header('Location: /visitor-slideshow/index.php');
    exit;
}

$ext          = $validation['ext'];
$originalName = clean(basename($_FILES['photo']['name']));
$newFilename  = generate_filename($ext);
$destination  = UPLOAD_DIR . $newFilename;

// ── 6. Save to database (transaction) ────────────────────────
try {
    $pdo->beginTransaction();

    // Find existing visitor or create a new one
    $visitorId = find_or_create_visitor($pdo, $name);

    // Insert the photo record
    $stmt = $pdo->prepare('
        INSERT INTO photos (visitor_id, filename, original_name, consent_given, is_approved)
        VALUES (?, ?, ?, ?, 0)
    ');
    // is_approved = 0 means admin must approve before it shows in slideshow
    $stmt->execute([$visitorId, $newFilename, $originalName, $consent]);

    // ── 7. Move file to disk ──────────────────────────────────
    if (!move_uploaded_file($_FILES['photo']['tmp_name'], $destination)) {
        // If the file move fails, roll back the DB insert
        $pdo->rollBack();
        set_flash('error', 'Failed to save your photo. Please try again.');
        header('Location: /visitor-slideshow/index.php');
        exit;
    }

    $pdo->commit();

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    set_flash('error', 'A database error occurred. Please try again.');
    header('Location: /visitor-slideshow/index.php');
    exit;
}

// ── 8. Success! ───────────────────────────────────────────────
set_flash('success', "Thank you, <strong>" . clean($name) . "</strong>! Your photo has been uploaded and will appear on the slideshow once approved.");
header('Location: /visitor-slideshow/index.php');
exit;