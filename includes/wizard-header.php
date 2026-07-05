<?php
$currentStep = $currentStep ?? 1;
$totalSteps = 8;
$percentage = ($currentStep / $totalSteps) * 100;

$steps = [
    1 => ['label' => 'Personal', 'url' => 'personal.php', 'icon' => '<i class="bi bi-person-fill"></i>'],
    2 => ['label' => 'Education', 'url' => 'education.php', 'icon' => '<i class="bi bi-mortarboard-fill"></i>'],
    3 => ['label' => 'Experience', 'url' => 'experience.php', 'icon' => '<i class="bi bi-briefcase-fill"></i>'],
    4 => ['label' => 'Projects', 'url' => 'projects.php', 'icon' => '<i class="bi bi-code-slash"></i>'],
    5 => ['label' => 'Skills', 'url' => 'skills.php', 'icon' => '<i class="bi bi-stars"></i>'],
    6 => ['label' => 'Certs', 'url' => 'certificates.php', 'icon' => '<i class="bi bi-award-fill"></i>'],
    7 => ['label' => 'Links', 'url' => 'social.php', 'icon' => '<i class="bi bi-link-45deg"></i>'],
    8 => ['label' => 'Theme', 'url' => 'preview.php', 'icon' => '<i class="bi bi-palette-fill"></i>'],
];
?>

<div class="wizard-header-wrapper">
    <div class="wizard-top-nav">
        <div class="logo" style="display: flex; align-items: center; gap: 8px;">
            <img src="<?= BASE_URL ?>assets/images/logo.png" alt="Cloud Card" style="width: 28px; height: 28px; border-radius: 8px;">
            Cloud Card
        </div>
        <div style="flex: 1; display: flex; align-items: center; margin: 0 40px;">
            <span class="text-sm text-secondary" style="margin-right: 16px; white-space: nowrap;">Step <?= $currentStep ?> of <?= $totalSteps ?></span>
            <div class="wizard-progress-bar" style="flex: 1; border-radius: 4px; overflow: hidden; background: var(--bg-alt);">
                <div class="wizard-progress-fill" style="width: <?= $percentage ?>%"></div>
            </div>
            <span class="text-sm font-semibold" style="margin-left: 16px; color: var(--primary);"><?= round($percentage) ?>%</span>
        </div>
    </div>
    
    <div class="wizard-tabs-container">
        <div class="wizard-tabs">
            <?php foreach ($steps as $num => $step): ?>
                <a href="<?= $num <= $currentStep ? $step['url'] : '#' ?>"
                   class="wizard-tab <?= $num === $currentStep ? 'active' : '' ?> <?= $num < $currentStep ? 'completed' : '' ?>">
                    <?= $step['icon'] ?>
                    <?= $step['label'] ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

