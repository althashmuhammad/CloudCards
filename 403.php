<?php
http_response_code(403);
$pageTitle = 'Access Denied';
require_once 'config/config.php';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="error-page">
    <div class="error-content">
        <div class="error-code">403</div>
        <h1>Access Denied</h1>
        <p class="text-secondary">You don't have permission to access this resource.</p>
        <a href="<?= BASE_URL ?>" class="btn btn-primary">Go Home</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
