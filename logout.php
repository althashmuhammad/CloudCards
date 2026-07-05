<?php

require_once 'config/config.php';

if (isLoggedIn()) {
    clearRememberToken($pdo, getCurrentUserId());
}

session_unset();
session_destroy();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

setFlash('success', 'You have been logged out successfully.');
redirect(BASE_URL . 'login.php');
