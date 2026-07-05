<nav class="navbar">
    <div class="container nav-content">
        <a href="<?= BASE_URL ?>" class="logo">
            <img src="<?= BASE_URL ?>assets/images/logo.png" alt="Cloud Card" style="width: 28px; height: 28px; border-radius: 8px;">
            Cloud Card
        </a>

        <?php if (isLoggedIn()): ?>
            <div class="nav-actions-private">
                <a href="<?= BASE_URL ?>dashboard.php" class="desktop-only">Dashboard</a>
                <a href="<?= BASE_URL ?>pages/share.php" class="desktop-only">Share</a>
                <a href="<?= BASE_URL ?>pages/settings.php" class="desktop-only">Settings</a>
                <a href="<?= BASE_URL ?>wizard/personal.php" class="btn-icon" title="Edit Profile">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </a>
                <a href="<?= BASE_URL ?>logout.php" class="btn-icon btn-icon-danger" title="Logout">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                </a>
            </div>
        <?php else: ?>
            <div class="nav-actions-public">
                <a href="<?= BASE_URL ?>login.php" class="nav-login-link">Login</a>
                <a href="<?= BASE_URL ?>register.php" class="btn btn-primary btn-sm btn-get-started">Get Started</a>
            </div>
        <?php endif; ?>
    </div>
</nav>
