<?php
$currentStep = 7;
require_once '../config/config.php';
requireLogin();

$userId = getCurrentUserId();
$stmt = $pdo->prepare('SELECT platform, url FROM social_links WHERE user_id = ?');
$stmt->execute([$userId]);
$socialLinks = [];
foreach ($stmt->fetchAll() as $link) {
    $socialLinks[$link['platform']] = $link['url'];
}

$platforms = getSocialPlatforms();

$pageTitle = 'Social Links';
$bodyClass = 'bg-alt';
include '../includes/header.php';
?>

<?php include '../includes/wizard-header.php'; ?>

<form id="social-form" class="form" data-api="social.php">
    <main class="wizard-content">
        <h1 class="wizard-title">Social Links</h1>
        <p class="wizard-subtitle">Connect your online presence.</p>

        <?php foreach ($platforms as $key => $label): ?>
            <div class="form-group social-input-group mt-4">
                <label for="<?= $key ?>" style="text-transform: uppercase;"><?= $label ?></label>
                <div style="display: flex; gap: 8px;">
                    <div class="auth-icon" style="width: 44px; height: 44px; margin: 0; border-radius: 8px;">
                        <?php if ($key === 'github'): ?>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"/></svg>
                        <?php elseif ($key === 'linkedin'): ?>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
                        <?php elseif ($key === 'twitter'): ?>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"/></svg>
                        <?php else: ?>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                        <?php endif; ?>
                    </div>
                    <input type="url" id="<?= $key ?>" name="<?= $key ?>" class="input" style="flex: 1;"
                           placeholder="https://..."
                           value="<?= escape($socialLinks[$key] ?? '') ?>">
                </div>
            </div>
        <?php endforeach; ?>
    </main>

    <div class="wizard-footer">
        <div class="wizard-footer-inner">
            <a href="<?= BASE_URL ?>dashboard.php" class="btn btn-ghost">Cancel</a>
            <button type="submit" class="btn btn-primary">Save & Continue &gt;</button>
        </div>
    </div>
</form>

<?php
$extraJs = 'wizard.js';
include '../includes/footer.php';
?>
