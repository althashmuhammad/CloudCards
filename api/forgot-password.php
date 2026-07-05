<?php

require_once '../config/config.php';
requireGuest();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . 'forgot-password.php');
}

requireCsrf();

$email = sanitizeString($_POST['email'] ?? '', 150);

if (!validateEmail($email)) {
    setFlash('error', 'Please enter a valid email address.');
    redirect(BASE_URL . 'forgot-password.php');
}

$result = createPasswordResetToken($pdo, $email);

// Always show success to prevent email enumeration
$resetUrl = '';
if ($result) {
    $resetUrl = BASE_URL . 'reset-password.php?token=' . urlencode($result['token']);
}

setFlash('success', 'If an account exists with that email, a reset link has been generated. ' .
    ($resetUrl ? 'Reset link: ' . $resetUrl : ''));
redirect(BASE_URL . 'forgot-password.php');
