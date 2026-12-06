<?php
/** profile.php - every user can change their own password here. */
require_once __DIR__ . '/includes/bootstrap.php';
require_role(['admin', 'registrar', 'teacher']);
$errors = [];

if (is_post()) {
    verify_csrf();
    $current = $_POST['current_password'] ?? ''; $new = $_POST['new_password'] ?? ''; $confirm = $_POST['confirm_password'] ?? '';
    $stmt = db()->prepare('SELECT password_hash FROM users WHERE id = ?');
    $stmt->execute([current_user()['id']]);
    if (!password_verify($current, (string) $stmt->fetchColumn())) $errors[] = 'Your current password is incorrect.';
    if ($m = password_problem($new)) $errors[] = $m;
    if ($new !== $confirm) $errors[] = 'The new passwords do not match.';
    if (!$errors && $new === $current) $errors[] = 'Choose a password different from the current one.';
    if (!$errors) {
        db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([password_hash($new, PASSWORD_DEFAULT), current_user()['id']]);
        session_regenerate_id(true);
        log_activity('Password changed', current_user()['username']);
        flash('success', 'Your password was changed.');
        redirect('profile.php');
    }
}
$page_title = 'My account';
$active = '';
require __DIR__ . '/includes/header.php';
?>
<div class="grid-2">
<div class="card"><div class="profile-head"><div class="profile-avatar"><?= e(initials(current_user()['full_name'])) ?></div>
    <div><h2><?= e(current_user()['full_name']) ?></h2><p class="muted" style="margin:0"><?= e(current_user()['username']) ?> · <?= e(ucfirst(current_user()['role'])) ?></p></div></div></div>
<form method="post" class="card" novalidate><?= csrf_field() ?><div class="card-head"><h3>Change password</h3></div>
    <?php if ($errors): ?><div class="alert alert-error" role="alert"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <div class="form-grid" style="grid-template-columns:1fr">
        <div class="field"><label for="current_password">Current password</label><input type="password" id="current_password" name="current_password" autocomplete="current-password" required></div>
        <div class="field"><label for="new_password">New password</label><input type="password" id="new_password" name="new_password" autocomplete="new-password" required><span class="hint">At least 8 characters with letters and numbers.</span></div>
        <div class="field"><label for="confirm_password">Confirm new password</label><input type="password" id="confirm_password" name="confirm_password" autocomplete="new-password" required></div></div>
    <div class="form-actions"><button class="btn" type="submit"><?= icon('check') ?> Update password</button></div></form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
