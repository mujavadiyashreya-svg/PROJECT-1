<?php
/**
 * upload.php
 * Handles visitor photo upload form submission.
 * Photos are automatically approved and appear in slideshow immediately.
 * Save at: visitor_slideshow/upload.php
 */

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// ── Load database connection ──────────────────────────────────
require_once __DIR__ . '/config/db.php';

// ── Only allow POST requests ──────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// ── Validate visitor name ─────────────────────────────────────
$name = trim($_POST['visitor_name'] ?? '');
$name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');

if ($name === '') {
    $_SESSION['flash'] = [
        'type'    => 'error',
        'message' => 'Please enter your name.'
    ];
    header('Location: index.php');
    exit;
}

if (mb_strlen($name) > 100) {
    $_SESSION['flash'] = [
        'type'    => 'error',
        'message' => 'Name must be 100 characters or fewer.'
    ];
    header('Location: index.php');
    exit;
}

// ── Validate consent ──────────────────────────────────────────
if (!isset($_POST['consent']) || $_POST['consent'] !== '1') {
    $_SESSION['flash'] = [
        'type'    => 'error',
        'message' => 'You must agree to display your photo publicly.'
    ];
    header('Location: index.php');
    exit;
}

// ── Check a file was uploaded ─────────────────────────────────
if (!isset($_FILES['photo']) || $_FILES['photo']['error'] === UPLOAD_ERR_NO_FILE) {
    $_SESSION['flash'] = [
        'type'    => 'error',
        'message' => 'Please choose a photo to upload.'
    ];
    header('Location: index.php');
    exit;
}

// ── Check for PHP upload errors ───────────────────────────────
if ($_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
    $uploadErrors = [
        UPLOAD_ERR_INI_SIZE   => 'File exceeds the server size limit.',
        UPLOAD_ERR_FORM_SIZE  => 'File exceeds the form size limit.',
        UPLOAD_ERR_PARTIAL    => 'File was only partially uploaded.',
        UPLOAD_ERR_NO_TMP_DIR => 'Server temporary folder is missing.',
        UPLOAD_ERR_CANT_WRITE => 'Server failed to write the file.',
    ];
    $errCode = $_FILES['photo']['error'];
    $errMsg  = $uploadErrors[$errCode] ?? 'Unknown upload error.';
    $_SESSION['flash'] = [
        'type'    => 'error',
        'message' => $errMsg
    ];
    header('Location: index.php');
    exit;
}

// ── Check file size (max 5 MB) ────────────────────────────────
if ($_FILES['photo']['size'] > 5 * 1024 * 1024) {
    $_SESSION['flash'] = [
        'type'    => 'error',
        'message' => 'File is too large. Maximum size is 5 MB.'
    ];
    header('Location: index.php');
    exit;
}

// ── Check file extension ──────────────────────────────────────
$allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
$ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

if (!in_array($ext, $allowedExtensions, true)) {
    $_SESSION['flash'] = [
        'type'    => 'error',
        'message' => 'Invalid file type. Please upload a JPG, PNG or WEBP image.'
    ];
    header('Location: index.php');
    exit;
}

// ── Check real MIME type ──────────────────────────────────────
$allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
$finfo        = finfo_open(FILEINFO_MIME_TYPE);
$mimeType     = finfo_file($finfo, $_FILES['photo']['tmp_name']);
finfo_close($finfo);

if (!in_array($mimeType, $allowedMimes, true)) {
    $_SESSION['flash'] = [
        'type'    => 'error',
        'message' => 'File content does not match its extension.'
    ];
    header('Location: index.php');
    exit;
}

// ── Generate safe unique filename ─────────────────────────────
$newFilename = time() . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
$uploadDir   = __DIR__ . '/uploads/';
$destination = $uploadDir . $newFilename;

// ── Create uploads/ folder if it does not exist ───────────────
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// ── Check uploads/ folder is writable ────────────────────────
if (!is_writable($uploadDir)) {
    $_SESSION['flash'] = [
        'type'    => 'error',
        'message' => 'Upload folder is not writable. Please contact the administrator.'
    ];
    header('Location: index.php');
    exit;
}

// ── Save to database and move file to disk ────────────────────
try {
    $pdo->beginTransaction();

    // Check if visitor already exists (returning visitor)
    $stmt = $pdo->prepare('SELECT id FROM visitors WHERE name = ? LIMIT 1');
    $stmt->execute([$name]);
    $existingVisitor = $stmt->fetch();

    if ($existingVisitor) {
        // Returning visitor — reuse existing record
        $visitorId = (int) $existingVisitor['id'];
    } else {
        // New visitor — create a new record
        $stmt = $pdo->prepare('INSERT INTO visitors (name) VALUES (?)');
        $stmt->execute([$name]);
        $visitorId = (int) $pdo->lastInsertId();
    }

    // Save original filename for reference
    $originalName = htmlspecialchars(
        basename($_FILES['photo']['name']),
        ENT_QUOTES,
        'UTF-8'
    );

    // Insert photo record
    // is_approved = 1 means photo appears in slideshow IMMEDIATELY
    // consent_given = 1 means visitor agreed to public display
    $stmt = $pdo->prepare('
        INSERT INTO photos
            (visitor_id, filename, original_name, consent_given, is_approved)
        VALUES
            (?, ?, ?, 1, 1)
    ');
    $stmt->execute([$visitorId, $newFilename, $originalName]);

    // Move file from PHP temp folder to uploads/ folder
    if (!move_uploaded_file($_FILES['photo']['tmp_name'], $destination)) {
        $pdo->rollBack();
        $_SESSION['flash'] = [
            'type'    => 'error',
            'message' => 'Failed to save photo to disk. Please check uploads folder permissions.'
        ];
        header('Location: index.php');
        exit;
    }

    // Everything worked — commit to database
    $pdo->commit();

    // Success message shown on index.php
    $_SESSION['flash'] = [
        'type'    => 'success',
        'message' => 'Thank you, <strong>' . $name . '</strong>! Your photo has been uploaded and is now live in the slideshow!'
    ];
    header('Location: index.php');
    exit;

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $_SESSION['flash'] = [
        'type'    => 'error',
        'message' => 'Database error: ' . $e->getMessage()
    ];
    header('Location: index.php');
    exit;
}