<?php
$currentStep = 6;
require_once '../config/config.php';
requireLogin();

$pageTitle = 'Certificates';
$bodyClass = 'bg-alt';
include '../includes/header.php';
?>

<?php include '../includes/wizard-header.php'; ?>

<main class="wizard-content">
    <h1 class="wizard-title">Certificates</h1>
    <p class="wizard-subtitle">Add your certifications and credentials.</p>

    <div id="certificates-list" class="dynamic-list" data-api="certificates.php" data-has-file="true"></div>

    <button type="button" class="btn btn-secondary" data-add-item="certificates">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg> Add Certificate
    </button>

    <template id="certificates-template">
        <div class="dynamic-item" data-id="">
            <button type="button" class="btn-icon btn-remove-item" data-delete-item title="Delete">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
            <div style="margin-bottom: 16px; font-weight: 600;">New Certificate</div>

            <div class="form-grid">
                <div class="form-group">
                    <label>TITLE <span style="color:var(--danger)">*</span></label>
                    <input type="text" name="title" class="input" required>
                </div>
                <div class="form-group">
                    <label>ORGANIZATION</label>
                    <input type="text" name="organization" class="input">
                </div>
            </div>
            <div class="form-grid mt-4">
                <div class="form-group">
                    <label>ISSUE DATE</label>
                    <input type="date" name="issue_date" class="input">
                </div>
                <div class="form-group">
                    <label>CREDENTIAL URL</label>
                    <input type="url" name="credential_url" class="input" placeholder="https://...">
                </div>
            </div>
            <div class="form-group mt-4">
                <label>CERTIFICATE IMAGE</label>
                <input type="file" name="certificate_image" class="input" accept="image/jpeg,image/png,image/webp">
            </div>
            <div class="mt-4">
                <button type="button" class="btn btn-primary btn-sm" data-save-item>Save</button>
            </div>
        </div>
    </template>
</main>

<div class="wizard-footer">
    <div class="wizard-footer-inner">
        <a href="<?= BASE_URL ?>dashboard.php" class="btn btn-ghost">Cancel</a>
        <a href="<?= BASE_URL ?>wizard/social.php" class="btn btn-primary">Continue &gt;</a>
    </div>
</div>

<?php
$extraJs = 'wizard.js';
include '../includes/footer.php';
?>
