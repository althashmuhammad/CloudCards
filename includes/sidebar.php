<?php
$currentPage = $currentPage ?? 'dashboard';
$user = $_SESSION['user'] ?? [];
$profileUrl = getProfileUrl($user['username'] ?? '');
?>

<aside class="sidebar" data-sidebar>
    <div class="sidebar-header">
        <a href="<?= BASE_URL ?>dashboard.php" class="logo">
            <img src="<?= BASE_URL ?>assets/images/logo.png" alt="CloudCard" style="width: 28px; height: 28px; border-radius: 8px;">
            CloudCard
        </a>
    </div>

    <nav class="sidebar-nav">
        <a href="<?= BASE_URL ?>dashboard.php" class="sidebar-link <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
            <span class="sidebar-icon" style="color: #2563EB;"><i class="bi bi-grid-fill"></i></span> Dashboard
        </a>
        <a href="<?= BASE_URL ?>wizard/personal.php" class="sidebar-link <?= $currentPage === 'wizard' ? 'active' : '' ?>">
            <span class="sidebar-icon" style="color: #2563EB;"><i class="bi bi-pencil-square"></i></span> Edit Card
        </a>
        <a href="<?= BASE_URL ?>profile.php?user=<?= escape($user['username'] ?? '') ?>" class="sidebar-link" target="_blank">
            <span class="sidebar-icon" style="color: #2563EB;"><i class="bi bi-eye-fill"></i></span> View Card
        </a>
        <a href="<?= BASE_URL ?>pages/share.php" class="sidebar-link <?= $currentPage === 'share' ? 'active' : '' ?>">
            <span class="sidebar-icon" style="color: #2563EB;"><i class="bi bi-share-fill"></i></span> Share
        </a>
        <a href="<?= BASE_URL ?>pages/settings.php" class="sidebar-link <?= $currentPage === 'settings' ? 'active' : '' ?>">
            <span class="sidebar-icon" style="color: #2563EB;"><i class="bi bi-gear-fill"></i></span> Settings
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="avatar avatar-sm"><?= escape(strtoupper(substr($user['full_name'] ?? 'U', 0, 1))) ?></div>
            <div>
                <div class="sidebar-user-name"><?= escape($user['full_name'] ?? '') ?></div>
                <div class="sidebar-user-url text-secondary"><?= escape($user['username'] ?? '') ?>.cloudcard.com</div>
            </div>
        </div>
        <a href="<?= BASE_URL ?>logout.php" class="sidebar-link sidebar-logout">
            <span class="sidebar-icon" style="color: #2563EB;"><i class="bi bi-box-arrow-right"></i></span> Logout
        </a>
    </div>
</aside>

<div class="sidebar-overlay" data-sidebar-overlay></div>
