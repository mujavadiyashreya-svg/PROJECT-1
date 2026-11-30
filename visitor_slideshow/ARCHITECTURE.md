# ARCHITECTURE.md — Visitor Photo Slideshow

## Stack Choice and Reasons

| Layer | Technology | Reason |
|---|---|---|
| Frontend | HTML + CSS + JavaScript | Simple, no framework needed, runs in any browser |
| Backend | PHP 8.2 | Assignment requirement, runs natively on XAMPP |
| Database | MySQL | Assignment requirement, managed via phpMyAdmin |
| Local server | XAMPP | Assignment requirement |
| Styling | Custom CSS | No Bootstrap needed, keeps it lightweight |

---

## System Architecture

```
VISITOR SIDE                    SERVER SIDE                  DATABASE
─────────────                   ───────────                  ────────
index.php        →  POST  →    upload.php      →  INSERT →  visitors
(upload form)                  (validates,                   photos
                               saves file,
                               writes to DB)

slideshow.php    →  GET   →    get_photos.php  →  SELECT →  photos
(TV display)         ↑         (returns JSON)               visitors
                  every
                  10 secs

ADMIN SIDE
──────────
admin/login.php  →  POST  →   session check   →  SELECT →  admins
admin/dashboard  →  GET   →   fetch all photos →  SELECT →  photos
admin/delete     →  GET   →   delete photo    →  DELETE →  photos
                              unlink file
```

---

## Database Design

### Table: visitors
Stores each unique visitor who registers.

| Column | Type | Description |
|---|---|---|
| id | INT UNSIGNED AUTO_INCREMENT | Primary key |
| name | VARCHAR(100) | Visitor's name (used for identification) |
| created_at | DATETIME | When they first registered |

### Table: photos
Each row is one uploaded photo linked to a visitor.

| Column | Type | Description |
|---|---|---|
| id | INT UNSIGNED AUTO_INCREMENT | Primary key |
| visitor_id | INT UNSIGNED | Foreign key → visitors.id |
| filename | VARCHAR(255) | Renamed safe filename on disk |
| original_name | VARCHAR(255) | Original uploaded filename |
| consent_given | TINYINT(1) | 1 = visitor agreed to public display |
| is_approved | TINYINT(1) | 1 = appears in slideshow |
| uploaded_at | DATETIME | Upload timestamp |

### Table: admins
Admin login accounts.

| Column | Type | Description |
|---|---|---|
| id | INT UNSIGNED AUTO_INCREMENT | Primary key |
| username | VARCHAR(50) | Unique admin username |
| password_hash | VARCHAR(255) | bcrypt hashed password |
| created_at | DATETIME | Account creation time |

### Relationship
One visitor → many photos (one-to-many)
`photos.visitor_id` references `visitors.id`

---

## Data Flow — Upload

```
1. Visitor opens index.php
2. Fills name, selects photo, ticks consent
3. upload.js validates client-side (type, size)
4. Form submits POST to upload.php
5. upload.php validates server-side:
   - Name not empty, max 100 chars
   - Consent checked
   - File exists, no PHP errors
   - Size under 5 MB
   - Extension: jpg/jpeg/png/webp
   - MIME type matches extension
6. File renamed: timestamp_randomhex.ext
7. Database transaction starts:
   a. Check if visitor name exists → get ID
   b. If not → INSERT new visitor → get ID
   c. INSERT photo row (is_approved=1)
   d. move_uploaded_file() to uploads/
   e. COMMIT
8. Redirect to index.php with success message
```

## Data Flow — Slideshow

```
1. slideshow.php loads on TV/computer
2. slideshow.js calls get_photos.php every 10 seconds
3. get_photos.php queries:
   SELECT photos + visitor name
   WHERE is_approved=1 AND consent_given=1
   ORDER BY uploaded_at DESC
4. Returns JSON array of photos
5. slideshow.js fades out current photo
6. Fades in next photo with visitor name caption
7. Progress bar animates across bottom
8. Cycle repeats automatically
```

---

## Security Measures

| Threat | Protection |
|---|---|
| PHP file upload attack | uploads/.htaccess blocks PHP execution |
| Fake file type | MIME type checked from file content not browser |
| Oversized files | 5 MB limit enforced in both JS and PHP |
| SQL injection | PDO prepared statements throughout |
| Unsafe filenames | Files renamed to timestamp_randomhex.ext |
| Admin access | Session-based authentication |
| CSRF attacks | CSRF token in upload form |