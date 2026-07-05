<?php

function redirect($url)
{
    header('Location: ' . $url);
    exit;
}

function isLoggedIn()
{
    return isset($_SESSION['user']);
}

function escape($string)
{
    if ($string === null) {
        return '';
    }
    return htmlspecialchars((string) $string, ENT_QUOTES, 'UTF-8');
}

function jsonResponse($data, $status = 200)
{
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function requireLogin()
{
    if (!isLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? '';
        redirect(BASE_URL . 'login.php');
    }
}

function requireGuest()
{
    if (isLoggedIn()) {
        redirect(BASE_URL . 'dashboard.php');
    }
}

function getCurrentUserId()
{
    return $_SESSION['user']['id'] ?? null;
}

function getUserById($pdo, $userId)
{
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ? AND is_active = 1 LIMIT 1');
    $stmt->execute([$userId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getUserByUsername($pdo, $username)
{
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ? AND is_active = 1 LIMIT 1');
    $stmt->execute([$username]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getProfileByUserId($pdo, $userId)
{
    $stmt = $pdo->prepare('SELECT * FROM profiles WHERE user_id = ? LIMIT 1');
    $stmt->execute([$userId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getProfileUrl($username)
{
    return BASE_URL . 'profile.php?user=' . urlencode($username);
}

function validateEmail($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validateUsername($username)
{
    return preg_match('/^[a-zA-Z0-9_]{3,30}$/', $username);
}

function validatePassword($password)
{
    return strlen($password) >= 8;
}

function sanitizeString($value, $maxLength = 255)
{
    $value = trim((string) $value);
    if (strlen($value) > $maxLength) {
        $value = substr($value, 0, $maxLength);
    }
    return $value;
}

function uploadFile($file, $subdir, $allowedTypes = ALLOWED_IMAGE_TYPES)
{
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['success' => false, 'error' => 'No file uploaded'];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'Upload failed'];
    }

    if ($file['size'] > MAX_UPLOAD_SIZE) {
        return ['success' => false, 'error' => 'File exceeds maximum size of 5MB'];
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mimeType, $allowedTypes, true)) {
        return ['success' => false, 'error' => 'Invalid file type'];
    }

    $extMap = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
        'application/pdf' => 'pdf',
    ];

    $ext = $extMap[$mimeType] ?? 'bin';
    $filename = bin2hex(random_bytes(16)) . '.' . $ext;
    $targetDir = UPLOAD_PATH . $subdir . DIRECTORY_SEPARATOR;

    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    $targetPath = $targetDir . $filename;

    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        return ['success' => false, 'error' => 'Failed to save file'];
    }

    return ['success' => true, 'path' => $subdir . '/' . $filename];
}

function deleteUploadedFile($relativePath)
{
    if (empty($relativePath)) {
        return;
    }
    $fullPath = UPLOAD_PATH . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
    if (file_exists($fullPath)) {
        unlink($fullPath);
    }
}

function setFlash($type, $message)
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash()
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function calculateProfileCompletion($pdo, $userId)
{
    $weights = [
        'personal' => 20,
        'education' => 10,
        'experience' => 15,
        'projects' => 15,
        'skills' => 10,
        'certificates' => 10,
        'social' => 10,
        'resume' => 10,
    ];

    $score = 0;

    $profile = getProfileByUserId($pdo, $userId);
    if ($profile) {
        $personalFields = ['headline', 'about', 'phone', 'city', 'country'];
        $filled = 0;
        foreach ($personalFields as $field) {
            if (!empty($profile[$field])) {
                $filled++;
            }
        }
        if (!empty($profile['profile_photo'])) {
            $filled++;
        }
        $score += ($filled / 6) * $weights['personal'];

        if (!empty($profile['resume_path'])) {
            $score += $weights['resume'];
        }
    }

    $tables = [
        'educations' => 'education',
        'experiences' => 'experience',
        'projects' => 'projects',
        'skills' => 'skills',
        'certificates' => 'certificates',
    ];

    foreach ($tables as $table => $key) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM {$table} WHERE user_id = ?");
        $stmt->execute([$userId]);
        if ((int) $stmt->fetchColumn() > 0) {
            $score += $weights[$key];
        }
    }

    $stmt = $pdo->prepare('SELECT COUNT(*) FROM social_links WHERE user_id = ?');
    $stmt->execute([$userId]);
    if ((int) $stmt->fetchColumn() > 0) {
        $score += $weights['social'];
    }

    return (int) round(min(100, $score));
}

function recordProfileView($pdo, $userId, $viewerIp)
{
    $stmt = $pdo->prepare('INSERT INTO profile_views (user_id, viewer_ip) VALUES (?, ?)');
    $stmt->execute([$userId, $viewerIp]);
}

function getProfileViewCount($pdo, $userId)
{
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM profile_views WHERE user_id = ?');
    $stmt->execute([$userId]);
    return (int) $stmt->fetchColumn();
}

function getRecentActivity($pdo, $userId, $limit = 5)
{
    $activities = [];

    // 1. Profile updates
    $profile = getProfileByUserId($pdo, $userId);
    if ($profile && !empty($profile['updated_at'])) {
        $activities[] = [
            'type' => 'profile',
            'message' => 'Profile updated',
            'date' => $profile['updated_at'],
        ];
    }

    // 2. Individual profile views
    $stmt = $pdo->prepare('SELECT viewed_at FROM profile_views WHERE user_id = ? ORDER BY viewed_at DESC LIMIT 5');
    $stmt->execute([$userId]);
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $view) {
        $activities[] = [
            'type' => 'view',
            'message' => 'Card viewed',
            'date' => $view['viewed_at'],
        ];
    }

    // 3. Projects
    $stmt = $pdo->prepare('SELECT title, created_at FROM projects WHERE user_id = ? ORDER BY created_at DESC LIMIT 5');
    $stmt->execute([$userId]);
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $proj) {
        $activities[] = [
            'type' => 'project',
            'message' => 'Added project "' . $proj['title'] . '"',
            'date' => $proj['created_at'],
        ];
    }

    // 4. Experiences
    $stmt = $pdo->prepare('SELECT company, position, created_at FROM experiences WHERE user_id = ? ORDER BY created_at DESC LIMIT 5');
    $stmt->execute([$userId]);
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $exp) {
        $activities[] = [
            'type' => 'experience',
            'message' => 'Added job: ' . $exp['position'] . ' at ' . $exp['company'],
            'date' => $exp['created_at'],
        ];
    }

    // Sort all descending by date
    usort($activities, function ($a, $b) {
        return strtotime($b['date']) - strtotime($a['date']);
    });

    return array_slice($activities, 0, $limit);
}

function formatDate($date, $format = 'M Y')
{
    if (empty($date)) {
        return '';
    }
    return date($format, strtotime($date));
}

function getSocialPlatforms()
{
    return [
        'linkedin' => 'LinkedIn',
        'github' => 'GitHub',
        'website' => 'Website',
        'instagram' => 'Instagram',
        'behance' => 'Behance',
        'twitter' => 'Twitter',
        'facebook' => 'Facebook',
    ];
}

function getSkillLevelLabel($level)
{
    if ($level >= 90) return 'Expert';
    if ($level >= 70) return 'Advanced';
    if ($level >= 50) return 'Intermediate';
    return 'Beginner';
}

function renderFlash()
{
    $flash = getFlash();
    if (!$flash) {
        return '';
    }
    $type = escape($flash['type']);
    $message = escape($flash['message']);
    return "<div class=\"toast toast-{$type} show\" data-toast>{$message}</div>";
}
