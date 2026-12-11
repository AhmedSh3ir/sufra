<?php
/**
 * Sufra Restaurant - main configuration
 * ------------------------------------------------------------------
 * Web Programming course project (PHP + MySQL + Bootstrap)
 * Edit the database credentials in config/connect.php, everything
 * else here works out of the box on XAMPP.
 */

// ---------- Brand ----------
define('SITE_NAME_EN', 'Sufra');
define('SITE_NAME_AR', 'سُفرة');
define('SITE_TAGLINE_EN', 'Egyptian kitchen, cooked slow');
define('SITE_TAGLINE_AR', 'مطبخ مصري بطعم البيت');

define('PHONE_EN', '+20 100 123 4567');
define('PHONE_AR', '0100 123 4567');
define('EMAIL', 'hello@sufra.com');
define('ADDRESS_EN', '12 Nile Corniche, Maadi, Cairo');
define('ADDRESS_AR', '١٢ كورنيش النيل، المعادي، القاهرة');

// ---------- Paths ----------
// BASE_URL is detected automatically, so the project works inside
// htdocs/sufra/ , htdocs/restaurant/ or any other folder name.
$__appRoot = str_replace('\\', '/', realpath(__DIR__ . '/..'));
$__docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'])) : '';
if ($__docRoot !== '' && $__appRoot !== false && strpos($__appRoot, $__docRoot) === 0) {
    $__base = substr($__appRoot, strlen($__docRoot));
} else {
    $__base = '';
}
define('BASE_URL', rtrim($__base, '/') . '/');
unset($__appRoot, $__docRoot, $__base);

define('UPLOAD_PATH', __DIR__ . '/../uploads/');          // disk path for uploaded photos
define('UPLOAD_URL', BASE_URL . 'uploads/');              // web path for uploaded photos
define('IMG_PATH', __DIR__ . '/../assets/img/');          // disk path for the built-in photos
define('IMG_URL', BASE_URL . 'assets/img/');

define('MAX_UPLOAD_BYTES', 3 * 1024 * 1024);              // 3 MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/webp', 'image/gif']);

// ---------- Behaviour ----------
define('DEFAULT_LANG', 'ar');        // 'ar' or 'en'
define('ITEMS_PER_PAGE', 9);
define('ORDER_STATUSES', ['pending', 'confirmed', 'preparing', 'delivering', 'delivered', 'cancelled']);
define('DELIVERY_CITIES', [
    'cairo'    => ['en' => 'Cairo',    'ar' => 'القاهرة'],
    'giza'     => ['en' => 'Giza',     'ar' => 'الجيزة'],
    'alex'     => ['en' => 'Alexandria', 'ar' => 'الإسكندرية'],
    'qalyubia' => ['en' => 'Qalyubia', 'ar' => 'القليوبية'],
    'other'    => ['en' => 'Other',    'ar' => 'أخرى'],
]);
