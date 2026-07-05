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
        $stmt = $pdo->prepare('SELECT * FROM projects WHERE user_id = ? ORDER BY id DESC');
        $stmt->execute([$userId]);
        jsonResponse(['success' => true, 'data' => $stmt->fetchAll()]);

    case 'save':
        $id = (int) ($_POST['id'] ?? 0);
        $technologies = sanitizeString($_POST['technologies'] ?? '', 500);

        if ($id > 0) {
            $stmt = $pdo->prepare('SELECT image FROM projects WHERE id = ? AND user_id = ?');
            $stmt->execute([$id, $userId]);
            $existing = $stmt->fetch();
        } else {
            $existing = null;
        }

        $imagePath = $existing['image'] ?? null;
        if (!empty($_FILES['image']['name'])) {
            $upload = uploadFile($_FILES['image'], 'projects');
            if ($upload['success']) {
                if ($imagePath) deleteUploadedFile($imagePath);
                $imagePath = $upload['path'];
            }
        }

        $data = [
            sanitizeString($_POST['title'] ?? '', 255),
            sanitizeString($_POST['description'] ?? '', 5000),
            $technologies,
            sanitizeString($_POST['github_url'] ?? '', 255),
            sanitizeString($_POST['live_url'] ?? '', 255),
            $imagePath,
        ];

        if (empty($data[0])) {
            jsonResponse(['success' => false, 'message' => 'Project title is required']);
        }

        if ($id > 0) {
            $stmt = $pdo->prepare('
                UPDATE projects SET title=?, description=?, technologies=?, github_url=?, live_url=?, image=?
                WHERE id=? AND user_id=?
            ');
            $stmt->execute([...$data, $id, $userId]);
        } else {
            $stmt = $pdo->prepare('
                INSERT INTO projects (user_id, title, description, technologies, github_url, live_url, image)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ');
            $stmt->execute([$userId, ...$data]);
            $id = (int) $pdo->lastInsertId();
        }

        jsonResponse(['success' => true, 'id' => $id, 'message' => 'Project saved']);

    case 'delete':
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = $pdo->prepare('SELECT image FROM projects WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
        $project = $stmt->fetch();
        if ($project && $project['image']) {
            deleteUploadedFile($project['image']);
        }
        $stmt = $pdo->prepare('DELETE FROM projects WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
        jsonResponse(['success' => true, 'message' => 'Project deleted']);

    default:
        jsonResponse(['success' => false, 'message' => 'Invalid action'], 400);
}
