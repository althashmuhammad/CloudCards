<?php

function generateCsrfToken()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfField()
{
    $token = generateCsrfToken();
    return '<input type="hidden" name="csrf_token" value="' . escape($token) . '">';
}

function verifyCsrfToken($token)
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function requireCsrf()
{
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!verifyCsrfToken($token)) {
        if (isAjaxRequest()) {
            jsonResponse(['success' => false, 'message' => 'Invalid CSRF token'], 403);
        }
        setFlash('error', 'Security validation failed. Please try again.');
        redirect($_SERVER['HTTP_REFERER'] ?? BASE_URL);
    }
}

function isAjaxRequest()
{
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
        && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

function regenerateSession()
{
    session_regenerate_id(true);
}

function checkSessionTimeout()
{
    if (!isLoggedIn()) {
        return;
    }

    $now = time();
    if (isset($_SESSION['last_activity']) && ($now - $_SESSION['last_activity']) > SESSION_TIMEOUT) {
        session_unset();
        session_destroy();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        setFlash('error', 'Your session has expired. Please login again.');
        redirect(BASE_URL . 'login.php');
    }

    $_SESSION['last_activity'] = $now;
}

function setRememberToken($pdo, $userId)
{
    $token = bin2hex(random_bytes(32));
    $hashed = hash('sha256', $token);
    $expires = date('Y-m-d H:i:s', time() + (30 * 24 * 60 * 60));

    $stmt = $pdo->prepare('DELETE FROM remember_tokens WHERE user_id = ?');
    $stmt->execute([$userId]);

    $stmt = $pdo->prepare('INSERT INTO remember_tokens (user_id, token_hash, expires_at) VALUES (?, ?, ?)');
    $stmt->execute([$userId, $hashed, $expires]);

    setcookie('remember_token', $token, [
        'expires' => time() + (30 * 24 * 60 * 60),
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function clearRememberToken($pdo, $userId = null)
{
    if ($userId) {
        $stmt = $pdo->prepare('DELETE FROM remember_tokens WHERE user_id = ?');
        $stmt->execute([$userId]);
    }

    if (isset($_COOKIE['remember_token'])) {
        setcookie('remember_token', '', [
            'expires' => time() - 3600,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
}

function checkRememberToken()
{
    global $pdo;

    if (isLoggedIn() || empty($_COOKIE['remember_token'])) {
        return;
    }

    $hashed = hash('sha256', $_COOKIE['remember_token']);

    $stmt = $pdo->prepare('
        SELECT u.* FROM remember_tokens rt
        JOIN users u ON u.id = rt.user_id
        WHERE rt.token_hash = ? AND rt.expires_at > NOW() AND u.is_active = 1
        LIMIT 1
    ');
    $stmt->execute([$hashed]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        unset($user['password']);
        $_SESSION['user'] = $user;
        $_SESSION['last_activity'] = time();
        regenerateSession();
    }
}

function checkLoginRateLimit($pdo, $email)
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $windowStart = date('Y-m-d H:i:s', time() - LOGIN_LOCKOUT_TIME);

    $stmt = $pdo->prepare('
        SELECT COUNT(*) FROM login_attempts
        WHERE (email = ? OR ip_address = ?) AND attempted_at > ?
    ');
    $stmt->execute([$email, $ip, $windowStart]);
    $attempts = (int) $stmt->fetchColumn();

    return $attempts < LOGIN_MAX_ATTEMPTS;
}

function recordLoginAttempt($pdo, $email, $success)
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $stmt = $pdo->prepare('INSERT INTO login_attempts (email, ip_address, success) VALUES (?, ?, ?)');
    $stmt->execute([$email, $ip, $success ? 1 : 0]);

    if ($success) {
        $stmt = $pdo->prepare('DELETE FROM login_attempts WHERE email = ? OR ip_address = ?');
        $stmt->execute([$email, $ip]);
    }
}

function createPasswordResetToken($pdo, $email)
{
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? AND is_active = 1 LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        return false;
    }

    $token = bin2hex(random_bytes(32));
    $hashed = hash('sha256', $token);
    $expires = date('Y-m-d H:i:s', time() + 3600);

    $stmt = $pdo->prepare('DELETE FROM password_resets WHERE user_id = ?');
    $stmt->execute([$user['id']]);

    $stmt = $pdo->prepare('INSERT INTO password_resets (user_id, token_hash, expires_at) VALUES (?, ?, ?)');
    $stmt->execute([$user['id'], $hashed, $expires]);

    return ['user_id' => $user['id'], 'token' => $token];
}

function verifyPasswordResetToken($pdo, $token)
{
    $hashed = hash('sha256', $token);

    $stmt = $pdo->prepare('
        SELECT pr.*, u.email FROM password_resets pr
        JOIN users u ON u.id = pr.user_id
        WHERE pr.token_hash = ? AND pr.expires_at > NOW()
        LIMIT 1
    ');
    $stmt->execute([$hashed]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function consumePasswordResetToken($pdo, $userId)
{
    $stmt = $pdo->prepare('DELETE FROM password_resets WHERE user_id = ?');
    $stmt->execute([$userId]);
}
