<?php
/**
 * get_photos.php
 * Returns approved photos as JSON for the slideshow JavaScript.
 * Save at: visitor_slideshow/get_photos.php
 */

require_once __DIR__ . '/config/db.php';

header('Content-Type: application/json');
header('Cache-Control: no-store, no-cache, must-revalidate');

try {
    $stmt = $pdo->prepare('
        SELECT
            p.id,
            p.filename,
            p.original_name,
            p.uploaded_at,
            v.name AS visitor_name
        FROM photos p
        INNER JOIN visitors v ON p.visitor_id = v.id
        WHERE p.is_approved  = 1
          AND p.consent_given = 1
        ORDER BY p.uploaded_at DESC
    ');
    $stmt->execute();
    $photos = $stmt->fetchAll();

    foreach ($photos as &$photo) {
        $photo['url'] = '/visitor_slideshow/uploads/' . rawurlencode($photo['filename']);
    }
    unset($photo);

    echo json_encode([
        'success' => true,
        'count'   => count($photos),
        'photos'  => $photos
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'photos'  => [],
        'error'   => $e->getMessage()
    ]);
}