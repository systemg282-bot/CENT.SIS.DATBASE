<?php
/** logout.php - ends the session and returns to the login page. */
require_once __DIR__ . '/includes/bootstrap.php';
if (is_logged_in()) {
    log_activity('Logout', current_user()['full_name'] . ' logged out');
}
logout_user();
flash('success', 'You have been logged out.');
redirect('login.php');
