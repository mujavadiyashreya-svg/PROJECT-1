# AI_LOG.md — AI Interaction Log

This file documents every significant AI prompt used to build this project,
what the AI generated, where it was wrong, and how it was fixed.

---

## Interaction 1 — Architecture Planning
**Prompt:** "Suggest a simple and suitable architecture, folder structure,
database design and workflow for a Visitor Photo Slideshow app."

**What AI generated:**
- Two-panel architecture (upload page + slideshow page)
- MySQL database with visitors and photos tables
- Folder structure with includes/, actions/, uploads/, assets/

**What was wrong:**
- AI used `includes/` and `actions/` folders but my assignment blueprint
  used `config/` for database and root-level PHP files
- Had to ask AI to regenerate matching my exact folder structure

**How I fixed it:**
- Provided my own folder structure blueprint
- AI regenerated all files matching my structure

---

## Interaction 2 — Database Setup
**Prompt:** "Create the MySQL database setup SQL file."

**What AI generated:**
- Three tables: visitors, photos, admins
- Default admin insert with hashed password

**What was wrong:** Nothing major. Worked first time.

**How I fixed it:** Ran the SQL in phpMyAdmin directly.

---

## Interaction 3 — upload.php missing
**Prompt:** Asked AI to generate upload.php

**What AI generated:** Complete PHP upload handler

**What was wrong:**
- I accidentally saved upload.php inside the uploads/ folder
  instead of the project root
- This caused a 404 error on form submission

**How I fixed it:**
- Moved upload.php from uploads/ folder to the project root
- Form action was already correct: `action="upload.php"`

---

## Interaction 4 — HTTP 500 Error on upload.php
**Prompt:** "upload.php is giving HTTP ERROR 500"

**What AI generated:** Debug instructions

**What was wrong:**
- config/db.php had a copy-paste mistake: `DB_HOST` was used as the
  PDO username argument instead of `DB_USER`
- This caused "Access denied for user ''@'localhost'" error

**How I fixed it:**
- Changed `new PDO($dsn, DB_HOST, DB_PASS, $options)` to
  `new PDO($dsn, DB_USER, DB_PASS, $options)`

---

## Interaction 5 — Slideshow showing blank black screen
**Prompt:** "slideshow.php is giving a blank black screen"

**What AI generated:** get_photos.php and updated slideshow.js

**What was wrong:**
- get_photos.php file was completely missing
- slideshow.js was fetching from `/visitor-slideshow/actions/get_photos.php`
  (wrong path with hyphen and wrong subfolder)
- Correct path was `/visitor_slideshow/get_photos.php`

**How I fixed it:**
- Created get_photos.php at the project root
- Updated the fetch URL in slideshow.js to use the correct path
- Hard refreshed the browser with Cmd+Shift+R to clear JS cache

---

## Interaction 6 — uploads/ folder not writable
**Prompt:** "Upload folder is not writable error"

**What AI generated:** chmod instructions via Terminal

**What was wrong:**
- On Mac, XAMPP does not automatically give write permissions
  to new folders
- Terminal approach failed because PHP was not in system PATH

**How I fixed it:**
- Used Finder → Get Info → Sharing & Permissions
- Set all users to Read & Write on the uploads/ folder

---

## Key Lessons Learned
1. Always check file paths carefully — hyphen vs underscore matters on Mac
2. AI-generated code sometimes has copy-paste mistakes in variable names
3. Browser cache can hide JavaScript fixes — always use Cmd+Shift+R
4. On Mac, folder permissions must be set manually for XAMPP uploads
5. Always test each file individually before testing the full flow