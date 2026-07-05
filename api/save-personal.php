<?php

require_once '../config/config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . 'wizard/personal.php');
}

requireCsrf();

$userId = getCurrentUserId();

$headline = sanitizeString($_POST['headline'] ?? '');
$about = sanitizeString($_POST['about'] ?? '', 5000);
$phone = sanitizeString($_POST['phone'] ?? '', 20);
$dob = $_POST['dob'] ?? null;
$gender = sanitizeString($_POST['gender'] ?? '', 20);
$city = sanitizeString($_POST['city'] ?? '', 100);
$state = sanitizeString($_POST['state'] ?? '', 100);
$country = sanitizeString($_POST['country'] ?? '', 100);
$openToWork = isset($_POST['open_to_work']) ? 1 : 0;

if ($dob && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dob)) {
    $dob = null;
}

$profilePhoto = null;
$existing = getProfileByUserId($pdo, $userId);

if (!empty($_FILES['profile_photo']['name'])) {
    $upload = uploadFile($_FILES['profile_photo'], 'profiles');
    if ($upload['success']) {
        if ($existing && !empty($existing['profile_photo'])) {
            deleteUploadedFile($existing['profile_photo']);
        }
        $profilePhoto = $upload['path'];
    }
}

if ($existing) {
    $sql = 'UPDATE profiles SET headline=?, about=?, phone=?, dob=?, gender=?, city=?, state=?, country=?, open_to_work=?';
    $params = [$headline, $about, $phone, $dob, $gender, $city, $state, $country, $openToWork];

    if ($profilePhoto) {
        $sql .= ', profile_photo=?';
        $params[] = $profilePhoto;
    }

    $sql .= ' WHERE user_id=?';
    $params[] = $userId;

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
} else {
    $stmt = $pdo->prepare('
        INSERT INTO profiles (user_id, headline, about, phone, dob, gender, city, state, country, open_to_work, profile_photo)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ');
    $stmt->execute([$userId, $headline, $about, $phone, $dob, $gender, $city, $state, $country, $openToWork, $profilePhoto]);
}

if ($profilePhoto) {
    $stmt = $pdo->prepare('UPDATE users SET profile_photo = ? WHERE id = ?');
    $stmt->execute([$profilePhoto, $userId]);
    $_SESSION['user']['profile_photo'] = $profilePhoto;
}

$completion = calculateProfileCompletion($pdo, $userId);
$stmt = $pdo->prepare('UPDATE profiles SET profile_completed = ? WHERE user_id = ?');
$stmt->execute([$completion >= 80 ? 1 : 0, $userId]);

setFlash('success', 'Personal information saved.');
redirect(BASE_URL . 'wizard/education.php');
