# UniSchedule — University Appointment Scheduling System

A fully-featured, responsive appointment scheduling system built with vanilla HTML5, CSS3, JavaScript (ES6), and plain PHP with PDO. No frameworks used.

---

## Quick Setup (XAMPP / localhost)

1. **Copy** the `appointment-system/` folder into `C:/xampp/htdocs/`
2. **Start** Apache and MySQL in XAMPP Control Panel
3. **Import** the SQL file:
   - Open `http://localhost/phpmyadmin`
   - Click **Import** → choose `sql/appointment_system.sql` → Go
4. **Open** `http://localhost/appointment-system/` in your browser

### Default Login Credentials

| Role    | Email                          | Password   |
|---------|--------------------------------|------------|
| Admin   | `admin@university.edu`         | `password` |
| Admin   | `staff@university.edu`         | `password` |
| Student | `alice.johnson@student.edu`    | `password` |
| Student | `bob.martinez@student.edu`     | `password` |
| Student | `carol.white@student.edu`      | `password` |
| Student | `david.lee@student.edu`        | `password` |

---

## File Structure

```
appointment-system/
│
├── index.php           # Home page (hero, features, stats, CTA)
├── login.php           # Login form
├── register.php        # Registration form (student / admin)
├── dashboard.php       # Role-conditional dashboard
├── booking.php         # Book appointment (AJAX slot loading)
├── appointments.php    # View / cancel / approve appointments
├── admin.php           # Full admin CRUD panel (tabbed)
├── logout.php          # Session destroy + redirect
│
├── assets/
│   ├── css/
│   │   └── style.css   # Global shared styles + component styles
│   ├── js/
│   │   └── script.js   # Navigation, validation, modal, booking JS
│   └── images/         # (place logo / images here)
│
├── includes/
│   ├── db.php          # PDO database connection
│   ├── auth.php        # Session management, login/logout, CSRF
│   ├── functions.php   # All CRUD + helper functions
│   ├── header.php      # (legacy — not used for HTML rendering)
│   └── footer.php      # (legacy — not used for HTML rendering)
│
├── sql/
│   └── appointment_system.sql   # Database schema + 10+ sample records per table
│
└── README.md
```

> **Design principle:** Every PHP page is a completely self-contained HTML document with its own `<!DOCTYPE html>` … `</html>`, its own `<head>`, navigation, page-specific `<style>` block, content, footer, and `<script>` tags. No shared HTML includes are used.

---

## Features

### Student
- Register / login with Student ID
- Browse available time slots by staff member and date
- Book appointments (AJAX dynamic slot loading)
- View upcoming and past appointments
- Filter by status (pending / approved / cancelled)
- Cancel appointments (frees the slot)

### Admin
- Admin dashboard with live statistics
- Approve / cancel / delete any appointment
- Add and remove staff members (lecturers, advisors, service staff)
- Add and remove campus services
- Add and remove time slots
- Delete student accounts
- Tabbed admin panel with URL hash persistence

---

## Database Tables

| Table         | Description                         | Sample Records |
|---------------|-------------------------------------|----------------|
| `users`       | Students and admins                 | 12             |
| `staff`       | Lecturers, advisors, service staff  | 12             |
| `services`    | Campus services catalogue           | 12             |
| `time_slots`  | Available / booked appointment slots| 20             |
| `appointments`| Student bookings                    | 12             |

---

## Security

- Passwords hashed with `password_hash()` / verified with `password_verify()`
- All DB queries use PDO prepared statements (SQL injection prevention)
- CSRF token on every POST form
- Session regenerated on login (prevents session fixation)
- Role-based access control (`requireLogin()`, `requireAdmin()`, `requireStudent()`)
- Input sanitised with `htmlspecialchars()` + `strip_tags()`

---

## Technology Stack

| Layer    | Technology              |
|----------|-------------------------|
| Frontend | HTML5, CSS3, ES6 JS     |
| Backend  | PHP 8+ with PDO         |
| Database | MySQL 5.7+              |
| Fonts    | Google Fonts — Poppins  |
| Icons    | Font Awesome 6          |

---

## Configuration

Edit `includes/db.php` to change database credentials:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'appointment_system');
define('DB_USER', 'root');
define('DB_PASS', '');          // Set your MySQL password here
```
