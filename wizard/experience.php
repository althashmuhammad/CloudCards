<?php
$currentStep = 3;
require_once '../config/config.php';
requireLogin();

$pageTitle = 'Experience';
$bodyClass = 'bg-alt';
include '../includes/header.php';
?>

<?php include '../includes/wizard-header.php'; ?>

<main class="wizard-content">
    <h1 class="wizard-title">Experience</h1>
    <p class="wizard-subtitle">Share your work history.</p>

    <div id="experience-list" class="dynamic-list" data-api="experience.php"></div>

    <button type="button" class="btn btn-secondary" data-add-item="experience">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg> Add Experience
    </button>

    <template id="experience-template">
        <div class="dynamic-item" data-id="">
            <button type="button" class="btn-icon btn-remove-item" data-delete-item title="Delete">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
            <div style="margin-bottom: 16px; font-weight: 600;">New Experience</div>

            <div class="form-grid">
                <div class="form-group">
                    <label>COMPANY <span style="color:var(--danger)">*</span></label>
                    <input type="text" name="company" class="input" required>
                </div>
                <div class="form-group">
                    <label>POSITION <span style="color:var(--danger)">*</span></label>
                    <input type="text" name="position" class="input" required>
                </div>
            </div>
            <div class="form-grid mt-4">
                <div class="form-group">
                    <label>EMPLOYMENT TYPE</label>
                    <select name="employment_type" class="input select">
                        <option value="">Select</option>
                        <option value="Full-time">Full-time</option>
                        <option value="Part-time">Part-time</option>
                        <option value="Contract">Contract</option>
                        <option value="Freelance">Freelance</option>
                        <option value="Internship">Internship</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>LOCATION</label>
                    <input type="text" name="location" class="input">
                </div>
            </div>
            <div class="form-grid mt-4">
                <div class="form-group">
                    <label>START DATE</label>
                    <input type="date" name="start_date" class="input">
                </div>
                <div class="form-group">
                    <label>END DATE</label>
                    <input type="date" name="end_date" class="input" data-end-date>
                </div>
            </div>
            <div class="form-group mt-4">
                <label class="checkbox-label" style="text-transform: none;">
                    <input type="checkbox" name="is_current" value="1" data-current-job>
                    <span>Currently working here</span>
                </label>
            </div>
            <div class="form-group mt-4">
                <label>DESCRIPTION</label>
                <textarea name="description" class="input textarea" rows="4"></textarea>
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
        <a href="<?= BASE_URL ?>wizard/projects.php" class="btn btn-primary">Continue &gt;</a>
    </div>
</div>

<?php
$extraJs = 'wizard.js';
include '../includes/footer.php';
?>
