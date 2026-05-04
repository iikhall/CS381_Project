<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

requireLogin();

/* ── Handle POST actions ─────────────────────────────────── */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $action = $_POST['action'] ?? '';
    $id     = filter_input(INPUT_POST, 'appointment_id', FILTER_VALIDATE_INT);

    if ($action === 'cancel' && $id) {
        $byId = isAdmin() ? 0 : $_SESSION['user_id'];
        if (cancelAppointment($pdo, $id, $byId))
            flash('success', 'Appointment cancelled successfully.');
        else
            flash('error', 'Could not cancel this appointment.');
    }

    if ($action === 'approve' && $id && isAdmin()) {
        if (approveAppointment($pdo, $id))
            flash('success', 'Appointment approved.');
        else
            flash('error', 'Could not approve this appointment.');
    }

    if ($action === 'delete' && $id && isAdmin()) {
        if (deleteAppointment($pdo, $id))
            flash('success', 'Appointment deleted.');
        else
            flash('error', 'Could not delete this appointment.');
    }

    header('Location: appointments.php'); exit();
}

/* ── Fetch appointments ──────────────────────────────────── */
$filterStatus = $_GET['status'] ?? 'all';
$validFilters = ['all', 'pending', 'approved', 'cancelled'];
if (!in_array($filterStatus, $validFilters)) $filterStatus = 'all';

if (isAdmin()) {
    $all = getAllAppointments($pdo);
} else {
    $all = getStudentAppointments($pdo, $_SESSION['user_id']);
}

// Apply status filter
if ($filterStatus !== 'all') {
    $all = array_values(array_filter($all, fn($a) => $a['status'] === $filterStatus));
}

$counts = ['all' => 0, 'pending' => 0, 'approved' => 0, 'cancelled' => 0];
$source = isAdmin() ? getAllAppointments($pdo) : getStudentAppointments($pdo, $_SESSION['user_id']);
$counts['all'] = count($source);
foreach ($source as $a) { $counts[$a['status']] = ($counts[$a['status']] ?? 0) + 1; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments | UniSchedule</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body { background: #f4f4f4; }
        .act-btns { display: flex; gap: .35rem; flex-wrap: wrap; }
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
                <?php if (isStudent()): ?>
                    <li><a href="booking.php"      class="nav-link"><i class="fa fa-calendar-plus"></i> Book</a></li>
                    <li><a href="appointments.php" class="nav-link active"><i class="fa fa-calendar-check"></i> My Appointments</a></li>
                <?php endif; ?>
                <?php if (isAdmin()): ?>
                    <li><a href="appointments.php" class="nav-link active"><i class="fa fa-calendar-alt"></i> Appointments</a></li>
                    <li><a href="admin.php"         class="nav-link"><i class="fa fa-cog"></i> Admin Panel</a></li>
                <?php endif; ?>
                <li class="nav-dropdown">
                    <button class="nav-link dropdown-toggle" id="userDropBtn">
                        <i class="fa fa-user-circle"></i>
                        <?= htmlspecialchars($_SESSION['user_name'] ?? '') ?>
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

<!-- ════════════════════════ PAGE BANNER ════════════════════════ -->
<section class="page-banner">
    <div class="container">
        <div class="banner-inner">
            <div>
                <h1><i class="fa fa-calendar-check"></i>
                    <?= isAdmin() ? 'All Appointments' : 'My Appointments' ?>
                </h1>
                <p>
                    <?= isAdmin()
                        ? 'Review, approve, or cancel any student appointment.'
                        : 'Track and manage all your booked appointments.' ?>
                </p>
            </div>
            <?php if (isStudent()): ?>
                <a href="booking.php" class="btn btn-outline-white">
                    <i class="fa fa-calendar-plus"></i> Book New
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<main style="padding-bottom:3rem;">
<div class="container">

    <!-- Status filter tabs -->
    <div class="filter-tabs">
        <?php
        $tabs = [
            'all'       => ['label' => 'All',       'icon' => 'list'],
            'pending'   => ['label' => 'Pending',   'icon' => 'hourglass-half'],
            'approved'  => ['label' => 'Approved',  'icon' => 'check-circle'],
            'cancelled' => ['label' => 'Cancelled', 'icon' => 'times-circle'],
        ];
        foreach ($tabs as $key => $t):
            $active = $filterStatus === $key ? 'active' : '';
        ?>
            <a href="appointments.php?status=<?= $key ?>" class="filter-tab <?= $active ?>">
                <i class="fa fa-<?= $t['icon'] ?>"></i>
                <?= $t['label'] ?>
                <span class="cnt"><?= $counts[$key] ?></span>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Appointments table -->
    <div class="card">
        <div class="card-header">
            <h3>
                <i class="fa fa-table"></i>
                <?= ucfirst($filterStatus) ?> Appointments
                <span class="badge badge-secondary" style="font-size:.8rem;"><?= count($all) ?></span>
            </h3>
        </div>
        <div class="card-body" style="padding:0;">
            <?php if ($all): ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <?php if (isAdmin()): ?><th>Student</th><?php endif; ?>
                            <th>Staff / Service</th>
                            <th>Department</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Notes</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($all as $i => $a): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <?php if (isAdmin()): ?>
                                <td>
                                    <strong><?= htmlspecialchars($a['student_name']) ?></strong><br>
                                    <small class="text-muted"><?= htmlspecialchars($a['student_code']) ?></small>
                                </td>
                            <?php endif; ?>
                            <td><strong><?= htmlspecialchars($a['staff_name'] ?? $a['service_name'] ?? '—') ?></strong></td>
                            <td><?= htmlspecialchars($a['department'] ?? '—') ?></td>
                            <td><?= formatDate($a['slot_date']) ?></td>
                            <td><?= formatTime($a['slot_time']) ?></td>
                            <td style="max-width:180px;">
                                <span style="font-size:.8rem;color:#64748b;">
                                    <?= htmlspecialchars(mb_strimwidth($a['notes'] ?? '—', 0, 60, '…')) ?>
                                </span>
                            </td>
                            <td><?= statusBadge($a['status']) ?></td>
                            <td>
                                <div class="act-btns">
                                    <?php if (isAdmin() && $a['status'] === 'pending'): ?>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                                            <input type="hidden" name="action" value="approve">
                                            <input type="hidden" name="appointment_id" value="<?= $a['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-success"
                                                    data-confirm="Approve this appointment?">
                                                <i class="fa fa-check"></i> Approve
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <?php if ($a['status'] !== 'cancelled'): ?>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                                            <input type="hidden" name="action" value="cancel">
                                            <input type="hidden" name="appointment_id" value="<?= $a['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-warning"
                                                    data-confirm="Cancel this appointment? The time slot will be freed.">
                                                <i class="fa fa-ban"></i> Cancel
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <?php if (isAdmin()): ?>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="appointment_id" value="<?= $a['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                    data-confirm="Permanently delete this appointment record?">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
                <div class="empty-state" style="padding:3rem;">
                    <i class="fa fa-calendar-times" style="font-size:2.5rem;color:#cbd5e1;"></i>
                    <h4 style="margin:1rem 0 .5rem;">No <?= $filterStatus !== 'all' ? $filterStatus . ' ' : '' ?>appointments found</h4>
                    <p style="color:#94a3b8;margin:0;">
                        <?php if (isStudent()): ?>
                            <a href="booking.php" class="btn btn-primary btn-sm" style="margin-top:.75rem;">
                                <i class="fa fa-plus"></i> Book Your First Appointment
                            </a>
                        <?php else: ?>
                            No appointments match the selected filter.
                        <?php endif; ?>
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>
</main>

<!-- Confirm modal -->
<div class="modal-overlay" id="confirmModal">
    <div class="modal">
        <div class="modal-header">
            <h4><i class="fa fa-question-circle" style="color:#f59e0b;"></i> Confirm Action</h4>
            <button class="modal-close" id="modalCloseBtn"><i class="fa fa-times"></i></button>
        </div>
        <div class="modal-body"><p id="modalMessage">Are you sure?</p></div>
        <div class="modal-footer">
            <button class="btn btn-secondary" id="modalCancelBtn"><i class="fa fa-times"></i> No, Cancel</button>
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
</body>
</html>
