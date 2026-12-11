<?php
/** تفاصيل طلب واحد للعميل + مسار الحالة */
require_once __DIR__ . '/../includes/functions.php';
require_login();

$me = current_user();
$id = (int)get_param('id', '0');

$result = mysqli_query($conn, "SELECT * FROM orders WHERE id = $id AND user_id = " . (int)$me['id'] . " LIMIT 1");
$order = mysqli_fetch_assoc($result);

if (!$order) {
    flash('danger', t('Order not found.', 'الطلب مش موجود.'));
    redirect('account/orders.php');
}

$items = array();
$result = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id = $id");
while ($row = mysqli_fetch_assoc($result)) {
    $items[] = $row;
}

$history = array();
$result = mysqli_query($conn, "SELECT * FROM order_status_history WHERE order_id = $id ORDER BY id ASC");
while ($row = mysqli_fetch_assoc($result)) {
    $history[] = $row;
}

$page_title = t('Order', 'طلب') . ' ' . $order['order_no'];
include __DIR__ . '/../includes/header.php';
?>

<section class="section-tight pt-4">
    <div class="container">
        <a class="btn btn-sm btn-ghost mb-3" href="<?= e(url('account/orders.php')) ?>"><i class="bi bi-arrow-<?= is_ar() ? 'right' : 'left' ?> me-1"></i><?= t('All orders', 'كل الطلبات') ?></a>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="panel mb-4">
                    <div class="panel-head">
                        <div>
                            <h1 class="h5 mb-0" dir="ltr"><?= e($order['order_no']) ?></h1>
                            <span class="small text-secondary"><?= nice_date($order['created_at']) ?></span>
                        </div>
                        <span class="badge text-bg-<?= e(status_color($order['status'])) ?>"><?= e(status_label($order['status'])) ?></span>
                    </div>
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <tbody>
                            <?php foreach ($items as $line): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold"><?= e(is_ar() ? $line['name_ar'] : $line['name_en']) ?></div>
                                        <div class="small text-secondary"><?= money($line['price']) ?> &times; <?= (int)$line['qty'] ?></div>
                                    </td>
                                    <td class="text-end fw-bold"><?= money($line['line_total']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr><td class="text-end text-secondary"><?= t('Subtotal', 'الإجمالي الفرعي') ?></td><td class="text-end"><?= money($order['subtotal']) ?></td></tr>
                                <tr><td class="text-end text-secondary"><?= t('Delivery', 'الدليفري') ?></td><td class="text-end"><?= money($order['delivery_fee']) ?></td></tr>
                                <?php if ($order['discount'] > 0): ?>
                                    <tr><td class="text-end text-success"><?= t('Discount', 'الخصم') ?></td><td class="text-end text-success">-<?= money($order['discount']) ?></td></tr>
                                <?php endif; ?>
                                <tr><td class="text-end fw-bold"><?= t('Total', 'الإجمالي') ?></td><td class="text-end fw-bold"><?= money($order['total']) ?></td></tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <?php if ($order['notes']): ?>
                    <div class="panel">
                        <div class="panel-body">
                            <h2 class="h6"><?= t('Your note', 'ملاحظتك') ?></h2>
                            <p class="text-secondary mb-0"><?= nl2br(e($order['notes'])) ?></p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-5">
                <div class="panel mb-4">
                    <div class="panel-head"><h2 class="h6 mb-0"><?= t('Delivery address', 'عنوان التوصيل') ?></h2></div>
                    <div class="panel-body small">
                        <div class="fw-bold"><?= e($order['customer_name']) ?></div>
                        <div><?= e($order['street']) ?>، <?= e($order['area']) ?></div>
                        <div><?= e(DELIVERY_CITIES[$order['city']]['ar']) ?><?= $order['building'] ? ' - ' . t('bldg', 'عمارة') . ' ' . e($order['building']) : '' ?></div>
                        <?php if ($order['floor']): ?><div><?= e($order['floor']) ?></div><?php endif; ?>
                        <div class="mt-2" dir="ltr"><i class="bi bi-telephone me-1"></i><?= e($order['phone']) ?><?= $order['alt_phone'] ? ' / ' . e($order['alt_phone']) : '' ?></div>
                        <hr>
                        <div class="text-secondary"><?= t('Payment', 'الدفع') ?></div>
                        <div class="fw-bold"><?= $order['payment_method'] == 'cod' ? t('Cash on delivery', 'كاش عند الاستلام') : t('Card on delivery', 'فيزا عند الاستلام') ?></div>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-head"><h2 class="h6 mb-0"><?= t('Order timeline', 'مسار الطلب') ?></h2></div>
                    <div class="panel-body">
                        <ul class="list-unstyled mb-0">
                            <?php foreach ($history as $step): ?>
                                <li class="d-flex gap-3 mb-3">
                                    <span class="value-icon mb-0" style="width:34px;height:34px;font-size:.85rem"><i class="bi bi-check2"></i></span>
                                    <span>
                                        <span class="fw-bold d-block"><?= e(status_label($step['status'])) ?></span>
                                        <span class="small text-secondary"><?= nice_date($step['created_at']) ?></span>
                                        <?php if ($step['note']): ?><span class="small d-block text-secondary"><?= e($step['note']) ?></span><?php endif; ?>
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
