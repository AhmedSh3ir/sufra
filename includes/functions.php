<?php

/**
 * الدوال المساعدة اللي بتستخدمها كل الصفحات
 * كل الاستعلامات بـ mysqli_query و mysqli_fetch_assoc زي المحاضرة.
 *
 * استخدم الملف في أول كل صفحة:
 * require_once __DIR__ . '/includes/functions.php';
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/connect.php';

/* -------------------------------------------------------------------------
 * الجلسة (Session)
 * ---------------------------------------------------------------------- */
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/* -------------------------------------------------------------------------
 * اللغة: عربي أو إنجليزي
 * ---------------------------------------------------------------------- */
if (isset($_GET['lang']) && ($_GET['lang'] == 'ar' || $_GET['lang'] == 'en')) {
    $_SESSION['lang'] = $_GET['lang'];

    $qs = $_GET;
    unset($qs['lang']);
    $target = strtok($_SERVER['REQUEST_URI'], '?');
    if ($qs) {
        $target .= '?' . http_build_query($qs);
    }
    header('Location: ' . $target);
    exit;
}
if (empty($_SESSION['lang'])) {
    $_SESSION['lang'] = DEFAULT_LANG;
}

function lang()
{
    return $_SESSION['lang'];
}

function is_ar()
{
    return lang() == 'ar';
}

/** ترجمة: t('Add to cart', 'أضف للسلة') */
function t($en, $ar)
{
    if (is_ar()) {
        return $ar;
    }
    return $en;
}

/** يختار العمود العربي أو الإنجليزي من صف الجدول */
function pick($row, $field)
{
    $ar = isset($row[$field . '_ar']) ? $row[$field . '_ar'] : '';
    $en = isset($row[$field . '_en']) ? $row[$field . '_en'] : '';
    if (is_ar()) {
        return $ar != '' ? $ar : $en;
    }
    return $en != '' ? $en : $ar;
}

/* -------------------------------------------------------------------------
 * المخرجات والروابط
 * ---------------------------------------------------------------------- */
function e($value)
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function url($path = '')
{
    return BASE_URL . ltrim($path, '/');
}

function asset($path)
{
    return BASE_URL . 'assets/' . ltrim($path, '/');
}

function redirect($path)
{
    header('Location: ' . url($path));
    exit;
}

/** قيمة من الفورم (POST) */
function post($key, $default = '')
{
    if (isset($_POST[$key])) {
        return trim($_POST[$key]);
    }
    return $default;
}

/** قيمة من الرابط (GET) */
function get_param($key, $default = '')
{
    if (isset($_GET[$key])) {
        return trim($_GET[$key]);
    }
    return $default;
}

/** تأمين القيم اللي بتتحط جوه استعلام SQL */
function esc($value)
{
    global $conn;
    return mysqli_real_escape_string($conn, $value);
}

function money($value)
{
    return number_format($value, 2) . ' ' . t('EGP', 'ج.م');
}

function nice_date($datetime)
{
    if (!$datetime) {
        return '-';
    }
    $ts = strtotime($datetime);
    if (!$ts) {
        return e($datetime);
    }
    return date('d M Y - H:i', $ts);
}

function nice_time($time)
{
    if (!$time) {
        return '-';
    }
    $ts = strtotime($time);
    if (!$ts) {
        return e($time);
    }
    return date('h:i A', $ts);
}

/* -------------------------------------------------------------------------
 * رسائل الفلاش (بتظهر بعد التحويل)
 * ---------------------------------------------------------------------- */
function flash($type, $message)
{
    $_SESSION['flash'][] = array('type' => $type, 'message' => $message);
}

function flashes()
{
    $all = array();
    if (isset($_SESSION['flash'])) {
        $all = $_SESSION['flash'];
    }
    unset($_SESSION['flash']);
    return $all;
}

/* -------------------------------------------------------------------------
 * المستخدمين وتسجيل الدخول
 * ---------------------------------------------------------------------- */
function is_logged_in()
{
    return !empty($_SESSION['user_id']);
}

function current_user()
{
    global $conn;
    if (!is_logged_in()) {
        return null;
    }
    $id = (int)$_SESSION['user_id'];
    $result = mysqli_query($conn, "SELECT * FROM users WHERE id = $id LIMIT 1");
    $user = mysqli_fetch_assoc($result);
    if (!$user) {
        unset($_SESSION['user_id']);
        return null;
    }
    return $user;
}

function is_admin()
{
    $user = current_user();
    if ($user && $user['role'] == 'admin') {
        return true;
    }
    return false;
}

function require_login()
{
    if (!is_logged_in()) {
        $_SESSION['after_login'] = $_SERVER['REQUEST_URI'];
        flash('warning', t('Please sign in first.', 'لازم تسجل دخول الأول.'));
        redirect('login.php');
    }
}

function require_admin()
{
    require_login();
    if (!is_admin()) {
        flash('danger', t('This area is for the restaurant staff only.', 'الصفحة دي للمطعم بس.'));
        redirect('index.php');
    }
}

function login_user($user)
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['role']    = $user['role'];
}

/* -------------------------------------------------------------------------
 * إعدادات المطعم (سعر الدليفري، أقل مبلغ ...)
 * ---------------------------------------------------------------------- */
function setting($key, $default = null)
{
    global $conn;
    $key = esc($key);
    $result = mysqli_query($conn, "SELECT setting_value FROM settings WHERE setting_key = '$key' LIMIT 1");
    $row = mysqli_fetch_assoc($result);
    if ($row) {
        return $row['setting_value'];
    }
    return $default;
}

function setting_float($key, $default = 0)
{
    $value = setting($key);
    if ($value === null || $value === '') {
        return $default;
    }
    return (float)$value;
}

/* -------------------------------------------------------------------------
 * السلة (بتتخزن في الجلسة: رقم الطبق => الكمية)
 * ---------------------------------------------------------------------- */
function cart_raw()
{
    if (isset($_SESSION['cart'])) {
        return $_SESSION['cart'];
    }
    return array();
}

function cart_add($itemId, $qty = 1)
{
    $qty = (int)$qty;
    if ($qty < 1) {
        $qty = 1;
    }
    $cart = cart_raw();
    $old = 0;
    if (isset($cart[$itemId])) {
        $old = $cart[$itemId];
    }
    $cart[$itemId] = min(20, $old + $qty);
    $_SESSION['cart'] = $cart;
}

function cart_set($itemId, $qty)
{
    $cart = cart_raw();
    $qty = (int)$qty;
    if ($qty <= 0) {
        unset($cart[$itemId]);
    } else {
        $cart[$itemId] = min(20, $qty);
    }
    $_SESSION['cart'] = $cart;
}

function cart_remove($itemId)
{
    $cart = cart_raw();
    unset($cart[$itemId]);
    $_SESSION['cart'] = $cart;
}

function cart_clear()
{
    unset($_SESSION['cart']);
    unset($_SESSION['coupon']);
}

function cart_count()
{
    return array_sum(cart_raw());
}

/** أطباق السلة كاملة من الداتابيز */
function cart_lines()
{
    global $conn;
    $cart = cart_raw();
    if (!$cart) {
        return array();
    }

    $ids = array();
    foreach ($cart as $id => $qty) {
        $ids[] = (int)$id;
    }
    $idList = implode(',', $ids);

    $result = mysqli_query(
        $conn,
        "SELECT m.*, c.name_ar AS category_ar, c.name_en AS category_en
         FROM menu_items m
         JOIN categories c ON c.id = m.category_id
         WHERE m.id IN ($idList)"
    );

    $lines = array();
    while ($item = mysqli_fetch_assoc($result)) {
        $qty = (int)$cart[$item['id']];
        if ($qty <= 0) {
            continue;
        }
        $item['qty'] = $qty;
        $item['line_total'] = $qty * $item['price'];
        $lines[] = $item;
    }
    return $lines;
}

/** الإجماليات: فرعي، دليفري، خصم، إجمالي */
function cart_totals()
{
    global $conn;
    $lines = cart_lines();
    $subtotal = 0;
    foreach ($lines as $line) {
        $subtotal += $line['line_total'];
    }

    $fee      = setting_float('delivery_fee', 25);
    $freeOver = setting_float('free_delivery_over', 300);

    if ($subtotal > 0 && ($freeOver <= 0 || $subtotal >= $freeOver)) {
        $delivery = 0;
    } else {
        $delivery = $fee;
    }

    $discount = 0;
    $coupon = null;
    if (isset($_SESSION['coupon'])) {
        $safeCode = esc($_SESSION['coupon']['code']);
        $result = mysqli_query($conn, "SELECT * FROM coupons WHERE code = '$safeCode' AND is_active = 1 LIMIT 1");
        $row = mysqli_fetch_assoc($result);

        if (
            !$row
            || ($row['expires_at'] && strtotime($row['expires_at']) < time())
            || ($row['usage_limit'] !== null && $row['used_count'] >= $row['usage_limit'])
            || $subtotal < $row['min_total']
        ) {
            unset($_SESSION['coupon']);
        } else {
            $coupon = $row;
        }
    }
    if ($coupon && $subtotal > 0) {
        if ($coupon['type'] == 'percent') {
            $discount = $subtotal * ($coupon['value'] / 100);
        } else {
            $discount = $coupon['value'];
        }
        if ($discount > $subtotal) {
            $discount = $subtotal;
        }
    }

    $total = $subtotal + $delivery - $discount;
    if ($total < 0) {
        $total = 0;
    }

    return array(
        'lines'     => $lines,
        'subtotal'  => $subtotal,
        'delivery'  => $delivery,
        'discount'  => $discount,
        'total'     => $total,
        'coupon'    => $coupon,
        'free_over' => $freeOver,
    );
}

/* -------------------------------------------------------------------------
 * رفع الصور (نفس فكرة PHP part 3: move_uploaded_file والاسم بس في الداتابيز)
 * بيرجع array('ok' => true, 'file' => 'name.jpg') أو array('ok' => false, 'error' => '...')
 * ---------------------------------------------------------------------- */
function upload_image($field, $prefix = 'item')
{
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] == UPLOAD_ERR_NO_FILE) {
        return array('ok' => false, 'error' => 'no_file');
    }

    $file = $_FILES[$field];

    if ($file['error'] != UPLOAD_ERR_OK) {
        return array('ok' => false, 'error' => t('The upload failed, please try again.', 'الرفع فشل، جرب تاني.'));
    }
    if ($file['size'] > MAX_UPLOAD_BYTES) {
        return array('ok' => false, 'error' => t('The image is larger than 3 MB.', 'الصورة أكبر من ٣ ميجا.'));
    }

    $info = getimagesize($file['tmp_name']);
    if (!$info) {
        return array('ok' => false, 'error' => t('That file is not an image.', 'الملف ده مش صورة.'));
    }

    $mime = $info['mime'];
    $ext = '';
    if ($mime == 'image/jpeg') {
        $ext = 'jpg';
    } elseif ($mime == 'image/png') {
        $ext = 'png';
    } elseif ($mime == 'image/webp') {
        $ext = 'webp';
    } elseif ($mime == 'image/gif') {
        $ext = 'gif';
    } else {
        return array('ok' => false, 'error' => t('Only JPG, PNG, WEBP or GIF images are allowed.', 'المسموح JPG أو PNG أو WEBP أو GIF بس.'));
    }

    if (!is_dir(UPLOAD_PATH)) {
        mkdir(UPLOAD_PATH, 0775, true);
    }

    $name = $prefix . '-' . date('Ymd-His') . '-' . rand(1000, 9999) . '.' . $ext;
    $folder = UPLOAD_PATH . $name;

    if (!move_uploaded_file($file['tmp_name'], $folder)) {
        return array('ok' => false, 'error' => t('Could not save the image, check the uploads folder permissions.', 'مش قادر أحفظ الصورة، شوف صلاحيات فولدر uploads.'));
    }

    return array('ok' => true, 'file' => $name);
}

/** حذف صورة مرفوعة من فولدر uploads */
function delete_upload($filename)
{
    if (!$filename) {
        return;
    }
    $path = UPLOAD_PATH . basename($filename);
    if (is_file($path)) {
        unlink($path);
    }
}

/**
 * رابط صورة الطبق:
 * الصور المرفوعة من لوحة التحكم في uploads/،
 * والصور الأساسية في assets/img/dishes
 */
function item_image_url($image)
{
    if (!$image) {
        return asset('img/dishes/placeholder.svg');
    }
    if (is_file(UPLOAD_PATH . $image)) {
        return UPLOAD_URL . rawurlencode($image);
    }
    return asset('img/dishes/' . rawurlencode($image));
}

/* -------------------------------------------------------------------------
 * الطلبات
 * ---------------------------------------------------------------------- */
function new_order_number()
{
    return 'SF-' . date('ymd') . '-' . strtoupper(substr(uniqid(), -4));
}

/** [المفتاح => (إنجليزي، عربي، لون البادج)] */
function order_statuses()
{
    return array(
        'pending'    => array('Pending',    'قيد المراجعة', 'secondary'),
        'confirmed'  => array('Confirmed',  'تم التأكيد',   'info'),
        'preparing'  => array('Preparing',  'في المطبخ',    'warning'),
        'delivering' => array('On the way', 'في الطريق',    'primary'),
        'delivered'  => array('Delivered',  'تم التسليم',   'success'),
        'cancelled'  => array('Cancelled',  'ملغي',         'danger'),
    );
}

function status_label($status)
{
    $all = order_statuses();
    if (!isset($all[$status])) {
        return $status;
    }
    if (is_ar()) {
        return $all[$status][1];
    }
    return $all[$status][0];
}

function status_color($status)
{
    $all = order_statuses();
    if (!isset($all[$status])) {
        return 'secondary';
    }
    return $all[$status][2];
}

/** رقم موبايل مصري صحيح: 010 / 011 / 012 / 015 + 8 أرقام */
function valid_phone($phone)
{
    $digits = preg_replace('/[^0-9]/', '', $phone);
    if (substr($digits, 0, 2) == '20') {
        $digits = '0' . substr($digits, 2);
    }
    if (preg_match('/^01[0125][0-9]{8}$/', $digits)) {
        return true;
    }
    return false;
}

function clean_phone($phone)
{
    $digits = preg_replace('/[^0-9]/', '', $phone);
    if (substr($digits, 0, 2) == '20') {
        $digits = '0' . substr($digits, 2);
    }
    return $digits;
}

/* -------------------------------------------------------------------------
 * دوال صغيرة للعرض
 * ---------------------------------------------------------------------- */
/** نفس الرابط الحالي مع تغيير بعض القيم */
function with_query($changes)
{
    $qs = $_GET;
    foreach ($changes as $key => $value) {
        if ($value === null || $value === '') {
            unset($qs[$key]);
        } else {
            $qs[$key] = $value;
        }
    }
    $path = strtok($_SERVER['REQUEST_URI'], '?');
    if ($qs) {
        return $path . '?' . http_build_query($qs);
    }
    return $path;
}

/** بيانات الصفحات (Pagination) */
function paginate($total, $perPage, $current)
{
    $pages = (int)ceil($total / $perPage);
    if ($pages < 1) {
        $pages = 1;
    }
    $current = (int)$current;
    if ($current < 1) {
        $current = 1;
    }
    if ($current > $pages) {
        $current = $pages;
    }
    return array(
        'total'   => $total,
        'pages'   => $pages,
        'current' => $current,
        'offset'  => ($current - 1) * $perPage,
        'per'     => $perPage,
    );
}

function num($n)
{
    return number_format($n);
}
