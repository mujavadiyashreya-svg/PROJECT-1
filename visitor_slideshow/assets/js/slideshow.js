/**
 * slideshow.js
 * Save at: visitor_slideshow/assets/js/slideshow.js
 */

(function () {
    'use strict';

    var DISPLAY_MS    = 5000;
    var TRANSITION_MS = 1000;
    var REFRESH_MS    = 10000;

    var photos       = [];
    var currentIndex = 0;
    var slideTimer   = null;
    var isFading     = false;

    var container   = document.getElementById('slideshow');
    var emptyState  = document.getElementById('empty-state');
    var counter     = document.getElementById('photo-counter');
    var progressBar = document.getElementById('progress-bar');

    // ── Fetch photos ───────────────────────────────────────
    function fetchPhotos() {
        var xhr = new XMLHttpRequest();

        // !! IMPORTANT — uses underscore visitor_slideshow !!
        xhr.open('GET', '/visitor_slideshow/get_photos.php?t=' + Date.now(), true);

        xhr.onload = function () {
            if (xhr.status === 200) {
                try {
                    var data = JSON.parse(xhr.responseText);

                    if (!data.success || !data.photos || data.photos.length === 0) {
                        photos = [];
                        showEmptyState();
                        return;
                    }

                    if (data.photos.length !== photos.length) {
                        photos = data.photos;
                    }

                    if (photos.length > 0 && slideTimer === null) {
                        hideEmptyState();
                        currentIndex = 0;
                        showSlide(currentIndex);
                    }

                } catch (e) {
                    console.warn('Could not parse photo data:', e);
                }
            } else {
                console.warn('get_photos.php returned status:', xhr.status);
            }
        };

        xhr.onerror = function () {
            console.warn('Network error reaching get_photos.php');
        };

        xhr.send();
    }

    // ── Build slide element ────────────────────────────────
    function createSlide(photo) {
        var slide = document.createElement('div');
        slide.className = 'slide';

        var img = document.createElement('img');
        img.src = photo.url;
        img.alt = photo.visitor_name;

        var caption = document.createElement('div');
        caption.className = 'slide-caption';

        var nameEl = document.createElement('div');
        nameEl.className = 'visitor-name';
        nameEl.textContent = photo.visitor_name;

        var timeEl = document.createElement('div');
        timeEl.className = 'upload-time';
        timeEl.textContent = formatDate(photo.uploaded_at);

        caption.appendChild(nameEl);
        caption.appendChild(timeEl);
        slide.appendChild(img);
        slide.appendChild(caption);

        return slide;
    }

    // ── Show slide with fade ───────────────────────────────
    function showSlide(index) {
        if (photos.length === 0) return;
        if (isFading) return;

        isFading = true;

        var oldSlide = container.querySelector('.slide.active');
        var photo    = photos[index];
        var newSlide = createSlide(photo);

        container.appendChild(newSlide);
        newSlide.getBoundingClientRect();
        newSlide.classList.add('active');

        counter.textContent = (index + 1) + ' / ' + photos.length;
        startProgressBar();

        setTimeout(function () {
            if (oldSlide) {
                oldSlide.classList.remove('active');
                setTimeout(function () {
                    if (oldSlide.parentNode) {
                        oldSlide.parentNode.removeChild(oldSlide);
                    }
                }, TRANSITION_MS);
            }
            isFading = false;
        }, TRANSITION_MS);

        clearTimeout(slideTimer);
        slideTimer = setTimeout(function () {
            currentIndex = (index + 1) % photos.length;
            showSlide(currentIndex);
        }, DISPLAY_MS);
    }

    // ── Progress bar ───────────────────────────────────────
    function startProgressBar() {
        progressBar.style.transition = 'none';
        progressBar.style.width = '0%';
        setTimeout(function () {
            progressBar.style.transition = 'width ' + DISPLAY_MS + 'ms linear';
            progressBar.style.width = '100%';
        }, 50);
    }

    // ── Empty state ────────────────────────────────────────
    function showEmptyState() {
        emptyState.style.display = 'flex';
        clearTimeout(slideTimer);
        slideTimer = null;
        progressBar.style.width = '0%';
        counter.textContent = '';
        var slides = container.querySelectorAll('.slide');
        for (var i = 0; i < slides.length; i++) {
            slides[i].parentNode.removeChild(slides[i]);
        }
    }

    function hideEmptyState() {
        emptyState.style.display = 'none';
    }

    // ── Format date ────────────────────────────────────────
    function formatDate(dateStr) {
        var d = new Date(dateStr);
        return d.toLocaleDateString('en-IN', {
            day: 'numeric', month: 'long', year: 'numeric'
        });
    }

    // ── Start ──────────────────────────────────────────────
    fetchPhotos();
    setInterval(fetchPhotos, REFRESH_MS);

})();