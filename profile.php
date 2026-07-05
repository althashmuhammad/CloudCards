<?php

require_once 'config/config.php';

$username = sanitizeString($_GET['user'] ?? '', 50);

if (empty($username)) {
    http_response_code(404);
    include '404.php';
    exit;
}

$user = getUserByUsername($pdo, $username);

if (!$user) {
    http_response_code(404);
    include '404.php';
    exit;
}

$userId = $user['id'];
$profile = getProfileByUserId($pdo, $userId);

if (!$profile) {
    http_response_code(404);
    include '404.php';
    exit;
}

// Record profile view (skip own views)
$viewerIp = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
if (!isLoggedIn() || getCurrentUserId() !== $userId) {
    recordProfileView($pdo, $userId, $viewerIp);
}

$stmt = $pdo->prepare('SELECT * FROM educations WHERE user_id = ? ORDER BY end_year DESC');
$stmt->execute([$userId]);
$educations = $stmt->fetchAll();

$stmt = $pdo->prepare('SELECT * FROM experiences WHERE user_id = ? ORDER BY is_current DESC, start_date DESC');
$stmt->execute([$userId]);
$experiences = $stmt->fetchAll();

$stmt = $pdo->prepare('SELECT * FROM projects WHERE user_id = ? ORDER BY id DESC');
$stmt->execute([$userId]);
$projects = $stmt->fetchAll();

$stmt = $pdo->prepare('SELECT * FROM skills WHERE user_id = ? ORDER BY skill_level DESC');
$stmt->execute([$userId]);
$skills = $stmt->fetchAll();

$stmt = $pdo->prepare('SELECT * FROM certificates WHERE user_id = ? ORDER BY issue_date DESC');
$stmt->execute([$userId]);
$certificates = $stmt->fetchAll();

$stmt = $pdo->prepare('SELECT * FROM social_links WHERE user_id = ?');
$stmt->execute([$userId]);
$socialLinks = $stmt->fetchAll();

$stmt = $pdo->prepare('SELECT * FROM portfolio_media WHERE user_id = ? ORDER BY display_order ASC');
$stmt->execute([$userId]);
$gallery = $stmt->fetchAll();

$photo = $profile['profile_photo'] ?? $user['profile_photo'] ?? null;
$profileUrl = getProfileUrl($user['username']);

$pageTitle = escape($user['full_name']) . ' — Cloud Card';
$pageDescription = escape($profile['headline'] ?? $user['full_name'] . "'s professional profile");
$bodyClass = 'profile-page';
$extraCss = 'profile.css';

include 'includes/header.php';
?>

<div class="profile-hero">
    <div class="container profile-hero-content">
        <div class="profile-hero-card">
            <div class="profile-avatar">
                <?php if ($photo): ?>
                    <img src="<?= UPLOAD_URL . escape($photo) ?>" alt="<?= escape($user['full_name']) ?>">
                <?php else: ?>
                    <span class="avatar-placeholder"><?= escape(strtoupper(substr($user['full_name'], 0, 1))) ?></span>
                <?php endif; ?>
            </div>
            <div class="profile-hero-info">
                <h1><?= escape($user['full_name']) ?></h1>
                <?php if (!empty($profile['headline'])): ?>
                    <p class="profile-headline"><?= escape($profile['headline']) ?></p>
                <?php endif; ?>
                <div class="profile-meta">
                    <?php if (!empty($profile['city']) || !empty($profile['country'])): ?>
                        <span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg> <?= escape(trim(($profile['city'] ?? '') . ', ' . ($profile['country'] ?? ''), ', ')) ?></span>
                    <?php endif; ?>
                    <span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg> <?= escape($user['email']) ?>
                    </span>
                    <?php if (!empty($profile['open_to_work'])): ?>
                        <span style="color: #10B981;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg> Available for work
                        </span>
                    <?php endif; ?>
                </div>
                <div class="profile-hero-actions">
                    <a href="mailto:<?= escape($user['email']) ?>" class="btn btn-primary">Hire Me</a>
                    <?php if (!empty($profile['resume_path'])): ?>
                        <a href="<?= UPLOAD_URL . escape($profile['resume_path']) ?>" class="btn btn-secondary" download>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 6px;"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg> Download Resume
                        </a>
                    <?php endif; ?>
                    <button class="btn btn-secondary" data-copy-url data-url="<?= escape($profileUrl) ?>" title="Copy link">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<main class="profile-main container">
    <?php if (!empty($profile['about'])): ?>
    <section class="profile-section">
        <h2 class="profile-section-title">About</h2>
        <p class="profile-about"><?= nl2br(escape($profile['about'])) ?></p>
    </section>
    <?php endif; ?>

    <?php if (!empty($experiences)): ?>
    <section class="profile-section">
        <h2 class="profile-section-title">Experience</h2>
        <div class="profile-timeline">
            <?php foreach ($experiences as $exp): ?>
            <div class="profile-timeline-item">
                <div class="profile-timeline-marker"></div>
                <div class="profile-timeline-body">
                    <h3><?= escape($exp['position']) ?></h3>
                    <p class="profile-subtitle"><?= escape($exp['company']) ?>
                        <?php if ($exp['employment_type']): ?> · <?= escape($exp['employment_type']) ?><?php endif; ?>
                    </p>
                    <p class="profile-date">
                        <?= formatDate($exp['start_date'], 'M Y') ?> —
                        <?= $exp['is_current'] ? 'Present' : formatDate($exp['end_date'], 'M Y') ?>
                        <?php if ($exp['location']): ?> · <?= escape($exp['location']) ?><?php endif; ?>
                    </p>
                    <?php if ($exp['description']): ?>
                        <p class="profile-desc"><?= nl2br(escape($exp['description'])) ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <?php if (!empty($educations)): ?>
    <section class="profile-section">
        <h2 class="profile-section-title">Education</h2>
        <div class="profile-cards-grid">
            <?php foreach ($educations as $edu): ?>
            <div class="profile-info-card">
                <h3><?= escape($edu['institution']) ?></h3>
                <p class="profile-subtitle">
                    <?= escape($edu['degree'] ?? '') ?>
                    <?php if ($edu['field_of_study']): ?> in <?= escape($edu['field_of_study']) ?><?php endif; ?>
                </p>
                <p class="profile-date">
                    <?= $edu['start_year'] ?? '' ?> — <?= $edu['end_year'] ?? 'Present' ?>
                    <?php if ($edu['grade']): ?> · <?= escape($edu['grade']) ?><?php endif; ?>
                </p>
                <?php if ($edu['description']): ?>
                    <p class="profile-desc"><?= nl2br(escape($edu['description'])) ?></p>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <?php if (!empty($projects)): ?>
    <section class="profile-section">
        <h2 class="profile-section-title">Projects</h2>
        <div class="profile-projects-grid">
            <?php foreach ($projects as $project): ?>
            <div class="profile-project-card">
                <?php if ($project['image']): ?>
                    <div class="profile-project-image">
                        <img src="<?= UPLOAD_URL . escape($project['image']) ?>" alt="<?= escape($project['title']) ?>">
                    </div>
                <?php endif; ?>
                <div class="profile-project-body">
                    <h3><?= escape($project['title']) ?></h3>
                    <?php if ($project['description']): ?>
                        <p><?= escape($project['description']) ?></p>
                    <?php endif; ?>
                    <?php if ($project['technologies']): ?>
                        <div class="profile-tags">
                            <?php foreach (explode(',', $project['technologies']) as $tech): ?>
                                <span class="tag"><?= escape(trim($tech)) ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <div class="profile-project-links">
                        <?php if ($project['github_url']): ?>
                            <a href="<?= escape($project['github_url']) ?>" target="_blank" rel="noopener">GitHub</a>
                        <?php endif; ?>
                        <?php if ($project['live_url']): ?>
                            <a href="<?= escape($project['live_url']) ?>" target="_blank" rel="noopener">Live Demo</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <?php if (!empty($skills)): ?>
    <section class="profile-section">
        <h2 class="profile-section-title">Skills</h2>
        <div class="profile-skills">
            <?php foreach ($skills as $skill): ?>
            <div class="profile-skill">
                <div class="profile-skill-header">
                    <span><?= escape($skill['skill_name']) ?></span>
                    <span style="color: #64748B;"><?= getSkillLevelLabel($skill['skill_level']) ?></span>
                </div>
                <div class="profile-skill-bar">
                    <div class="profile-skill-fill" style="width:<?= (int)$skill['skill_level'] ?>%"></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <?php if (!empty($certificates)): ?>
    <section class="profile-section">
        <h2 class="profile-section-title">Certificates</h2>
        <div class="profile-cards-grid">
            <?php foreach ($certificates as $cert): ?>
            <div class="profile-info-card">
                <?php if ($cert['certificate_image']): ?>
                    <img src="<?= UPLOAD_URL . escape($cert['certificate_image']) ?>" alt="<?= escape($cert['title']) ?>" class="profile-cert-image">
                <?php endif; ?>
                <h3><?= escape($cert['title']) ?></h3>
                <?php if ($cert['organization']): ?>
                    <p class="profile-subtitle"><?= escape($cert['organization']) ?></p>
                <?php endif; ?>
                <?php if ($cert['issue_date']): ?>
                    <p class="profile-date">Issued <?= formatDate($cert['issue_date'], 'M Y') ?></p>
                <?php endif; ?>
                <?php if ($cert['credential_url']): ?>
                    <a href="<?= escape($cert['credential_url']) ?>" target="_blank" rel="noopener" class="profile-subtitle" style="font-size: 0.9rem;">View Credential →</a>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <?php if (!empty($socialLinks)): ?>
    <section class="profile-section">
        <h2 class="profile-section-title">Connect</h2>
        <div class="profile-social">
            <?php
            $icons = [
                'linkedin' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg>', 
                'github' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"></path></svg>', 
                'website' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>', 
                'twitter' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"></path></svg>'
            ];
            foreach ($socialLinks as $link):
                $icon = $icons[$link['platform']] ?? '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg>';
            ?>
                <a href="<?= escape($link['url']) ?>" target="_blank" rel="noopener" class="profile-social-link">
                    <?= $icon ?>
                    <?= escape(ucfirst($link['platform'])) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
</main>

<footer class="profile-footer">
    <div class="container">
        <p>Powered by CloudCard</p>
        <a href="<?= BASE_URL ?>register.php">Create your own profile →</a>
    </div>
</footer>

<?php if (isLoggedIn()): ?>
    <!-- Floating Go to Dashboard Button -->
    <a href="<?= BASE_URL ?>dashboard.php" class="btn btn-primary" style="position: fixed; bottom: 24px; right: 24px; z-index: 9999; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35); border-radius: 99px; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; padding: 12px 24px; font-weight: 600; font-size: 0.9rem;">
        <i class="bi bi-speedometer2" style="font-size: 1.1rem;"></i> Dashboard
    </a>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
