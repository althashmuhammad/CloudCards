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
        $stmt = $pdo->prepare('SELECT * FROM experiences WHERE user_id = ? ORDER BY is_current DESC, start_date DESC');
        $stmt->execute([$userId]);
        jsonResponse(['success' => true, 'data' => $stmt->fetchAll()]);

    case 'save':
        $id = (int) ($_POST['id'] ?? 0);
        $isCurrent = isset($_POST['is_current']) ? 1 : 0;
        $data = [
            sanitizeString($_POST['company'] ?? '', 255),
            sanitizeString($_POST['position'] ?? '', 255),
            sanitizeString($_POST['employment_type'] ?? '', 100),
            sanitizeString($_POST['location'] ?? '', 255),
            $_POST['start_date'] ?: null,
            $isCurrent ? null : ($_POST['end_date'] ?: null),
            $isCurrent,
            sanitizeString($_POST['description'] ?? '', 5000),
        ];

        if (empty($data[0]) || empty($data[1])) {
            jsonResponse(['success' => false, 'message' => 'Company and position are required']);
        }

        if ($id > 0) {
            $stmt = $pdo->prepare('
                UPDATE experiences SET company=?, position=?, employment_type=?, location=?, start_date=?, end_date=?, is_current=?, description=?
                WHERE id=? AND user_id=?
            ');
            $stmt->execute([...$data, $id, $userId]);
        } else {
            $stmt = $pdo->prepare('
                INSERT INTO experiences (user_id, company, position, employment_type, location, start_date, end_date, is_current, description)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ');
            $stmt->execute([$userId, ...$data]);
            $id = (int) $pdo->lastInsertId();
        }

        jsonResponse(['success' => true, 'id' => $id, 'message' => 'Experience saved']);

    case 'delete':
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = $pdo->prepare('DELETE FROM experiences WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
        jsonResponse(['success' => true, 'message' => 'Experience deleted']);

    default:
        jsonResponse(['success' => false, 'message' => 'Invalid action'], 400);
}
