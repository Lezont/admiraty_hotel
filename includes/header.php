<?php
require_once __DIR__ . '/../config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admiraty Hotel | Luxury Reservation System</title>
    <meta name="description" content="Admiraty Hotel online reservation system with mobile money payment simulation.">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="<?= BASE_URL ?>assets/images/logo.png" type="image/png">
    <link href="<?= BASE_URL ?>assets/css/style.css" rel="stylesheet">
    <script>document.documentElement.classList.add(localStorage.getItem('theme') || 'theme-classic');</script>
</head>
<body>
    <div class="preloader" id="preloader">
        <div class="spinner-border text-white" role="status"></div>
    </div>
    <?php if (!empty($page_alert)) : ?>
        <div class="alert alert-warning text-center mb-0" role="alert"><?= $page_alert ?></div>
    <?php endif; ?>
    <?php if ($flash = flash('success')) : ?>
        <div class="alert alert-success text-center mb-0" role="alert"><?= htmlspecialchars($flash) ?></div>
    <?php elseif ($flash = flash('error')) : ?>
        <div class="alert alert-danger text-center mb-0" role="alert"><?= htmlspecialchars($flash) ?></div>
    <?php endif; ?>
