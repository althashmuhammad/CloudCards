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
        $stmt = $pdo->prepare('SELECT * FROM skills WHERE user_id = ? ORDER BY skill_level DESC');
        $stmt->execute([$userId]);
        jsonResponse(['success' => true, 'data' => $stmt->fetchAll()]);

    case 'save':
        $id = (int) ($_POST['id'] ?? 0);
        $skillName = sanitizeString($_POST['skill_name'] ?? '', 100);
        $skillLevel = max(0, min(100, (int) ($_POST['skill_level'] ?? 80)));

        if (empty($skillName)) {
            jsonResponse(['success' => false, 'message' => 'Skill name is required']);
        }

        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE skills SET skill_name=?, skill_level=? WHERE id=? AND user_id=?');
            $stmt->execute([$skillName, $skillLevel, $id, $userId]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO skills (user_id, skill_name, skill_level) VALUES (?, ?, ?)');
            $stmt->execute([$userId, $skillName, $skillLevel]);
            $id = (int) $pdo->lastInsertId();
        }

        jsonResponse(['success' => true, 'id' => $id, 'message' => 'Skill saved']);

    case 'delete':
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = $pdo->prepare('DELETE FROM skills WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
        jsonResponse(['success' => true, 'message' => 'Skill deleted']);

    default:
        jsonResponse(['success' => false, 'message' => 'Invalid action'], 400);
}
