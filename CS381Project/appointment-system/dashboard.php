<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

requireLogin();

$userId = $_SESSION['user_id'];
$user   = getUserById($pdo, $userId);

if (isAdmin()) {
    $stats    = getDashboardStats($pdo);
    $recentA  = array_slice(getAllAppointments($pdo), 0, 8);
    $openSlots = array_slice(getAvailableSlots($pdo), 0, 6);
} else {
    $sStats   = getStudentStats($pdo, $userId);
    $upcoming = getUpcomingAppointments($pdo, $userId);
    $openSlots = array_slice(getAvailableSlots($pdo), 0, 5);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | UniSchedule</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body { background: #f4f4f4; }
        @media (max-width: 900px) { .dash-grid { grid-template-columns: 1fr; } }
        @media (max-width: 600px) { .stats-row { grid-template-columns: repeat(2,1fr); } }
        @media (max-width: 380px) { .stats-row { grid-template-columns: 1fr; } }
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
                <li><a href="dashboard.php" class="nav-link active"><i class="fa fa-tachometer-alt"></i> Dashboard</a></li>
                <?php if (isStudent()): ?>
                    <li><a href="booking.php"      class="nav-link"><i class="fa fa-calendar-plus"></i> Book</a></li>
                    <li><a href="appointments.php" class="nav-link"><i class="fa fa-calendar-check"></i> My Appointments</a></li>
                <?php endif; ?>
                <?php if (isAdmin()): ?>
                    <li><a href="appointments.php" class="nav-link"><i class="fa fa-calendar-alt"></i> Appointments</a></li>
                    <li><a href="admin.php"         class="nav-link"><i class="fa fa-cog"></i> Admin Panel</a></li>
                <?php endif; ?>
                <li class="nav-dropdown">
                    <button class="nav-link dropdown-toggle" id="userDropBtn">
                        <i class="fa fa-user-circle"></i>
                        <?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?>
                        <i class="fa fa-chevron-down fa-xs"></i>
                    </button>
                    <ul class="dropdown-menu">
                        <li><span class="dropdown-info">
                            <small><?= htmlspecialchars($_SESSION['email'] ?? '') ?></small>
                            <span class="badge badge-<?= isAdmin() ? 'danger' : 'info' ?>"><?= ucfirst($_SESSION['role'] ?? '') ?></span>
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

<!-- ════════════════════════ DASHBOARD HEADER ════════════════════════ -->
<section class="dash-header">
    <div class="container">
        <h1><i class="fa fa-<?= isAdmin() ? 'shield-alt' : 'user-graduate' ?>"></i>
            Welcome, <?= htmlspecialchars($user['full_name'] ?? 'User') ?>!</h1>
        <p>
            <?php if (isAdmin()): ?>
                Admin Dashboard &mdash; manage the university appointment system
            <?php else: ?>
                Student ID: <strong><?= htmlspecialchars($user['student_id'] ?? 'N/A') ?></strong>
                &nbsp;&middot;&nbsp; <?= date('l, F j, Y') ?>
            <?php endif; ?>
        </p>
    </div>
</section>

<main style="padding-bottom:3rem;">
<div class="container">

<?php if (isAdmin()): ?>
<!-- ══════════════ ADMIN DASHBOARD ══════════════ -->

    <!-- Stat cards -->
    <div class="stats-row">
        <div class="stat-card card-primary">
            <div class="stat-icon bg-primary"><i class="fa fa-users"></i></div>
            <div class="stat-info"><h3><?= $stats['total_students'] ?></h3><p>Students</p></div>
        </div>
        <div class="stat-card card-info">
            <div class="stat-icon bg-info"><i class="fa fa-user-tie"></i></div>
            <div class="stat-info"><h3><?= $stats['total_staff'] ?></h3><p>Staff</p></div>
        </div>
        <div class="stat-card card-success">
            <div class="stat-icon bg-success"><i class="fa fa-calendar-check"></i></div>
            <div class="stat-info"><h3><?= $stats['total_bookings'] ?></h3><p>Total Bookings</p></div>
        </div>
        <div class="stat-card card-warning">
            <div class="stat-icon bg-warning"><i class="fa fa-hourglass-half"></i></div>
            <div class="stat-info"><h3><?= $stats['pending'] ?></h3><p>Pending</p></div>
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

    <!-- Quick actions -->
    <div class="quick-actions">
        <a href="admin.php#slots"        class="btn btn-primary"><i class="fa fa-calendar-plus"></i> Add Slot</a>
        <a href="admin.php#staff"        class="btn btn-accent"><i class="fa fa-user-plus"></i> Add Staff</a>
        <a href="admin.php#services"     class="btn btn-info"><i class="fa fa-plus-circle"></i> Add Service</a>
        <a href="appointments.php"       class="btn btn-warning"><i class="fa fa-tasks"></i> Manage Appointments</a>
        <a href="admin.php#users"        class="btn btn-secondary"><i class="fa fa-users-cog"></i> Manage Users</a>
    </div>

    <div class="dash-grid">
        <!-- Recent appointments table -->
        <div class="card">
            <div class="card-header">
                <h3><i class="fa fa-calendar-check"></i> Recent Appointments</h3>
                <a href="appointments.php" class="btn btn-sm btn-outline">View All</a>
            </div>
            <div class="card-body" style="padding:0;">
                <?php if ($recentA): ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Staff / Service</th>
                                <th>Date &amp; Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($recentA as $a): ?>
                            <tr>
                                <td>
                                    <strong><?= htmlspecialchars($a['student_name']) ?></strong><br>
                                    <small class="text-muted"><?= htmlspecialchars($a['student_code']) ?></small>
                                </td>
                                <td>
                                    <?= htmlspecialchars($a['staff_name'] ?? $a['service_name'] ?? '—') ?>
                                    <?php if (!empty($a['department'])): ?>
                                        <br><small class="text-muted"><?= htmlspecialchars($a['department']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= formatDate($a['slot_date']) ?><br>
                                    <small><?= formatTime($a['slot_time']) ?></small>
                                </td>
                                <td><?= statusBadge($a['status']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fa fa-calendar"></i>
                        <h4>No appointments yet</h4>
                        <p>Appointments will appear here once students start booking.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Open slots -->
        <div class="card">
            <div class="card-header">
                <h3><i class="fa fa-clock"></i> Open Slots</h3>
                <a href="admin.php#slots" class="btn btn-sm btn-outline">Manage</a>
            </div>
            <div class="card-body">
                <?php if ($openSlots): ?>
                    <?php foreach ($openSlots as $s): ?>
                        <div class="slot-row">
                            <div class="info">
                                <strong><?= htmlspecialchars($s['staff_name'] ?? $s['service_name'] ?? '—') ?></strong>
                                <small><?= formatDate($s['slot_date']) ?> &middot; <?= formatTime($s['slot_time']) ?></small>
                            </div>
                            <span class="badge badge-success">Open</span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state" style="padding:1.5rem 0;">
                        <i class="fa fa-calendar-times"></i><p style="margin:.5rem 0 0;">No open slots</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

<?php else: ?>
<!-- ══════════════ STUDENT DASHBOARD ══════════════ -->

    <!-- Stat cards -->
    <div class="stats-row">
        <div class="stat-card card-primary">
            <div class="stat-icon bg-primary"><i class="fa fa-calendar-check"></i></div>
            <div class="stat-info"><h3><?= $sStats['total'] ?? 0 ?></h3><p>Total Bookings</p></div>
        </div>
        <div class="stat-card card-warning">
            <div class="stat-icon bg-warning"><i class="fa fa-hourglass-half"></i></div>
            <div class="stat-info"><h3><?= $sStats['pending'] ?? 0 ?></h3><p>Pending</p></div>
        </div>
        <div class="stat-card card-success">
            <div class="stat-icon bg-success"><i class="fa fa-check-circle"></i></div>
            <div class="stat-info"><h3><?= $sStats['approved'] ?? 0 ?></h3><p>Approved</p></div>
        </div>
        <div class="stat-card card-danger">
            <div class="stat-icon bg-danger"><i class="fa fa-times-circle"></i></div>
            <div class="stat-info"><h3><?= $sStats['cancelled'] ?? 0 ?></h3><p>Cancelled</p></div>
        </div>
    </div>

    <!-- Quick actions -->
    <div class="quick-actions">
        <a href="booking.php"      class="btn btn-primary btn-lg"><i class="fa fa-calendar-plus"></i> Book New Appointment</a>
        <a href="appointments.php" class="btn btn-accent"><i class="fa fa-calendar-check"></i> View My Appointments</a>
    </div>

    <div class="dash-grid">
        <!-- Upcoming appointments -->
        <div class="card">
            <div class="card-header">
                <h3><i class="fa fa-calendar-alt"></i> Upcoming Appointments</h3>
                <a href="appointments.php" class="btn btn-sm btn-outline">View All</a>
            </div>
            <div class="card-body" style="padding:0;">
                <?php if ($upcoming): ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Staff / Service</th>
                                <th>Date &amp; Time</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($upcoming as $a): ?>
                            <tr>
                                <td>
                                    <strong><?= htmlspecialchars($a['staff_name'] ?? $a['service_name'] ?? '—') ?></strong><br>
                                    <small class="text-muted"><?= htmlspecialchars($a['department'] ?? '') ?></small>
                                </td>
                                <td>
                                    <?= formatDate($a['slot_date']) ?><br>
                                    <small><?= formatTime($a['slot_time']) ?></small>
                                </td>
                                <td><?= statusBadge($a['status']) ?></td>
                                <td><a href="appointments.php" class="btn btn-sm btn-secondary"><i class="fa fa-eye"></i></a></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fa fa-calendar-plus"></i>
                        <h4>No upcoming appointments</h4>
                        <p>You have no scheduled appointments yet.</p>
                        <a href="booking.php" class="btn btn-primary btn-sm" style="margin-top:.75rem;">
                            <i class="fa fa-plus"></i> Book One Now
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Available slots sidebar -->
        <div class="card">
            <div class="card-header">
                <h3><i class="fa fa-clock"></i> Available Slots</h3>
                <a href="booking.php" class="btn btn-sm btn-primary">Book</a>
            </div>
            <div class="card-body">
                <?php if ($openSlots): ?>
                    <?php foreach ($openSlots as $s): ?>
                        <div class="slot-row">
                            <div class="info">
                                <strong>
                                    <i class="fa fa-<?= staffRoleIcon($s['staff_role'] ?? 'service') ?>" style="color:#2563eb;font-size:.8rem;"></i>
                                    <?= htmlspecialchars($s['staff_name'] ?? $s['service_name'] ?? '—') ?>
                                </strong>
                                <small><?= formatDate($s['slot_date']) ?> &middot; <?= formatTime($s['slot_time']) ?></small>
                            </div>
                            <a href="booking.php?staff_id=<?= $s['staff_id'] ?>&date=<?= $s['slot_date'] ?>"
                               class="btn btn-sm btn-success">Book</a>
                        </div>
                    <?php endforeach; ?>
                    <div style="text-align:center;margin-top:1rem;">
                        <a href="booking.php" class="btn btn-outline btn-sm">View All Slots</a>
                    </div>
                <?php else: ?>
                    <div class="empty-state" style="padding:1.5rem 0;">
                        <i class="fa fa-calendar-times"></i>
                        <p style="margin:.5rem 0 0;">No open slots right now</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

<?php endif; ?>

</div>
</main>

<!-- ════════════════════════ FOOTER ════════════════════════ -->
<footer class="page-footer">
    &copy; <?= date('Y') ?> UniSchedule &mdash;
    <a href="index.php">Home</a> &middot;
    <a href="logout.php">Logout</a>
</footer>

<script src="assets/js/script.js"></script>
</body>
</html>
