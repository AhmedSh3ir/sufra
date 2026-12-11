<?php
/**
 * صفحة التأكيد بعد عمل الطلب
 */
require_once __DIR__ . '/includes/functions.php';
require_login();

$me      = current_user();
$orderId = (int)get_param('order', '0');

$result = mysqli_query($conn, "SELECT * FROM orders WHERE id = $orderId AND user_id = " . (int)$me['id'] . " LIMIT 1");
$order = mysqli_fetch_assoc($result);

if (!$order) {
    flash('danger', t('We could not find that order.', 'مش لاقيين الطلب ده.'));
    redirect('account/orders.php');
}

$items = array();
$result = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id = $orderId");
while ($row = mysqli_fetch_assoc($result)) {
    $items[] = $row;
}

$page_title = t('Order confirmed', 'الطلب اتأكد');
$active     = 'menu';
include __DIR__ . '/includes/header.php';
?>

<section class="section-tight pt-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="panel">
                    <div class="panel-body text-center py-5">
                        <div class="value-icon mx-auto mb-3" style="width:64px;height:64px;font-size:1.8rem">
                            <i class="bi bi-check2"></i>
                        </div>
                        <h1 class="h2"><?= t('Order confirmed!', 'طلبك اتأكد!') ?></h1>
                        <p class="text-secondary mb-1"><?= t('Order number', 'رقم الطلب') ?>: <b dir="ltr"><?= e($order['order_no']) ?></b></p>
                        <p class="text-secondary"><?= t('We will call you on', 'هنكلمك على') ?> <span dir="ltr"><?= e($order['phone']) ?></span> <?= t('to confirm the delivery.', 'للتأكيد قبل التوصيل.') ?></p>

                        <div class="table-responsive mt-4">
                            <table class="table align-middle">
                                <thead>
                                    <tr><th><?= t('Dish', 'الطبق') ?></th><th class="text-center"><?= t('Qty', 'الكمية') ?></th><th class="text-end"><?= t('Total', 'الإجمالي') ?></th></tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($items as $line): ?>
                                        <tr>
                                            <td><?= e(is_ar() ? $line['name_ar'] : $line['name_en']) ?></td>
                                            <td class="text-center"><?= (int)$line['qty'] ?></td>
                                            <td class="text-end"><?= money($line['line_total']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr><td colspan="2" class="text-end text-secondary"><?= t('Subtotal', 'الإجمالي الفرعي') ?></td><td class="text-end"><?= money($order['subtotal']) ?></td></tr>
                                    <tr><td colspan="2" class="text-end text-secondary"><?= t('Delivery', 'الدليفري') ?></td><td class="text-end"><?= money($order['delivery_fee']) ?></td></tr>
                                    <?php if ($order['discount'] > 0): ?>
                                        <tr><td colspan="2" class="text-end text-success"><?= t('Discount', 'الخصم') ?></td><td class="text-end text-success">-<?= money($order['discount']) ?></td></tr>
                                    <?php endif; ?>
                                    <tr><td colspan="2" class="text-end fw-bold"><?= t('Total', 'الإجمالي') ?></td><td class="text-end fw-bold"><?= money($order['total']) ?></td></tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="text-start bg-soft rounded-3 p-3 mt-4">
                            <div class="row g-3 small">
                                <div class="col-sm-6">
                                    <div class="text-secondary"><?= t('Deliver to', 'التوصيل لـ') ?></div>
                                    <div class="fw-bold"><?= e($order['customer_name']) ?></div>
                                    <div><?= e($order['street']) ?>، <?= e($order['area']) ?></div>
                                    <div><?= e(DELIVERY_CITIES[$order['city']]['ar']) ?><?= $order['building'] ? ' - ' . t('bldg', 'عمارة') . ' ' . e($order['building']) : '' ?></div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="text-secondary"><?= t('Payment', 'الدفع') ?></div>
                                    <div class="fw-bold"><?= $order['payment_method'] == 'cod' ? t('Cash on delivery', 'كاش عند الاستلام') : t('Card on delivery', 'فيزا عند الاستلام') ?></div>
                                    <div class="text-secondary mt-2"><?= t('Status', 'الحالة') ?></div>
                                    <span class="badge text-bg-<?= e(status_color($order['status'])) ?>"><?= e(status_label($order['status'])) ?></span>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 justify-content-center mt-4">
                            <a class="btn btn-brand" href="<?= e(url('account/orders.php')) ?>"><?= t('Track my orders', 'تابع طلباتي') ?></a>
                            <a class="btn btn-ghost" href="<?= e(url('menu.php')) ?>"><?= t('Order something else', 'اطلب حاجة تانية') ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
