<?php

require_once '../config/config.php';
requireLogin();

$user = $_SESSION['user'];
$profileUrl = getProfileUrl($user['username']);

$pageTitle = 'Share Your Card';
$currentPage = 'share';
$bodyClass = 'app-layout';
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main class="main-content">
    <div class="page-header">
        <h1>Share Your Cloud Card</h1>
        <p class="text-secondary">Spread your professional identity with one link</p>
    </div>

    <div class="share-grid">
        <div class="card">
            <h3>Your Profile URL</h3>
            <div class="share-url-box">
                <input type="text" class="input" id="profile-url" value="<?= escape($profileUrl) ?>" readonly>
                <button class="btn btn-primary" data-copy-url="#profile-url">Copy URL</button>
            </div>
            <p class="text-secondary mt-2">Future URL: <code><?= escape($user['username']) ?>.cloudcard.com</code></p>
        </div>

        <div class="card">
            <h3>QR Code</h3>
            <div class="qr-container" id="qr-code" data-url="<?= escape($profileUrl) ?>">
                <canvas id="qr-canvas"></canvas>
            </div>
            <p class="text-secondary text-center mt-2">Scan to view your Cloud Card</p>
        </div>

        <div class="card">
            <h3>Share Options</h3>
            <div class="share-buttons">
                <button class="btn btn-secondary" data-copy-url="#profile-url">📋 Copy Link</button>
                <button class="btn btn-secondary" data-native-share data-url="<?= escape($profileUrl) ?>" data-title="My Cloud Card" data-text="Check out my professional Cloud Card!">
                    📤 Share
                </button>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($profileUrl) ?>" target="_blank" class="btn btn-secondary">LinkedIn</a>
                <a href="https://twitter.com/intent/tweet?url=<?= urlencode($profileUrl) ?>&text=Check%20out%20my%20Cloud%20Card!" target="_blank" class="btn btn-secondary">Twitter</a>
            </div>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
