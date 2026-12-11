<?php
/**
 * هيكل لوحة التحكم: الهيدر والقائمة الجانبية
 * بيتحدد $page_title و $admin_active قبل ما نستدعيه
 */
require_once __DIR__ . '/../../includes/functions.php';
require_admin();

$page_title   = $page_title ?? t('Admin panel', 'لوحة التحكم');
$admin_active = $admin_active ?? '';
$me           = current_user();

$rowPending  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders WHERE status = 'pending'"));
$pendingOrders = $rowPending['total'];

$rowUnread  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM messages WHERE is_read = 0"));
$unreadMessages = $rowUnread['total'];

$adminNav = array(
    array('key' => 'dashboard',    'url' => 'admin/index.php',        'icon' => 'bi-speedometer2',      'en' => 'Dashboard',    'ar' => 'الرئيسية'),
    array('key' => 'orders',       'url' => 'admin/orders.php',       'icon' => 'bi-receipt',           'en' => 'Orders',       'ar' => 'الطلبات',    'badge' => $pendingOrders),
    array('key' => 'items',        'url' => 'admin/items.php',        'icon' => 'bi-egg-fried',         'en' => 'Menu items',   'ar' => 'الأطباق'),
    array('key' => 'categories',   'url' => 'admin/categories.php',   'icon' => 'bi-tags',              'en' => 'Categories',   'ar' => 'الأقسام'),
    array('key' => 'reservations', 'url' => 'admin/reservations.php', 'icon' => 'bi-calendar-check',    'en' => 'Reservations', 'ar' => 'الحجوزات'),
    array('key' => 'messages',     'url' => 'admin/messages.php',     'icon' => 'bi-chat-dots',         'en' => 'Messages',     'ar' => 'الرسائل',    'badge' => $unreadMessages),
    array('key' => 'coupons',      'url' => 'admin/coupons.php',      'icon' => 'bi-ticket-perforated', 'en' => 'Coupons',      'ar' => 'الكوبونات'),
    array('key' => 'users',        'url' => 'admin/users.php',        'icon' => 'bi-people',            'en' => 'Customers',    'ar' => 'العملاء'),
    array('key' => 'settings',     'url' => 'admin/settings.php',     'icon' => 'bi-gear',              'en' => 'Settings',     'ar' => 'الإعدادات'),
);
?>
<!doctype html>
<html lang="<?= e(lang()) ?>" dir="<?= is_ar() ? 'rtl' : 'ltr' ?>" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page_title) ?> &middot; <?= t('Admin', 'الإدارة') ?></title>
    <link rel="icon" href="<?= e(asset('img/logo.svg')) ?>" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap/css/' . (is_ar() ? 'bootstrap.rtl.min.css' : 'bootstrap.min.css'))) ?>">
    <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap-icons/bootstrap-icons.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('sufra-theme');
                if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.setAttribute('data-bs-theme', 'dark');
                }
            } catch (e) {}
        })();
    </script>
</head>
<body>

<nav class="navbar sufra-nav">
    <div class="container-fluid px-3">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= e(url('admin/index.php')) ?>">
            <img src="<?= e(asset('img/logo.svg')) ?>" alt="" width="36" height="36">
            <span class="brand-text">
                <span class="brand-name"><?= t('Admin panel', 'لوحة التحكم') ?></span>
                <span class="brand-sub d-none d-sm-block"><?= e(is_ar() ? SITE_NAME_AR : SITE_NAME_EN) ?></span>
            </span>
        </a>
        <div class="d-flex align-items-center gap-2">
            <a class="btn btn-ghost btn-sm" href="<?= e(url('index.php')) ?>" target="_blank"><i class="bi bi-box-arrow-up-right"></i> <span class="d-none d-md-inline"><?= t('View site', 'الموقع') ?></span></a>
            <div class="dropdown">
                <button class="btn btn-ghost btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="bi bi-translate"></i> <?= is_ar() ? 'ع' : 'EN' ?>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="<?= e(with_query(array('lang' => 'ar'))) ?>">العربية</a></li>
                    <li><a class="dropdown-item" href="<?= e(with_query(array('lang' => 'en'))) ?>">English</a></li>
                </ul>
            </div>
            <button class="btn btn-ghost btn-sm theme-toggle" type="button" id="themeToggle" aria-label="<?= t('Light / dark mode', 'الوضع الليلي') ?>">
                <i class="bi bi-moon-stars-fill icon-moon"></i><i class="bi bi-sun-fill icon-sun"></i>
            </button>
            <a class="btn btn-outline-brand btn-sm" href="<?= e(url('logout.php')) ?>"><i class="bi bi-box-arrow-right"></i></a>
        </div>
    </div>
</nav>

<div class="admin-shell">
    <aside class="admin-side">
        <div class="small text-secondary mb-2 px-2"><?= t('Management', 'الإدارة') ?></div>
        <ul class="nav flex-column gap-1">
            <?php foreach ($adminNav as $item): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $admin_active == $item['key'] ? 'active' : '' ?>" href="<?= e(url($item['url'])) ?>">
                        <i class="bi <?= e($item['icon']) ?>"></i>
                        <span><?= e(is_ar() ? $item['ar'] : $item['en']) ?></span>
                        <?php if (!empty($item['badge'])): ?>
                            <span class="badge rounded-pill <?= $admin_active == $item['key'] ? 'text-bg-light' : 'text-bg-danger' ?> ms-auto"><?= (int)$item['badge'] ?></span>
                        <?php endif; ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        <hr>
        <div class="px-2 small text-secondary">
            <div class="mb-1"><i class="bi bi-person-circle me-1"></i><?= e($me['name']) ?></div>
            <div><i class="bi bi-envelope me-1"></i><?= e($me['email']) ?></div>
        </div>
    </aside>

    <main class="admin-main">
        <?php $flashes = flashes(); if ($flashes): ?>
            <?php foreach ($flashes as $f): ?>
                <div class="alert alert-<?= e($f['type']) ?> alert-dismissible fade show" role="alert">
                    <?= e($f['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
