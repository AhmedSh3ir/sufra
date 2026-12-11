<?php
/** العملاء: بحث وتغيير الصلاحية وحذف */
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$admin_active = 'users';
$me = current_user();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int)post('id');
    $action = post('action');

    if ($action == 'role') {
        $role = post('role');
        if ($id == $me['id']) {
            flash('warning', t('You cannot change your own role.', 'مش تقدر تغير صلاحيتك بنفسك.'));
        } elseif ($role == 'customer' || $role == 'admin') {
            mysqli_query($conn, "UPDATE users SET role = '" . esc($role) . "' WHERE id = $id");
            flash('success', t('Role updated.', 'الصلاحية اتحدثت.'));
        }
    }

    if ($action == 'delete') {
        if ($id == $me['id']) {
            flash('warning', t('You cannot delete your own account here.', 'مش تقدر تحذف حسابك من هنا.'));
        } else {
            mysqli_query($conn, "DELETE FROM users WHERE id = $id");
            flash('success', t('Account deleted.', 'الحساب اتحذف.'));
        }
    }
    redirect('admin/users.php');
}

$q = get_param('q');
$where = "1 = 1";
if ($q != '') {
    $like = esc($q);
    $where = "(u.name LIKE '%$like%' OR u.email LIKE '%$like%' OR u.phone LIKE '%$like%')";
}

$users = array();
$result = mysqli_query($conn,
    "SELECT u.*,
            (SELECT COUNT(*) FROM orders o WHERE o.user_id = u.id) AS orders_count,
            (SELECT COALESCE(SUM(o.total),0) FROM orders o WHERE o.user_id = u.id AND o.status <> 'cancelled') AS spent
     FROM users u WHERE $where ORDER BY u.id DESC");
while ($row = mysqli_fetch_assoc($result)) {
    $users[] = $row;
}

$page_title = t('Customers', 'العملاء');
require __DIR__ . '/includes/admin-header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 mb-0"><?= t('Customers', 'العملاء') ?></h1>
        <p class="text-secondary mb-0"><?= count($users) ?> <?= t('accounts', 'حساب') ?></p>
    </div>
    <form class="d-flex gap-2" method="get">
        <input class="form-control form-control-sm" name="q" value="<?= e($q) ?>" placeholder="<?= t('Name, email or phone', 'اسم أو إيميل أو تليفون') ?>">
        <button class="btn btn-brand btn-sm" type="submit"><i class="bi bi-search"></i></button>
    </form>
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr>
                <th><?= t('Customer', 'العميل') ?></th>
                <th><?= t('Phone', 'التليفون') ?></th>
                <th class="text-center"><?= t('Orders', 'طلبات') ?></th>
                <th class="text-end"><?= t('Spent', 'اتصرف') ?></th>
                <th class="text-center"><?= t('Role', 'الصلاحية') ?></th>
                <th></th>
            </tr></thead>
            <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td>
                        <div class="fw-bold"><?= e($user['name']) ?><?= $user['id'] == $me['id'] ? ' <span class="badge-soft">' . t('you', 'أنت') . '</span>' : '' ?></div>
                        <div class="small text-secondary"><?= e($user['email']) ?> &middot; <?= nice_date($user['created_at']) ?></div>
                    </td>
                    <td class="small" dir="ltr"><?= e($user['phone']) ?></td>
                    <td class="text-center"><?= (int)$user['orders_count'] ?></td>
                    <td class="text-end fw-bold"><?= money($user['spent']) ?></td>
                    <td class="text-center">
                        <form method="post" class="d-flex gap-1 justify-content-center">
                            <input type="hidden" name="action" value="role">
                            <input type="hidden" name="id" value="<?= (int)$user['id'] ?>">
                            <select class="form-select form-select-sm" name="role" style="width:auto" onchange="this.form.submit()" <?= $user['id'] == $me['id'] ? 'disabled' : '' ?>>
                                <option value="customer" <?= $user['role'] == 'customer' ? 'selected' : '' ?>><?= t('Customer', 'عميل') ?></option>
                                <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>><?= t('Admin', 'أدمن') ?></option>
                            </select>
                        </form>
                    </td>
                    <td class="text-end">
                        <?php if ($user['id'] != $me['id']): ?>
                            <form method="post" onsubmit="return confirm('<?= t('Delete this account?', 'تحذف الحساب ده؟') ?>')">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int)$user['id'] ?>">
                                <button class="btn btn-sm btn-ghost text-danger" type="submit"><i class="bi bi-trash"></i></button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
