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
    case 'update_account':
        $fullName = sanitizeString($_POST['full_name'] ?? '', 100);
        $email = sanitizeString($_POST['email'] ?? '', 150);

        if (empty($fullName) || !validateEmail($email)) {
            jsonResponse(['success' => false, 'message' => 'Invalid name or email']);
        }

        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
        $stmt->execute([$email, $userId]);
        if ($stmt->fetch()) {
            jsonResponse(['success' => false, 'message' => 'Email already in use']);
        }

        $stmt = $pdo->prepare('UPDATE users SET full_name = ?, email = ? WHERE id = ?');
        $stmt->execute([$fullName, $email, $userId]);

        $_SESSION['user']['full_name'] = $fullName;
        $_SESSION['user']['email'] = $email;

        jsonResponse(['success' => true, 'message' => 'Account updated']);

    case 'change_password':
        $current = $_POST['current_password'] ?? '';
        $newPass = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        $stmt = $pdo->prepare('SELECT password FROM users WHERE id = ?');
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($current, $user['password'])) {
            jsonResponse(['success' => false, 'message' => 'Current password is incorrect']);
        }

        if (!validatePassword($newPass) || $newPass !== $confirm) {
            jsonResponse(['success' => false, 'message' => 'New passwords must match and be at least 8 characters']);
        }

        $hashed = password_hash($newPass, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
        $stmt->execute([$hashed, $userId]);

        jsonResponse(['success' => true, 'message' => 'Password changed successfully']);

    case 'upload_resume':
        if (empty($_FILES['resume']['name'])) {
            jsonResponse(['success' => false, 'message' => 'No file uploaded']);
        }

        $upload = uploadFile($_FILES['resume'], 'resumes', ALLOWED_DOC_TYPES);
        if (!$upload['success']) {
            jsonResponse(['success' => false, 'message' => $upload['error']]);
        }

        $profile = getProfileByUserId($pdo, $userId);
        if ($profile && !empty($profile['resume_path'])) {
            deleteUploadedFile($profile['resume_path']);
        }

        if ($profile) {
            $stmt = $pdo->prepare('UPDATE profiles SET resume_path = ? WHERE user_id = ?');
            $stmt->execute([$upload['path'], $userId]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO profiles (user_id, resume_path) VALUES (?, ?)');
            $stmt->execute([$userId, $upload['path']]);
        }

        jsonResponse(['success' => true, 'message' => 'Resume uploaded', 'path' => $upload['path']]);

    case 'delete_account':
        $password = $_POST['password'] ?? '';
        $stmt = $pdo->prepare('SELECT password FROM users WHERE id = ?');
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            jsonResponse(['success' => false, 'message' => 'Password is incorrect']);
        }

        clearRememberToken($pdo, $userId);
        $stmt = $pdo->prepare('UPDATE users SET is_active = 0 WHERE id = ?');
        $stmt->execute([$userId]);

        session_unset();
        session_destroy();

        jsonResponse(['success' => true, 'message' => 'Account deleted', 'redirect' => BASE_URL]);

    default:
        jsonResponse(['success' => false, 'message' => 'Invalid action'], 400);
}
