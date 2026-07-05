<?php

require_once '../config/config.php';
requireGuest();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . 'forgot-password.php');
}

requireCsrf();

$token = $_POST['token'] ?? '';
$password = $_POST['password'] ?? '';
$passwordConfirm = $_POST['password_confirm'] ?? '';

if (empty($token) || !validatePassword($password) || $password !== $passwordConfirm) {
    setFlash('error', 'Passwords must match and be at least 8 characters.');
    redirect(BASE_URL . 'reset-password.php?token=' . urlencode($token));
}

$reset = verifyPasswordResetToken($pdo, $token);
if (!$reset) {
    setFlash('error', 'This reset link has expired or is invalid.');
    redirect(BASE_URL . 'forgot-password.php');
}

$hashed = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
$stmt->execute([$hashed, $reset['user_id']]);

consumePasswordResetToken($pdo, $reset['user_id']);

setFlash('success', 'Password reset successfully. Please sign in.');
redirect(BASE_URL . 'login.php');
