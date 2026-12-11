<?php
/** كل الطلبات مع فلترة */
require_once __DIR__ . '/../includes/functions.php';
$page_title   = t('Orders', 'الطلبات');
$admin_active = 'orders';
require __DIR__ . '/includes/admin-header.php';

$status = get_param('status');
$q      = get_param('q');
$page   = (int)get_param('page', '1');

$where = "1 = 1";
$allStatuses = order_statuses();

if ($status != '' && isset($allStatuses[$status])) {
    $where .= " AND o.status = '" . esc($status) . "'";
}
if ($q != '') {
    $like = esc($q);
    $where .= " AND (o.order_no LIKE '%$like%' OR o.phone LIKE '%$like%' OR o.customer_name LIKE '%$like%')";
}

$countRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders o WHERE $where"));
$total = $countRow['total'];
$pager = paginate($total, 15, $page);

$orders = array();
$result = mysqli_query($conn,
    "SELECT o.*, u.name AS user_name,
            (SELECT COALESCE(SUM(qty),0) FROM order_items oi WHERE oi.order_id = o.id) AS items_count
     FROM orders o LEFT JOIN users u ON u.id = o.user_id
     WHERE $where ORDER BY o.id DESC
     LIMIT " . $pager['per'] . " OFFSET " . $pager['offset']);
while ($row = mysqli_fetch_assoc($result)) {
    $orders[] = $row;
}

$sumRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(o.total),0) AS total FROM orders o WHERE $where AND o.status <> 'cancelled'"));
$filteredTotal = $sumRow['total'];
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 mb-0"><?= t('Orders', 'الطلبات') ?></h1>
        <p class="text-secondary mb-0"><?= $total ?> <?= t('orders', 'طلب') ?> &middot; <?= money($filteredTotal) ?></p>
    </div>
    <form class="d-flex gap-2" method="get">
        <input class="form-control form-control-sm" name="q" value="<?= e($q) ?>" placeholder="<?= t('Order no. / phone / name', 'رقم الطلب / تليفون / اسم') ?>">
        <select class="form-select form-select-sm w-auto" name="status" onchange="this.form.submit()">
            <option value=""><?= t('All statuses', 'كل الحالات') ?></option>
            <?php foreach ($allStatuses as $key => $row): ?>
                <option value="<?= e($key) ?>" <?= $status == $key ? 'selected' : '' ?>><?= e(is_ar() ? $row[1] : $row[0]) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-brand btn-sm" type="submit"><i class="bi bi-search"></i></button>
    </form>
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr>
                <th><?= t('Order', 'الطلب') ?></th>
                <th><?= t('Customer', 'العميل') ?></th>
                <th><?= t('Address', 'العنوان') ?></th>
                <th class="text-center"><?= t('Items', 'أطباق') ?></th>
                <th><?= t('Status', 'الحالة') ?></th>
                <th class="text-end"><?= t('Total', 'الإجمالي') ?></th>
                <th></th>
            </tr></thead>
            <tbody>
            <?php if (!$orders): ?>
                <tr><td colspan="7" class="text-center text-secondary py-4"><?= t('No orders match this filter.', 'مفيش طلبات بالفلاتر دي.') ?></td></tr>
            <?php endif; ?>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td>
                        <div class="fw-bold" dir="ltr"><?= e($order['order_no']) ?></div>
                        <div class="small text-secondary"><?= nice_date($order['created_at']) ?></div>
                    </td>
                    <td class="small">
                        <div class="fw-bold"><?= e($order['customer_name']) ?></div>
                        <div class="text-secondary" dir="ltr"><?= e($order['phone']) ?></div>
                    </td>
                    <td class="small text-secondary"><?= e($order['area']) ?>، <?= e(DELIVERY_CITIES[$order['city']]['ar']) ?><br><?= e($order['street']) ?></td>
                    <td class="text-center"><?= (int)$order['items_count'] ?></td>
                    <td><span class="badge text-bg-<?= e(status_color($order['status'])) ?>"><?= e(status_label($order['status'])) ?></span></td>
                    <td class="text-end fw-bold"><?= money($order['total']) ?></td>
                    <td class="text-end"><a class="btn btn-sm btn-ghost" href="<?= e(url('admin/order.php?id=' . (int)$order['id'])) ?>"><?= t('Open', 'افتح') ?></a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($pager['pages'] > 1): ?>
    <nav class="mt-4"><ul class="pagination justify-content-center">
        <?php for ($i = 1; $i <= $pager['pages']; $i++): ?>
            <li class="page-item <?= $i == $pager['current'] ? 'active' : '' ?>">
                <a class="page-link" href="<?= e(with_query(array('page' => $i))) ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>
    </ul></nav>
<?php endif; ?>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
