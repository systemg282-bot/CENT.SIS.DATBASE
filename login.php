<?php
/** login.php - split-screen login page. Logic first, HTML below. */
require_once __DIR__ . '/includes/bootstrap.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$error = '';
$username = '';

if (is_post()) {
    verify_csrf();
    $username = post_str('username');
    $password = $_POST['password'] ?? '';        // passwords are NOT trimmed

    if ($username === '' || $password === '') {
        $error = 'Please enter your username and password.';
    } else {
        $error = attempt_login($username, $password);
        if ($error === '') {
            redirect('dashboard.php');
        }
    }
}
$notices = pull_flashes();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in · <?= e(SYSTEM_NAME) ?></title>
    <link rel="icon" type="image/png" href="<?= e(url('assets/images/favicon.png')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Source+Serif+4:opsz,wght@8..60,600;8..60,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(url('assets/css/login.css')) ?>?v=<?= filemtime(__DIR__ . '/assets/css/login.css') ?>">
</head>
<body>
<div class="login-page">

    <!-- LEFT: school identity -->
    <section class="brand-panel" style="--photo: url('<?= e(url('assets/images/school-gate.jpg')) ?>')">
        <span class="shape shape-ring" aria-hidden="true"></span>
        <span class="shape shape-ring small" aria-hidden="true"></span>
        <span class="shape shape-band" aria-hidden="true"></span>
        <div class="brand-inner">
            <div class="brand-top">
                <span class="logo-badge"><img src="<?= e(url('assets/images/logo.png')) ?>" alt="<?= e(SYSTEM_NAME) ?> logo"></span>
                <span class="brand-system"><?= e(SYSTEM_NAME) ?></span>
            </div>
            <div class="brand-copy">
                <p class="eyebrow"><?= e(SCHOOL_TAGLINE) ?></p>
                <h1><?= e(SCHOOL_NAME) ?></h1>
                <p class="lead">One trusted place for enrollment, class records, grades and attendance, from Kindergarten to Grade 6.</p>
                <ul class="highlights">
                    <li><?= icon('enrollment', 20) ?><span>Enrollment &amp; student records</span></li>
                    <li><?= icon('grades', 20) ?><span>Grades &amp; report cards</span></li>
                    <li><?= icon('attendance', 20) ?><span>Daily attendance</span></li>
                </ul>
            </div>
            <p class="brand-foot"><?= e(SCHOOL_ADDRESS) ?></p>
        </div>
    </section>

    <!-- RIGHT: sign-in form -->
    <section class="form-panel">
        <div class="form-wrap">

            <h2>Welcome back</h2>
            <p class="sub">Sign in with your school staff account to continue.</p>

            <?php foreach ($notices as $n): ?>
                <div class="notice notice-<?= e($n['type']) ?>" role="status"><?= e($n['message']) ?></div>
            <?php endforeach; ?>
            <?php if ($error !== ''): ?>
                <div class="notice notice-error" role="alert" id="loginError"><?= icon('x', 18) ?> <?= e($error) ?></div>
            <?php endif; ?>

            <form method="post" action="" id="loginForm" novalidate>
                <?= csrf_field() ?>
                <div class="input-group">
                    <label for="username">Username</label>
                    <div class="input-box">
                        <?= icon('students', 18) ?>
                        <input type="text" id="username" name="username" value="<?= e($username) ?>" autocomplete="username"
                               autocapitalize="none" spellcheck="false" required autofocus
                               <?= $error !== '' ? 'aria-invalid="true" aria-describedby="loginError"' : '' ?>>
                    </div>
                </div>
                <div class="input-group">
                    <label for="password">Password</label>
                    <div class="input-box">
                        <?= icon('shield', 18) ?>
                        <input type="password" id="password" name="password" autocomplete="current-password" required
                               <?= $error !== '' ? 'aria-invalid="true" aria-describedby="loginError"' : '' ?>>
                        <button type="button" class="toggle-pass" id="togglePass" aria-label="Show password" aria-pressed="false"><?= icon('eye', 18) ?></button>
                    </div>
                    <small class="caps-warning" id="capsWarning" hidden>Caps Lock is on.</small>
                </div>
                <button type="submit" class="login-btn" id="loginBtn">Sign in</button>
            </form>

            <div class="form-links">
                <a href="<?= e(url('apply.php')) ?>">Parent or guardian? Apply for enrollment <span aria-hidden="true">→</span></a>
                <p>Forgot your password? Please contact the school administrator.</p>
            </div>
        </div>
    </section>
</div>
<script src="<?= e(url('assets/js/login.js')) ?>"></script>
</body>
</html>
