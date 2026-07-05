<?php

require_once 'config/config.php';
requireGuest();

$pageTitle = 'Forgot Password';
include 'includes/header.php';
include 'includes/navbar.php';

$flash = getFlash();
?>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h2>Forgot Password</h2>
            <p class="text-secondary">Enter your email and we'll send you a reset link.</p>
        </div>

        <?php if ($flash): ?>
            <div class="alert alert-<?= escape($flash['type']) ?>"><?= escape($flash['message']) ?></div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>api/forgot-password.php" method="POST" class="form">
            <?= csrfField() ?>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="input" placeholder="you@example.com" required>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Send Reset Link</button>
        </form>

        <p class="auth-footer">
            <a href="<?= BASE_URL ?>login.php">Back to login</a>
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
