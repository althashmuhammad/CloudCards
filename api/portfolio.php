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
        $stmt = $pdo->prepare('SELECT * FROM portfolio_media WHERE user_id = ? ORDER BY display_order ASC');
        $stmt->execute([$userId]);
        jsonResponse(['success' => true, 'data' => $stmt->fetchAll()]);

    case 'upload':
        if (empty($_FILES['media']['name'])) {
            jsonResponse(['success' => false, 'message' => 'No file uploaded']);
        }

        $upload = uploadFile($_FILES['media'], 'gallery');
        if (!$upload['success']) {
            jsonResponse(['success' => false, 'message' => $upload['error']]);
        }

        $title = sanitizeString($_POST['title'] ?? '', 255);
        $stmt = $pdo->prepare('
            INSERT INTO portfolio_media (user_id, title, media_type, file_path)
            VALUES (?, ?, ?, ?)
        ');
        $stmt->execute([$userId, $title, 'image', $upload['path']]);

        jsonResponse(['success' => true, 'id' => (int) $pdo->lastInsertId(), 'path' => $upload['path']]);

    case 'delete':
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = $pdo->prepare('SELECT file_path FROM portfolio_media WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
        $media = $stmt->fetch();
        if ($media) {
            deleteUploadedFile($media['file_path']);
        }
        $stmt = $pdo->prepare('DELETE FROM portfolio_media WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
        jsonResponse(['success' => true, 'message' => 'Media deleted']);

    default:
        jsonResponse(['success' => false, 'message' => 'Invalid action'], 400);
}
