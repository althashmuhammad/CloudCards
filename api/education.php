<?php

require_once '../config/config.php';
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
}

requireCsrf();

$userId = getCurrentUserId();
$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'list':
        $stmt = $pdo->prepare('SELECT * FROM educations WHERE user_id = ? ORDER BY end_year DESC, start_year DESC');
        $stmt->execute([$userId]);
        jsonResponse(['success' => true, 'data' => $stmt->fetchAll()]);

    case 'save':
        $id = (int) ($_POST['id'] ?? 0);
        $data = [
            sanitizeString($_POST['institution'] ?? '', 255),
            sanitizeString($_POST['degree'] ?? '', 255),
            sanitizeString($_POST['field_of_study'] ?? '', 255),
            sanitizeString($_POST['grade'] ?? '', 100),
            $_POST['start_year'] ?: null,
            $_POST['end_year'] ?: null,
            sanitizeString($_POST['description'] ?? '', 5000),
        ];

        if (empty($data[0])) {
            jsonResponse(['success' => false, 'message' => 'Institution is required']);
        }

        if ($id > 0) {
            $stmt = $pdo->prepare('
                UPDATE educations SET institution=?, degree=?, field_of_study=?, grade=?, start_year=?, end_year=?, description=?
                WHERE id=? AND user_id=?
            ');
            $stmt->execute([...$data, $id, $userId]);
        } else {
            $stmt = $pdo->prepare('
                INSERT INTO educations (user_id, institution, degree, field_of_study, grade, start_year, end_year, description)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ');
            $stmt->execute([$userId, ...$data]);
            $id = (int) $pdo->lastInsertId();
        }

        jsonResponse(['success' => true, 'id' => $id, 'message' => 'Education saved']);

    case 'delete':
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = $pdo->prepare('DELETE FROM educations WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
        jsonResponse(['success' => true, 'message' => 'Education deleted']);

    default:
        jsonResponse(['success' => false, 'message' => 'Invalid action'], 400);
}
