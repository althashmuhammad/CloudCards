<?php

require_once 'config/config.php';
requireLogin();

$user = $_SESSION['user'];
$userId = getCurrentUserId();
$profile = getProfileByUserId($pdo, $userId);
$completion = calculateProfileCompletion($pdo, $userId);
$viewCount = getProfileViewCount($pdo, $userId);
$activities = getRecentActivity($pdo, $userId);
$profileUrl = getProfileUrl($user['username']);

// Check completion checklist items
$hasPhoto = !empty($profile['profile_photo']) || !empty($profile['photo_url']) || !empty($user['profile_photo']);
$hasBio = !empty($profile['about']);
$hasExperience = false;
$hasProjects = false;
$hasSocials = false;

if ($profile) {
    $hasExperience = $pdo->query("SELECT COUNT(*) FROM experiences WHERE user_id = {$userId}")->fetchColumn() > 0;
    $hasProjects = $pdo->query("SELECT COUNT(*) FROM projects WHERE user_id = {$userId}")->fetchColumn() > 0;
    $hasSocials = $pdo->query("SELECT COUNT(*) FROM social_links WHERE user_id = {$userId}")->fetchColumn() > 0;
}


$pageTitle = 'Dashboard';
$currentPage = 'dashboard';
$bodyClass = 'app-layout';
include 'includes/header.php';
include 'includes/sidebar.php';

$flash = getFlash();
?>

<main class="dashboard-content">
    <?php if ($flash): ?>
        <div class="alert alert-<?= escape($flash['type']) ?>"><?= escape($flash['message']) ?></div>
    <?php endif; ?>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px;">
        <div class="dashboard-welcome" style="margin-bottom: 0;">
            <h1 style="font-size: 1.8rem; font-weight: 700; color: #0F172A; display: flex; align-items: center; gap: 8px; line-height: 1.2;">
                Good afternoon, <?= escape($user['full_name']) ?>! 👋
            </h1>
            <p style="color: #64748B; margin-top: 4px; font-size: 0.95rem;">Manage and share your Cloud Card.</p>
        </div>
        <!-- Notification Bell -->
        <div style="width: 40px; height: 40px; border: 1px solid var(--border); border-radius: 12px; display: flex; align-items: center; justify-content: center; background: #fff; cursor: pointer; color: var(--text-muted); position: relative;">
            <i class="bi bi-bell" style="font-size: 1.1rem;"></i>
            <span style="position: absolute; top: 10px; right: 12px; width: 6px; height: 6px; background: var(--primary); border-radius: 50%;"></span>
        </div>
    </div>

    <div class="dashboard-layout">
        <!-- Left Column -->
        <div class="dashboard-left">
            <!-- Profile Completion Section -->
            <div class="card completion-section" style="padding: 24px;">
                <div class="completion-container" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 24px;">
                    <div style="display: flex; align-items: center; gap: 24px;">
                        <div class="completion-circle-outer" style="background: conic-gradient(var(--primary) <?= $completion ?>%, #e2e8f0 <?= $completion ?>% 100%);">
                            <div class="completion-circle-inner">
                                <?= $completion ?>%
                            </div>
                        </div>
                        <div>
                            <h3 style="font-size: 1.05rem; font-weight: 700; color: #0F172A; margin-bottom: 4px;">You're almost there!</h3>
                            <p style="font-size: 0.85rem; color: var(--text-muted); max-width: 280px; line-height: 1.4;">Complete your profile to attract more opportunities.</p>
                        </div>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        <ul class="completion-checklist">
                            <li>
                                <i class="bi <?= ($hasPhoto && $hasBio) ? 'bi-check-circle-fill text-success' : 'bi-circle text-muted' ?>" style="font-size: 1rem;"></i>
                                <span style="color: <?= ($hasPhoto && $hasBio) ? '#0F172A' : '#64748B' ?>;">Add Profile Photo & Bio</span>
                            </li>
                            <li>
                                <i class="bi <?= $hasExperience ? 'bi-check-circle-fill text-success' : 'bi-circle text-muted' ?>" style="font-size: 1rem;"></i>
                                <span style="color: <?= $hasExperience ? '#0F172A' : '#64748B' ?>;">Add Work Experience</span>
                            </li>
                            <li>
                                <i class="bi <?= $hasProjects ? 'bi-check-circle-fill text-success' : 'bi-circle text-muted' ?>" style="font-size: 1rem;"></i>
                                <span style="color: <?= $hasProjects ? '#0F172A' : '#64748B' ?>;">Add Projects</span>
                            </li>
                            <li>
                                <i class="bi <?= $hasSocials ? 'bi-check-circle-fill text-success' : 'bi-circle text-muted' ?>" style="font-size: 1rem;"></i>
                                <span style="color: <?= $hasSocials ? '#0F172A' : '#64748B' ?>;">Add Social Links</span>
                            </li>
                        </ul>
                        <a href="<?= BASE_URL ?>wizard/personal.php" class="btn" style="background: #EFF6FF; color: var(--primary); font-size: 0.8rem; font-weight: 600; padding: 8px 16px; border-radius: var(--radius); align-self: flex-start;">Complete Profile &rarr;</a>
                    </div>
                </div>
            </div>

            <!-- Action Cards -->
            <div class="dashboard-actions-grid">
                <a href="<?= escape($profileUrl) ?>" target="_blank" class="db-action-card">
                    <div class="db-action-icon" style="background: #EFF6FF; color: #2563EB;">
                        <i class="bi bi-eye"></i>
                    </div>
                    <h4>View Card</h4>
                    <p>Preview your public profile</p>
                    <div class="db-action-arrow"><i class="bi bi-arrow-right"></i></div>
                </a>
                <a href="<?= BASE_URL ?>wizard/personal.php" class="db-action-card">
                    <div class="db-action-icon" style="background: #FAF5FF; color: #9333EA;">
                        <i class="bi bi-pencil-square"></i>
                    </div>
                    <h4>Edit Card</h4>
                    <p>Update your details and information</p>
                    <div class="db-action-arrow"><i class="bi bi-arrow-right"></i></div>
                </a>
                <a href="<?= BASE_URL ?>pages/share.php" class="db-action-card">
                    <div class="db-action-icon" style="background: #ECFDF5; color: #059669;">
                        <i class="bi bi-share"></i>
                    </div>
                    <h4>Share Card</h4>
                    <p>Share your card anywhere</p>
                    <div class="db-action-arrow"><i class="bi bi-arrow-right"></i></div>
                </a>
                <div class="db-action-card" onclick="showProUpgradeModal()">
                    <span class="db-pro-badge">PRO</span>
                    <div class="db-action-icon" style="background: #FFF7ED; color: #EA580C;">
                        <i class="bi bi-download"></i>
                    </div>
                    <h4>Download Resume</h4>
                    <p>Download your resume as PDF</p>
                    <div class="db-action-arrow"><i class="bi bi-arrow-right"></i></div>
                </div>
            </div>

            <!-- Your Public URL & QR Card -->
            <div class="card" style="padding: 24px; margin-top: 24px;">
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 16px;">
                    <i class="bi bi-globe" style="color: var(--primary); font-size: 1.1rem;"></i>
                    <h3 style="font-size: 0.95rem; font-weight: 700; color: #0F172A; margin: 0;">Your Public URL</h3>
                </div>
                <div style="background: #EFF6FF; border: 1px solid #BFDBFE; border-radius: 12px; padding: 12px 16px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 24px;">
                    <span style="font-weight: 500; color: #1E40AF; font-size: 0.9rem; word-break: break-all;">https://<?= escape($user['username']) ?>.cloudcard.com</span>
                    <div style="display: flex; gap: 8px;">
                        <button class="btn btn-sm" style="background: #FFF; color: #2563EB; border: 1px solid #BFDBFE; font-size: 0.8rem; font-weight: 600; padding: 6px 12px; border-radius: 8px;" onclick="navigator.clipboard.writeText('https://<?= escape($user['username']) ?>.cloudcard.com'); alert('URL Copied!')">
                            <i class="bi bi-copy"></i> Copy
                        </button>
                        <a href="https://<?= escape($user['username']) ?>.cloudcard.com" target="_blank" class="btn btn-sm" style="background: #FFF; color: #2563EB; border: 1px solid #BFDBFE; font-size: 0.8rem; font-weight: 600; padding: 6px 12px; border-radius: 8px; text-decoration: none;">
                            <i class="bi bi-box-arrow-up-right"></i> Open
                        </a>
                    </div>
                </div>
                
                <div style="border-top: 1px solid var(--border-light); padding-top: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 24px;">
                    <div style="display: flex; align-items: center; gap: 24px; flex-wrap: wrap;">
                        <div style="padding: 8px; border: 1px solid var(--border); border-radius: 12px; background: #fff;">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=<?= urlencode(BASE_URL . escape($user['username'])) ?>" alt="QR Code" style="display: block; width: 80px; height: 80px;">
                        </div>
                        <div>
                            <h4 style="font-size: 0.9rem; font-weight: 700; color: #0F172A; margin-bottom: 4px;">Your QR Code</h4>
                            <p style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 12px;">Scan to view your Cloud Card</p>
                            <button class="btn btn-sm" style="background: #EFF6FF; color: var(--primary); border: none; font-size: 0.8rem; font-weight: 600; padding: 6px 12px; border-radius: 8px;" onclick="showProUpgradeModal()">
                                <i class="bi bi-download"></i> Download QR
                            </button>
                        </div>
                    </div>
                    
                    <!-- Right Side ID Card Mock Illustration -->
                    <div style="width: 140px; height: 90px; background: #FFF; border: 1px solid #E2E8F0; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.03); display: flex; flex-direction: column; padding: 10px; position: relative; overflow: hidden;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <div style="width: 24px; height: 24px; background: #EFF6FF; border-radius: 50%; color: #2563EB; display: flex; align-items: center; justify-content: center; font-size: 0.6rem;">
                                <i class="bi bi-person"></i>
                            </div>
                            <div style="flex: 1;">
                                <div style="width: 40px; height: 4px; background: #E2E8F0; border-radius: 2px;"></div>
                                <div style="width: 20px; height: 3px; background: #F1F5F9; border-radius: 2px; margin-top: 2px;"></div>
                            </div>
                        </div>
                        <div style="margin-top: 12px; display: flex; flex-direction: column; gap: 4px;">
                            <div style="width: 100%; height: 3px; background: #F1F5F9; border-radius: 1px;"></div>
                            <div style="width: 80%; height: 3px; background: #F1F5F9; border-radius: 1px;"></div>
                            <div style="width: 90%; height: 3px; background: #F1F5F9; border-radius: 1px;"></div>
                        </div>
                        <div style="position: absolute; bottom: 10px; right: 10px; width: 24px; height: 24px; border: 1px solid #E2E8F0; border-radius: 4px; display: flex; align-items: center; justify-content: center; background: #FFF;">
                            <i class="bi bi-qr-code" style="font-size: 0.8rem; color: #0F172A;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="dashboard-right">
            <!-- Profile Preview Card -->
            <div class="card mini-profile" style="padding: 24px; position: relative;">
                <?php $photo = $profile['profile_photo'] ?? $user['profile_photo'] ?? null; ?>
                <div style="position: relative; width: 80px; height: 80px; margin: 0 auto 16px;">
                    <?php if ($photo): ?>
                        <img src="<?= UPLOAD_URL . escape($photo) ?>" alt="Profile" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; display: block; border: 1px solid var(--border);">
                    <?php else: ?>
                        <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #3B82F6, #1D4ED8); border-radius: 50%; color: #FFF; display: flex; align-items: center; justify-content: center; font-size: 2rem; font-weight: 700; text-transform: uppercase;">
                            <?= escape(substr($user['full_name'], 0, 1)) ?>
                        </div>
                    <?php endif; ?>
                    <div style="position: absolute; bottom: 0; right: 0; background: #2563EB; color: #FFF; border-radius: 50%; width: 22px; height: 22px; display: flex; align-items: center; justify-content: center; border: 2px solid #FFF; font-size: 0.7rem;">
                        <i class="bi bi-patch-check-fill"></i>
                    </div>
                </div>
                
                <h3 style="font-size: 1.15rem; font-weight: 700; color: #0F172A; margin-bottom: 4px;"><?= escape($profile['full_name'] ?? $user['full_name']) ?></h3>
                <p class="text-secondary text-sm" style="margin-bottom: 12px; font-size: 0.85rem;"><?= escape($profile['headline'] ?? 'Professional Title') ?></p>
                
                <span style="font-size: 0.75rem; font-weight: 600; color: #2563EB; background: #EFF6FF; border: 1px solid #BFDBFE; padding: 4px 12px; border-radius: 20px; display: inline-block; margin-bottom: 20px;">Figma</span>

                <div style="text-align: left; font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 24px; display: flex; flex-direction: column; gap: 8px; border-top: 1px solid var(--border-light); padding-top: 16px;">
                    <div style="display: flex; gap: 8px; align-items: center;">
                        <i class="bi bi-geo-alt" style="color: #64748B;"></i>
                        <?= escape($profile['location'] ?? 'Location not set') ?>
                    </div>
                    <div style="display: flex; gap: 8px; align-items: center;">
                        <i class="bi bi-envelope" style="color: #64748B;"></i>
                        <?= escape($profile['email'] ?? $user['email']) ?>
                    </div>
                </div>

                <?php
                $jobsCount = 0;
                $projectsCount = 0;
                $skillsCount = 0;
                if ($profile) {
                    $jobsCount = $pdo->query("SELECT COUNT(*) FROM experiences WHERE user_id = {$userId}")->fetchColumn();
                    $projectsCount = $pdo->query("SELECT COUNT(*) FROM projects WHERE user_id = {$userId}")->fetchColumn();
                    $skillsCount = $pdo->query("SELECT COUNT(*) FROM skills WHERE user_id = {$userId}")->fetchColumn();
                }
                ?>
                <div class="mini-profile-stats" style="border-top: 1px solid var(--border-light); padding-top: 16px; margin-bottom: 24px;">
                    <div class="mini-stat">
                        <span class="mini-stat-val" style="font-size: 0.95rem; font-weight: 700;"><?= $jobsCount ?></span>
                        <span class="mini-stat-label" style="font-size: 0.75rem;">Jobs</span>
                    </div>
                    <div class="mini-stat">
                        <span class="mini-stat-val" style="font-size: 0.95rem; font-weight: 700;"><?= $projectsCount ?></span>
                        <span class="mini-stat-label" style="font-size: 0.75rem;">Projects</span>
                    </div>
                    <div class="mini-stat">
                        <span class="mini-stat-val" style="font-size: 0.95rem; font-weight: 700;"><?= $skillsCount ?></span>
                        <span class="mini-stat-label" style="font-size: 0.75rem;">Skills</span>
                    </div>
                </div>
                
                <a href="<?= escape($profileUrl) ?>" target="_blank" class="btn btn-block" style="background: #EFF6FF; color: var(--primary); font-size: 0.85rem; font-weight: 600; padding: 10px; border-radius: var(--radius); text-decoration: none;">
                    View Public Card &rarr;
                </a>
            </div>

            <!-- Recent Activity Card -->
            <div class="card" style="padding: 24px; margin-top: 24px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h3 style="font-size: 0.95rem; font-weight: 700; color: #0F172A; margin: 0;">Recent Activity</h3>
                    <a href="#" style="font-size: 0.8rem; font-weight: 600; color: var(--primary); text-decoration: none;">View All</a>
                </div>
                <div class="db-activity-list">
                    <?php if (empty($activities)): ?>
                        <p class="text-secondary text-sm" style="text-align: center; margin: 16px 0;">No recent activity</p>
                    <?php else: ?>
                        <?php foreach ($activities as $act): 
                            $icon = 'bi-activity';
                            $bg = '#EFF6FF';
                            $fg = '#2563EB';
                            if ($act['type'] === 'profile') {
                                $icon = 'bi-pencil';
                                $bg = '#EFF6FF';
                                $fg = '#2563EB';
                            } elseif ($act['type'] === 'view') {
                                $icon = 'bi-eye';
                                $bg = '#EFF6FF';
                                $fg = '#2563EB';
                            } elseif ($act['type'] === 'project') {
                                $icon = 'bi-code-slash';
                                $bg = '#FAF5FF';
                                $fg = '#9333EA';
                            } elseif ($act['type'] === 'experience') {
                                $icon = 'bi-briefcase';
                                $bg = '#ECFDF5';
                                $fg = '#059669';
                            }
                            
                            $timeAgo = time() - strtotime($act['date']);
                            if ($timeAgo < 60) {
                                $timeStr = 'Just now';
                            } elseif ($timeAgo < 3600) {
                                $timeStr = round($timeAgo / 60) . ' mins ago';
                            } elseif ($timeAgo < 86400) {
                                $timeStr = round($timeAgo / 3600) . ' hours ago';
                            } else {
                                $timeStr = round($timeAgo / 86400) . ' days ago';
                            }
                        ?>
                            <div class="db-activity-item">
                                <div class="db-activity-left">
                                    <div class="db-activity-icon" style="background: <?= $bg ?>; color: <?= $fg ?>;">
                                        <i class="bi <?= $icon ?>" style="font-size: 0.85rem;"></i>
                                    </div>
                                    <span class="db-activity-text"><?= escape($act['message']) ?></span>
                                </div>
                                <span class="db-activity-time"><?= $timeStr ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- PRO Upgrade Modal -->
    <div id="pro-upgrade-modal" class="modal-overlay" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(15, 23, 42, 0.4); backdrop-filter: blur(4px); z-index: 1000; align-items: center; justify-content: center;">
        <div class="card" style="max-width: 400px; width: 90%; text-align: center; padding: 32px 24px; position: relative; background: var(--card); border: 1px solid var(--border); border-radius: var(--radius-lg); box-shadow: var(--shadow-md);">
            <button onclick="closeProUpgradeModal()" style="position: absolute; top: 16px; right: 16px; background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--text-muted); line-height: 1;">&times;</button>
            <div style="width: 56px; height: 56px; background: #FEF3C7; color: #D97706; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            </div>
            <h3 style="font-size: 1.25rem; margin-bottom: 8px;">Unlock PRO Features</h3>
            <p class="text-secondary text-sm" style="margin-bottom: 24px;">Upgrade to CloudCard PRO to unlock resume downloads, custom QR codes, and advanced templates.</p>
            <button class="btn btn-primary btn-block" onclick="alert('Pricing & payment integration would go here!')" style="background: #2563EB; width: 100%;">Upgrade for $5/mo</button>
            <button class="btn btn-secondary btn-block mt-2" onclick="closeProUpgradeModal()" style="width: 100%;">Maybe Later</button>
        </div>
    </div>

    <script>
    function showProUpgradeModal() {
        document.getElementById('pro-upgrade-modal').style.display = 'flex';
    }
    function closeProUpgradeModal() {
        document.getElementById('pro-upgrade-modal').style.display = 'none';
    }
    </script>
</main>

<?php include 'includes/footer.php'; ?>
