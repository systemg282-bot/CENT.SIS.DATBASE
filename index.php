<?php
/** index.php - entry point: send visitors to the dashboard (if logged in) or the login page. */
require_once __DIR__ . '/includes/bootstrap.php';
redirect(is_logged_in() ? 'dashboard.php' : 'login.php');
