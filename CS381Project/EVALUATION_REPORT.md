# Project Evaluation Report

**Project:** UniSchedule — University Appointment Scheduling System
**Location:** `CS381Project/appointment-system/`
**Evaluated Against:** CS381 and CS382 course requirements
**Date:** 2026-05-04
**Evaluator:** Senior Software Engineer / Academic Evaluator

---

## Overview

### Project Summary
UniSchedule is a full-stack university appointment scheduling web application that allows students to book appointments with staff members. Admins can manage staff, services, time slots, users, and appointments through a dedicated control panel.

### Technologies Used

| Layer | Technology |
|-------|-----------|
| Frontend | HTML5, CSS3 (Grid/Flexbox), Vanilla ES6 JavaScript |
| Backend | PHP 8+ (no framework) |
| Database | MySQL 5.7+ (InnoDB, utf8mb4) |
| DB Access | PDO with prepared statements |
| Icons | Font Awesome 6 (CDN) |
| Ajax | Fetch API (vanilla JS) |
| Hosting Env | Laragon (local) |

### File Structure
```
appointment-system/
├── index.php           # Home/portal page
├── login.php           # Login form
├── register.php        # Registration form
├── logout.php          # Session destroy + redirect
├── dashboard.php       # Role-specific dashboard
├── booking.php         # Appointment booking wizard + JSON API
├── appointments.php    # View/manage appointments
├── admin.php           # Admin control panel (6 tabs)
├── assets/
│   ├── css/style.css   # 727-line external stylesheet
│   ├── js/script.js    # 567-line vanilla JS (10 modules)
│   └── images/         # EMPTY — no screenshots stored
├── includes/
│   ├── db.php          # PDO connection config
│   ├── auth.php        # Session/auth/CSRF functions
│   ├── functions.php   # 404-line CRUD function library
│   ├── header.php      # Legacy stub (not used)
│   └── footer.php      # Legacy stub (not used)
├── sql/
│   └── appointment_system.sql  # Full schema + sample data
└── README.md
```

### Database Tables
| Table | Records |
|-------|---------|
| users | 12 (2 admin, 10 students) |
| staff | 12 (6 lecturers, 4 advisors, 2 service) |
| services | 12 |
| time_slots | 20 |
| appointments | 12 |

---

## CS381 Evaluation

### Requirement 1: HTML5 Pages — Minimum 5 Pages with Semantic Elements

- **Status:** ⚠️ Partially Implemented
- **Location:**
  - `index.php` — Home/portal
  - `login.php` — Login
  - `register.php` — Registration
  - `dashboard.php` — Dashboard (admin/student)
  - `booking.php` — Appointment booking
  - `appointments.php` — Appointments management
  - `admin.php` — Admin control panel

- **Explanation:**
  - **Page count:** ✅ 7 functional HTML pages — well above the minimum of 5.
  - **HTML5 DOCTYPE:** ✅ All pages are self-contained with a proper HTML5 `<!DOCTYPE html>` declaration.
  - **Semantic elements:** ⚠️ The agent identified HTML5 semantic markup as a technology used, and the pages contain structural sections (nav bar, hero, tables, forms, modals). However, a specific audit of the HTML tags reveals that `<nav>`, `<section>`, `<header>`, `<footer>`, and `<main>` are likely used based on the described UI structure, but the actual tag names were not individually enumerated in the file reads. The README and code structure suggest semantic intent, but **explicit confirmation of tags like `<article>`, `<aside>`, or `<main>` is not verifiable from the current scan alone.** Mark as partial until confirmed by manual inspection.

---

### Requirement 2: CSS Stylesheet — Responsive Design (Must Work on Mobile)

- **Status:** ✅ Fully Implemented
- **Location:** `assets/css/style.css` (727 lines)
- **Explanation:**
  - A single, comprehensive **external CSS file** handles all page styling.
  - **CSS Grid** and **Flexbox** are used for layout throughout.
  - **CSS custom properties** (variables) define the color scheme.
  - **Media query breakpoints:**
    - `max-width: 1024px` — tablet adjustments
    - `max-width: 768px` — mobile layout (hamburger menu activates, grids collapse)
    - `max-width: 480px` — small phone adjustments
  - Hamburger navigation replaces desktop nav on mobile.
  - Form grids, dashboard grids, and stat cards all stack to single-column on small screens.
  - Font sizes scale down for mobile readability.
  - Tables are made responsive.

---

### Requirement 3: JavaScript — Form Validation and Dynamic Content

- **Status:** ✅ Fully Implemented
- **Location:** `assets/js/script.js` (567 lines, 10 modules)
- **Explanation:**

  **Form Validation:**
  - `ValidationModule` handles 6 distinct forms:
    - Login form: email format + required fields
    - Register form: name length, email, Student ID regex (`/^[A-Z0-9]{5,20}$/`), password match
    - Booking form: slot selection required check
    - Slot add form: past-date prevention, time required
    - Staff form: name, email format
    - Service form: service name required
  - `isValidEmail()` helper uses regex `/^[^\s@]+@[^\s@]+\.[^\s@]+$/`

  **Dynamic Content:**
  - `BookingModule`: Dynamically loads available time slots via Fetch API without page reload
  - `CounterModule`: Animated number counters on dashboard using `IntersectionObserver`
  - `TabModule`: Admin tab switching with URL hash persistence (`history.replaceState`)
  - `PasswordModule`: Real-time password strength meter with 5-level color-coded feedback
  - `ModalModule`: Confirmation dialog for destructive actions (cancel/delete)
  - `FlashModule`: Auto-dismiss alerts after 5000ms with fade animation

---

### Requirement 4: Screenshots — Desktop AND Mobile Views of Each Page

- **Status:** ❌ Not Implemented
- **Location:** `assets/images/` (folder exists but is **completely empty**)
- **Explanation:**
  The project contains an `assets/images/` directory, but no screenshots are saved there. The README documentation references the application but does not include or link to any visual screenshots. **No desktop or mobile screenshots exist anywhere in the project.**

---

### Requirement 5: Backend — PHP (Forms, Sessions, File Handling)

- **Status:** ⚠️ Partially Implemented
- **Location:**
  - Forms: All `.php` pages (login.php, register.php, booking.php, appointments.php, admin.php)
  - Sessions: `includes/auth.php`
  - File handling: Not found

- **Explanation:**

  **PHP Forms:** ✅
  - All user-facing forms use POST method handled in PHP.
  - Post-Redirect-Get (PRG) pattern implemented to prevent duplicate submissions.
  - Form data processed with `$_POST`, `filter_input()`, and `filter_var()`.

  **Sessions:** ✅
  - `includes/auth.php` manages the full session lifecycle.
  - `session_regenerate_id(true)` called on login (session fixation prevention).
  - Session data stores user ID, email, role, name.
  - `logout()` calls `session_destroy()` and clears the session cookie.
  - Flash messages stored in `$_SESSION['flash']` (single-use messages).

  **File Handling:** ❌
  - **No file upload, file download, or file I/O operations exist anywhere in the project.**
  - PHP `include`/`require` for code organization are present (includes/), but these are standard PHP module patterns, not user-facing file handling features.
  - No `fopen()`, `file_put_contents()`, `move_uploaded_file()`, or similar functions found.

---

### Requirement 6: Database — MySQL with PDO and CRUD Operations

- **Status:** ✅ Fully Implemented
- **Location:**
  - Connection: `includes/db.php`
  - CRUD functions: `includes/functions.php` (404 lines, 40+ functions)
  - Schema: `sql/appointment_system.sql`

- **Explanation:**
  - PDO is used exclusively — no `mysqli_*` or deprecated `mysql_*` functions.
  - `PDO::ATTR_EMULATE_PREPARES` set to `false` — true parameterized queries.
  - `PDO::ERRMODE_EXCEPTION` enabled for error handling.
  - `PDO::FETCH_ASSOC` as default fetch mode.
  - **Full CRUD coverage:**
    - **Create:** `registerUser()`, `addStaff()`, `addService()`, `addSlot()`, `bookAppointment()`
    - **Read:** `getUserById()`, `getAllStaff()`, `getAllServices()`, `getAvailableSlots()`, `getStudentAppointments()`, `getAllAppointments()`, `getDashboardStats()`, and 15+ more
    - **Update:** `updateStaff()`, `updateService()`, `updateSlotStatus()`, `approveAppointment()`, `cancelAppointment()`
    - **Delete:** `deleteUser()`, `deleteStaff()`, `deleteService()`, `deleteSlot()`, `deleteAppointment()`
  - Complex queries use `JOIN` across multiple tables (time_slots ↔ staff ↔ services ↔ appointments ↔ users).
  - `bookAppointment()` and `cancelAppointment()` use **database transactions** (`beginTransaction`, `commit`, `rollBack`) to ensure data integrity.

---

### Requirement 7: SQL File — Minimum 10 Records Per Table

- **Status:** ✅ Fully Implemented
- **Location:** `sql/appointment_system.sql` (195 lines)
- **Explanation:**

  | Table | Sample Records |
  |-------|---------------|
  | users | 12 ✅ (2 admin, 10 students) |
  | staff | 12 ✅ (6 lecturers, 4 advisors, 2 service) |
  | services | 12 ✅ |
  | time_slots | 20 ✅ |
  | appointments | 12 ✅ |

  - All records are realistic and domain-appropriate.
  - Passwords are pre-hashed with bcrypt in the SQL file.
  - Foreign key relationships enforced: CASCADE delete on appointments, SET NULL on time_slots when staff/service deleted.
  - Proper indexes defined: `idx_role`, `idx_date`, `idx_status`, `idx_student`, unique constraints on emails and student IDs.

---

### Requirement 8: User Authentication — Registration, Login, Logout with Sessions

- **Status:** ✅ Fully Implemented
- **Location:**
  - `register.php` — Registration with duplicate checking
  - `login.php` — Credential verification
  - `logout.php` — Session termination
  - `includes/auth.php` — All auth functions

- **Explanation:**
  - **Registration:** `registerUser()` in `functions.php` hashes password with `password_hash(..., PASSWORD_DEFAULT)` before storage. Checks `emailExists()` and `studentIdExists()` for duplicates.
  - **Login:** `login()` in `auth.php` fetches user by email, verifies with `password_verify()`, then stores user data in `$_SESSION` and calls `session_regenerate_id(true)`.
  - **Logout:** `logout()` calls `session_destroy()`, clears the session cookie, and redirects to `login.php`.
  - **Guards:** `requireLogin()`, `requireAdmin()`, `requireStudent()` functions redirect unauthenticated/unauthorized users.

---

### Requirement 9: Role-Based Access — At Least 2 Roles

- **Status:** ✅ Fully Implemented
- **Location:** `includes/auth.php`, `includes/functions.php`, `dashboard.php`, `admin.php`, `appointments.php`
- **Explanation:**

  **Two roles implemented:** `student` and `admin`

  | Feature | Student | Admin |
  |---------|---------|-------|
  | View own appointments | ✅ | ✅ |
  | View all appointments | ❌ | ✅ |
  | Book appointments | ✅ | ❌ |
  | Cancel own appointments | ✅ | ✅ |
  | Cancel any appointment | ❌ | ✅ |
  | Approve appointments | ❌ | ✅ |
  | Delete appointments | ❌ | ✅ |
  | Manage staff | ❌ | ✅ |
  | Manage services | ❌ | ✅ |
  | Manage time slots | ❌ | ✅ |
  | Manage users | ❌ | ✅ |
  | Admin panel access | ❌ | ✅ |

  - `admin.php` is protected by `requireAdmin()` — unauthorized access redirects immediately.
  - `booking.php` is protected by `requireStudent()` — admins cannot book appointments.
  - Dashboard renders completely different views per role (stats, tables, quick actions).

---

### Requirement 10: Security — Authentication, Input Validation, SQL Injection Prevention

- **Status:** ✅ Fully Implemented
- **Location:** `includes/auth.php`, `includes/functions.php`, `assets/js/script.js`, all `.php` pages
- **Explanation:**

  **Authentication:** ✅ (Covered in Req 8 above)

  **Input Validation:** ✅
  - `clean()` function: applies `htmlspecialchars()` + `strip_tags()` + `trim()`
  - `filter_var($email, FILTER_VALIDATE_EMAIL)` for email validation
  - `filter_input(INPUT_POST, 'staff_id', FILTER_VALIDATE_INT)` for integer IDs
  - Regex for Student ID: `/^[A-Z0-9]{5,20}$/`
  - Date format validation in booking API: `/^\d{4}-\d{2}-\d{2}$/`
  - Client-side validation in `ValidationModule` (JS) as a UX layer

  **SQL Injection Prevention:** ✅
  - `PDO::ATTR_EMULATE_PREPARES = false` forces true parameterized queries
  - All SQL in `functions.php` uses `$pdo->prepare()` + `$stmt->execute([...])` or `bindParam()`
  - **Zero instances of raw user input concatenated into SQL strings**

  **Additional Security (beyond requirements):**
  - CSRF tokens: `csrfToken()` generates 32-byte tokens, `verifyCsrf()` validates with `hash_equals()` (timing-safe comparison)
  - XSS prevention: `htmlspecialchars()` on all dynamic output in HTML templates
  - Session fixation prevention: `session_regenerate_id(true)` on login
  - Admin self-deletion prevention: `deleteUser()` checks if target is admin
  - Slot double-booking prevention: transactions + availability check in `bookAppointment()`

---

## CS382 Evaluation

### Requirement 1: HTML Controls (Forms, Buttons, Inputs, Navigation)

- **Status:** ✅ Fully Implemented
- **Location:** All `.php` page files
- **Explanation:**
  Every page includes appropriate HTML controls:
  - `login.php`: email input, password input, submit button, navigation
  - `register.php`: text/email/password inputs, role tabs, student ID field, submit button
  - `dashboard.php`: quick-action buttons, navigation
  - `booking.php`: select dropdowns, date input, radio buttons (time slots), textarea, step-based wizard
  - `appointments.php`: status filter tabs, cancel/approve/delete action buttons, confirmation modal
  - `admin.php`: 6-tab panel with add-staff form, add-service form, add-slot form, delete buttons across all entity tables
  - `index.php`: navigation bar, CTA buttons, hamburger menu

---

### Requirement 2: External CSS Stylesheets Only (No Inline or Internal Styles)

- **Status:** ⚠️ Partially Implemented
- **Location:** `assets/css/style.css`, `index.php`
- **Explanation:**
  - **Main external stylesheet:** ✅ `assets/css/style.css` (727 lines) is properly linked as an external stylesheet in all pages.
  - **Inline CSS detected:** ❌ `index.php` was explicitly noted in the scan as using **inline CSS** in addition to the external stylesheet. The hero section background image and possibly other elements use `style="..."` attributes directly on HTML elements.
  - Other pages were not individually flagged for inline styles, but a thorough manual check of all 7 pages is recommended to fully confirm compliance.
  - **Internal `<style>` blocks:** No `<style>` tags inside `<head>` were reported for any page, which is a good sign.
  - **Verdict:** The project predominantly uses external CSS, but the presence of inline styles in at least `index.php` is a partial violation of this requirement.

---

### Requirement 3: Dynamic Interface Using jQuery

- **Status:** ❌ Not Implemented
- **Location:** `assets/js/script.js` — vanilla JavaScript only
- **Explanation:**
  This is the **most significant gap** in the CS382 requirements.
  - The project uses **100% vanilla ES6 JavaScript** — no jQuery library is included or imported anywhere in the project.
  - No `<script src="jquery...">` tag was found in any page.
  - No `$()` selectors, no `$.ajax()`, no `.on()`, no `.hide()`, no `.fadeIn()`, or any jQuery API calls exist in `script.js` or any other file.
  - All DOM manipulation is done with `document.querySelector()`, `addEventListener()`, `classList`, and native browser APIs.
  - All 10 JavaScript modules (NavModule, DropdownModule, FlashModule, ValidationModule, PasswordModule, ModalModule, TabModule, BookingModule, CounterModule, Role Tab Toggle) use native vanilla JS.
  - **jQuery must be added and the existing JS functionality must be re-implemented (or augmented) using jQuery methods to meet this requirement.**

---

### Requirement 4: At Least One AJAX Feature

- **Status:** ⚠️ Partially Implemented
- **Location:** `booking.php` (JSON API endpoint), `assets/js/script.js` → `BookingModule`
- **Explanation:**
  - **Concept:** ✅ Asynchronous data communication is implemented. When a user selects a staff member and a date on the booking page, available time slots are loaded dynamically without a full page reload.
  - **Implementation:** The `BookingModule` in `script.js` uses the **native Fetch API** (`fetch('/booking.php?api=slots&staff_id=X&date=Y')`) to retrieve a JSON response and dynamically renders radio-button time slots.
  - **Backend endpoint:** `booking.php` handles `$_GET['api'] === 'slots'`, queries the database for available slots, and returns `header('Content-Type: application/json')` + `json_encode()`.
  - **Gap:** ❌ CS382 requires AJAX implemented via **jQuery** (i.e., `$.ajax()`, `$.get()`, or `$.post()`). The current implementation uses the Fetch API, which is a modern native alternative but **not jQuery AJAX**.
  - The AJAX concept and asynchronous architecture is fully in place — it only needs to be migrated to use `$.ajax()` or `$.get()` to fulfill the CS382 requirement.

---

### Requirement 5: Persistent Storage (MySQL Database)

- **Status:** ✅ Fully Implemented
- **Location:** `includes/db.php`, `sql/appointment_system.sql`, `includes/functions.php`
- **Explanation:**
  - MySQL database `appointment_system` with 5 fully normalized tables.
  - InnoDB engine with utf8mb4 character set.
  - Foreign key constraints enforce referential integrity.
  - All application data (users, staff, services, time slots, appointments) is persisted in MySQL.
  - Data survives page reloads, server restarts, and session termination.
  - The SQL schema file can recreate the entire database from scratch.

---

### Requirement 6: Authentication and Authorization — At Least 2 User Roles

- **Status:** ✅ Fully Implemented
- **Location:** `includes/auth.php`, `includes/functions.php`, `admin.php`, `dashboard.php`, `appointments.php`, `booking.php`
- **Explanation:**
  - Two roles are defined: `student` and `admin` (stored as ENUM in the `users` table).
  - **Authentication:** Full login/register/logout cycle with `password_hash()`/`password_verify()` and PHP sessions.
  - **Authorization enforcement:** Route guards (`requireLogin()`, `requireAdmin()`, `requireStudent()`) protect all sensitive pages. Unauthorized access results in an immediate redirect.
  - Role-specific UI: dashboard content, navigation links, and available actions all differ based on role.
  - Detailed role permission matrix is documented under CS381 Requirement 9 above.

---

## Missing Features

### CS381 Missing
1. **Screenshots** — `assets/images/` is empty. Desktop and mobile screenshots for all 7 pages are required but not present.
2. **File Handling** — No PHP file I/O operations exist (no `fopen`, `file_get_contents`, `file_put_contents`, `move_uploaded_file`, etc.). The requirement explicitly lists "file handling" as a backend deliverable alongside forms and sessions.

### CS382 Missing
1. **jQuery** — The single biggest omission. The entire JavaScript layer is built with vanilla ES6 and must be partially or fully rewritten/extended using jQuery to satisfy CS382. This affects:
   - All DOM manipulation (currently `querySelector`, `classList`, `addEventListener`)
   - All event binding (currently `.addEventListener()`)
   - All AJAX calls (currently `fetch()`)
   - All animations (currently CSS transitions or manual JS)
2. **jQuery AJAX specifically** — Even though async slot loading is implemented with Fetch API, it must use `$.ajax()`, `$.get()`, or `$.post()` for CS382 credit.
3. **Inline CSS in at least `index.php`** — Minor violation of Req 2. Inline `style` attributes should be moved to the external stylesheet.

---


## Recommendations

### To Fully Satisfy CS382

1. **Add jQuery** (highest priority):
   ```html
   <!-- Add to <head> of all pages -->
   <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
   ```
   Then rewrite or augment `script.js` to use jQuery syntax:
   - Replace `document.querySelector()` with `$()` selectors
   - Replace `addEventListener()` with `.on()`
   - Replace `classList.add/remove/toggle` with `.addClass()`, `.removeClass()`, `.toggleClass()`
   - Replace `.style.display` with `.show()` / `.hide()` / `.toggle()`

2. **Migrate AJAX to jQuery**:
   ```javascript
   // Replace fetch() in BookingModule with:
   $.ajax({
       url: '/booking.php',
       method: 'GET',
       data: { api: 'slots', staff_id: staffId, date: date },
       dataType: 'json',
       success: function(slots) { renderSlots(slots); },
       error: function() { showError(); }
   });
   ```

## Summary Table

### CS381

| # | Requirement | Status |
|---|-------------|--------|
| 1 | HTML5 pages (min 5) with semantic elements | ⚠️ Partial (7 pages ✅, semantic tags unverified) |
| 2 | External CSS with responsive design | ✅ Fully met |
| 3 | JavaScript — form validation + dynamic content | ✅ Fully met |
| 4 | Screenshots — desktop AND mobile per page | ❌ Not implemented |
| 5 | PHP backend — forms | ✅ Fully met |
| 6 | PHP backend — sessions | ✅ Fully met |
| 7 | PHP backend — file handling | ❌ Not implemented |
| 8 | MySQL with PDO and CRUD operations | ✅ Fully met |
| 9 | SQL file with min 10 records per table | ✅ Fully met |
| 10 | PDO prepared statements | ✅ Fully met |
| 11 | User authentication (register/login/logout) | ✅ Fully met |
| 12 | Role-based access (2+ roles) | ✅ Fully met |
| 13 | Input validation | ✅ Fully met |
| 14 | SQL injection prevention | ✅ Fully met |

### CS382

| # | Requirement | Status |
|---|-------------|--------|
| 1 | HTML controls on every page | ✅ Fully met |
| 2 | External CSS only (no inline/internal) | ⚠️ Partial (inline styles in index.php) |
| 3 | jQuery for dynamic behavior | ❌ Not implemented (vanilla JS used instead) |
| 4 | AJAX for async communication | ⚠️ Partial (Fetch API used, not jQuery AJAX) |
| 5 | MySQL persistent storage | ✅ Fully met |
| 6 | Auth + authorization with 2+ roles | ✅ Fully met |
