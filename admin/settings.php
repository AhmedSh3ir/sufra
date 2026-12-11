<?php
/** إعدادات المطعم: سعر الدليفري وأقل مبلغ */
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$admin_active = 'settings';

$fields = array(
    'delivery_fee'       => array('label' => t('Delivery fee (EGP)', 'سعر الدليفري (جنيه)'), 'step' => '0.01'),
    'free_delivery_over' => array('label' => t('Free delivery over (EGP)', 'دليفري مجاني فوق (جنيه)'), 'step' => '0.01'),
    'min_order'          => array('label' => t('Minimum order (EGP)', 'أقل مبلغ للطلب (جنيه)'), 'step' => '0.01'),
    'restaurant_open'    => array('label' => t('Accepting orders (1 = open, 0 = closed)', 'المطعم بيستقبل طلبات (١ = مفتوح، ٠ = مقفول)'), 'step' => '1'),
);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    foreach ($fields as $key => $field) {
        $value = esc(post($key, '0'));

        // لو الإعداد موجود بنعدله، لو مش موجود بنضيفه
        $result = mysqli_query($conn, "SELECT setting_key FROM settings WHERE setting_key = '$key' LIMIT 1");
        if (mysqli_fetch_assoc($result)) {
            mysqli_query($conn, "UPDATE settings SET setting_value = '$value' WHERE setting_key = '$key'");
        } else {
            mysqli_query($conn, "INSERT INTO settings (setting_key, setting_value) VALUES ('$key', '$value')");
        }
    }
    flash('success', t('Settings saved.', 'الإعدادات اتحفظت.'));
    redirect('admin/settings.php');
}

$page_title = t('Settings', 'الإعدادات');
require __DIR__ . '/includes/admin-header.php';
?>

<h1 class="h3 mb-4"><?= t('Settings', 'الإعدادات') ?></h1>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="panel">
            <div class="panel-head"><h2 class="h6 mb-0"><?= t('Delivery and orders', 'الدليفري والطلبات') ?></h2></div>
            <div class="panel-body">
                <form method="post">
                    <?php foreach ($fields as $key => $field): ?>
                        <div class="mb-3">
                            <label class="form-label" for="<?= e($key) ?>"><?= e($field['label']) ?></label>
                            <input class="form-control" type="number" step="<?= e($field['step']) ?>"
                                   id="<?= e($key) ?>" name="<?= e($key) ?>" value="<?= e(setting($key, '0')) ?>">
                        </div>
                    <?php endforeach; ?>
                    <button class="btn btn-brand" type="submit"><?= t('Save settings', 'احفظ الإعدادات') ?></button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="panel">
            <div class="panel-head"><h2 class="h6 mb-0"><?= t('How it works', 'بيشتغل إزاي') ?></h2></div>
            <div class="panel-body small text-secondary">
                <p><b><?= t('Delivery fee', 'سعر الدليفري') ?></b> - <?= t('added to every order below the free-delivery threshold.', 'بيتضاف لكل طلب تحت حد الدليفري المجاني.') ?></p>
                <p><b><?= t('Free delivery over', 'دليفري مجاني فوق') ?></b> - <?= t('set it to 0 to disable free delivery.', 'خليه ٠ لو مش عايز دليفري مجاني.') ?></p>
                <p><b><?= t('Minimum order', 'أقل مبلغ') ?></b> - <?= t('orders below this total cannot be placed.', 'الطلبات أقل من كده مش بتتقبل.') ?></p>
                <p class="mb-0"><b><?= t('Accepting orders', 'استقبال الطلبات') ?></b> - <?= t('a simple switch you can use during holidays.', 'سويتش بسيط تستخدمه في الأجازات.') ?></p>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
