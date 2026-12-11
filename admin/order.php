<?php
/** طلب واحد: التفاصيل وتغيير الحالة */
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$id = (int)get_param('id', '0');
$allStatuses = order_statuses();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $newStatus = post('status');
    if (isset($allStatuses[$newStatus])) {
        $note = post('note');
        $statusSafe = esc($newStatus);

        mysqli_query($conn, "UPDATE orders SET status = '$statusSafe' WHERE id = $id");

        $noteSql = $note != '' ? "'" . esc($note) . "'" : 'NULL';
        mysqli_query($conn, "INSERT INTO order_status_history (order_id, status, note, changed_by)
                             VALUES ($id, '$statusSafe', $noteSql, " . (int)current_user()['id'] . ")");

        flash('success', t('Order status updated.', 'حالة الطلب اتحدثت.'));
    }
    redirect('admin/order.php?id=' . $id);
}

$result = mysqli_query($conn,
    "SELECT o.*, u.name AS user_name, u.email AS user_email, u.id AS uid
     FROM orders o LEFT JOIN users u ON u.id = o.user_id WHERE o.id = $id LIMIT 1");
$order = mysqli_fetch_assoc($result);

if (!$order) {
    flash('danger', t('Order not found.', 'الطلب مش موجود.'));
    redirect('admin/orders.php');
}

$items = array();
$result = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id = $id");
while ($row = mysqli_fetch_assoc($result)) {
    $items[] = $row;
}

$history = array();
$result = mysqli_query($conn,
    "SELECT h.*, u.name AS by_name FROM order_status_history h
     LEFT JOIN users u ON u.id = h.changed_by WHERE h.order_id = $id ORDER BY h.id ASC");
while ($row = mysqli_fetch_assoc($result)) {
    $history[] = $row;
}

$page_title   = t('Order', 'طلب') . ' ' . $order['order_no'];
$admin_active = 'orders';
require __DIR__ . '/includes/admin-header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <a class="small" href="<?= e(url('admin/orders.php')) ?>"><i class="bi bi-arrow-<?= is_ar() ? 'right' : 'left' ?> me-1"></i><?= t('All orders', 'كل الطلبات') ?></a>
        <h1 class="h3 mb-0" dir="ltr"><?= e($order['order_no']) ?></h1>
        <span class="text-secondary small"><?= nice_date($order['created_at']) ?></span>
    </div>
    <span class="badge text-bg-<?= e(status_color($order['status'])) ?> fs-6"><?= e(status_label($order['status'])) ?></span>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="panel mb-3">
            <div class="panel-head"><h2 class="h6 mb-0"><?= t('Items', 'الأطباق') ?></h2></div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th><?= t('Dish', 'الطبق') ?></th><th class="text-center"><?= t('Price', 'السعر') ?></th><th class="text-center"><?= t('Qty', 'الكمية') ?></th><th class="text-end"><?= t('Total', 'الإجمالي') ?></th></tr></thead>
                    <tbody>
                    <?php foreach ($items as $line): ?>
                        <tr>
                            <td><?= e(is_ar() ? $line['name_ar'] : $line['name_en']) ?></td>
                            <td class="text-center"><?= money($line['price']) ?></td>
                            <td class="text-center"><?= (int)$line['qty'] ?></td>
                            <td class="text-end fw-bold"><?= money($line['line_total']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr><td colspan="3" class="text-end text-secondary"><?= t('Subtotal', 'الإجمالي الفرعي') ?></td><td class="text-end"><?= money($order['subtotal']) ?></td></tr>
                        <tr><td colspan="3" class="text-end text-secondary"><?= t('Delivery', 'الدليفري') ?></td><td class="text-end"><?= money($order['delivery_fee']) ?></td></tr>
                        <?php if ($order['discount'] > 0): ?>
                            <tr><td colspan="3" class="text-end text-success"><?= t('Discount', 'خصم') ?> <?= e($order['coupon_code']) ?></td><td class="text-end text-success">-<?= money($order['discount']) ?></td></tr>
                        <?php endif; ?>
                        <tr><td colspan="3" class="text-end fw-bold"><?= t('Total', 'الإجمالي') ?></td><td class="text-end fw-bold"><?= money($order['total']) ?></td></tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="panel">
            <div class="panel-head"><h2 class="h6 mb-0"><?= t('Timeline', 'المسار') ?></h2></div>
            <div class="panel-body">
                <ul class="list-unstyled mb-0">
                    <?php foreach ($history as $step): ?>
                        <li class="d-flex gap-3 mb-3">
                            <span class="stat-icon" style="width:34px;height:34px;font-size:.85rem"><i class="bi bi-check2"></i></span>
                            <span>
                                <span class="fw-bold d-block"><?= e(status_label($step['status'])) ?> <span class="small text-secondary fw-normal"><?= nice_date($step['created_at']) ?></span></span>
                                <?php if ($step['note']): ?><span class="small d-block text-secondary"><?= e($step['note']) ?></span><?php endif; ?>
                                <?php if ($step['by_name']): ?><span class="small text-secondary"><?= t('by', 'بواسطة') ?> <?= e($step['by_name']) ?></span><?php endif; ?>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="panel mb-3">
            <div class="panel-head"><h2 class="h6 mb-0"><?= t('Change status', 'تغيير الحالة') ?></h2></div>
            <div class="panel-body">
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label" for="status"><?= t('New status', 'الحالة الجديدة') ?></label>
                        <select class="form-select" id="status" name="status">
                            <?php foreach ($allStatuses as $key => $row): ?>
                                <option value="<?= e($key) ?>" <?= $order['status'] == $key ? 'selected' : '' ?>><?= e(is_ar() ? $row[1] : $row[0]) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="note"><?= t('Note (optional)', 'ملاحظة (اختياري)') ?></label>
                        <input class="form-control" id="note" name="note" placeholder="<?= t('Called the customer...', 'كلمت العميل...') ?>">
                    </div>
                    <button class="btn btn-brand w-100" type="submit"><?= t('Save status', 'احفظ الحالة') ?></button>
                </form>
            </div>
        </div>

        <div class="panel mb-3">
            <div class="panel-head"><h2 class="h6 mb-0"><?= t('Customer', 'العميل') ?></h2></div>
            <div class="panel-body small">
                <div class="fw-bold"><?= e($order['customer_name']) ?></div>
                <?php if ($order['user_name']): ?>
                    <div class="text-secondary"><?= t('Account', 'الحساب') ?>: <?= e($order['user_name']) ?> (#<?= (int)$order['uid'] ?>)</div>
                    <div class="text-secondary"><?= e($order['user_email']) ?></div>
                <?php else: ?>
                    <div class="text-secondary"><?= t('Guest order', 'طلب بدون حساب') ?></div>
                <?php endif; ?>
                <hr>
                <div class="mb-1"><i class="bi bi-telephone me-1"></i><span dir="ltr"><?= e($order['phone']) ?></span></div>
                <?php if ($order['alt_phone']): ?><div class="mb-1"><i class="bi bi-telephone-plus me-1"></i><span dir="ltr"><?= e($order['alt_phone']) ?></span></div><?php endif; ?>
                <div class="mb-1"><i class="bi bi-geo-alt me-1"></i><?= e($order['street']) ?>، <?= e($order['area']) ?>، <?= e(DELIVERY_CITIES[$order['city']]['ar']) ?></div>
                <?php if ($order['building']): ?><div class="mb-1"><?= t('Building', 'عمارة') ?>: <?= e($order['building']) ?> <?= $order['floor'] ? ' / ' . e($order['floor']) : '' ?></div><?php endif; ?>
                <?php if ($order['notes']): ?><div class="mt-2 p-2 bg-soft rounded-3"><i class="bi bi-chat-left-text me-1"></i><?= e($order['notes']) ?></div><?php endif; ?>
                <hr>
                <div><i class="bi bi-credit-card me-1"></i><?= $order['payment_method'] == 'cod' ? t('Cash on delivery', 'كاش عند الاستلام') : t('Card on delivery', 'فيزا عند الاستلام') ?></div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
