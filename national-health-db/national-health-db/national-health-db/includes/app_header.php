<?php
/**
 * Shared authenticated-app shell (sidebar + topbar + content opening tag).
 * Expects $pageTitle and $activeNav to be set by the including page.
 */
$role = Auth::role();
$pageTitle = $pageTitle ?? 'Dashboard';
$activeNav = $activeNav ?? '';

$navLinks = [
    'patient' => [
        ['key' => 'dashboard', 'label' => 'Overview', 'href' => '/patient/dashboard.php', 'icon' => 'grid'],
        ['key' => 'history',   'label' => 'Medical History', 'href' => '/patient/medical_history.php', 'icon' => 'file'],
        ['key' => 'rx',        'label' => 'Prescriptions', 'href' => '/patient/prescriptions.php', 'icon' => 'pill'],
        ['key' => 'appts',     'label' => 'Appointments', 'href' => '/patient/appointments.php', 'icon' => 'calendar'],
        ['key' => 'profile',   'label' => 'My Profile', 'href' => '/patient/profile.php', 'icon' => 'user'],
    ],
    'doctor' => [
        ['key' => 'dashboard', 'label' => 'Overview', 'href' => '/doctor/dashboard.php', 'icon' => 'grid'],
        ['key' => 'search',    'label' => 'Find Patient', 'href' => '/doctor/search_patient.php', 'icon' => 'search'],
        ['key' => 'appts',     'label' => 'Appointments', 'href' => '/doctor/appointments.php', 'icon' => 'calendar'],
    ],
    'admin' => [
        ['key' => 'dashboard', 'label' => 'Overview', 'href' => '/admin/dashboard.php', 'icon' => 'grid'],
        ['key' => 'users',     'label' => 'Manage Users', 'href' => '/admin/manage_users.php', 'icon' => 'users'],
        ['key' => 'hospitals', 'label' => 'Hospitals', 'href' => '/admin/manage_hospitals.php', 'icon' => 'building'],
    ],
];
$links = $navLinks[$role] ?? [];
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
<body class="app-shell">
<input type="checkbox" id="sidebar-toggle" class="sidebar-toggle-input">
<aside class="sidebar">
    <div class="sidebar-brand">
        <span class="pulse-dot" aria-hidden="true"></span>
        <span class="brand-text">Sehaty<span class="brand-accent">DB</span></span>
    </div>
    <nav class="sidebar-nav">
        <?php foreach ($links as $link): ?>
        <a href="<?= BASE_URL . $link['href'] ?>" class="nav-link<?= $activeNav === $link['key'] ? ' active' : '' ?>">
            <span class="nav-icon" data-icon="<?= $link['icon'] ?>"></span>
            <span><?= $link['label'] ?></span>
        </a>
        <?php endforeach; ?>
    </nav>
    <div class="sidebar-foot">
        <div class="role-pill role-pill-<?= sanitize($role) ?>"><?= ucfirst(sanitize($role)) ?> account</div>
        <a href="<?= BASE_URL ?>/logout.php" class="nav-link nav-link-logout">
            <span class="nav-icon" data-icon="logout"></span><span>Sign out</span>
        </a>
    </div>
</aside>

<label for="sidebar-toggle" class="sidebar-overlay"></label>

<div class="app-main">
    <header class="topbar">
        <label for="sidebar-toggle" class="hamburger" aria-label="Toggle menu"><span></span><span></span><span></span></label>
        <h1 class="topbar-title"><?= sanitize($pageTitle) ?></h1>
        <div class="topbar-user">
            <div class="user-avatar"><?= strtoupper(substr(Auth::name() ?? '?', 0, 1)) ?></div>
            <div class="user-meta">
                <span class="user-name"><?= sanitize(Auth::name() ?? '') ?></span>
                <span class="user-role"><?= ucfirst(sanitize($role)) ?></span>
            </div>
        </div>
    </header>
    <main class="content">
        <?php
        $errors = getFlashErrors();
        $success = flash('success');
        if ($errors): ?>
        <div class="alert alert-error">
            <strong>Please fix the following:</strong>
            <ul><?php foreach ($errors as $e): ?><li><?= sanitize($e) ?></li><?php endforeach; ?></ul>
        </div>
        <?php endif;
        if ($success): ?>
        <div class="alert alert-success"><?= sanitize($success) ?></div>
        <?php endif; ?>
