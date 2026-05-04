<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

requireAdmin();

/* ════════════════════════════════════════════
   PRG: Handle all POST actions then redirect
   ════════════════════════════════════════════ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $action = $_POST['action'] ?? '';

    /* ── Appointments ── */
    if ($action === 'approve_appt') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        approveAppointment($pdo, $id)
            ? flash('success', 'Appointment approved.')
            : flash('error', 'Could not approve appointment.');
    }
    if ($action === 'cancel_appt') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        cancelAppointment($pdo, $id, 0)
            ? flash('success', 'Appointment cancelled.')
            : flash('error', 'Could not cancel appointment.');
    }
    if ($action === 'delete_appt') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        deleteAppointment($pdo, $id)
            ? flash('success', 'Appointment deleted.')
            : flash('error', 'Could not delete appointment.');
    }

    /* ── Users ── */
    if ($action === 'delete_user') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if ($id === (int)$_SESSION['user_id']) {
            flash('error', 'You cannot delete your own account.');
        } else {
            deleteUser($pdo, $id)
                ? flash('success', 'Student account deleted.')
                : flash('error', 'Could not delete user.');
        }
    }

    /* ── Staff ── */
    if ($action === 'add_staff') {
        $name  = clean($_POST['staff_name']  ?? '');
        $dept  = clean($_POST['staff_dept']  ?? '');
        $role  = in_array($_POST['staff_role'] ?? '', ['lecturer','advisor','service']) ? $_POST['staff_role'] : 'lecturer';
        $email = trim($_POST['staff_email']  ?? '');
        if (!$name || !$dept || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Please fill all staff fields with a valid email.');
        } elseif (addStaff($pdo, $name, $dept, $role, $email)) {
            flash('success', "Staff member «{$name}» added.");
        } else {
            flash('error', 'Could not add staff — email may already exist.');
        }
    }
    if ($action === 'delete_staff') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        deleteStaff($pdo, $id)
            ? flash('success', 'Staff member removed.')
            : flash('error', 'Could not remove staff member.');
    }

    /* ── Services ── */
    if ($action === 'add_service') {
        $name = clean($_POST['service_name'] ?? '');
        $desc = clean($_POST['service_desc'] ?? '');
        if (!$name) {
            flash('error', 'Service name is required.');
        } elseif (addService($pdo, $name, $desc)) {
            flash('success', "Service «{$name}» added.");
        } else {
            flash('error', 'Could not add service.');
        }
    }
    if ($action === 'delete_service') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        deleteService($pdo, $id)
            ? flash('success', 'Service deleted.')
            : flash('error', 'Could not delete service.');
    }

    /* ── Time Slots ── */
    if ($action === 'add_slot') {
        $staffId   = filter_input(INPUT_POST, 'slot_staff',   FILTER_VALIDATE_INT);
        $serviceId = filter_input(INPUT_POST, 'slot_service', FILTER_VALIDATE_INT);
        $date      = $_POST['slot_date'] ?? '';
        $time      = $_POST['slot_time'] ?? '';
        if (!$staffId || !$serviceId || !$date || !$time || $date < date('Y-m-d')) {
            flash('error', 'Please fill all slot fields. Date cannot be in the past.');
        } elseif (addSlot($pdo, $staffId, $serviceId, $date, $time)) {
            flash('success', 'Time slot added.');
        } else {
            flash('error', 'Could not add slot.');
        }
    }
    if ($action === 'delete_slot') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        deleteSlot($pdo, $id)
            ? flash('success', 'Slot deleted.')
            : flash('error', 'Could not delete slot.');
    }

    // PRG redirect — preserve hash for active tab
    $tab = $_POST['tab'] ?? 'overview';
    header("Location: admin.php#{$tab}"); exit();
}

/* ── Fetch all data for display ─────────────────────────────── */
$stats    = getDashboardStats($pdo);
$allAppts = getAllAppointments($pdo);
$allUsers = getAllStudents($pdo);
$allStaff = getAllStaff($pdo);
$allSlots = getAllSlots($pdo);
$allSvc   = getAllServices($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | UniSchedule</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body { background: #f4f4f4; }
        @media (max-width: 900px) { .form-grid-4, .form-grid-3 { grid-template-columns: repeat(2,1fr); } }
        @media (max-width: 600px) {
            .form-grid-4, .form-grid-3, .form-grid-2 { grid-template-columns: 1fr; }
            .tab-btn { padding: .5rem .75rem; font-size: .78rem; }
        }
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
                <li><a href="index.php"        class="nav-link"><i class="fa fa-home"></i> Home</a></li>
                <li><a href="dashboard.php"    class="nav-link"><i class="fa fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="appointments.php" class="nav-link"><i class="fa fa-calendar-alt"></i> Appointments</a></li>
                <li><a href="admin.php"         class="nav-link active"><i class="fa fa-cog"></i> Admin Panel</a></li>
                <li class="nav-dropdown">
                    <button class="nav-link dropdown-toggle" id="userDropBtn">
                        <i class="fa fa-user-circle"></i>
                        <?= htmlspecialchars($_SESSION['user_name'] ?? '') ?>
                        <i class="fa fa-chevron-down fa-xs"></i>
                    </button>
                    <ul class="dropdown-menu">
                        <li><span class="dropdown-info">
                            <small><?= htmlspecialchars($_SESSION['email'] ?? '') ?></small>
                            <span class="badge badge-danger">Admin</span>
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

<!-- ════════════════════════ ADMIN BANNER ════════════════════════ -->
<section class="admin-banner">
    <div class="container">
        <h1><i class="fa fa-shield-alt"></i> Admin Control Panel</h1>
        <p>Manage appointments, staff, services, time slots, and student accounts.</p>
    </div>
</section>

<main style="padding-bottom:3rem;">
<div class="container">

    <!-- ════════════ TAB BUTTONS ════════════ -->
    <div class="admin-tabs" role="tablist">
        <button class="tab-btn active" data-tab="overview"  role="tab"><i class="fa fa-chart-bar"></i> Overview</button>
        <button class="tab-btn"        data-tab="appts"     role="tab"><i class="fa fa-calendar-check"></i> Appointments</button>
        <button class="tab-btn"        data-tab="slots"     role="tab"><i class="fa fa-clock"></i> Time Slots</button>
        <button class="tab-btn"        data-tab="staff"     role="tab"><i class="fa fa-user-tie"></i> Staff</button>
        <button class="tab-btn"        data-tab="services"  role="tab"><i class="fa fa-concierge-bell"></i> Services</button>
        <button class="tab-btn"        data-tab="users"     role="tab"><i class="fa fa-users"></i> Students</button>
    </div>

    <!-- ════════════════════════
         TAB 1: OVERVIEW
         ════════════════════════ -->
    <div class="tab-panel active" id="tab-overview">
        <div class="stats-row">
            <div class="stat-card card-primary">
                <div class="stat-icon bg-primary"><i class="fa fa-users"></i></div>
                <div class="stat-info"><h3><?= $stats['total_students'] ?></h3><p>Students</p></div>
            </div>
            <div class="stat-card card-info">
                <div class="stat-icon bg-info"><i class="fa fa-user-tie"></i></div>
                <div class="stat-info"><h3><?= $stats['total_staff'] ?></h3><p>Staff Members</p></div>
            </div>
            <div class="stat-card card-success">
                <div class="stat-icon bg-success"><i class="fa fa-calendar-check"></i></div>
                <div class="stat-info"><h3><?= $stats['total_bookings'] ?></h3><p>Total Bookings</p></div>
            </div>
            <div class="stat-card card-warning">
                <div class="stat-icon bg-warning"><i class="fa fa-hourglass-half"></i></div>
                <div class="stat-info"><h3><?= $stats['pending'] ?></h3><p>Pending</p></div>
            </div>
            <div class="stat-card card-success">
                <div class="stat-icon bg-success"><i class="fa fa-check-circle"></i></div>
                <div class="stat-info"><h3><?= $stats['approved'] ?></h3><p>Approved</p></div>
            </div>
            <div class="stat-card card-danger">
                <div class="stat-icon bg-danger"><i class="fa fa-times-circle"></i></div>
                <div class="stat-info"><h3><?= $stats['cancelled'] ?></h3><p>Cancelled</p></div>
            </div>
            <div class="stat-card card-purple">
                <div class="stat-icon bg-purple"><i class="fa fa-calendar-alt"></i></div>
                <div class="stat-info"><h3><?= $stats['available_slots'] ?></h3><p>Open Slots</p></div>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem;">
            <a href="#" onclick="activateTab('appts');return false;"   class="btn btn-primary btn-lg"><i class="fa fa-calendar-check"></i> Manage Appointments</a>
            <a href="#" onclick="activateTab('slots');return false;"   class="btn btn-accent btn-lg"><i class="fa fa-clock"></i> Manage Slots</a>
            <a href="#" onclick="activateTab('staff');return false;"   class="btn btn-info btn-lg"><i class="fa fa-user-tie"></i> Manage Staff</a>
            <a href="#" onclick="activateTab('services');return false;" class="btn btn-warning btn-lg"><i class="fa fa-concierge-bell"></i> Manage Services</a>
            <a href="#" onclick="activateTab('users');return false;"   class="btn btn-secondary btn-lg"><i class="fa fa-users"></i> Manage Students</a>
        </div>
    </div>

    <!-- ════════════════════════
         TAB 2: APPOINTMENTS
         ════════════════════════ -->
    <div class="tab-panel" id="tab-appts">
        <div class="card">
            <div class="card-header">
                <h3><i class="fa fa-calendar-check"></i> All Appointments
                    <span class="badge badge-secondary"><?= count($allAppts) ?></span>
                </h3>
                <a href="appointments.php" class="btn btn-sm btn-outline">Full Page View</a>
            </div>
            <div class="card-body" style="padding:0;">
                <?php if ($allAppts): ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th><th>Student</th><th>Staff / Service</th>
                                <th>Date</th><th>Time</th><th>Status</th><th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($allAppts as $i => $a): ?>
                            <tr>
                                <td><?= $i+1 ?></td>
                                <td><strong><?= htmlspecialchars($a['student_name']) ?></strong><br>
                                    <small class="text-muted"><?= htmlspecialchars($a['student_code']) ?></small></td>
                                <td><?= htmlspecialchars($a['staff_name'] ?? $a['service_name'] ?? '—') ?></td>
                                <td><?= formatDate($a['slot_date']) ?></td>
                                <td><?= formatTime($a['slot_time']) ?></td>
                                <td><?= statusBadge($a['status']) ?></td>
                                <td>
                                    <div class="table-actions">
                                        <?php if ($a['status'] === 'pending'): ?>
                                        <form method="POST">
                                            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                                            <input type="hidden" name="action" value="approve_appt">
                                            <input type="hidden" name="id"     value="<?= $a['id'] ?>">
                                            <input type="hidden" name="tab"    value="appts">
                                            <button class="btn btn-sm btn-success" data-confirm="Approve this appointment?">
                                                <i class="fa fa-check"></i>
                                            </button>
                                        </form>
                                        <?php endif; ?>
                                        <?php if ($a['status'] !== 'cancelled'): ?>
                                        <form method="POST">
                                            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                                            <input type="hidden" name="action" value="cancel_appt">
                                            <input type="hidden" name="id"     value="<?= $a['id'] ?>">
                                            <input type="hidden" name="tab"    value="appts">
                                            <button class="btn btn-sm btn-warning" data-confirm="Cancel this appointment?">
                                                <i class="fa fa-ban"></i>
                                            </button>
                                        </form>
                                        <?php endif; ?>
                                        <form method="POST">
                                            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                                            <input type="hidden" name="action" value="delete_appt">
                                            <input type="hidden" name="id"     value="<?= $a['id'] ?>">
                                            <input type="hidden" name="tab"    value="appts">
                                            <button class="btn btn-sm btn-danger" data-confirm="Permanently delete this record?">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                    <div class="empty-state" style="padding:2rem;">
                        <i class="fa fa-calendar"></i><h4>No appointments yet</h4>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ════════════════════════
         TAB 3: TIME SLOTS
         ════════════════════════ -->
    <div class="tab-panel" id="tab-slots">

        <!-- Add slot form -->
        <div class="form-card">
            <h4><i class="fa fa-plus-circle" style="color:#2563eb;"></i> Add New Time Slot</h4>
            <form method="POST" id="addSlotForm">
                <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                <input type="hidden" name="action" value="add_slot">
                <input type="hidden" name="tab"    value="slots">
                <div class="form-grid-4">
                    <div class="form-group" style="margin:0;">
                        <label class="form-label" for="slot_staff">Staff Member</label>
                        <select id="slot_staff" name="slot_staff" class="form-control" required>
                            <option value="">— Select staff —</option>
                            <?php foreach ($allStaff as $s): ?>
                                <option value="<?= $s['id'] ?>">
                                    <?= htmlspecialchars($s['name']) ?> (<?= ucfirst($s['role']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group" style="margin:0;">
                        <label class="form-label" for="slot_service">Service</label>
                        <select id="slot_service" name="slot_service" class="form-control" required>
                            <option value="">— Select service —</option>
                            <?php foreach ($allSvc as $sv): ?>
                                <option value="<?= $sv['id'] ?>"><?= htmlspecialchars($sv['service_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group" style="margin:0;">
                        <label class="form-label" for="slot_date">Date</label>
                        <input type="date" id="slot_date" name="slot_date" class="form-control"
                               min="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="form-group" style="margin:0;">
                        <label class="form-label" for="slot_time">Time</label>
                        <input type="time" id="slot_time" name="slot_time" class="form-control" required>
                    </div>
                    <div style="padding-top:1.7rem;">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fa fa-plus"></i> Add Slot
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Slots table -->
        <div class="card">
            <div class="card-header">
                <h3><i class="fa fa-clock"></i> All Time Slots
                    <span class="badge badge-secondary"><?= count($allSlots) ?></span>
                </h3>
            </div>
            <div class="card-body" style="padding:0;">
                <?php if ($allSlots): ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr><th>#</th><th>Staff</th><th>Service</th><th>Date</th><th>Time</th><th>Status</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($allSlots as $i => $s): ?>
                            <tr>
                                <td><?= $i+1 ?></td>
                                <td><?= htmlspecialchars($s['staff_name'] ?? '—') ?></td>
                                <td><?= htmlspecialchars($s['service_name'] ?? '—') ?></td>
                                <td><?= formatDate($s['slot_date']) ?></td>
                                <td><?= formatTime($s['slot_time']) ?></td>
                                <td><?= statusBadge($s['availability_status']) ?></td>
                                <td>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                                        <input type="hidden" name="action" value="delete_slot">
                                        <input type="hidden" name="id"     value="<?= $s['id'] ?>">
                                        <input type="hidden" name="tab"    value="slots">
                                        <button class="btn btn-sm btn-danger"
                                                data-confirm="Delete this time slot? Any linked appointment will also be removed.">
                                            <i class="fa fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                    <div class="empty-state" style="padding:2rem;">
                        <i class="fa fa-clock"></i><h4>No time slots yet</h4><p>Add the first slot above.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ════════════════════════
         TAB 4: STAFF
         ════════════════════════ -->
    <div class="tab-panel" id="tab-staff">

        <div class="form-card">
            <h4><i class="fa fa-user-plus" style="color:#2563eb;"></i> Add New Staff Member</h4>
            <form method="POST" id="addStaffForm">
                <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                <input type="hidden" name="action" value="add_staff">
                <input type="hidden" name="tab"    value="staff">
                <div class="form-grid-3">
                    <div class="form-group" style="margin:0;">
                        <label class="form-label" for="staff_name">Full Name</label>
                        <input type="text" id="staff_name" name="staff_name" class="form-control"
                               placeholder="Dr. Jane Smith" required>
                    </div>
                    <div class="form-group" style="margin:0;">
                        <label class="form-label" for="staff_dept">Department</label>
                        <input type="text" id="staff_dept" name="staff_dept" class="form-control"
                               placeholder="Computer Science" required>
                    </div>
                    <div class="form-group" style="margin:0;">
                        <label class="form-label" for="staff_role">Role</label>
                        <select id="staff_role" name="staff_role" class="form-control" required>
                            <option value="lecturer">Lecturer</option>
                            <option value="advisor">Advisor</option>
                            <option value="service">Service</option>
                        </select>
                    </div>
                </div>
                <div class="form-grid-2" style="margin-top:1rem;">
                    <div class="form-group" style="margin:0;">
                        <label class="form-label" for="staff_email">Email</label>
                        <input type="email" id="staff_email" name="staff_email" class="form-control"
                               placeholder="j.smith@university.edu" required>
                    </div>
                    <div style="padding-top:1.7rem;">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fa fa-plus"></i> Add Staff Member
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="card">
            <div class="card-header">
                <h3><i class="fa fa-user-tie"></i> Staff Members
                    <span class="badge badge-secondary"><?= count($allStaff) ?></span>
                </h3>
            </div>
            <div class="card-body" style="padding:0;">
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr><th>#</th><th>Name</th><th>Department</th><th>Role</th><th>Email</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($allStaff as $i => $s): ?>
                            <tr>
                                <td><?= $i+1 ?></td>
                                <td><strong><?= htmlspecialchars($s['name']) ?></strong></td>
                                <td><?= htmlspecialchars($s['department']) ?></td>
                                <td><span class="badge badge-info"><?= ucfirst($s['role']) ?></span></td>
                                <td><?= htmlspecialchars($s['email']) ?></td>
                                <td>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                                        <input type="hidden" name="action" value="delete_staff">
                                        <input type="hidden" name="id"     value="<?= $s['id'] ?>">
                                        <input type="hidden" name="tab"    value="staff">
                                        <button class="btn btn-sm btn-danger"
                                                data-confirm="Remove this staff member? Their linked slots will be unlinked.">
                                            <i class="fa fa-trash"></i> Remove
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ════════════════════════
         TAB 5: SERVICES
         ════════════════════════ -->
    <div class="tab-panel" id="tab-services">

        <div class="form-card">
            <h4><i class="fa fa-plus-circle" style="color:#2563eb;"></i> Add New Service</h4>
            <form method="POST" id="addServiceForm">
                <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                <input type="hidden" name="action" value="add_service">
                <input type="hidden" name="tab"    value="services">
                <div class="form-row">
                    <div class="form-group" style="margin:0;">
                        <label class="form-label" for="service_name">Service Name</label>
                        <input type="text" id="service_name" name="service_name" class="form-control"
                               placeholder="e.g. Library Research Support" required>
                    </div>
                    <div class="form-group" style="margin:0;">
                        <label class="form-label" for="service_desc">Description</label>
                        <input type="text" id="service_desc" name="service_desc" class="form-control"
                               placeholder="Brief description of this service">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" style="margin-top:1rem;">
                    <i class="fa fa-plus"></i> Add Service
                </button>
            </form>
        </div>

        <div class="card">
            <div class="card-header">
                <h3><i class="fa fa-concierge-bell"></i> Campus Services
                    <span class="badge badge-secondary"><?= count($allSvc) ?></span>
                </h3>
            </div>
            <div class="card-body" style="padding:0;">
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr><th>#</th><th>Service Name</th><th>Description</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($allSvc as $i => $sv): ?>
                            <tr>
                                <td><?= $i+1 ?></td>
                                <td><strong><?= htmlspecialchars($sv['service_name']) ?></strong></td>
                                <td style="font-size:.85rem;color:#64748b;">
                                    <?= htmlspecialchars(mb_strimwidth($sv['description'] ?? '', 0, 80, '…')) ?>
                                </td>
                                <td>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                                        <input type="hidden" name="action" value="delete_service">
                                        <input type="hidden" name="id"     value="<?= $sv['id'] ?>">
                                        <input type="hidden" name="tab"    value="services">
                                        <button class="btn btn-sm btn-danger"
                                                data-confirm="Delete this service? Linked slots will lose the service reference.">
                                            <i class="fa fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ════════════════════════
         TAB 6: STUDENTS / USERS
         ════════════════════════ -->
    <div class="tab-panel" id="tab-users">
        <div class="card">
            <div class="card-header">
                <h3><i class="fa fa-users"></i> Registered Students
                    <span class="badge badge-secondary"><?= count($allUsers) ?></span>
                </h3>
            </div>
            <div class="card-body" style="padding:0;">
                <?php if ($allUsers): ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr><th>#</th><th>Full Name</th><th>Student ID</th><th>Email</th><th>Registered</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($allUsers as $i => $u): ?>
                            <tr>
                                <td><?= $i+1 ?></td>
                                <td><strong><?= htmlspecialchars($u['full_name']) ?></strong></td>
                                <td><code><?= htmlspecialchars($u['student_id'] ?? '—') ?></code></td>
                                <td><?= htmlspecialchars($u['email']) ?></td>
                                <td><?= date('M j, Y', strtotime($u['created_at'])) ?></td>
                                <td>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                                        <input type="hidden" name="action" value="delete_user">
                                        <input type="hidden" name="id"     value="<?= $u['id'] ?>">
                                        <input type="hidden" name="tab"    value="users">
                                        <button class="btn btn-sm btn-danger"
                                                data-confirm="Delete student «<?= htmlspecialchars($u['full_name']) ?>»? All their appointments will also be deleted.">
                                            <i class="fa fa-user-times"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                    <div class="empty-state" style="padding:2rem;">
                        <i class="fa fa-users"></i><h4>No student accounts yet</h4>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>
</main>

<!-- Confirmation modal -->
<div class="modal-overlay" id="confirmModal">
    <div class="modal">
        <div class="modal-header">
            <h4><i class="fa fa-exclamation-triangle" style="color:#f59e0b;"></i> Confirm Action</h4>
            <button class="modal-close" id="modalCloseBtn"><i class="fa fa-times"></i></button>
        </div>
        <div class="modal-body"><p id="modalMessage">Are you sure you want to proceed?</p></div>
        <div class="modal-footer">
            <button class="btn btn-secondary" id="modalCancelBtn"><i class="fa fa-times"></i> Cancel</button>
            <button class="btn btn-danger"    id="modalConfirmBtn"><i class="fa fa-check"></i> Yes, Proceed</button>
        </div>
    </div>
</div>

<footer class="page-footer">
    &copy; <?= date('Y') ?> UniSchedule &mdash;
    <a href="dashboard.php">Dashboard</a> &middot;
    <a href="logout.php">Logout</a>
</footer>

<script src="assets/js/script.js"></script>
<script>
    /* ── Admin tab switching ─────────────────────────────── */
    const tabBtns   = document.querySelectorAll('.tab-btn');
    const tabPanels = document.querySelectorAll('.tab-panel');

    function activateTab(id) {
        tabBtns.forEach(b => b.classList.toggle('active', b.dataset.tab === id));
        tabPanels.forEach(p => p.classList.toggle('active', p.id === 'tab-' + id));
        history.replaceState(null, '', '#' + id);
    }

    tabBtns.forEach(btn => btn.addEventListener('click', () => activateTab(btn.dataset.tab)));

    /* Restore tab from URL hash on load */
    const hash = location.hash.replace('#', '');
    if (hash && document.getElementById('tab-' + hash)) activateTab(hash);
</script>
</body>
</html>
