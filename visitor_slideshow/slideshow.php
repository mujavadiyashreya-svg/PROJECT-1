<?php
/**
 * slideshow.php
 * Public full-screen slideshow display page.
 * Save at: visitor_slideshow/slideshow.php
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Photo Slideshow</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500&display=swap"
        rel="stylesheet"
    >
    <link rel="stylesheet" href="assets/css/slideshow.css">
</head>
<body>

    <!-- Slides are injected here by JavaScript -->
    <div id="slideshow"></div>

    <!-- Shown when no photos are available -->
    <div id="empty-state">
        <div class="empty-icon">🎞️</div>
        <div class="empty-title">Slideshow is warming up…</div>
        <div class="empty-sub">
            Upload a photo on the registration page and it will appear here automatically.
        </div>
    </div>

    <!-- Photo counter top right: "1 / 5" -->
    <div id="photo-counter" aria-live="polite"></div>

    <!-- Animated progress bar at very bottom -->
    <div id="progress-bar" role="progressbar"></div>

    <script src="assets/js/slideshow.js"></script>

</body>
</html>