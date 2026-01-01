# QR Attendance System

A lightweight PHP‑based attendance system that uses **QR codes** to let students mark their presence.

## Features
- Lecturer creates a session (course name) → a unique QR code is generated.
- Students scan the QR code with their phone (camera) and enter their name.
- Attendance is stored in a local SQLite database (`attendance.db`).
- Dark‑mode UI with glass‑morphism styling.
- Simple, zero‑dependency backend (pure PHP + SQLite).

## Project Structure
```
Absensi QR Code/
├─ admin.php      # Lecturer UI – create session & QR
├─ scan.php       # Student UI – scan QR
├─ record.php     # AJAX endpoint that saves attendance
├─ db.php         # SQLite connection & table creation
├─ style.css      # Premium dark‑mode styling
└─ attendance.db  # SQLite file (auto‑created on first run)
```

## Prerequisites
- XAMPP (or any Apache + PHP 7.4+ environment).
- Write permission for the project folder (to create `attendance.db`).

## Installation
1. Clone / copy the folder into `C:/xampp/htdocs/Absensi QR Code`.
2. Start Apache via XAMPP.
3. Open a browser and navigate to:
   - Lecturer side: `http://localhost/Absensi%20QR%20Code/admin.php`
   - Student side: `http://localhost/Absensi%20QR%20Code/scan.php`

## Usage
1. **Create a session** on `admin.php` – fill *Nama Mata Kuliah* (and optional *Nama Dosen*) and click **Buat Sesi & QR Code**.
2. A QR code appears. Show it on a projector or screen.
3. Students open `scan.php` on their phones, scan the QR, enter their name, and receive a success toast.
4. Attendance records are stored in `attendance.db`. You can view them directly with any SQLite client or add a simple admin view later.

## Extending the Project
- Add user authentication (students & lecturers).
- Export attendance as CSV/Excel.
- Set token expiration (e.g., 15 min) instead of whole‑day.
- Deploy to a cloud server (Docker, etc.).

---
*All files are ready to run out‑of‑the‑box with XAMPP.*
