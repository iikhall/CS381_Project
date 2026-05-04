<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (isLoggedIn()) { header('Location: dashboard.php'); exit(); }

$errors = [];
$old    = ['full_name' => '', 'student_id' => '', 'email' => '', 'role' => 'student'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $old = [
        'full_name'  => trim($_POST['full_name']  ?? ''),
        'student_id' => strtoupper(trim($_POST['student_id'] ?? '')),
        'email'      => trim($_POST['email'] ?? ''),
        'role'       => in_array($_POST['role'] ?? '', ['student', 'admin']) ? $_POST['role'] : 'student',
    ];
    $password         = $_POST['password']         ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (strlen($old['full_name']) < 3)
        $errors['full_name'] = 'Full name must be at least 3 characters.';

    if ($old['role'] === 'student') {
        if (empty($old['student_id']))
            $errors['student_id'] = 'Student ID is required for students.';
        elseif (!preg_match('/^[A-Z0-9]{5,20}$/', $old['student_id']))
            $errors['student_id'] = 'Student ID: 5–20 uppercase alphanumeric characters (e.g. STU2024001).';
        elseif (studentIdExists($pdo, $old['student_id']))
            $errors['student_id'] = 'This Student ID is already registered.';
    }

    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL))
        $errors['email'] = 'Please enter a valid email address.';
    elseif (emailExists($pdo, $old['email']))
        $errors['email'] = 'This email is already registered — try logging in.';

    if (strlen($password) < 6)
        $errors['password'] = 'Password must be at least 6 characters.';

    if ($password !== $confirm_password)
        $errors['confirm_password'] = 'Passwords do not match.';

    if (empty($errors)) {
        $id = registerUser($pdo, $old['full_name'], $old['student_id'], $old['email'], $password, $old['role']);
        if ($id) {
            flash('success', 'Account created! Please log in.');
            header('Location: login.php'); exit();
        }
        $errors['general'] = 'Registration failed. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | UniSchedule</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body { background: #f4f4f4; }
        .reg-page {
            min-height: calc(100vh - 56px);
            display: flex; align-items: center; justify-content: center;
            padding: 2rem 1rem;
        }
        .reg-card {
            background: #fff;
            border: 1px solid #ccc;
            width: 100%; max-width: 500px;
            padding: 2rem;
        }
        .auth-icon-wrap {
            width: 56px; height: 56px;
            background: #00264d;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.4rem; color: #fff;
        }
        .card-title { text-align: center; margin-bottom: .25rem; }
        .card-sub   { text-align: center; color: #555; font-size: .9rem; margin-bottom: 1.5rem; }
        .auth-link { text-align: center; margin-top: 1rem; font-size: .875rem; color: #555; }
        .auth-link a { color: #00264d; }
        @media (max-width: 480px) { .reg-card { padding: 1.5rem 1rem; } }
    </style>
</head>
<body>

<!-- ════════════════════════ NAVIGATION ════════════════════════ -->
<header class="site-header auth-nav">
    <nav class="navbar">
        <div class="container nav-container">
            <a href="index.php" class="nav-logo">
                <i class="fa-solid fa-graduation-cap"></i><span>UniSchedule</span>
            </a>
            <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
                <span></span><span></span><span></span>
            </button>
            <ul class="nav-menu" id="navMenu">
                <li><a href="index.php"    class="nav-link"><i class="fa fa-home"></i> Home</a></li>
                <li><a href="login.php"    class="nav-link btn-ghost"><i class="fa fa-sign-in-alt"></i> Login</a></li>
                <li><a href="register.php" class="nav-link btn-solid active"><i class="fa fa-user-plus"></i> Register</a></li>
            </ul>
        </div>
    </nav>
</header>

<?= renderFlash() ?>

<!-- ════════════════════════ REGISTER CARD ════════════════════════ -->
<div class="reg-page">
    <div class="reg-card">

        <div class="auth-icon-wrap"><i class="fa fa-user-plus"></i></div>
        <h2 class="card-title">Create Your Account</h2>
        <p class="card-sub">Join UniSchedule — it's free</p>

        <?php if (!empty($errors['general'])): ?>
            <div class="alert alert-error">
                <i class="fa fa-exclamation-circle"></i> <?= htmlspecialchars($errors['general']) ?>
                <button class="alert-close" onclick="this.parentElement.remove()"><i class="fa fa-times"></i></button>
            </div>
        <?php endif; ?>

        <form id="registerForm" method="POST" action="register.php" novalidate>
            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
            <input type="hidden" name="role" id="roleInput" value="<?= htmlspecialchars($old['role']) ?>">

            <!-- Role selector -->
            <div class="role-tabs" role="group" aria-label="Account type">
                <button type="button" class="role-tab <?= $old['role'] === 'student' ? 'active' : '' ?>" data-role="student">
                    <i class="fa fa-user-graduate"></i> Student
                </button>
                <button type="button" class="role-tab <?= $old['role'] === 'admin' ? 'active' : '' ?>" data-role="admin">
                    <i class="fa fa-user-shield"></i> Admin / Staff
                </button>
            </div>

            <!-- Full name -->
            <div class="form-group">
                <label class="form-label" for="full_name">Full Name <span class="required">*</span></label>
                <div class="input-group">
                    <i class="fa fa-user input-icon"></i>
                    <input type="text" id="full_name" name="full_name"
                           class="form-control <?= isset($errors['full_name']) ? 'is-invalid' : '' ?>"
                           placeholder="Your full name"
                           value="<?= htmlspecialchars($old['full_name']) ?>" required>
                </div>
                <?php if (isset($errors['full_name'])): ?>
                    <div class="form-error"><i class="fa fa-exclamation-circle"></i> <?= htmlspecialchars($errors['full_name']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Student ID (hidden for admin) -->
            <div class="form-group" id="studentIdGroup" style="display:<?= $old['role'] === 'admin' ? 'none' : 'block' ?>;">
                <label class="form-label" for="student_id">Student ID <span class="required">*</span></label>
                <div class="input-group">
                    <i class="fa fa-id-card input-icon"></i>
                    <input type="text" id="student_id" name="student_id"
                           class="form-control <?= isset($errors['student_id']) ? 'is-invalid' : '' ?>"
                           placeholder="e.g. STU2024001"
                           value="<?= htmlspecialchars($old['student_id']) ?>"
                           style="text-transform:uppercase;">
                </div>
                <?php if (isset($errors['student_id'])): ?>
                    <div class="form-error"><i class="fa fa-exclamation-circle"></i> <?= htmlspecialchars($errors['student_id']) ?></div>
                <?php else: ?>
                    <div class="form-hint">Format: letters and numbers only, e.g. STU2024001</div>
                <?php endif; ?>
            </div>

            <!-- Email -->
            <div class="form-group">
                <label class="form-label" for="email">Email Address <span class="required">*</span></label>
                <div class="input-group">
                    <i class="fa fa-envelope input-icon"></i>
                    <input type="email" id="email" name="email"
                           class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                           placeholder="you@university.edu"
                           value="<?= htmlspecialchars($old['email']) ?>"
                           autocomplete="email" required>
                </div>
                <?php if (isset($errors['email'])): ?>
                    <div class="form-error"><i class="fa fa-exclamation-circle"></i> <?= htmlspecialchars($errors['email']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Password row -->
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="password">Password <span class="required">*</span></label>
                    <div class="input-group">
                        <i class="fa fa-lock input-icon"></i>
                        <input type="password" id="password" name="password"
                               class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                               placeholder="Min. 6 characters"
                               autocomplete="new-password" required>
                        <button type="button" class="input-icon-right password-toggle" aria-label="Show/hide">
                            <i class="fa fa-eye"></i>
                        </button>
                    </div>
                    <div class="strength-bar"><div class="strength-fill"></div></div>
                    <div class="strength-text"></div>
                    <?php if (isset($errors['password'])): ?>
                        <div class="form-error"><i class="fa fa-exclamation-circle"></i> <?= htmlspecialchars($errors['password']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label" for="confirm_password">Confirm Password <span class="required">*</span></label>
                    <div class="input-group">
                        <i class="fa fa-lock input-icon"></i>
                        <input type="password" id="confirm_password" name="confirm_password"
                               class="form-control <?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>"
                               placeholder="Repeat password"
                               autocomplete="new-password" required>
                    </div>
                    <?php if (isset($errors['confirm_password'])): ?>
                        <div class="form-error"><i class="fa fa-exclamation-circle"></i> <?= htmlspecialchars($errors['confirm_password']) ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-block btn-lg" style="margin-top:.25rem;">
                <i class="fa fa-user-plus"></i> Create Account
            </button>
        </form>

        <div class="auth-link">Already have an account? <a href="login.php">Sign in here</a></div>

    </div>
</div>

<script src="assets/js/script.js"></script>
<script>
    /* Sync role tab → hidden input → show/hide Student ID field */
    document.querySelectorAll('.role-tab').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.role-tab').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const role = btn.dataset.role;
            document.getElementById('roleInput').value = role;
            document.getElementById('studentIdGroup').style.display = role === 'student' ? 'block' : 'none';
        });
    });
</script>
</body>
</html>
