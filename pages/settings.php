<?php

require_once '../config/config.php';
requireLogin();

$user = $_SESSION['user'];
$userId = getCurrentUserId();
$profile = getProfileByUserId($pdo, $userId);

$pageTitle = 'Settings';
$currentPage = 'settings';
$bodyClass = 'app-layout';
include '../includes/header.php';
include '../includes/sidebar.php';
?>

<main class="main-content">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px;">
        <div class="page-header" style="margin-bottom: 0;">
            <h1 style="font-size: 1.8rem; font-weight: 700; color: #0F172A; line-height: 1.2;">Settings</h1>
            <p style="color: #64748B; margin-top: 4px; font-size: 0.95rem;">Manage your account and profile preferences</p>
        </div>
        <!-- Light/Dark Mode Switcher -->
        <div style="width: 40px; height: 40px; border: 1px solid var(--border); border-radius: 12px; display: flex; align-items: center; justify-content: center; background: #fff; cursor: pointer; color: var(--text-muted);" onclick="alert('Theme toggle feature coming soon!')">
            <i class="bi bi-brightness-high" style="font-size: 1.1rem;"></i>
        </div>
    </div>

    <div class="settings-container">
        <!-- Account Settings Card -->
        <div class="card" style="padding: 32px 24px;">
            <div class="settings-card-header">
                <div class="settings-card-icon" style="background: #EFF6FF; color: #2563EB;">
                    <i class="bi bi-person"></i>
                </div>
                <div>
                    <h3 class="settings-card-title">Account Settings</h3>
                    <p class="settings-card-subtitle">Update your personal information and account details</p>
                </div>
            </div>
            
            <form id="account-form" class="form" data-settings-form data-action="update_account">
                <div class="settings-input-group">
                    <div class="settings-input-label">
                        <i class="bi bi-person"></i> Full Name
                    </div>
                    <input type="text" id="full_name" name="full_name" class="settings-input-field" value="<?= escape($user['full_name']) ?>" required>
                </div>

                <div class="settings-input-group">
                    <div class="settings-input-label">
                        <i class="bi bi-envelope"></i> Email Address
                    </div>
                    <input type="email" id="email" name="email" class="settings-input-field" value="<?= escape($user['email']) ?>" required>
                </div>

                <div class="settings-input-group settings-input-group-disabled">
                    <div class="settings-input-label">
                        <i class="bi bi-at"></i> Username
                    </div>
                    <input type="text" class="settings-input-field" value="<?= escape($user['username']) ?>" disabled>
                </div>
                <span style="font-size: 0.75rem; color: var(--text-muted); display: block; margin-top: -12px; margin-bottom: 24px; padding-left: 4px;">Username cannot be changed</span>

                <button type="submit" class="btn btn-primary" style="background: #2563EB; border-color: #2563EB; font-weight: 600; width: 100%; padding: 12px; justify-content: center; display: flex; align-items: center; gap: 8px;">
                    <i class="bi bi-floppy"></i> Save Changes
                </button>
            </form>
        </div>

        <!-- Change Password Card -->
        <div class="card" style="padding: 32px 24px;">
            <div class="settings-card-header">
                <div class="settings-card-icon" style="background: #F5F3FF; color: #7C3AED;">
                    <i class="bi bi-lock"></i>
                </div>
                <div>
                    <h3 class="settings-card-title">Change Password</h3>
                    <p class="settings-card-subtitle">Ensure your account is using a long, random password to stay secure</p>
                </div>
            </div>

            <form id="password-form" class="form" data-settings-form data-action="change_password">
                <div class="settings-input-group">
                    <div class="settings-input-label">
                        <i class="bi bi-lock"></i> Current Password
                    </div>
                    <input type="password" id="current_password" name="current_password" class="settings-input-field" required>
                    <button type="button" class="btn-toggle-password" onclick="togglePasswordVisibility('current_password', this)">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>

                <div class="settings-input-group">
                    <div class="settings-input-label">
                        <i class="bi bi-lock"></i> New Password
                    </div>
                    <input type="password" id="new_password" name="new_password" class="settings-input-field" minlength="8" required>
                    <button type="button" class="btn-toggle-password" onclick="togglePasswordVisibility('new_password', this)">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>

                <div class="settings-input-group">
                    <div class="settings-input-label">
                        <i class="bi bi-lock"></i> Confirm New Password
                    </div>
                    <input type="password" id="confirm_password" name="confirm_password" class="settings-input-field" minlength="8" required>
                    <button type="button" class="btn-toggle-password" onclick="togglePasswordVisibility('confirm_password', this)">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>

                <button type="submit" class="btn btn-primary" style="background: #7C3AED; border-color: #7C3AED; font-weight: 600; width: 100%; padding: 12px; justify-content: center; display: flex; align-items: center; gap: 8px;">
                    <i class="bi bi-shield-lock"></i> Update Password
                </button>
            </form>
        </div>

        <!-- Resume Card -->
        <div class="card" style="padding: 32px 24px;">
            <div class="settings-card-header">
                <div class="settings-card-icon" style="background: #ECFDF5; color: #10B981;">
                    <i class="bi bi-file-earmark-pdf"></i>
                </div>
                <div>
                    <h3 class="settings-card-title">Resume</h3>
                    <p class="settings-card-subtitle">Upload your latest resume (PDF format)</p>
                </div>
            </div>

            <?php if (!empty($profile['resume_path'])): ?>
                <div style="background: #F8FAFC; border: 1px solid var(--border); border-radius: var(--radius); padding: 12px 16px; display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                    <span style="font-size: 0.85rem; font-weight: 500; color: var(--text-secondary);"><i class="bi bi-file-earmark-check" style="margin-right: 6px;"></i> Current resume uploaded</span>
                    <a href="<?= UPLOAD_URL . escape($profile['resume_path']) ?>" target="_blank" class="btn btn-sm" style="background: #FFF; color: var(--primary); border: 1px solid var(--border); padding: 6px 12px; font-size: 0.8rem; font-weight: 600; text-decoration: none;">Download</a>
                </div>
            <?php endif; ?>

            <form id="resume-form" class="form" data-settings-form data-action="upload_resume" enctype="multipart/form-data">
                <div class="resume-upload-zone" onclick="document.getElementById('resume').click()">
                    <input type="file" id="resume" name="resume" class="input" accept="application/pdf" style="display: none;" onchange="updateFileNameDisplay(this)">
                    <div style="display: flex; align-items: center; gap: 16px;">
                        <div style="width: 44px; height: 44px; background: #EFF6FF; color: #2563EB; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
                            <i class="bi bi-cloud-arrow-up"></i>
                        </div>
                        <div style="text-align: left;">
                            <h4 id="upload-zone-title" style="font-size: 0.9rem; font-weight: 600; color: #1E40AF; margin-bottom: 2px;">Choose a file or drag and drop</h4>
                            <p style="font-size: 0.75rem; color: #64748B; margin: 0;">PDF format only, max 10MB</p>
                        </div>
                    </div>
                    <div class="btn btn-sm" style="background: #FFF; color: #2563EB; border: 1px solid #BFDBFE; font-size: 0.8rem; font-weight: 600; padding: 6px 12px; border-radius: 8px;">
                        <i class="bi bi-file-earmark-arrow-up"></i> Choose File
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-4" style="background: #10B981; border-color: #10B981; font-weight: 600; width: 100%; padding: 12px; justify-content: center; display: flex; align-items: center; gap: 8px;">
                    <i class="bi bi-upload"></i> Upload Resume
                </button>
            </form>
        </div>

        <!-- Delete Account Card -->
        <div class="card card-danger" style="padding: 32px 24px; border-top: 2px solid var(--danger);">
            <h3 style="font-size: 1.1rem; font-weight: 700; color: var(--danger); margin-bottom: 8px;">Delete Account</h3>
            <p class="text-secondary mb-4" style="font-size: 0.85rem;">This action cannot be undone. All your profile data, experiences, certificates, and media will be permanently deleted.</p>
            
            <form id="delete-form" class="form" data-settings-form data-action="delete_account">
                <div class="settings-input-group" style="border-color: rgba(239, 68, 68, 0.2);">
                    <div class="settings-input-label" style="background: #FFF5F5; color: var(--danger); border-right-color: rgba(239, 68, 68, 0.15);">
                        <i class="bi bi-shield-exclamation"></i> Confirm Password
                    </div>
                    <input type="password" id="delete_password" name="password" class="settings-input-field" required>
                    <button type="button" class="btn-toggle-password" onclick="togglePasswordVisibility('delete_password', this)">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                <button type="submit" class="btn btn-danger" style="width: 100%; padding: 12px; justify-content: center; font-weight: 600; display: flex; align-items: center; gap: 8px;" data-confirm="Are you sure you want to delete your account? This cannot be undone.">
                    <i class="bi bi-trash"></i> Delete Account
                </button>
            </form>
        </div>
    </div>
</main>

<script>
function togglePasswordVisibility(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}

function updateFileNameDisplay(input) {
    const titleEl = document.getElementById('upload-zone-title');
    if (input.files && input.files[0]) {
        titleEl.textContent = 'Selected: ' + input.files[0].name;
    } else {
        titleEl.textContent = 'Choose a file or drag and drop';
    }
}
</script>

<?php include '../includes/footer.php'; ?>
