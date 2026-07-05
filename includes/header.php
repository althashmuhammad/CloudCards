<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escape($pageTitle ?? 'CloudCard') ?> — CloudCard</title>
    <meta name="description" content="<?= escape($pageDescription ?? 'Create your professional Cloud Card - resume, portfolio, and digital identity in one beautiful page.') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
    <?php if (!empty($extraCss)): ?>
        <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/<?= escape($extraCss) ?>">
    <?php endif; ?>
</head>
<body class="<?= escape($bodyClass ?? '') ?>">
