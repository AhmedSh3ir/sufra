<?php
/** لوحة التحكم: الأرقام المهمة والطلبات الأخيرة */
require_once __DIR__ . '/../includes/functions.php';
$page_title   = t('Dashboard', 'الرئيسية');
$admin_active = 'dashboard';
require __DIR__ . '/includes/admin-header.php';

$today = date('Y-m-d');

$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders WHERE DATE(created_at) = '$today'"));
$ordersToday = $row['total'];

$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(total),0) AS total FROM orders WHERE DATE(created_at) = '$today' AND status <> 'cancelled'"));
$revenueToday = $row['total'];

$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders"));
$ordersAll = $row['total'];

$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(total),0) AS total FROM orders WHERE status <> 'cancelled'"));
$revenueAll = $row['total'];

$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role = 'customer'"));
$customers = $row['total'];

$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM menu_items"));
$itemsCount = $row['total'];

$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM menu_items WHERE is_available = 0"));
$soldOut = $row['total'];

$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM reservations WHERE status = 'pending'"));
$pendingRes = $row['total'];

$recentOrders = array();
$result = mysqli_query($conn,
    "SELECT o.*, u.name AS user_name FROM orders o LEFT JOIN users u ON u.id = o.user_id
     ORDER BY o.id DESC LIMIT 8");
while ($row = mysqli_fetch_assoc($result)) {
    $recentOrders[] = $row;
}

$topItems = array();
$result = mysqli_query($conn,
    "SELECT oi.name_en, oi.name_ar, SUM(oi.qty) AS sold, SUM(oi.line_total) AS revenue
     FROM order_items oi JOIN orders o ON o.id = oi.order_id
     WHERE o.status <> 'cancelled'
     GROUP BY oi.name_en, oi.name_ar ORDER BY sold DESC LIMIT 5");
while ($row = mysqli_fetch_assoc($result)) {
    $topItems[] = $row;
}

$weekly = array();
$result = mysqli_query($conn,
    "SELECT DATE(created_at) AS day, COUNT(*) AS orders, COALESCE(SUM(total),0) AS total
     FROM orders WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
     GROUP BY DATE(created_at) ORDER BY day");
while ($row = mysqli_fetch_assoc($result)) {
    $weekly[] = $row;
}

$maxDay = 0;
foreach ($weekly as $w) {
    if ($w['total'] > $maxDay) {
        $maxDay = $w['total'];
    }
}
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 mb-0"><?= t('Good day,', 'يوم سعيد،') ?> <?= e(explode(' ', $me['name'])[0]) ?></h1>
        <p class="text-secondary mb-0"><?= date('l, d M Y') ?></p>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-brand btn-sm" href="<?= e(url('admin/item-form.php')) ?>"><i class="bi bi-plus-lg me-1"></i><?= t('Add dish', 'ضيف طبق') ?></a>
        <a class="btn btn-ghost btn-sm" href="<?= e(url('admin/orders.php')) ?>"><i class="bi bi-receipt me-1"></i><?= t('Orders', 'الطلبات') ?></a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="stat-tile">
            <div class="d-flex justify-content-between align-items-start">
                <div><div class="stat-value"><?= money($revenueToday) ?></div><div class="stat-label"><?= t('Revenue today', 'إيراد النهاردة') ?></div></div>
                <span class="stat-icon"><i class="bi bi-cash-stack"></i></span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="stat-tile">
            <div class="d-flex justify-content-between align-items-start">
                <div><div class="stat-value"><?= $ordersToday ?></div><div class="stat-label"><?= t('Orders today', 'طلبات النهاردة') ?></div></div>
                <span class="stat-icon"><i class="bi bi-bag-check"></i></span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="stat-tile">
            <div class="d-flex justify-content-between align-items-start">
                <div><div class="stat-value"><?= $customers ?></div><div class="stat-label"><?= t('Customers', 'العملاء') ?></div></div>
                <span class="stat-icon"><i class="bi bi-people"></i></span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="stat-tile">
            <div class="d-flex justify-content-between align-items-start">
                <div><div class="stat-value"><?= $itemsCount ?></div><div class="stat-label"><?= t('Dishes on the menu', 'أطباق في المنيو') ?></div></div>
                <span class="stat-icon"><i class="bi bi-egg-fried"></i></span>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="panel h-100">
            <div class="panel-head">
                <h2 class="h6 mb-0"><?= t('Last 7 days', 'آخر ٧ أيام') ?></h2>
                <span class="small text-secondary"><?= money($revenueAll) ?> <?= t('all time', 'إجمالي') ?></span>
            </div>
            <div class="panel-body">
                <?php if (!$weekly): ?>
                    <p class="text-secondary mb-0"><?= t('No orders in the last week.', 'مفيش طلبات الأسبوع اللي فات.') ?></p>
                <?php else: ?>
                    <div class="d-flex align-items-end gap-3" style="height:180px">
                        <?php foreach ($weekly as $day): ?>
                            <?php
                            $h = 6;
                            if ($maxDay > 0) {
                                $h = (int)round(($day['total'] / $maxDay) * 160);
                                if ($h < 6) {
                                    $h = 6;
                                }
                            }
                            ?>
                            <div class="text-center flex-fill">
                                <div class="small text-secondary mb-1"><?= money($day['total']) ?></div>
                                <div style="height:<?= $h ?>px;border-radius:10px 10px 4px 4px;background:linear-gradient(180deg,var(--brand),var(--accent))"></div>
                                <div class="small text-secondary mt-1"><?= date('d/m', strtotime($day['day'])) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="panel h-100">
            <div class="panel-head"><h2 class="h6 mb-0"><?= t('Needs attention', 'محتاج متابعة') ?></h2></div>
            <div class="panel-body">
                <a class="d-flex justify-content-between align-items-center py-2 border-bottom text-reset" style="border-color:var(--line)!important" href="<?= e(url('admin/orders.php?status=pending')) ?>">
                    <span><i class="bi bi-hourglass-split me-2 text-warning"></i><?= t('Pending orders', 'طلبات مستنية') ?></span>
                    <span class="badge text-bg-warning"><?= $pendingOrders ?></span>
                </a>
                <a class="d-flex justify-content-between align-items-center py-2 border-bottom text-reset" style="border-color:var(--line)!important" href="<?= e(url('admin/reservations.php')) ?>">
                    <span><i class="bi bi-calendar-check me-2 text-info"></i><?= t('Pending reservations', 'حجوزات مستنية') ?></span>
                    <span class="badge text-bg-info"><?= $pendingRes ?></span>
                </a>
                <a class="d-flex justify-content-between align-items-center py-2 border-bottom text-reset" style="border-color:var(--line)!important" href="<?= e(url('admin/items.php?available=0')) ?>">
                    <span><i class="bi bi-x-circle me-2 text-danger"></i><?= t('Sold out dishes', 'أطباق خلصت') ?></span>
                    <span class="badge text-bg-danger"><?= $soldOut ?></span>
                </a>
                <a class="d-flex justify-content-between align-items-center py-2 text-reset" href="<?= e(url('admin/messages.php')) ?>">
                    <span><i class="bi bi-chat-dots me-2 text-primary"></i><?= t('Unread messages', 'رسائل جديدة') ?></span>
                    <span class="badge text-bg-primary"><?= $unreadMessages ?></span>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="panel h-100">
            <div class="panel-head">
                <h2 class="h6 mb-0"><?= t('Latest orders', 'آخر الطلبات') ?></h2>
                <a class="small fw-bold" href="<?= e(url('admin/orders.php')) ?>"><?= t('All orders', 'كل الطلبات') ?></a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th><?= t('Order', 'الطلب') ?></th><th><?= t('Customer', 'العميل') ?></th><th><?= t('Status', 'الحالة') ?></th><th class="text-end"><?= t('Total', 'الإجمالي') ?></th></tr></thead>
                    <tbody>
                    <?php if (!$recentOrders): ?>
                        <tr><td colspan="4" class="text-center text-secondary py-4"><?= t('No orders yet.', 'مفيش طلبات لسه.') ?></td></tr>
                    <?php endif; ?>
                    <?php foreach ($recentOrders as $order): ?>
                        <tr onclick="window.location='<?= e(url('admin/order.php?id=' . (int)$order['id'])) ?>'" style="cursor:pointer">
                            <td dir="ltr" class="fw-bold"><?= e($order['order_no']) ?></td>
                            <td class="small"><?= e($order['customer_name']) ?><br><span class="text-secondary"><?= nice_date($order['created_at']) ?></span></td>
                            <td><span class="badge text-bg-<?= e(status_color($order['status'])) ?>"><?= e(status_label($order['status'])) ?></span></td>
                            <td class="text-end fw-bold"><?= money($order['total']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="panel h-100">
            <div class="panel-head"><h2 class="h6 mb-0"><?= t('Best sellers', 'الأكثر مبيعًا') ?></h2></div>
            <div class="panel-body">
                <?php if (!$topItems): ?>
                    <p class="text-secondary mb-0"><?= t('No sales data yet.', 'مفيش بيانات بيع لسه.') ?></p>
                <?php endif; ?>
                <?php $i = 0; foreach ($topItems as $item): $i++; ?>
                    <div class="d-flex justify-content-between align-items-center py-2 <?= $i > 1 ? 'border-top' : '' ?>" style="border-color:var(--line)!important">
                        <span class="small"><b><?= $i ?>.</b> <?= e(is_ar() ? $item['name_ar'] : $item['name_en']) ?></span>
                        <span class="small text-secondary"><?= (int)$item['sold'] ?> &times; &middot; <?= money($item['revenue']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
