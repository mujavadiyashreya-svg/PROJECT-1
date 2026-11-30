# Visitor Photo Slideshow

## What This App Does
A web application that allows visitors to upload their photo and have it
displayed immediately in a live slideshow on a Smart TV or computer screen.

- Visitors enter their name and upload a photo
- Photo appears in the slideshow automatically after upload
- Returning visitors are identified by name and their previous photos are included
- Smooth fade in/fade out transitions between photos
- Each photo displays for 5 seconds before moving to the next

## Tech Stack
- **Frontend:** HTML, CSS, JavaScript
- **Backend:** PHP 8.2
- **Database:** MySQL (via phpMyAdmin)
- **Local Server:** XAMPP
- **Editor:** VS Code

## Project Structure
visitor_slideshow/
├── index.php ← Visitor registration and photo upload page
├── slideshow.php ← Public full-screen slideshow display
├── upload.php ← Handles photo upload form submission
├── get_photos.php ← Returns approved photos as JSON
├── check_visitor.php ← Checks if a visitor name already exists
├── config/
│ └── db.php ← Database connection (PDO)
├── uploads/ ← Visitor photo files stored here
├── assets/
│ ├── css/
│ │ ├── style.css ← Upload page styles
│ │ └── slideshow.css ← Slideshow page styles
│ └── js/
│ ├── upload.js ← Upload form JS (preview, drag-drop, validation)
│ └── slideshow.js ← Slideshow JS (fade, polling, counter)
├── admin/
│ ├── login.php ← Admin login
│ ├── dashboard.php ← View and manage all photos
│ ├── logout.php ← Admin logout
│ └── delete_photo.php ← Delete a photo
├── database/
│ └── visitor_slideshow.sql ← Full database setup SQL
├── README.md
├── ASSUMPTIONS.md
├── AI_LOG.md
├── ARCHITECTURE.md
└── .env.example

## Setup and Run Instructions

### Requirements
- XAMPP installed (Apache + MySQL)
- VS Code or any text editor
- Modern browser (Chrome recommended)

### Step 1 — Start XAMPP
Open XAMPP Control Panel and start **Apache** and **MySQL**.

### Step 2 — Place project files
Copy the `visitor_slideshow` folder into:

### Step 3 — Set up the database
1. Open `http://localhost/phpmyadmin`
2. Click **New** → name it `visitor_slideshow` → click **Create**
3. Click the **SQL** tab
4. Paste the contents of `database/visitor_slideshow.sql`
5. Click **Go**

### Step 4 — Set uploads folder permissions (Mac only)
Right-click the `uploads/` folder → Get Info → Sharing & Permissions
→ Set all users to **Read & Write**

### Step 5 — Run the app
| Page | URL |
|---|---|
| Visitor upload page | http://localhost/visitor_slideshow/index.php |
| Live slideshow | http://localhost/visitor_slideshow/slideshow.php |
| Admin panel | http://localhost/visitor_slideshow/admin/login.php |

### Default Admin Login
- **Username:** admin
- **Password:** password

> Change this immediately after first login.

## Deployed Link
Running locally via XAMPP — no public deployment for this assignment.