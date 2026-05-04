<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (isLoggedIn()) { header('Location: dashboard.php'); exit(); }

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $email    = trim($_POST['email']    ?? '');
    $password =      $_POST['password'] ?? '';

    if (empty($email)){ $errors['email']= 'Email address is required.'; }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors['email'] = 'Please enter a valid email address.'; }
    if (empty($password)){ $errors['password'] = 'Password is required.'; }

    if (empty($errors)) {
        if (login($pdo, $email, $password)) {
            flash('success', 'Welcome back, ' . $_SESSION['user_name'] . '!');
            header('Location: dashboard.php'); exit();
        } else {
            $errors['general'] = 'Invalid email or password. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | UniSchedule</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body { background: #f4f4f4; }
        .login-page {
            min-height: calc(100vh - 56px);
            display: flex; align-items: center; justify-content: center;
            padding: 2rem 1rem;
        }
        .login-card {
            background: #fff;
            border: 1px solid #ccc;
            width: 100%; max-width: 440px;
            padding: 2rem;
        }
        .auth-icon-wrap {
            width: 56px; height: 56px;
            background: #00264d;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.4rem; color: #fff;
        }
        .login-card .card-title { text-align: center; margin-bottom: .25rem; }
        .login-card .card-sub   { text-align: center; color: #555; font-size: .9rem; margin-bottom: 1.5rem; }
        .demo-box {
            background: #f8f8f8;
            border: 1px solid #ccc;
            padding: .75rem 1rem;
            font-size: .8rem; color: #333;
            margin-top: 1rem;
            display: flex; gap: .5rem; align-items: flex-start;
        }
        .demo-box code { background: #e8e8e8; padding: .05rem .3rem; font-family: monospace; }
        .auth-link { text-align: center; margin-top: 1.2rem; font-size: .875rem; color: #555; }
        .auth-link a { color: #00264d; }
        .divider-line { display: flex; align-items: center; gap: .75rem; margin: 1.2rem 0; }
        .divider-line::before, .divider-line::after { content: ''; flex: 1; height: 1px; background: #ccc; }
        .divider-line span { font-size: .78rem; color: #999; }
        @media (max-width: 480px) { .login-card { padding: 1.5rem 1rem; } }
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
                <li><a href="login.php"    class="nav-link btn-ghost active"><i class="fa fa-sign-in-alt"></i> Login</a></li>
                <li><a href="register.php" class="nav-link btn-solid"><i class="fa fa-user-plus"></i> Register</a></li>
            </ul>
        </div>
    </nav>
</header>

<?= renderFlash() ?>

<!-- ════════════════════════ LOGIN CARD ════════════════════════ -->
<div class="login-page">
    <div class="login-card">

        <div class="auth-icon-wrap"><i class="fa fa-lock"></i></div>
        <h2 class="card-title">Welcome Back</h2>
        <p class="card-sub">Sign in to your UniSchedule account</p>

        <?php if (!empty($errors['general'])): ?>
            <div class="alert alert-error">
                <i class="fa fa-exclamation-circle"></i>
                <?= htmlspecialchars($errors['general']) ?>
                <button class="alert-close" onclick="this.parentElement.remove()"><i class="fa fa-times"></i></button>
            </div>
        <?php endif; ?>

        <form id="loginForm" method="POST" action="login.php" novalidate>
            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

            <!-- Email -->
            <div class="form-group">
                <label class="form-label" for="email">Email Address <span class="required">*</span></label>
                <div class="input-group">
                    <i class="fa fa-envelope input-icon"></i>
                    <input type="email" id="email" name="email"
                           class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                           placeholder="you@university.edu"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                           autocomplete="email" required>
                </div>
                <?php if (isset($errors['email'])): ?>
                    <div class="form-error"><i class="fa fa-exclamation-circle"></i> <?= htmlspecialchars($errors['email']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Password -->
            <div class="form-group">
                <label class="form-label" for="password">Password <span class="required">*</span></label>
                <div class="input-group">
                    <i class="fa fa-key input-icon"></i>
                    <input type="password" id="password" name="password"
                           class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                           placeholder="Enter your password"
                           autocomplete="current-password" required>
                    <button type="button" class="input-icon-right password-toggle" aria-label="Show/hide password">
                        <i class="fa fa-eye"></i>
                    </button>
                </div>
                <?php if (isset($errors['password'])): ?>
                    <div class="form-error"><i class="fa fa-exclamation-circle"></i> <?= htmlspecialchars($errors['password']) ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary btn-block btn-lg" style="margin-top:.5rem;">
                <i class="fa fa-sign-in-alt"></i> Sign In
            </button>
        </form>

        <div class="divider-line"><span>New here?</span></div>

        <a href="register.php" class="btn btn-outline btn-block">
            <i class="fa fa-user-plus"></i> Create an Account
        </a>

        <div class="demo-box">
            <i class="fa fa-info-circle" style="margin-top:.1rem;flex-shrink:0;"></i>
            <div>
                <strong>Demo credentials</strong><br>
                Admin &nbsp;: <code>admin@university.edu</code> / <code>password</code><br>
                Student: <code>alice.johnson@student.edu</code> / <code>password</code>
            </div>
        </div>

        <div class="auth-link">
            Don't have an account? <a href="register.php">Register here</a>
        </div>

    </div>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>
