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
        $stmt = $pdo->prepare('SELECT * FROM certificates WHERE user_id = ? ORDER BY issue_date DESC');
        $stmt->execute([$userId]);
        jsonResponse(['success' => true, 'data' => $stmt->fetchAll()]);

    case 'save':
        $id = (int) ($_POST['id'] ?? 0);

        if ($id > 0) {
            $stmt = $pdo->prepare('SELECT certificate_image FROM certificates WHERE id = ? AND user_id = ?');
            $stmt->execute([$id, $userId]);
            $existing = $stmt->fetch();
        } else {
            $existing = null;
        }

        $imagePath = $existing['certificate_image'] ?? null;
        if (!empty($_FILES['certificate_image']['name'])) {
            $upload = uploadFile($_FILES['certificate_image'], 'certificates');
            if ($upload['success']) {
                if ($imagePath) deleteUploadedFile($imagePath);
                $imagePath = $upload['path'];
            }
        }

        $data = [
            sanitizeString($_POST['title'] ?? '', 255),
            sanitizeString($_POST['organization'] ?? '', 255),
            $_POST['issue_date'] ?: null,
            sanitizeString($_POST['credential_url'] ?? '', 255),
            $imagePath,
        ];

        if (empty($data[0])) {
            jsonResponse(['success' => false, 'message' => 'Certificate title is required']);
        }

        if ($id > 0) {
            $stmt = $pdo->prepare('
                UPDATE certificates SET title=?, organization=?, issue_date=?, credential_url=?, certificate_image=?
                WHERE id=? AND user_id=?
            ');
            $stmt->execute([...$data, $id, $userId]);
        } else {
            $stmt = $pdo->prepare('
                INSERT INTO certificates (user_id, title, organization, issue_date, credential_url, certificate_image)
                VALUES (?, ?, ?, ?, ?, ?)
            ');
            $stmt->execute([$userId, ...$data]);
            $id = (int) $pdo->lastInsertId();
        }

        jsonResponse(['success' => true, 'id' => $id, 'message' => 'Certificate saved']);

    case 'delete':
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = $pdo->prepare('SELECT certificate_image FROM certificates WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
        $cert = $stmt->fetch();
        if ($cert && $cert['certificate_image']) {
            deleteUploadedFile($cert['certificate_image']);
        }
        $stmt = $pdo->prepare('DELETE FROM certificates WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
        jsonResponse(['success' => true, 'message' => 'Certificate deleted']);

    default:
        jsonResponse(['success' => false, 'message' => 'Invalid action'], 400);
}
