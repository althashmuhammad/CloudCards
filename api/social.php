<?php

require_once '../config/config.php';
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}

requireCsrf();

$userId = getCurrentUserId();
$action = $_POST['action'] ?? '';

switch ($action) {
    case 'list':
        $stmt = $pdo->prepare('SELECT * FROM social_links WHERE user_id = ?');
        $stmt->execute([$userId]);
        jsonResponse(['success' => true, 'data' => $stmt->fetchAll()]);

    case 'save':
        $platforms = getSocialPlatforms();
        $saved = 0;

        foreach ($platforms as $key => $label) {
            $url = sanitizeString($_POST[$key] ?? '', 255);
            if (empty($url)) {
                $stmt = $pdo->prepare('DELETE FROM social_links WHERE user_id = ? AND platform = ?');
                $stmt->execute([$userId, $key]);
                continue;
            }

            if (!filter_var($url, FILTER_VALIDATE_URL)) {
                continue;
            }

            $stmt = $pdo->prepare('
                INSERT INTO social_links (user_id, platform, url) VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE url = VALUES(url)
            ');
            $stmt->execute([$userId, $key, $url]);
            $saved++;
        }

        jsonResponse(['success' => true, 'message' => "Saved {$saved} social link(s)"]);

    default:
        jsonResponse(['success' => false, 'message' => 'Invalid action'], 400);
}
