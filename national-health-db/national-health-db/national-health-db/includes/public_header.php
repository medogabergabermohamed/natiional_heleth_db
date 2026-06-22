<?php
$pageTitle = $pageTitle ?? APP_NAME;
?><!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= sanitize($pageTitle) ?> · <?= APP_NAME ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body class="public-body">
<nav class="public-nav">
    <a href="<?= BASE_URL ?>/index.php" class="public-brand">
        <span class="pulse-dot" aria-hidden="true"></span>
        <span class="brand-text">Sehaty<span class="brand-accent">DB</span></span>
    </a>
    <div class="public-nav-links">
        <a href="<?= BASE_URL ?>/login.php">Sign in</a>
        <a href="<?= BASE_URL ?>/register.php" class="btn btn-primary btn-sm">Get started</a>
    </div>
</nav>
