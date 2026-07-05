<?php

require_once '../config/config.php';
requireGuest();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . 'login.php');
}

requireCsrf();

$email = sanitizeString($_POST['email'] ?? '', 150);
$password = $_POST['password'] ?? '';
$remember = isset($_POST['remember']);

if (!validateEmail($email) || empty($password)) {
    setFlash('error', 'Please enter a valid email and password.');
    redirect(BASE_URL . 'login.php');
}

if (!checkLoginRateLimit($pdo, $email)) {
    setFlash('error', 'Too many login attempts. Please try again in 15 minutes.');
    redirect(BASE_URL . 'login.php');
}

$stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? AND is_active = 1 LIMIT 1');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    recordLoginAttempt($pdo, $email, false);
    setFlash('error', 'Invalid email or password.');
    redirect(BASE_URL . 'login.php');
}

recordLoginAttempt($pdo, $email, true);

unset($user['password']);
regenerateSession();
$_SESSION['user'] = $user;
$_SESSION['last_activity'] = time();

if ($remember) {
    setRememberToken($pdo, $user['id']);
}

$redirectUrl = $_SESSION['redirect_after_login'] ?? BASE_URL . 'dashboard.php';
unset($_SESSION['redirect_after_login']);

redirect($redirectUrl);
