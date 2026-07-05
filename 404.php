<?php
http_response_code(404);
$pageTitle = 'Page Not Found';
require_once 'config/config.php';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="error-page">
    <div class="error-content">
        <div class="error-code">404</div>
        <h1>Page Not Found</h1>
        <p class="text-secondary">The page you're looking for doesn't exist or has been moved.</p>
        <a href="<?= BASE_URL ?>" class="btn btn-primary">Go Home</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
