<?php
// ── Input helpers ─────────────────────────────────────────────
function clean(string $value): string {
    return htmlspecialchars(strip_tags(trim($value)), ENT_QUOTES, 'UTF-8');
}

// ── Users ─────────────────────────────────────────────────────
function getUserById(PDO $pdo, int $id): array|false {
    $stmt = $pdo->prepare('SELECT id, full_name, student_id, email, role, created_at FROM users WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getAllUsers(PDO $pdo): array {
    return $pdo->query(
        'SELECT id, full_name, student_id, email, role, created_at FROM users ORDER BY role, full_name'
    )->fetchAll();
}

function getAllStudents(PDO $pdo): array {
    $stmt = $pdo->prepare('SELECT id, full_name, student_id, email, created_at FROM users WHERE role = ? ORDER BY full_name');
    $stmt->execute(['student']);
    return $stmt->fetchAll();
}

function deleteUser(PDO $pdo, int $userId): bool {
    $stmt = $pdo->prepare('DELETE FROM users WHERE id = ? AND role != ?');
    return $stmt->execute([$userId, 'admin']);
}

function emailExists(PDO $pdo, string $email, ?int $excludeId = null): bool {
    if ($excludeId) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
        $stmt->execute([$email, $excludeId]);
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
    }
    return (bool)$stmt->fetch();
}

function studentIdExists(PDO $pdo, string $studentId, ?int $excludeId = null): bool {
    if ($excludeId) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE student_id = ? AND id != ?');
        $stmt->execute([$studentId, $excludeId]);
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE student_id = ?');
        $stmt->execute([$studentId]);
    }
    return (bool)$stmt->fetch();
}

function registerUser(PDO $pdo, string $fullName, string $studentId, string $email, string $password, string $role = 'student'): int {
    $stmt = $pdo->prepare(
        'INSERT INTO users (full_name, student_id, email, password, role) VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $fullName,
        $role === 'student' ? $studentId : null,
        $email,
        password_hash($password, PASSWORD_DEFAULT),
        $role
    ]);
    return (int)$pdo->lastInsertId();
}

// ── Staff ─────────────────────────────────────────────────────
function getAllStaff(PDO $pdo): array {
    return $pdo->query(
        'SELECT * FROM staff ORDER BY role, name'
    )->fetchAll();
}

function getStaffByRole(PDO $pdo, string $role): array {
    $stmt = $pdo->prepare('SELECT * FROM staff WHERE role = ? ORDER BY name');
    $stmt->execute([$role]);
    return $stmt->fetchAll();
}

function getStaffById(PDO $pdo, int $id): array|false {
    $stmt = $pdo->prepare('SELECT * FROM staff WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function addStaff(PDO $pdo, string $name, string $department, string $role, string $email): bool {
    $stmt = $pdo->prepare(
        'INSERT INTO staff (name, department, role, email) VALUES (?, ?, ?, ?)'
    );
    return $stmt->execute([$name, $department, $role, $email]);
}

function updateStaff(PDO $pdo, int $id, string $name, string $department, string $role, string $email): bool {
    $stmt = $pdo->prepare(
        'UPDATE staff SET name = ?, department = ?, role = ?, email = ? WHERE id = ?'
    );
    return $stmt->execute([$name, $department, $role, $email, $id]);
}

function deleteStaff(PDO $pdo, int $id): bool {
    $stmt = $pdo->prepare('DELETE FROM staff WHERE id = ?');
    return $stmt->execute([$id]);
}

// ── Services ──────────────────────────────────────────────────
function getAllServices(PDO $pdo): array {
    return $pdo->query('SELECT * FROM services ORDER BY service_name')->fetchAll();
}

function getServiceById(PDO $pdo, int $id): array|false {
    $stmt = $pdo->prepare('SELECT * FROM services WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function addService(PDO $pdo, string $name, string $description): bool {
    $stmt = $pdo->prepare('INSERT INTO services (service_name, description) VALUES (?, ?)');
    return $stmt->execute([$name, $description]);
}

function updateService(PDO $pdo, int $id, string $name, string $description): bool {
    $stmt = $pdo->prepare('UPDATE services SET service_name = ?, description = ? WHERE id = ?');
    return $stmt->execute([$name, $description, $id]);
}

function deleteService(PDO $pdo, int $id): bool {
    $stmt = $pdo->prepare('DELETE FROM services WHERE id = ?');
    return $stmt->execute([$id]);
}

// ── Time Slots ────────────────────────────────────────────────
function getAvailableDates(PDO $pdo, int $staffId): array {
    $stmt = $pdo->prepare(
        'SELECT DISTINCT slot_date FROM time_slots
         WHERE staff_id = ? AND availability_status = ? AND slot_date >= CURDATE()
         ORDER BY slot_date ASC'
    );
    $stmt->execute([$staffId, 'available']);
    return array_column($stmt->fetchAll(), 'slot_date');
}

function getAvailableSlots(PDO $pdo, ?int $staffId = null, ?string $date = null): array {
    $sql = "SELECT ts.*, s.name AS staff_name, s.department, s.role AS staff_role,
                   sv.service_name
            FROM time_slots ts
            LEFT JOIN staff    s  ON ts.staff_id   = s.id
            LEFT JOIN services sv ON ts.service_id = sv.id
            WHERE ts.availability_status = 'available'
              AND ts.slot_date >= CURDATE()";
    $params = [];

    if ($staffId) {
        $sql .= ' AND ts.staff_id = ?';
        $params[] = $staffId;
    }
    if ($date) {
        $sql .= ' AND ts.slot_date = ?';
        $params[] = $date;
    }
    $sql .= ' ORDER BY ts.slot_date, ts.slot_time';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function getAllSlots(PDO $pdo): array {
    return $pdo->query(
        "SELECT ts.*, s.name AS staff_name, s.department,
                sv.service_name
         FROM time_slots ts
         LEFT JOIN staff    s  ON ts.staff_id   = s.id
         LEFT JOIN services sv ON ts.service_id = sv.id
         ORDER BY ts.slot_date DESC, ts.slot_time"
    )->fetchAll();
}

function getSlotById(PDO $pdo, int $id): array|false {
    $stmt = $pdo->prepare(
        "SELECT ts.*, s.name AS staff_name, sv.service_name
         FROM time_slots ts
         LEFT JOIN staff    s  ON ts.staff_id   = s.id
         LEFT JOIN services sv ON ts.service_id = sv.id
         WHERE ts.id = ?"
    );
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function addSlot(PDO $pdo, int $staffId, int $serviceId, string $date, string $time): bool {
    $stmt = $pdo->prepare(
        'INSERT INTO time_slots (staff_id, service_id, slot_date, slot_time) VALUES (?, ?, ?, ?)'
    );
    return $stmt->execute([$staffId, $serviceId, $date, $time]);
}

function updateSlotStatus(PDO $pdo, int $slotId, string $status): bool {
    $stmt = $pdo->prepare('UPDATE time_slots SET availability_status = ? WHERE id = ?');
    return $stmt->execute([$status, $slotId]);
}

function deleteSlot(PDO $pdo, int $slotId): bool {
    $stmt = $pdo->prepare('DELETE FROM time_slots WHERE id = ?');
    return $stmt->execute([$slotId]);
}

// ── Appointments ──────────────────────────────────────────────
function getStudentAppointments(PDO $pdo, int $studentId): array {
    $stmt = $pdo->prepare(
        "SELECT a.*, ts.slot_date, ts.slot_time, ts.availability_status,
                s.name AS staff_name, s.department,
                sv.service_name
         FROM appointments a
         JOIN time_slots ts ON a.slot_id    = ts.id
         LEFT JOIN staff    s  ON ts.staff_id   = s.id
         LEFT JOIN services sv ON ts.service_id = sv.id
         WHERE a.student_id = ?
         ORDER BY ts.slot_date DESC, ts.slot_time DESC"
    );
    $stmt->execute([$studentId]);
    return $stmt->fetchAll();
}

function getUpcomingAppointments(PDO $pdo, int $studentId): array {
    $stmt = $pdo->prepare(
        "SELECT a.*, ts.slot_date, ts.slot_time,
                s.name AS staff_name, s.department,
                sv.service_name
         FROM appointments a
         JOIN time_slots ts ON a.slot_id    = ts.id
         LEFT JOIN staff    s  ON ts.staff_id   = s.id
         LEFT JOIN services sv ON ts.service_id = sv.id
         WHERE a.student_id = ?
           AND a.status != 'cancelled'
           AND ts.slot_date >= CURDATE()
         ORDER BY ts.slot_date, ts.slot_time
         LIMIT 5"
    );
    $stmt->execute([$studentId]);
    return $stmt->fetchAll();
}

function getAllAppointments(PDO $pdo): array {
    return $pdo->query(
        "SELECT a.*, ts.slot_date, ts.slot_time,
                u.full_name AS student_name, u.student_id AS student_code,
                s.name AS staff_name, s.department,
                sv.service_name
         FROM appointments a
         JOIN users      u  ON a.student_id  = u.id
         JOIN time_slots ts ON a.slot_id     = ts.id
         LEFT JOIN staff    s  ON ts.staff_id    = s.id
         LEFT JOIN services sv ON ts.service_id  = sv.id
         ORDER BY a.created_at DESC"
    )->fetchAll();
}

function getAppointmentById(PDO $pdo, int $id): array|false {
    $stmt = $pdo->prepare(
        "SELECT a.*, ts.slot_date, ts.slot_time,
                u.full_name AS student_name,
                s.name AS staff_name,
                sv.service_name
         FROM appointments a
         JOIN users      u  ON a.student_id  = u.id
         JOIN time_slots ts ON a.slot_id     = ts.id
         LEFT JOIN staff    s  ON ts.staff_id    = s.id
         LEFT JOIN services sv ON ts.service_id  = sv.id
         WHERE a.id = ?"
    );
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function bookAppointment(PDO $pdo, int $studentId, int $slotId, string $notes): bool {
    // Verify slot is still available
    $stmt = $pdo->prepare("SELECT id FROM time_slots WHERE id = ? AND availability_status = 'available'");
    $stmt->execute([$slotId]);
    if (!$stmt->fetch()) return false;

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('INSERT INTO appointments (student_id, slot_id, notes) VALUES (?, ?, ?)');
        $stmt->execute([$studentId, $slotId, $notes]);
        updateSlotStatus($pdo, $slotId, 'booked');
        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        return false;
    }
}

function cancelAppointment(PDO $pdo, int $appointmentId, int $studentId): bool {
    // Students can only cancel their own; admins pass 0 to bypass check
    $stmt = $studentId
        ? $pdo->prepare("SELECT slot_id FROM appointments WHERE id = ? AND student_id = ? AND status != 'cancelled'")
        : $pdo->prepare("SELECT slot_id FROM appointments WHERE id = ? AND status != 'cancelled'");

    if ($studentId) {
        $stmt->execute([$appointmentId, $studentId]);
    } else {
        $stmt->execute([$appointmentId]);
    }

    $appt = $stmt->fetch();
    if (!$appt) return false;

    $pdo->beginTransaction();
    try {
        $upd = $pdo->prepare("UPDATE appointments SET status = 'cancelled' WHERE id = ?");
        $upd->execute([$appointmentId]);
        updateSlotStatus($pdo, $appt['slot_id'], 'available');
        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        return false;
    }
}

function approveAppointment(PDO $pdo, int $appointmentId): bool {
    $stmt = $pdo->prepare("UPDATE appointments SET status = 'approved' WHERE id = ? AND status = 'pending'");
    return $stmt->execute([$appointmentId]);
}

function deleteAppointment(PDO $pdo, int $appointmentId): bool {
    // Free the slot first
    $row = getAppointmentById($pdo, $appointmentId);
    if ($row) {
        updateSlotStatus($pdo, $row['slot_id'], 'available');
    }
    $stmt = $pdo->prepare('DELETE FROM appointments WHERE id = ?');
    return $stmt->execute([$appointmentId]);
}

// ── Dashboard stats ───────────────────────────────────────────
function getDashboardStats(PDO $pdo): array {
    return [
        'total_students'  => $pdo->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn(),
        'total_staff'     => $pdo->query('SELECT COUNT(*) FROM staff')->fetchColumn(),
        'total_bookings'  => $pdo->query('SELECT COUNT(*) FROM appointments')->fetchColumn(),
        'pending'         => $pdo->query("SELECT COUNT(*) FROM appointments WHERE status='pending'")->fetchColumn(),
        'approved'        => $pdo->query("SELECT COUNT(*) FROM appointments WHERE status='approved'")->fetchColumn(),
        'cancelled'       => $pdo->query("SELECT COUNT(*) FROM appointments WHERE status='cancelled'")->fetchColumn(),
        'available_slots' => $pdo->query("SELECT COUNT(*) FROM time_slots WHERE availability_status='available' AND slot_date >= CURDATE()")->fetchColumn(),
    ];
}

function getStudentStats(PDO $pdo, int $studentId): array {
    $stmt = $pdo->prepare("SELECT
        COUNT(*) AS total,
        SUM(status='pending')   AS pending,
        SUM(status='approved')  AS approved,
        SUM(status='cancelled') AS cancelled
        FROM appointments WHERE student_id = ?");
    $stmt->execute([$studentId]);
    return $stmt->fetch();
}

// ── Flash HTML renderer (call inside each page's <body>) ──────
function renderFlash(): string {
    $html = '';
    $map  = [
        'success' => ['check-circle',       'alert-success'],
        'error'   => ['exclamation-circle',  'alert-error'],
        'warning' => ['exclamation-triangle','alert-warning'],
        'info'    => ['info-circle',         'alert-info'],
    ];
    foreach (array_keys($map) as $key) {
        $msg = flash($key);
        if (!$msg) continue;
        [$icon, $cls] = $map[$msg['type']];
        $text = htmlspecialchars($msg['message']);
        $html .= "<div class=\"alert {$cls}\" role=\"alert\">
                    <i class=\"fa fa-{$icon}\"></i> {$text}
                    <button class=\"alert-close\" onclick=\"this.parentElement.remove()\" aria-label=\"Close\">
                        <i class=\"fa fa-times\"></i>
                    </button>
                  </div>";
    }
    return $html;
}

// ── Formatting helpers ────────────────────────────────────────
function statusBadge(string $status): string {
    $map = [
        'pending'   => 'badge-warning',
        'approved'  => 'badge-success',
        'cancelled' => 'badge-danger',
        'available' => 'badge-info',
        'booked'    => 'badge-dark',
    ];
    $cls = $map[$status] ?? 'badge-secondary';
    return '<span class="badge ' . $cls . '">' . ucfirst($status) . '</span>';
}

function formatDate(string $date): string {
    return date('D, M j, Y', strtotime($date));
}

function formatTime(string $time): string {
    return date('g:i A', strtotime($time));
}

function staffRoleIcon(string $role): string {
    $icons = [
        'lecturer' => 'fa-chalkboard-teacher',
        'advisor'  => 'fa-user-tie',
        'service'  => 'fa-concierge-bell',
    ];
    return $icons[$role] ?? 'fa-user';
}
