<?php
require_once 'includes/auth.php';
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniSchedule | University Appointment Booking</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
  
        body{
            background-image: url('https://rcjy.gov.sa/documents/4571694/5247963/002.jpg/d91f560f-b1d8-d993-3557-214a75df8a8f?t=1742729668304');
            background-size: cover;
            background-position: center bottom ;
            background-repeat: no-repeat;
            height: 100vh; 
            margin: 0;
        }
          
        
        .portal-wrap {
            min-height: calc(100vh - 56px - 40px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 1rem;
        }
        .portal-box {
            background: #ffffff;
            border: 1px solid #ccc;
            padding: 2.5rem 2rem;
            max-width: 420px;
            width: 100%;
            text-align: center;
        }
        .portal-icon {
            font-size: 2rem;
            color: #00264d;
            margin-bottom: 1rem;
        }
        .portal-box h1 {
            font-size: 1.4rem;
            color: #111;
            margin-bottom: .4rem;
        }
        .portal-box p {
            color: #555;
            font-size: .9rem;
            margin-bottom: 1.75rem;
        }
        .portal-actions {
            display: flex;
            flex-direction: column;
            gap: .75rem;
        }
        .portal-footer {
            text-align: center;
            padding: .75rem 1rem;
            font-size: .78rem;
            color: #ffffff;
            background: #00264d;
        }
    </style>
</head>
<body>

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
                <li><a href="index.php" class="nav-link active"><i class="fa fa-home"></i> Home</a></li>
                <?php if (isLoggedIn()): ?>
                    <li><a href="dashboard.php" class="nav-link"><i class="fa fa-tachometer-alt"></i> Dashboard</a></li>
                    <?php if (isStudent()): ?>
                        <li><a href="booking.php"      class="nav-link"><i class="fa fa-calendar-plus"></i> Book</a></li>
                        <li><a href="appointments.php" class="nav-link"><i class="fa fa-calendar-check"></i> My Appointments</a></li>
                    <?php endif; ?>
                    <?php if (isAdmin()): ?>
                        <li><a href="appointments.php" class="nav-link"><i class="fa fa-calendar-alt"></i> Appointments</a></li>
                        <li><a href="admin.php"        class="nav-link"><i class="fa fa-cog"></i> Admin</a></li>
                    <?php endif; ?>
                    <li class="nav-dropdown">
                        <button class="nav-link dropdown-toggle" id="userDropBtn">
                            <i class="fa fa-user-circle"></i>
                            <?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?>
                            <i class="fa fa-chevron-down fa-xs"></i>
                        </button>
                        <ul class="dropdown-menu">
                            <li><span class="dropdown-info">
                                <strong><?= htmlspecialchars($_SESSION['user_name'] ?? '') ?></strong>
                                <small><?= htmlspecialchars($_SESSION['email'] ?? '') ?></small>
                            </span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a href="logout.php" class="dropdown-item text-danger"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li><a href="login.php"    class="nav-link btn-ghost"><i class="fa fa-sign-in-alt"></i> Login</a></li>
                    <li><a href="register.php" class="nav-link btn-solid"><i class="fa fa-user-plus"></i> Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
</header>

<?= renderFlash() ?>

<main class="main-content">
    <div class="portal-wrap">
        <div class="portal-box">
            <div class="portal-icon"><i class="fa-solid fa-graduation-cap"></i></div>
            <h1>UniSchedule</h1>
            <p>University Appointment Booking System</p>

            <?php if (isLoggedIn()): ?>
                <div class="portal-actions">
                    <?php if (isStudent()): ?>
                        <a href="booking.php" class="btn btn-primary btn-block">
                            <i class="fa fa-calendar-plus"></i> Book an Appointment
                        </a>
                        <a href="appointments.php" class="btn btn-secondary btn-block">
                            <i class="fa fa-calendar-check"></i> My Appointments
                        </a>
                    <?php endif; ?>
                    <a href="dashboard.php" class="btn btn-secondary btn-block">
                        <i class="fa fa-tachometer-alt"></i> Dashboard
                    </a>
                </div>
            <?php else: ?>
                <div class="portal-actions">
                    <a href="login.php" class="btn btn-primary btn-block">
                        <i class="fa fa-sign-in-alt"></i> Login
                    </a>
                    <a href="register.php" class="btn btn-secondary btn-block">
                        <i class="fa fa-user-plus"></i> Register
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<footer class="portal-footer">
   <b> © 2026 UniSchedule — University Appointment System. </b>
</footer>

<script src="assets/js/script.js"></script>
</body>
</html>
