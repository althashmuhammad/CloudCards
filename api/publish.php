<?php

require_once '../config/config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . 'wizard/preview.php');
}

requireCsrf();

$userId = getCurrentUserId();
$completion = calculateProfileCompletion($pdo, $userId);

$stmt = $pdo->prepare('UPDATE profiles SET is_published = 1, profile_completed = ? WHERE user_id = ?');
$stmt->execute([$completion >= 80 ? 1 : 0, $userId]);

$user = getUserById($pdo, $userId);
setFlash('success', 'Your Cloud Card is now live!');
redirect(BASE_URL . 'profile.php?user=' . urlencode($user['username']));
