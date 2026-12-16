<?php

/** لوحة العميل: بياناتي، الباسورد، آخر الطلبات */
require_once __DIR__ . '/../includes/functions.php';
require_login();

$me = current_user();
$page_title = t('My account', 'حسابي');
$active = '';
$errors = array();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = post('action');

    // تعديل البيانات
    if ($action == 'profile') {
        $name  = post('name');
        $phone = post('phone');

        if (strlen($name) < 3) {
            $errors['name'] = t('Write your full name.', 'اكتب اسمك بالكامل.');
        }
        if (!valid_phone($phone)) {
            $errors['phone'] = t('Write a correct mobile number.', 'اكتب رقم موبايل صح.');
        }

        if (!$errors) {
            $sql = "UPDATE users SET name = '" . esc($name) . "', phone = '" . esc(clean_phone($phone)) . "'
                    WHERE id = " . (int)$me['id'];
            mysqli_query($conn, $sql);
            flash('success', t('Your details were saved.', 'بياناتك اتحفظت.'));
            redirect('account/index.php');
        }
    }

    // تغيير الباسورد
    if ($action == 'password') {
        $current = post('current_password');
        $new     = post('new_password');
        $confirm = post('new_password_confirm');

        if (!password_verify($current, $me['password_hash'])) {
            $errors['current_password'] = t('The current password is wrong.', 'الباسورد الحالي غلط.');
        }
        if (strlen($new) < 6) {
            $errors['new_password'] = t('At least 6 characters.', '٦ حروف على الأقل.');
        }
        if ($new != $confirm) {
            $errors['new_password_confirm'] = t('The passwords do not match.', 'الباسوردين مش زي بعض.');
        }

        if (!$errors) {
            mysqli_query($conn, "UPDATE users SET password_hash = '" . esc(password_hash($new, PASSWORD_DEFAULT)) . "' WHERE id = " . (int)$me['id']);
            flash('success', t('Your password was changed.', 'الباسورد اتغير.'));
            redirect('account/index.php');
        }
    }
}

$stats = mysqli_fetch_assoc(mysqli_query(
    $conn,
    "SELECT COUNT(*) AS orders_count, COALESCE(SUM(total), 0) AS spent
     FROM orders WHERE user_id = " . (int)$me['id'] . " AND status <> 'cancelled'"
));

$recent = array();
$result = mysqli_query($conn, "SELECT * FROM orders WHERE user_id = " . (int)$me['id'] . " ORDER BY id DESC LIMIT 4");
while ($row = mysqli_fetch_assoc($result)) {
    $recent[] = $row;
}

include __DIR__ . '/../includes/header.php';
?>

<section class="section-tight pt-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="panel mb-4">
                    <div class="panel-body text-center">
                        <div class="value-icon mx-auto mb-3" style="width:64px;height:64px;font-size:1.6rem"><i class="bi bi-person"></i></div>
                        <h1 class="h5 mb-1"><?= e($me['name']) ?></h1>
                        <p class="text-secondary small mb-3"><?= e($me['email']) ?></p>
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="bg-soft rounded-3 p-2">
                                    <div class="fw-bold"><?= (int)$stats['orders_count'] ?></div>
                                    <div class="small text-secondary"><?= t('orders', 'طلب') ?></div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="bg-soft rounded-3 p-2">
                                    <div class="fw-bold"><?= money($stats['spent']) ?></div>
                                    <div class="small text-secondary"><?= t('spent', 'اتصرف') ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-body">
                        <h2 class="h6 mb-3"><?= t('Shortcuts', 'اختصارات') ?></h2>
                        <div class="d-grid gap-2">
                            <a class="btn btn-ghost text-start" href="<?= e(url('account/orders.php')) ?>"><i class="bi bi-receipt me-2"></i><?= t('My orders', 'طلباتي') ?></a>
                            <a class="btn btn-ghost text-start" href="<?= e(url('account/addresses.php')) ?>"><i class="bi bi-geo-alt me-2"></i><?= t('My addresses', 'عناويني') ?></a>
                            <a class="btn btn-ghost text-start" href="<?= e(url('menu.php')) ?>"><i class="bi bi-bag me-2"></i><?= t('Order food', 'اطلب أكل') ?></a>
                            <?php if (is_admin()): ?>
                                <a class="btn btn-ghost text-start" href="<?= e(url('admin/index.php')) ?>"><i class="bi bi-speedometer2 me-2"></i><?= t('Admin panel', 'لوحة التحكم') ?></a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="panel mb-4">
                    <div class="panel-head">
                        <h2 class="h6 mb-0"><?= t('Recent orders', 'آخر الطلبات') ?></h2>
                        <a class="small fw-bold" href="<?= e(url('account/orders.php')) ?>"><?= t('See all', 'شوف الكل') ?></a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th><?= t('Order', 'الطلب') ?></th>
                                    <th><?= t('Date', 'التاريخ') ?></th>
                                    <th><?= t('Status', 'الحالة') ?></th>
                                    <th class="text-end"><?= t('Total', 'الإجمالي') ?></th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!$recent): ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-secondary py-4"><?= t('No orders yet.', 'مفيش طلبات لسه.') ?></td>
                                    </tr>
                                <?php endif; ?>
                                <?php foreach ($recent as $order): ?>
                                    <tr>
                                        <td dir="ltr" class="fw-bold"><?= e($order['order_no']) ?></td>
                                        <td class="small text-secondary"><?= nice_date($order['created_at']) ?></td>
                                        <td><span class="badge text-bg-<?= e(status_color($order['status'])) ?>"><?= e(status_label($order['status'])) ?></span></td>
                                        <td class="text-end fw-bold"><?= money($order['total']) ?></td>
                                        <td class="text-end"><a class="btn btn-sm btn-ghost" href="<?= e(url('account/order.php?id=' . (int)$order['id'])) ?>"><?= t('View', 'اعرض') ?></a></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="panel h-100">
                            <div class="panel-head">
                                <h2 class="h6 mb-0"><?= t('My details', 'بياناتي') ?></h2>
                            </div>
                            <div class="panel-body">
                                <form method="post" action="<?= e(url('account/index.php')) ?>" novalidate>
                                    <input type="hidden" name="action" value="profile">
                                    <div class="mb-3">
                                        <label class="form-label" for="name"><?= t('Full name', 'الاسم') ?></label>
                                        <input class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" id="name" name="name" value="<?= e($me['name']) ?>">
                                        <?php if (isset($errors['name'])): ?><div class="invalid-feedback"><?= e($errors['name']) ?></div><?php endif; ?>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label" for="phone"><?= t('Mobile', 'الموبايل') ?></label>
                                        <input class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>" id="phone" name="phone" value="<?= e($me['phone']) ?>" dir="ltr">
                                        <?php if (isset($errors['phone'])): ?><div class="invalid-feedback"><?= e($errors['phone']) ?></div><?php endif; ?>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label"><?= t('Email', 'الإيميل') ?></label>
                                        <input class="form-control" value="<?= e($me['email']) ?>" disabled>
                                    </div>
                                    <button class="btn btn-brand w-100" type="submit"><?= t('Save changes', 'احفظ') ?></button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="panel h-100">
                            <div class="panel-head">
                                <h2 class="h6 mb-0"><?= t('Change password', 'تغيير الباسورد') ?></h2>
                            </div>
                            <div class="panel-body">
                                <form method="post" action="<?= e(url('account/index.php')) ?>" novalidate>
                                    <input type="hidden" name="action" value="password">
                                    <div class="mb-3">
                                        <label class="form-label" for="current_password"><?= t('Current password', 'الباسورد الحالي') ?></label>
                                        <input class="form-control <?= isset($errors['current_password']) ? 'is-invalid' : '' ?>" type="password" id="current_password" name="current_password">
                                        <?php if (isset($errors['current_password'])): ?><div class="invalid-feedback"><?= e($errors['current_password']) ?></div><?php endif; ?>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label" for="new_password"><?= t('New password', 'الباسورد الجديد') ?></label>
                                        <input class="form-control <?= isset($errors['new_password']) ? 'is-invalid' : '' ?>" type="password" id="new_password" name="new_password">
                                        <?php if (isset($errors['new_password'])): ?><div class="invalid-feedback"><?= e($errors['new_password']) ?></div><?php endif; ?>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label" for="new_password_confirm"><?= t('Repeat it', 'كرره') ?></label>
                                        <input class="form-control <?= isset($errors['new_password_confirm']) ? 'is-invalid' : '' ?>" type="password" id="new_password_confirm" name="new_password_confirm">
                                        <?php if (isset($errors['new_password_confirm'])): ?><div class="invalid-feedback"><?= e($errors['new_password_confirm']) ?></div><?php endif; ?>
                                    </div>
                                    <button class="btn btn-outline-brand w-100" type="submit"><?= t('Update password', 'حدّث الباسورد') ?></button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>