<?php
http_response_code(500);
$pageTitle = 'Server Error';
require_once 'config/config.php';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="error-page">
    <div class="error-content">
        <div class="error-code">500</div>
        <h1>Server Error</h1>
        <p class="text-secondary">Something went wrong on our end. Please try again later.</p>
        <a href="<?= BASE_URL ?>" class="btn btn-primary">Go Home</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
