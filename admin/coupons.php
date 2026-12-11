<?php
/** الكوبونات: إضافة وتعديل وحذف */
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$admin_active = 'coupons';
$errors = array();
$editId = (int)get_param('edit', '0');

$form = array('code' => '', 'type' => 'percent', 'value' => '', 'min_total' => 0, 'expires_at' => '', 'usage_limit' => '', 'is_active' => 1);

if ($editId > 0) {
    $result = mysqli_query($conn, "SELECT * FROM coupons WHERE id = $editId LIMIT 1");
    $found = mysqli_fetch_assoc($result);
    if ($found) {
        $form = $found;
    } else {
        $editId = 0;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = post('action');

    if ($action == 'delete') {
        $id = (int)post('id');
        mysqli_query($conn, "DELETE FROM coupons WHERE id = $id");
        flash('success', t('Coupon deleted.', 'الكوبون اتحذف.'));
        redirect('admin/coupons.php');
    }

    if ($action == 'save') {
        $saveId = (int)post('id', '0');
        $form['code']        = strtoupper(post('code', $form['code']));
        $form['type']        = post('type', $form['type']);
        $form['value']       = post('value', $form['value']);
        $form['min_total']   = post('min_total', $form['min_total']);
        $form['expires_at']  = post('expires_at', $form['expires_at']);
        $form['usage_limit'] = post('usage_limit', $form['usage_limit']);
        $form['is_active']   = post('is_active') == '1' ? 1 : 0;

        if ($form['code'] == '') {
            $errors['code'] = t('Write the coupon code.', 'اكتب كود الكوبون.');
        }
        if ($form['type'] != 'percent' && $form['type'] != 'fixed') {
            $errors['type'] = t('Choose a type.', 'اختار النوع.');
        }
        if (!is_numeric($form['value']) || $form['value'] <= 0) {
            $errors['value'] = t('Write a value.', 'اكتب القيمة.');
        }
        if ($form['type'] == 'percent' && $form['value'] > 100) {
            $errors['value'] = t('A percentage cannot be more than 100.', 'النسبة مش أكتر من ١٠٠.');
        }

        // الكود مش مكرر
        if (!$errors) {
            $codeSafe = esc($form['code']);
            $result = mysqli_query($conn, "SELECT id FROM coupons WHERE code = '$codeSafe' LIMIT 1");
            $existing = mysqli_fetch_assoc($result);
            if ($existing && $existing['id'] != $saveId) {
                $errors['code'] = t('This code already exists.', 'الكود ده موجود بالفعل.');
            }
        }

        if (!$errors) {
            $type   = esc($form['type']);
            $value  = (float)$form['value'];
            $minTotal = (float)($form['min_total'] != '' ? $form['min_total'] : 0);
            $expires = $form['expires_at'] != '' ? "'" . esc($form['expires_at']) . " 23:59:59'" : 'NULL';
            $limit  = $form['usage_limit'] != '' ? (int)$form['usage_limit'] : 'NULL';
            $active = (int)$form['is_active'];

            if ($saveId > 0) {
                $sql = "UPDATE coupons SET
                            code = '" . esc($form['code']) . "',
                            type = '$type',
                            value = $value,
                            min_total = $minTotal,
                            expires_at = $expires,
                            usage_limit = $limit,
                            is_active = $active
                        WHERE id = $saveId";
                mysqli_query($conn, $sql);
                flash('success', t('Coupon updated.', 'الكوبون اتعدل.'));
            } else {
                $sql = "INSERT INTO coupons (code, type, value, min_total, expires_at, usage_limit, is_active)
                        VALUES ('" . esc($form['code']) . "', '$type', $value, $minTotal, $expires, $limit, $active)";
                mysqli_query($conn, $sql);
                flash('success', t('Coupon added.', 'الكوبون اتضاف.'));
            }
            redirect('admin/coupons.php');
        }
        $editId = $saveId;
    }
}

$coupons = array();
$result = mysqli_query($conn, "SELECT * FROM coupons ORDER BY id DESC");
while ($row = mysqli_fetch_assoc($result)) {
    $coupons[] = $row;
}

$page_title = t('Coupons', 'الكوبونات');
require __DIR__ . '/includes/admin-header.php';
?>

<h1 class="h3 mb-4"><?= t('Coupons', 'الكوبونات') ?></h1>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="panel">
            <div class="panel-head">
                <h2 class="h6 mb-0"><?= $editId ? t('Edit coupon', 'تعديل كوبون') : t('Add a coupon', 'كوبون جديد') ?></h2>
                <?php if ($editId): ?><a class="small" href="<?= e(url('admin/coupons.php')) ?>"><?= t('Cancel', 'إلغاء') ?></a><?php endif; ?>
            </div>
            <div class="panel-body">
                <form method="post" novalidate>
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="id" value="<?= (int)$editId ?>">
                    <div class="mb-3">
                        <label class="form-label" for="code"><?= t('Code', 'الكود') ?></label>
                        <input class="form-control <?= isset($errors['code']) ? 'is-invalid' : '' ?>" id="code" name="code" value="<?= e($form['code']) ?>" dir="ltr" placeholder="SUFRA10">
                        <?php if (isset($errors['code'])): ?><div class="invalid-feedback"><?= e($errors['code']) ?></div><?php endif; ?>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label" for="type"><?= t('Type', 'النوع') ?></label>
                            <select class="form-select" id="type" name="type">
                                <option value="percent" <?= $form['type'] == 'percent' ? 'selected' : '' ?>><?= t('Percent %', 'نسبة %') ?></option>
                                <option value="fixed" <?= $form['type'] == 'fixed' ? 'selected' : '' ?>><?= t('Fixed EGP', 'مبلغ ثابت') ?></option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label" for="value"><?= t('Value', 'القيمة') ?></label>
                            <input class="form-control <?= isset($errors['value']) ? 'is-invalid' : '' ?>" type="number" step="0.01" id="value" name="value" value="<?= e($form['value']) ?>">
                            <?php if (isset($errors['value'])): ?><div class="invalid-feedback"><?= e($errors['value']) ?></div><?php endif; ?>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label" for="min_total"><?= t('Minimum order', 'أقل مبلغ للطلب') ?></label>
                            <input class="form-control" type="number" step="0.01" id="min_total" name="min_total" value="<?= e($form['min_total']) ?>">
                        </div>
                        <div class="col-6">
                            <label class="form-label" for="usage_limit"><?= t('Usage limit', 'حد الاستخدام') ?></label>
                            <input class="form-control" type="number" id="usage_limit" name="usage_limit" value="<?= e($form['usage_limit']) ?>" placeholder="<?= t('unlimited', 'غير محدود') ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="expires_at"><?= t('Expires on', 'ينتهي في') ?></label>
                        <input class="form-control" type="date" id="expires_at" name="expires_at" value="<?= e($form['expires_at'] ? substr($form['expires_at'], 0, 10) : '') ?>">
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" <?= $form['is_active'] == 1 ? 'checked' : '' ?>>
                        <label class="form-check-label" for="is_active"><?= t('Active', 'مفعّل') ?></label>
                    </div>
                    <button class="btn btn-brand w-100" type="submit"><?= $editId ? t('Save changes', 'احفظ') : t('Add coupon', 'ضيف الكوبون') ?></button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="panel">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr>
                        <th><?= t('Code', 'الكود') ?></th><th><?= t('Value', 'القيمة') ?></th>
                        <th class="text-center"><?= t('Used', 'استخدم') ?></th><th><?= t('Expires', 'ينتهي') ?></th>
                        <th class="text-center"><?= t('Active', 'مفعّل') ?></th><th></th>
                    </tr></thead>
                    <tbody>
                    <?php if (!$coupons): ?>
                        <tr><td colspan="6" class="text-center text-secondary py-4"><?= t('No coupons yet.', 'مفيش كوبونات لسه.') ?></td></tr>
                    <?php endif; ?>
                    <?php foreach ($coupons as $coupon): ?>
                        <tr>
                            <td class="fw-bold" dir="ltr"><?= e($coupon['code']) ?></td>
                            <td><?= $coupon['type'] == 'percent' ? $coupon['value'] . '%' : money($coupon['value']) ?>
                                <?php if ($coupon['min_total'] > 0): ?><div class="small text-secondary"><?= t('min', 'أقل') ?> <?= money($coupon['min_total']) ?></div><?php endif; ?>
                            </td>
                            <td class="text-center"><?= (int)$coupon['used_count'] ?><?= $coupon['usage_limit'] ? ' / ' . (int)$coupon['usage_limit'] : '' ?></td>
                            <td class="small"><?= $coupon['expires_at'] ? nice_date($coupon['expires_at']) : '-' ?></td>
                            <td class="text-center"><i class="bi <?= $coupon['is_active'] == 1 ? 'bi-check-circle-fill text-success' : 'bi-x-circle text-secondary' ?>"></i></td>
                            <td class="text-end text-nowrap">
                                <a class="btn btn-sm btn-ghost" href="<?= e(url('admin/coupons.php?edit=' . (int)$coupon['id'])) ?>"><i class="bi bi-pencil"></i></a>
                                <form method="post" class="d-inline" onsubmit="return confirm('<?= t('Delete this coupon?', 'تحذف الكوبون؟') ?>')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int)$coupon['id'] ?>">
                                    <button class="btn btn-sm btn-ghost text-danger" type="submit"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
