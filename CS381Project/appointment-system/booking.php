<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

requireLogin();

/* ── JSON API: return available dates for a staff member ─── */
if (isset($_GET['api']) && $_GET['api'] === 'dates') {
    header('Content-Type: application/json');
    $sid = filter_input(INPUT_GET, 'staff_id', FILTER_VALIDATE_INT);
    if (!$sid) { echo json_encode([]); exit(); }
    echo json_encode(getAvailableDates($pdo, $sid)); exit();
}

/* ── JSON API: return available slots (called by JS fetch) ── */
if (isset($_GET['api']) && $_GET['api'] === 'slots') {
    header('Content-Type: application/json');
    $sid  = filter_input(INPUT_GET, 'staff_id', FILTER_VALIDATE_INT);
    $date = $_GET['date'] ?? '';
    if (!$sid || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || $date < date('Y-m-d')) {
        echo json_encode([]); exit();
    }
    echo json_encode(getAvailableSlots($pdo, $sid, $date)); exit();
}

/* ── Handle booking submission ─────────────────────────────── */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    requireStudent();
    $slotId = filter_input(INPUT_POST, 'slot_id', FILTER_VALIDATE_INT);
    $notes  = trim(strip_tags($_POST['notes'] ?? ''));

    if (!$slotId) {
        flash('error', 'Please select a time slot.');
        header('Location: booking.php'); exit();
    }
    if (bookAppointment($pdo, $_SESSION['user_id'], $slotId, $notes)) {
        flash('success', 'Appointment booked! It is now pending approval.');
        header('Location: appointments.php'); exit();
    }
    flash('error', 'That slot is no longer available. Please pick another.');
    header('Location: booking.php'); exit();
}

/* ── Fetch form data ────────────────────────────────────────── */
$allStaff  = getAllStaff($pdo);
$lecturers = array_values(array_filter($allStaff, fn($s) => $s['role'] === 'lecturer'));
$advisors  = array_values(array_filter($allStaff, fn($s) => $s['role'] === 'advisor'));
$services  = array_values(array_filter($allStaff, fn($s) => $s['role'] === 'service'));

$selStaff   = filter_input(INPUT_GET, 'staff_id', FILTER_VALIDATE_INT) ?: null;
$selDate    = preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['date'] ?? '') ? $_GET['date'] : '';
$availDates = $selStaff ? getAvailableDates($pdo, $selStaff) : [];
$preSlots   = ($selStaff && $selDate) ? getAvailableSlots($pdo, $selStaff, $selDate) : [];
$staffObj   = $selStaff ? getStaffById($pdo, $selStaff) : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment | UniSchedule</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body { background: #f4f4f4; }
        .booking-wrap { max-width: 760px; margin: 0 auto; padding-bottom: 4rem; }
        @media (max-width: 480px) { .slot-grid { grid-template-columns: repeat(2,1fr); } }
    </style>
</head>
<body>

<!-- ════════════════════════ NAVIGATION ════════════════════════ -->
<header class="site-header">
    <nav class="navbar">
        <div class="container nav-container">
            <a href="index.php" class="nav-logo">
                <i class="fa-solid fa-graduation-cap"></i><span>UniSchedule</span>
            </a>
            <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
                <span></span><span></span><span></span>
            </button>
            <ul class="nav-menu" id="navMenu">
                <li><a href="index.php"     class="nav-link"><i class="fa fa-home"></i> Home</a></li>
                <li><a href="dashboard.php" class="nav-link"><i class="fa fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="booking.php"      class="nav-link active"><i class="fa fa-calendar-plus"></i> Book</a></li>
                <li><a href="appointments.php" class="nav-link"><i class="fa fa-calendar-check"></i> My Appointments</a></li>
                <li class="nav-dropdown">
                    <button class="nav-link dropdown-toggle" id="userDropBtn">
                        <i class="fa fa-user-circle"></i>
                        <?= htmlspecialchars($_SESSION['user_name'] ?? '') ?>
                        <i class="fa fa-chevron-down fa-xs"></i>
                    </button>
                    <ul class="dropdown-menu">
                        <li><span class="dropdown-info">
                            <small><?= htmlspecialchars($_SESSION['email'] ?? '') ?></small>
                            <span class="badge badge-info">Student</span>
                        </span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a href="logout.php" class="dropdown-item text-danger"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
</header>

<?= renderFlash() ?>

<!-- ════════════════════════ BANNER ════════════════════════ -->
<section class="page-banner">
    <div class="container">
        <div class="banner-inner">
            <div>
                <h1><i class="fa fa-calendar-plus"></i> Book an Appointment</h1>
                <p>Select a staff member or service, choose a date, and pick an available slot.</p>
            </div>
            <a href="appointments.php" class="btn btn-outline-white">
                <i class="fa fa-calendar-check"></i> My Appointments
            </a>
        </div>
    </div>
</section>

<main>
<div class="container">
<div class="booking-wrap">

    <!-- Wizard steps -->
    <div class="wizard">
        <div class="wizard-step <?= !$selStaff ? 'active' : 'done' ?>">
            <div class="wizard-dot"><i class="fa fa-<?= $selStaff ? 'check' : 'user' ?>"></i></div>
            <span>Select Staff</span>
        </div>
        <div class="wizard-step <?= ($selStaff && !$selDate) ? 'active' : ($selDate ? 'done' : '') ?>">
            <div class="wizard-dot"><i class="fa fa-<?= $selDate ? 'check' : 'calendar' ?>"></i></div>
            <span>Choose Date</span>
        </div>
        <div class="wizard-step <?= ($selDate && $preSlots) ? 'active' : '' ?>">
            <div class="wizard-dot"><i class="fa fa-clock"></i></div>
            <span>Pick Slot</span>
        </div>
        <div class="wizard-step">
            <div class="wizard-dot"><i class="fa fa-check-double"></i></div>
            <span>Confirm</span>
        </div>
    </div>

    <!-- ══ STEP 1 & 2: Select staff → dates load automatically ══ -->
    <div class="card" style="margin-bottom:1.5rem;">
        <div class="card-header">
            <h3><i class="fa fa-search"></i> Find Available Slots</h3>
        </div>
        <div class="card-body">

            <!-- Step 1: Choose Staff -->
            <div class="form-group">
                <label class="form-label" for="staff_id">
                    Staff / Service Provider <span class="required">*</span>
                </label>
                <select id="staff_id" class="form-control">
                    <option value="">— Choose a person or service —</option>
                    <optgroup label="Lecturers">
                        <?php foreach ($lecturers as $s): ?>
                            <option value="<?= $s['id'] ?>" <?= $selStaff == $s['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($s['name']) ?> &mdash; <?= htmlspecialchars($s['department']) ?>
                            </option>
                        <?php endforeach; ?>
                    </optgroup>
                    <optgroup label="Academic Advisors">
                        <?php foreach ($advisors as $s): ?>
                            <option value="<?= $s['id'] ?>" <?= $selStaff == $s['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($s['name']) ?> &mdash; <?= htmlspecialchars($s['department']) ?>
                            </option>
                        <?php endforeach; ?>
                    </optgroup>
                    <optgroup label="Campus Services">
                        <?php foreach ($services as $s): ?>
                            <option value="<?= $s['id'] ?>" <?= $selStaff == $s['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($s['name']) ?> &mdash; <?= htmlspecialchars($s['department']) ?>
                            </option>
                        <?php endforeach; ?>
                    </optgroup>
                </select>
                <div class="form-hint"><i class="fa fa-info-circle"></i> Available dates will appear automatically after selecting a staff member.</div>
            </div>

            <!-- Step 2: Available Dates (shown after staff is chosen) -->
            <div id="dateGroup" style="<?= $selStaff ? '' : 'display:none;' ?> margin-top:1.25rem;">
                <label class="form-label">
                    <i class="fa fa-calendar-alt"></i> Choose an Available Date <span class="required">*</span>
                </label>
                <div id="dateSection">
                    <?php if ($availDates): ?>
                        <div class="date-grid">
                            <?php foreach ($availDates as $d):
                                $ts  = strtotime($d);
                            ?>
                                <button type="button"
                                        class="date-option <?= ($d === $selDate) ? 'selected' : '' ?>"
                                        data-date="<?= $d ?>">
                                    <div class="date-day"><?= date('D', $ts) ?></div>
                                    <div class="date-num"><?= date('j', $ts) ?></div>
                                    <div class="date-month"><?= date('M Y', $ts) ?></div>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    <?php elseif ($selStaff): ?>
                        <div class="empty-state" style="padding:1rem 0;">
                            <i class="fa fa-calendar-times"></i>
                            <p>No available dates for this staff member right now.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>

    <!-- ══ STEP 3 & 4: Slot selection + confirm (POST form) ══ -->
    <?php if ($selStaff): ?>
        <div class="card">
            <div class="card-header">
                <h3><i class="fa fa-clock"></i>
                    Available Slots
                    <?php if ($selDate): ?>
                        &mdash; <?= formatDate($selDate) ?>
                    <?php endif; ?>
                </h3>
            </div>
            <div class="card-body">

                <?php if ($staffObj): ?>
                    <div class="info-box">
                        <i class="fa fa-user-circle"></i>
                        <div>
                            <strong><?= htmlspecialchars($staffObj['name']) ?></strong>
                            &nbsp;&middot;&nbsp; <?= htmlspecialchars($staffObj['department']) ?>
                            &nbsp;&middot;&nbsp; <span class="badge badge-secondary"><?= ucfirst($staffObj['role']) ?></span>
                        </div>
                    </div>
                <?php endif; ?>

                <form method="POST" action="booking.php" id="bookingForm">
                    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

                    <!-- Slot area (JS populates; PHP pre-populates if date set) -->
                    <div id="slotSection">
                        <?php if (!$selDate): ?>
                            <div class="info-box">
                                <i class="fa fa-info-circle"></i>
                                <span>Select a date above to see available time slots, or change the date to update slots dynamically.</span>
                            </div>
                        <?php elseif ($preSlots): ?>
                            <div class="slot-grid">
                                <?php foreach ($preSlots as $s): ?>
                                    <label class="slot-option" data-slot="<?= $s['id'] ?>">
                                        <input type="radio" name="slot_id" value="<?= $s['id'] ?>">
                                        <div class="slot-time"><?= formatTime($s['slot_time']) ?></div>
                                        <div class="slot-status"><i class="fa fa-check-circle"></i> Available</div>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="empty-state">
                                <i class="fa fa-calendar-times"></i>
                                <h4>No Available Slots</h4>
                                <p>No open slots on this date. Try a different date.</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="form-error" id="slotError" style="display:none;margin-top:.75rem;">
                        <i class="fa fa-exclamation-circle"></i> Please select a time slot before confirming.
                    </div>

                    <div class="form-group" style="margin-top:1.5rem;">
                        <label class="form-label" for="notes">
                            <i class="fa fa-comment-alt"></i> Notes (Optional)
                        </label>
                        <textarea id="notes" name="notes" class="form-control"
                                  placeholder="Briefly describe the purpose of your appointment..."
                                  rows="3" maxlength="500"></textarea>
                        <div class="form-hint">Helps the staff prepare for your meeting. Max 500 characters.</div>
                    </div>

                    <div style="display:flex;gap:1rem;justify-content:flex-end;flex-wrap:wrap;margin-top:.5rem;">
                        <a href="booking.php" class="btn btn-secondary">
                            <i class="fa fa-arrow-left"></i> Start Over
                        </a>
                        <button type="button" class="btn btn-primary"
                                onclick="ModalModule.show('Confirm this appointment booking? It will be submitted for admin approval.', () => document.getElementById('bookingForm').submit())">
                            <i class="fa fa-calendar-check"></i> Confirm Booking
                        </button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>

</div>
</div>
</main>

<!-- Confirmation modal -->
<div class="modal-overlay" id="confirmModal">
    <div class="modal">
        <div class="modal-header">
            <h4><i class="fa fa-question-circle" style="color:#f59e0b;"></i> Confirm Booking</h4>
            <button class="modal-close" id="modalCloseBtn"><i class="fa fa-times"></i></button>
        </div>
        <div class="modal-body"><p id="modalMessage">Are you sure you want to proceed?</p></div>
        <div class="modal-footer">
            <button class="btn btn-secondary" id="modalCancelBtn"><i class="fa fa-times"></i> Cancel</button>
            <button class="btn btn-primary"   id="modalConfirmBtn"><i class="fa fa-check"></i> Confirm</button>
        </div>
    </div>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>
