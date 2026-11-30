/**
 * upload.js — Handles the upload form:
 *   - Live image preview
 *   - Drag and drop
 *   - Client-side validation
 *   - Loading spinner on submit
 */

(function () {
    'use strict';

    const form        = document.getElementById('uploadForm');
    const fileInput   = document.getElementById('photo');
    const uploadZone  = document.getElementById('uploadZone');
    const placeholder = document.getElementById('uploadPlaceholder');
    const previewWrap = document.getElementById('previewWrap');
    const previewImg  = document.getElementById('previewImg');
    const removeBtn   = document.getElementById('removePhoto');
    const submitBtn   = document.getElementById('submitBtn');
    const btnText     = submitBtn.querySelector('.btn-text');
    const btnSpinner  = submitBtn.querySelector('.btn-spinner');

    const MAX_SIZE_MB    = 5;
    const MAX_SIZE_BYTES = MAX_SIZE_MB * 1024 * 1024;
    const ALLOWED_TYPES  = ['image/jpeg', 'image/png', 'image/webp'];

    // ── Show image preview ────────────────────────────────
    function showPreview(file) {
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (e) => {
            previewImg.src = e.target.result;
            placeholder.style.display = 'none';
            previewWrap.style.display  = 'block';
            uploadZone.style.border    = '2px solid #6c63ff';
        };
        reader.readAsDataURL(file);
    }

    function resetUpload() {
        fileInput.value       = '';
        previewImg.src        = '';
        previewWrap.style.display  = 'none';
        placeholder.style.display  = 'block';
        uploadZone.style.border    = '';
    }

    // ── Client-side file validation ───────────────────────
    function validateFile(file) {
        if (!ALLOWED_TYPES.includes(file.type)) {
            return 'Invalid file type. Please upload a JPG, PNG or WEBP image.';
        }
        if (file.size > MAX_SIZE_BYTES) {
            return `File is too large (${(file.size / 1024 / 1024).toFixed(1)} MB). Maximum is ${MAX_SIZE_MB} MB.`;
        }
        return null; // null = valid
    }

    // ── File input change ─────────────────────────────────
    fileInput.addEventListener('change', () => {
        const file = fileInput.files[0];
        if (!file) return;

        const error = validateFile(file);
        if (error) {
            showInlineError(error);
            resetUpload();
            return;
        }
        clearInlineError();
        showPreview(file);
    });

    // ── Remove photo button ───────────────────────────────
    removeBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        resetUpload();
    });

    // ── Drag and drop support ─────────────────────────────
    uploadZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadZone.classList.add('drag-over');
    });

    uploadZone.addEventListener('dragleave', () => {
        uploadZone.classList.remove('drag-over');
    });

    uploadZone.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadZone.classList.remove('drag-over');

        const file = e.dataTransfer.files[0];
        if (!file) return;

        const error = validateFile(file);
        if (error) {
            showInlineError(error);
            return;
        }
        clearInlineError();

        // Transfer the file to the real input element
        const dt = new DataTransfer();
        dt.items.add(file);
        fileInput.files = dt.files;

        showPreview(file);
    });

    // ── Form submit with spinner ──────────────────────────
    form.addEventListener('submit', (e) => {
        const nameVal   = document.getElementById('visitor_name').value.trim();
        const fileVal   = fileInput.files[0];
        const consentEl = document.getElementById('consent');

        if (!nameVal) {
            e.preventDefault();
            showInlineError('Please enter your name.');
            document.getElementById('visitor_name').focus();
            return;
        }

        if (!fileVal) {
            e.preventDefault();
            showInlineError('Please select a photo to upload.');
            return;
        }

        const fileError = validateFile(fileVal);
        if (fileError) {
            e.preventDefault();
            showInlineError(fileError);
            return;
        }

        if (!consentEl.checked) {
            e.preventDefault();
            showInlineError('Please tick the consent checkbox to continue.');
            return;
        }

        // Show spinner
        submitBtn.disabled    = true;
        btnText.style.display = 'none';
        btnSpinner.style.display = '';
    });

    // ── Inline error helper ───────────────────────────────
    function showInlineError(msg) {
        let el = document.getElementById('js-error');
        if (!el) {
            el = document.createElement('div');
            el.id = 'js-error';
            el.className = 'alert alert--error';
            el.style.marginBottom = '16px';
            form.prepend(el);
        }
        el.textContent = msg;
        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function clearInlineError() {
        const el = document.getElementById('js-error');
        if (el) el.remove();
    }

})();