<?php
$currentStep = 1;
require_once '../config/config.php';
requireLogin();

$userId = getCurrentUserId();
$profile = getProfileByUserId($pdo, $userId);
$user = $_SESSION['user'];

$pageTitle = 'Personal Information';
$bodyClass = 'bg-alt';
include '../includes/header.php';
?>

<?php include '../includes/wizard-header.php'; ?>

<form id="wizard-form" action="<?= BASE_URL ?>api/save-personal.php" method="POST" enctype="multipart/form-data" class="form">
    <?= csrfField() ?>
    
    <main class="wizard-content">
        <h1 class="wizard-title">Personal Information</h1>
        <p class="wizard-subtitle">Tell the world who you are.</p>

        <div class="form-group">
            <label>Profile Photo</label>
            <div class="file-upload upload-box" data-file-upload>
                <div class="avatar avatar-xl" id="photo-preview">
                    <?php if (!empty($profile['profile_photo'])): ?>
                        <img src="<?= UPLOAD_URL . escape($profile['profile_photo']) ?>" alt="Profile">
                    <?php else: ?>
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    <?php endif; ?>
                </div>
                <div class="upload-btn-wrapper">
                    <button type="button" class="upload-btn" onclick="this.nextElementSibling.click()">Upload Photo</button>
                    <input type="file" name="profile_photo" accept="image/jpeg,image/png,image/webp" class="file-input" style="display:none;" data-preview="#photo-preview" onchange="previewImage(this)">
                    <span class="form-hint">JPG or PNG, max 5 MB</span>
                </div>
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="full_name">FULL NAME <span style="color:var(--danger)">*</span></label>
                <input type="text" id="full_name" name="full_name" class="input" placeholder="John Doe" value="<?= escape($profile['full_name'] ?? $user['full_name']) ?>" required>
            </div>
            <div class="form-group">
                <label for="headline">PROFESSIONAL TITLE <span style="color:var(--danger)">*</span></label>
                <input type="text" id="headline" name="headline" class="input" placeholder="Software Engineer" value="<?= escape($profile['headline'] ?? '') ?>" required>
            </div>
        </div>

        <div class="form-group mt-4">
            <label for="about">ABOUT</label>
            <textarea id="about" name="about" class="input textarea" placeholder="Passionate software engineer with 3+ years of experience..."><?= escape($profile['about'] ?? '') ?></textarea>
        </div>

        <div class="form-grid mt-4">
            <div class="form-group">
                <label for="email">EMAIL</label>
                <input type="email" id="email" name="email" class="input" placeholder="you@example.com" value="<?= escape($profile['email'] ?? $user['email']) ?>">
            </div>
            <div class="form-group">
                <label for="phone">PHONE</label>
                <input type="tel" id="phone" name="phone" class="input" placeholder="+1 (555) 123-4567" value="<?= escape($profile['phone'] ?? '') ?>">
            </div>
        </div>
        
        <div class="form-group mt-4">
            <label for="location">LOCATION</label>
            <input type="text" id="location" name="location" class="input" placeholder="San Francisco, CA" value="<?= escape($profile['location'] ?? '') ?>">
        </div>
    </main>

    <div class="wizard-footer">
        <div class="wizard-footer-inner">
            <a href="<?= BASE_URL ?>dashboard.php" class="btn btn-ghost">Cancel</a>
            <button type="submit" class="btn btn-primary">Continue &gt;</button>
        </div>
    </div>
</form>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('photo-preview').innerHTML = '<img src="' + e.target.result + '" alt="Profile">';
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php
$extraJs = 'wizard.js';
include '../includes/footer.php';
?>
