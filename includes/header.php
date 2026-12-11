<?php
/**
 * Page head + navbar.
 * Set $page_title (and optionally $active) before including this file.
 */
if (!function_exists('t')) {
    require_once __DIR__ . '/functions.php';
}
$page_title = $page_title ?? t('Home', 'الرئيسية');
$active     = $active ?? '';
$me         = current_user();
$cartCount  = cart_count();
$dir        = is_ar() ? 'rtl' : 'ltr';
$lang       = lang();
?>
<!doctype html>
<html lang="<?= e($lang) ?>" dir="<?= e($dir) ?>" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page_title) ?> &middot; <?= e(is_ar() ? SITE_NAME_AR : SITE_NAME_EN) ?></title>
    <meta name="description" content="<?= e(is_ar() ? SITE_TAGLINE_AR : SITE_TAGLINE_EN) ?>">
    <link rel="icon" href="<?= e(asset('img/logo.svg')) ?>" type="image/svg+xml">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 (RTL build for Arabic) -->
    <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap/css/' . (is_ar() ? 'bootstrap.rtl.min.css' : 'bootstrap.min.css'))) ?>">
    <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap-icons/bootstrap-icons.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">

    <script>
        // Apply the saved theme before the first paint (no white flash in dark mode)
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

<a class="skip-link" href="#main"><?= t('Skip to content', 'تخطى للمحتوى') ?></a>

<nav class="navbar navbar-expand-lg sticky-top sufra-nav">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= e(url('index.php')) ?>">
            <img src="<?= e(asset('img/logo.svg')) ?>" alt="" width="40" height="40" class="brand-mark">
            <span class="brand-text">
                <span class="brand-name"><?= e(is_ar() ? SITE_NAME_AR : SITE_NAME_EN) ?></span>
                <span class="brand-sub d-none d-sm-block"><?= e(is_ar() ? 'مطبخ مصري' : 'Egyptian Kitchen') ?></span>
            </span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="<?= t('Toggle navigation', 'القائمة') ?>">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $active === 'home' ? 'active' : '' ?>" href="<?= e(url('index.php')) ?>"><?= t('Home', 'الرئيسية') ?></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $active === 'menu' ? 'active' : '' ?>" href="<?= e(url('menu.php')) ?>"><?= t('Menu', 'المنيو') ?></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $active === 'about' ? 'active' : '' ?>" href="<?= e(url('about.php')) ?>"><?= t('Our story', 'حكايتنا') ?></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $active === 'reservations' ? 'active' : '' ?>" href="<?= e(url('reservations.php')) ?>"><?= t('Book a table', 'احجز طاولة') ?></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $active === 'contact' ? 'active' : '' ?>" href="<?= e(url('contact.php')) ?>"><?= t('Contact', 'اتصل بنا') ?></a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2 nav-tools">
                <!-- language -->
                <div class="dropdown">
                    <button class="btn btn-ghost btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-translate"></i>
                        <span class="d-none d-sm-inline"><?= is_ar() ? 'العربية' : 'English' ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item <?= is_ar() ? 'active' : '' ?>" href="<?= e(with_query(['lang' => 'ar'])) ?>">العربية</a></li>
                        <li><a class="dropdown-item <?= is_ar() ? '' : 'active' ?>" href="<?= e(with_query(['lang' => 'en'])) ?>">English</a></li>
                    </ul>
                </div>

                <!-- dark / light -->
                <button class="btn btn-ghost btn-sm theme-toggle" type="button" id="themeToggle"
                        title="<?= t('Light / dark mode', 'الوضع الليلي') ?>" aria-label="<?= t('Light / dark mode', 'الوضع الليلي') ?>">
                    <i class="bi bi-moon-stars-fill icon-moon"></i>
                    <i class="bi bi-sun-fill icon-sun"></i>
                </button>

                <!-- cart -->
                <a class="btn btn-ghost btn-sm position-relative" href="<?= e(url('cart.php')) ?>" aria-label="<?= t('Cart', 'السلة') ?>">
                    <i class="bi bi-bag"></i>
                    <span class="cart-badge <?= $cartCount ? '' : 'd-none' ?>" id="cartBadge"><?= (int)$cartCount ?></span>
                </a>

                <!-- account -->
                <?php if ($me): ?>
                    <div class="dropdown">
                        <button class="btn btn-outline-brand btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i>
                            <span class="d-none d-md-inline"><?= e(explode(' ', $me['name'])[0]) ?></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><h6 class="dropdown-header"><?= e($me['name']) ?></h6></li>
                            <li><a class="dropdown-item" href="<?= e(url('account/index.php')) ?>"><i class="bi bi-person me-1"></i><?= t('My account', 'حسابي') ?></a></li>
                            <li><a class="dropdown-item" href="<?= e(url('account/orders.php')) ?>"><i class="bi bi-receipt me-1"></i><?= t('My orders', 'طلباتي') ?></a></li>
                            <li><a class="dropdown-item" href="<?= e(url('account/addresses.php')) ?>"><i class="bi bi-geo-alt me-1"></i><?= t('My addresses', 'عناويني') ?></a></li>
                            <?php if (is_admin()): ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?= e(url('admin/index.php')) ?>"><i class="bi bi-speedometer2 me-1"></i><?= t('Admin panel', 'لوحة التحكم') ?></a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= e(url('logout.php')) ?>"><i class="bi bi-box-arrow-right me-1"></i><?= t('Sign out', 'تسجيل الخروج') ?></a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a class="btn btn-outline-brand btn-sm" href="<?= e(url('login.php')) ?>"><?= t('Sign in', 'دخول') ?></a>
                    <a class="btn btn-brand btn-sm d-none d-lg-inline-flex" href="<?= e(url('register.php')) ?>"><?= t('Sign up', 'حساب جديد') ?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<?php $flashes = flashes(); if ($flashes): ?>
    <div class="container mt-3">
        <?php foreach ($flashes as $f): ?>
            <div class="alert alert-<?= e($f['type']) ?> alert-dismissible fade show shadow-sm" role="alert">
                <?= e($f['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<main id="main">
