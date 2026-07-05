<?php
$currentStep = 5;
require_once '../config/config.php';
requireLogin();

$pageTitle = 'Skills';
$bodyClass = 'bg-alt';
include '../includes/header.php';
?>

<?php include '../includes/wizard-header.php'; ?>

<main class="wizard-content">
    <h1 class="wizard-title">Skills</h1>
    <p class="wizard-subtitle">Highlight your expertise.</p>

    <div id="skills-list" class="dynamic-list skills-grid" data-api="skills.php"></div>

    <button type="button" class="btn btn-secondary mt-4" data-add-item="skills">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg> Add Skill
    </button>

    <template id="skills-template">
        <div class="dynamic-item skill-item" data-id="">
            <div class="form-row-between">
                <input type="text" name="skill_name" class="input" placeholder="Skill name" style="width: 70%;" required>
                <button type="button" class="btn-icon" data-delete-item title="Delete">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <div class="form-group mt-4">
                <label>PROFICIENCY: <span data-level-label>Advanced</span></label>
                <input type="range" name="skill_level" class="range" min="0" max="100" value="80" data-skill-range>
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
        <a href="<?= BASE_URL ?>wizard/certificates.php" class="btn btn-primary">Continue &gt;</a>
    </div>
</div>

<?php
$extraJs = 'wizard.js';
include '../includes/footer.php';
?>
