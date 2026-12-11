<?php
/** الحجوزات */
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$admin_active = 'reservations';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int)post('id');
    if (post('action') == 'delete') {
        mysqli_query($conn, "DELETE FROM reservations WHERE id = $id");
        flash('success', t('Reservation deleted.', 'الحجز اتحذف.'));
    } else {
        $status = post('status');
        if ($status == 'pending' || $status == 'confirmed' || $status == 'done' || $status == 'cancelled') {
            mysqli_query($conn, "UPDATE reservations SET status = '" . esc($status) . "' WHERE id = $id");
            flash('success', t('Reservation updated.', 'الحجز اتحدث.'));
        }
    }
    redirect('admin/reservations.php');
}

$status = get_param('status');
$where = "1 = 1";
if ($status != '') {
    $where = "r.status = '" . esc($status) . "'";
}

$rows = array();
$result = mysqli_query($conn,
    "SELECT r.*, u.name AS user_name FROM reservations r LEFT JOIN users u ON u.id = r.user_id
     WHERE $where ORDER BY r.res_date DESC, r.res_time DESC");
while ($row = mysqli_fetch_assoc($result)) {
    $rows[] = $row;
}

$labels = array(
    'pending'   => array(t('Pending', 'مستني'), 'warning'),
    'confirmed' => array(t('Confirmed', 'مؤكد'), 'info'),
    'done'      => array(t('Done', 'تم'), 'success'),
    'cancelled' => array(t('Cancelled', 'ملغي'), 'danger'),
);

$page_title = t('Reservations', 'الحجوزات');
require __DIR__ . '/includes/admin-header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="h3 mb-0"><?= t('Reservations', 'الحجوزات') ?></h1>
    <div class="chip-row">
        <a class="chip <?= $status == '' ? 'active' : '' ?>" href="<?= e(url('admin/reservations.php')) ?>"><?= t('All', 'الكل') ?></a>
        <?php foreach ($labels as $key => $row): ?>
            <a class="chip <?= $status == $key ? 'active' : '' ?>" href="<?= e(url('admin/reservations.php?status=' . $key)) ?>"><?= e($row[0]) ?></a>
        <?php endforeach; ?>
    </div>
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr>
                <th><?= t('Guest', 'الضيف') ?></th><th><?= t('When', 'الميعاد') ?></th>
                <th class="text-center"><?= t('Guests', 'أفراد') ?></th><th><?= t('Notes', 'ملاحظات') ?></th>
                <th><?= t('Status', 'الحالة') ?></th><th></th>
            </tr></thead>
            <tbody>
            <?php if (!$rows): ?>
                <tr><td colspan="6" class="text-center text-secondary py-4"><?= t('No reservations.', 'مفيش حجوزات.') ?></td></tr>
            <?php endif; ?>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td>
                        <div class="fw-bold"><?= e($row['name']) ?></div>
                        <div class="small text-secondary" dir="ltr"><?= e($row['phone']) ?></div>
                        <?php if ($row['user_name']): ?><div class="small text-secondary"><?= t('Account', 'حساب') ?>: <?= e($row['user_name']) ?></div><?php endif; ?>
                    </td>
                    <td class="small">
                        <div class="fw-bold"><?= date('d M Y', strtotime($row['res_date'])) ?></div>
                        <div class="text-secondary"><?= nice_time($row['res_time']) ?></div>
                    </td>
                    <td class="text-center"><?= (int)$row['guests'] ?></td>
                    <td class="small text-secondary" style="max-width:220px"><?= e($row['notes']) ?></td>
                    <td><span class="badge text-bg-<?= e($labels[$row['status']][1]) ?>"><?= e($labels[$row['status']][0]) ?></span></td>
                    <td class="text-end text-nowrap">
                        <form method="post" class="d-flex gap-1 justify-content-end align-items-center">
                            <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                            <select class="form-select form-select-sm" name="status" style="width:auto" onchange="this.form.submit()">
                                <?php foreach ($labels as $key => $label): ?>
                                    <option value="<?= e($key) ?>" <?= $row['status'] == $key ? 'selected' : '' ?>><?= e($label[0]) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                        <form method="post" class="d-inline" onsubmit="return confirm('<?= t('Delete this reservation?', 'تحذف الحجز؟') ?>')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                            <button class="btn btn-sm btn-ghost text-danger" type="submit"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
