<?php
$currentStep = 2;
require_once '../config/config.php';
requireLogin();

$pageTitle = 'Education';
$bodyClass = 'bg-alt';
include '../includes/header.php';
?>

<?php include '../includes/wizard-header.php'; ?>

<main class="wizard-content">
    <h1 class="wizard-title">Education</h1>
    <p class="wizard-subtitle">Add your academic background.</p>

    <div id="education-list" class="dynamic-list" data-api="education.php"></div>

    <button type="button" class="btn btn-secondary" data-add-item="education">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg> Add Education
    </button>

    <template id="education-template">
        <div class="dynamic-item" data-id="">
            <button type="button" class="btn-icon btn-remove-item" data-delete-item title="Delete">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
            <div style="margin-bottom: 16px; font-weight: 600;">New Education</div>
            
            <div class="form-grid">
                <div class="form-group">
                    <label>INSTITUTION <span style="color:var(--danger)">*</span></label>
                    <input type="text" name="institution" class="input" required>
                </div>
                <div class="form-group">
                    <label>DEGREE</label>
                    <input type="text" name="degree" class="input" placeholder="Bachelor's">
                </div>
            </div>
            <div class="form-grid mt-4">
                <div class="form-group">
                    <label>FIELD OF STUDY</label>
                    <input type="text" name="field_of_study" class="input">
                </div>
                <div class="form-group">
                    <label>GRADE</label>
                    <input type="text" name="grade" class="input" placeholder="3.8 GPA">
                </div>
            </div>
            <div class="form-grid mt-4">
                <div class="form-group">
                    <label>START YEAR</label>
                    <input type="number" name="start_year" class="input" min="1950" max="2030">
                </div>
                <div class="form-group">
                    <label>END YEAR</label>
                    <input type="number" name="end_year" class="input" min="1950" max="2030">
                </div>
            </div>
            <div class="form-group mt-4">
                <label>DESCRIPTION</label>
                <textarea name="description" class="input textarea" rows="3"></textarea>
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
        <a href="<?= BASE_URL ?>wizard/experience.php" class="btn btn-primary">Continue &gt;</a>
    </div>
</div>

<?php
$extraJs = 'wizard.js';
include '../includes/footer.php';
?>
