<?php
$currentStep = 8;
require_once '../config/config.php';
requireLogin();

$userId = getCurrentUserId();
$user = $_SESSION['user'];
$profile = getProfileByUserId($pdo, $userId);
$completion = calculateProfileCompletion($pdo, $userId);
$profileUrl = getProfileUrl($user['username']);

$pageTitle = 'Preview & Publish';
$bodyClass = 'bg-alt';
include '../includes/header.php';
?>

<?php include '../includes/wizard-header.php'; ?>

<main class="wizard-content">
    <h1 class="wizard-title">Preview & Publish</h1>
    <p class="wizard-subtitle">Review your Cloud Card before going live.</p>

    <div class="preview-grid mt-4">
        <div class="card" style="text-align: center;">
            <h3 class="text-sm text-secondary mb-4">Profile Completion</h3>
            <div class="completion-ring mx-auto" data-completion="<?= $completion ?>">
                <svg viewBox="0 0 100 100">
                    <circle cx="50" cy="50" r="45" class="completion-bg"/>
                    <circle cx="50" cy="50" r="45" class="completion-fill" style="stroke-dashoffset: <?= 283 - (283 * $completion / 100) ?>"/>
                </svg>
                <span class="completion-text"><?= $completion ?>%</span>
            </div>
            <p class="text-secondary text-sm mt-4">
                <?= $completion >= 80 ? 'Your profile is ready to publish!' : 'Complete more sections to improve your card.' ?>
            </p>
        </div>

        <div class="card">
            <h3 class="text-sm text-secondary mb-4">Your URL</h3>
            <div class="url-box mb-4">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <div style="width: 8px; height: 8px; background: var(--success); border-radius: 50%;"></div>
                    <?= escape($user['username']) ?>.cloudcard.com
                </div>
            </div>
            <a href="<?= escape($profileUrl) ?>" target="_blank" class="link text-sm"><?= escape($profileUrl) ?></a>
        </div>
    </div>

    <div class="card mt-4" style="padding: 0; overflow: hidden; border: 1px solid var(--border);">
        <div style="padding: 16px 24px; border-bottom: 1px solid var(--border); background: var(--card); font-weight: 600;">
            Live Preview
        </div>
        <div class="preview-frame" style="height: 600px; width: 100%;">
            <iframe src="<?= escape($profileUrl) ?>" title="Profile Preview" style="width: 100%; height: 100%; border: none;"></iframe>
        </div>
    </div>
</main>

<div class="wizard-footer">
    <div class="wizard-footer-inner">
        <a href="<?= BASE_URL ?>dashboard.php" class="btn btn-ghost">Cancel</a>
        <form action="<?= BASE_URL ?>api/publish.php" method="POST" style="margin: 0;">
            <?= csrfField() ?>
            <button type="submit" class="btn btn-primary">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 8px;"><path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg> Publish Cloud Card
            </button>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
