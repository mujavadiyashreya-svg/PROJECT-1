# ASSUMPTIONS.md — Visitor Photo Slideshow

## Gap 1 — Returning Visitor Identification
**Assumption:** Visitors are identified by their full name (exact match).
**Why:** The assignment says "if the person is visiting again, the slideshow
also plays their previous photos" but does not specify how to identify them.
Name was chosen as the simplest identifier that requires no login or account.
**Limitation:** Two different people with the same name will share one visitor
record. This is documented as a known limitation.
**Future fix:** Add an optional email or phone field for disambiguation.

## Gap 2 — Photo Approval
**Assumption:** Photos are automatically approved and appear in the slideshow
immediately after upload (no admin review step).
**Why:** The assignment says "as soon as an upload completes, the photo plays
in a slideshow." This means instant display is required.
**Implementation:** `is_approved = 1` is set at insert time in `upload.php`.

## Gap 3 — Privacy and Consent
**Assumption:** A mandatory consent checkbox must be ticked before upload.
**Why:** Photos are displayed publicly on a screen. Consent is required by
privacy best practices.
**Implementation:** `consent_given` column in the `photos` table. Only photos
with `consent_given = 1` are shown in the slideshow.

## Gap 4 — File Validation
**Assumption:** Only JPG, JPEG, PNG and WEBP files are accepted.
**Why:** These are the safest and most common image formats for web display.
**Implementation:** Three-layer validation —
1. PHP upload error code check
2. File extension check
3. MIME type check (reads actual file content, not browser header)

## Gap 5 — Maximum Upload Size
**Assumption:** Maximum file size is 5 MB per photo.
**Why:** 5 MB is large enough for high-quality photos but small enough to
prevent server storage issues and slow uploads.
**Implementation:** Checked in both JavaScript (client side) and PHP (server
side).

## Gap 6 — Simultaneous Uploads
**Assumption:** Multiple visitors can upload photos at the same time safely.
**Why:** At an event, many visitors may upload simultaneously.
**Implementation:**
- MySQL AUTO_INCREMENT handles concurrent database inserts safely
- Each uploaded file is renamed using `time() + random_bytes(8)` making
  filename collisions statistically impossible
- PHP database transactions (beginTransaction/commit/rollBack) ensure
  data consistency

## Gap 7 — Slideshow Refresh
**Assumption:** The slideshow checks for new photos every 10 seconds.
**Why:** The assignment says photos should appear "as soon as" they are
uploaded. 10 seconds is fast enough to feel instant on a TV display.
**Implementation:** `setInterval(fetchPhotos, 10000)` in `slideshow.js`.

## Gap 8 — Display Duration
**Assumption:** Each photo is displayed for 5 seconds.
**Why:** The assignment says "for a specific duration" without specifying
the value. 5 seconds is long enough to see the photo and name clearly.
**Implementation:** `DISPLAY_MS = 5000` in `slideshow.js`. Easily changed.

## Gap 9 — Local Server
**Assumption:** The app runs on XAMPP on the developer's local machine.
**Why:** Assignment specifies XAMPP as the local server.
**Database credentials:** host=localhost, user=root, password=(empty)

## Gap 10 — Admin Panel
**Assumption:** A basic admin panel is included for photo management.
**Why:** Even though auto-approval is enabled, an admin panel is useful
for deleting inappropriate photos.
**Default credentials:** username=admin, password=password