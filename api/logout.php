<?php

require_once '../config/config.php';

if (isLoggedIn()) {
    clearRememberToken($pdo, getCurrentUserId());
}

session_unset();
session_destroy();

header('Location: ' . BASE_URL . 'login.php');
exit;
