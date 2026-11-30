<?php
/**
 * functions.php — Shared helper functions used across the app
 */

// ── Upload configuration ──────────────────────────────────────
define('UPLOAD_DIR',      __DIR__ . '/../uploads/');
define('UPLOAD_MAX_MB',   5);
define('UPLOAD_MAX_BYTES', UPLOAD_MAX_MB * 1024 * 1024);

// Allowed file extensions and their valid MIME types
define('ALLOWED_TYPES', [
    'jpg'  => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png'  => 'image/png',
    'webp' => 'image/webp',
]);

// ── Session helper ────────────────────────────────────────────
function start_session_safe(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

// ── CSRF token ────────────────────────────────────────────────
function csrf_token(): string {
    start_session_safe();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_verify(string $token): bool {
    start_session_safe();
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// ── Input sanitizer ───────────────────────────────────────────
function clean(string $value): string {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

// ── File validation ───────────────────────────────────────────
/**
 * Validate an uploaded file.
 * Returns ['ok' => true, 'ext' => 'jpg'] on success
 * or      ['ok' => false, 'error' => 'reason'] on failure.
 */
function validate_upload(array $file): array {
    // 1. Check for PHP upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $messages = [
            UPLOAD_ERR_INI_SIZE   => 'File exceeds server maximum size.',
            UPLOAD_ERR_FORM_SIZE  => 'File exceeds form maximum size.',
            UPLOAD_ERR_PARTIAL    => 'File was only partially uploaded.',
            UPLOAD_ERR_NO_FILE    => 'No file was uploaded.',
            UPLOAD_ERR_NO_TMP_DIR => 'Server temporary folder missing.',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk.',
        ];
        return ['ok' => false, 'error' => $messages[$file['error']] ?? 'Unknown upload error.'];
    }

    // 2. Check file size
    if ($file['size'] > UPLOAD_MAX_BYTES) {
        return ['ok' => false, 'error' => 'File is too large. Maximum size is ' . UPLOAD_MAX_MB . 'MB.'];
    }

    // 3. Check file extension
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!array_key_exists($ext, ALLOWED_TYPES)) {
        return ['ok' => false, 'error' => 'Invalid file type. Allowed: JPG, JPEG, PNG, WEBP.'];
    }

    // 4. Check actual MIME type (read from the file itself, not the browser header)
    $finfo    = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mimeType, ALLOWED_TYPES, true)) {
        return ['ok' => false, 'error' => 'File content does not match its extension.'];
    }

    return ['ok' => true, 'ext' => $ext];
}

/**
 * Generate a unique, safe filename.
 * Example output: "1720000000_a3f8c2d1b5e7.jpg"
 */
function generate_filename(string $ext): string {
    return time() . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
}

/**
 * Find or create a visitor by name.
 * Returns the visitor's ID.
 */
function find_or_create_visitor(PDO $pdo, string $name): int {
    // Look for existing visitor with this exact name
    $stmt = $pdo->prepare('SELECT id FROM visitors WHERE name = ? LIMIT 1');
    $stmt->execute([$name]);
    $visitor = $stmt->fetch();

    if ($visitor) {
        return (int) $visitor['id'];
    }

    // New visitor — insert them
    $stmt = $pdo->prepare('INSERT INTO visitors (name) VALUES (?)');
    $stmt->execute([$name]);
    return (int) $pdo->lastInsertId();
}

// ── Flash messages (session-based) ───────────────────────────
function set_flash(string $type, string $message): void {
    start_session_safe();
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array {
    start_session_safe();
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// ── Admin auth check ──────────────────────────────────────────
function require_admin_login(): void {
    start_session_safe();
    if (empty($_SESSION['admin_id'])) {
        header('Location: /visitor-slideshow/admin/login.php');
        exit;
    }
}