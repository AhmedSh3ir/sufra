<?php
/** كل طلبات العميل */
require_once __DIR__ . '/../includes/functions.php';
require_login();

$me     = current_user();
$status = get_param('status');
$page   = (int)get_param('page', '1');

$where = "user_id = " . (int)$me['id'];
$allStatuses = order_statuses();
if ($status != '' && isset($allStatuses[$status])) {
    $where .= " AND status = '" . esc($status) . "'";
}

$countRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders WHERE $where"));
$total = $countRow['total'];
$pager = paginate($total, 10, $page);

$orders = array();
$result = mysqli_query($conn, "SELECT * FROM orders WHERE $where ORDER BY id DESC
                               LIMIT " . $pager['per'] . " OFFSET " . $pager['offset']);
while ($row = mysqli_fetch_assoc($result)) {
    $orders[] = $row;
}

$page_title = t('My orders', 'طلباتي');
include __DIR__ . '/../includes/header.php';
?>

<section class="section-tight pt-4">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <h1 class="section-title mb-1"><?= t('My orders', 'طلباتي') ?></h1>
                <p class="text-secondary mb-0"><?= $total ?> <?= t('orders', 'طلب') ?></p>
            </div>
            <div class="chip-row">
                <a class="chip <?= $status == '' ? 'active' : '' ?>" href="<?= e(url('account/orders.php')) ?>"><?= t('All', 'الكل') ?></a>
                <?php foreach ($allStatuses as $key => $row): ?>
                    <a class="chip <?= $status == $key ? 'active' : '' ?>" href="<?= e(url('account/orders.php?status=' . $key)) ?>">
                        <?= e(is_ar() ? $row[1] : $row[0]) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if (!$orders): ?>
            <div class="panel"><div class="empty-state">
                <i class="bi bi-receipt d-block mb-3"></i>
                <h2 class="h5"><?= t('No orders here yet', 'مفيش طلبات هنا لسه') ?></h2>
                <a class="btn btn-brand mt-2" href="<?= e(url('menu.php')) ?>"><?= t('Order something', 'اطلب حاجة') ?></a>
            </div></div>
        <?php else: ?>
            <div class="panel">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr>
                            <th><?= t('Order', 'الطلب') ?></th>
                            <th><?= t('Date', 'التاريخ') ?></th>
                            <th><?= t('Address', 'العنوان') ?></th>
                            <th><?= t('Status', 'الحالة') ?></th>
                            <th class="text-end"><?= t('Total', 'الإجمالي') ?></th>
                            <th></th>
                        </tr></thead>
                        <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td dir="ltr" class="fw-bold"><?= e($order['order_no']) ?></td>
                                <td class="small text-secondary"><?= nice_date($order['created_at']) ?></td>
                                <td class="small"><?= e($order['customer_name']) ?><br><span class="text-secondary"><?= e($order['area']) ?></span></td>
                                <td><span class="badge text-bg-<?= e(status_color($order['status'])) ?>"><?= e(status_label($order['status'])) ?></span></td>
                                <td class="text-end fw-bold"><?= money($order['total']) ?></td>
                                <td class="text-end"><a class="btn btn-sm btn-ghost" href="<?= e(url('account/order.php?id=' . (int)$order['id'])) ?>"><?= t('Details', 'التفاصيل') ?></a></td>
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
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
