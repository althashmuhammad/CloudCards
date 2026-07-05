<?php

require_once '../config/config.php';
requireGuest();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit;
}

requireCsrf();

$fullName = sanitizeString($_POST['full_name'] ?? '', 100);
$username = sanitizeString($_POST['username'] ?? '', 50);
$email = sanitizeString($_POST['email'] ?? '', 150);
$rawPassword = $_POST['password'] ?? '';

if (empty($fullName) || !validateUsername($username) || !validateEmail($email) || !validatePassword($rawPassword)) {
    setFlash('error', 'Please fill all fields correctly. Username: 3-30 chars, password: min 8 chars.');
    redirect(BASE_URL . 'register.php');
}

$stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? OR username = ? LIMIT 1');
$stmt->execute([$email, $username]);

if ($stmt->fetch()) {
    setFlash('error', 'Email or username already exists.');
    redirect(BASE_URL . 'register.php');
}

$hashedPassword = password_hash($rawPassword, PASSWORD_DEFAULT);

$stmt = $pdo->prepare('
    INSERT INTO users (full_name, username, email, password, profile_slug)
    VALUES (?, ?, ?, ?, ?)
');
$stmt->execute([$fullName, $username, $email, $hashedPassword, $username]);

setFlash('success', 'Account created! Please sign in.');
redirect(BASE_URL . 'login.php');
