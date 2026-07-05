<?php

require_once 'config/config.php';
requireGuest();

$token = $_GET['token'] ?? '';
if (empty($token)) {
    setFlash('error', 'Invalid reset link.');
    redirect(BASE_URL . 'forgot-password.php');
}

$reset = verifyPasswordResetToken($pdo, $token);
if (!$reset) {
    setFlash('error', 'This reset link has expired or is invalid.');
    redirect(BASE_URL . 'forgot-password.php');
}

$pageTitle = 'Reset Password';
include 'includes/header.php';
include 'includes/navbar.php';

$flash = getFlash();
?>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h2>Reset Password</h2>
            <p class="text-secondary">Enter your new password below.</p>
        </div>

        <?php if ($flash): ?>
            <div class="alert alert-<?= escape($flash['type']) ?>"><?= escape($flash['message']) ?></div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>api/reset-password.php" method="POST" class="form">
            <?= csrfField() ?>
            <input type="hidden" name="token" value="<?= escape($token) ?>">

            <div class="form-group">
                <label for="password">New Password</label>
                <input type="password" id="password" name="password" class="input" placeholder="Min. 8 characters" minlength="8" required>
            </div>

            <div class="form-group">
                <label for="password_confirm">Confirm Password</label>
                <input type="password" id="password_confirm" name="password_confirm" class="input" placeholder="Confirm password" minlength="8" required>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Reset Password</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
