<?php
/** دفتر عناوين العميل: إضافة، تعديل، حذف، العنوان الأساسي */
require_once __DIR__ . '/../includes/functions.php';
require_login();

$me = current_user();
$errors = array();
$editId = (int)get_param('edit', '0');

$form = array(
    'label'          => t('Home', 'البيت'),
    'recipient_name' => $me['name'],
    'phone'          => $me['phone'],
    'city'           => 'cairo',
    'area'           => '',
    'street'         => '',
    'building'       => '',
    'floor'          => '',
    'notes'          => '',
    'is_default'     => 0,
);

if ($editId > 0) {
    $result = mysqli_query($conn, "SELECT * FROM addresses WHERE id = $editId AND user_id = " . (int)$me['id'] . " LIMIT 1");
    $found = mysqli_fetch_assoc($result);
    if ($found) {
        $form = $found;
    } else {
        $editId = 0;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = post('action');

    // حذف عنوان
    if ($action == 'delete') {
        $id = (int)post('id');
        mysqli_query($conn, "DELETE FROM addresses WHERE id = $id AND user_id = " . (int)$me['id']);
        flash('success', t('Address deleted.', 'العنوان اتشال.'));
        redirect('account/addresses.php');
    }

    // تعيين العنوان الأساسي
    if ($action == 'default') {
        $id = (int)post('id');
        mysqli_query($conn, "UPDATE addresses SET is_default = 0 WHERE user_id = " . (int)$me['id']);
        mysqli_query($conn, "UPDATE addresses SET is_default = 1 WHERE id = $id AND user_id = " . (int)$me['id']);
        flash('success', t('Default address updated.', 'العنوان الأساسي اتغير.'));
        redirect('account/addresses.php');
    }

    // حفظ (إضافة أو تعديل)
    if ($action == 'save') {
        $form['label']          = post('label', $form['label']);
        $form['recipient_name'] = post('recipient_name', $form['recipient_name']);
        $form['phone']          = post('phone', $form['phone']);
        $form['city']           = post('city', $form['city']);
        $form['area']           = post('area', $form['area']);
        $form['street']         = post('street', $form['street']);
        $form['building']       = post('building', $form['building']);
        $form['floor']          = post('floor', $form['floor']);
        $form['notes']          = post('notes', $form['notes']);
        $form['is_default']     = post('is_default') == '1' ? 1 : 0;

        $saveId = (int)post('id', '0');

        if (strlen($form['recipient_name']) < 3) {
            $errors['recipient_name'] = t('Who receives the order?', 'مين اللي هيستلم؟');
        }
        if (!valid_phone($form['phone'])) {
            $errors['phone'] = t('Write a correct mobile number.', 'اكتب رقم موبايل صح.');
        }
        if (!isset(DELIVERY_CITIES[$form['city']])) {
            $errors['city'] = t('Choose a city.', 'اختار المدينة.');
        }
        if ($form['area'] == '' || $form['street'] == '' || $form['building'] == '') {
            $errors['area'] = t('Area, street and building are required.', 'المنطقة والشارع ورقم العمارة مطلوبين.');
        }

        if (!$errors) {
            $label = $form['label'] != '' ? $form['label'] : t('Home', 'البيت');

            if ($saveId > 0) {
                $sql = "UPDATE addresses SET
                            label = '" . esc($label) . "',
                            recipient_name = '" . esc($form['recipient_name']) . "',
                            phone = '" . esc(clean_phone($form['phone'])) . "',
                            city = '" . esc($form['city']) . "',
                            area = '" . esc($form['area']) . "',
                            street = '" . esc($form['street']) . "',
                            building = '" . esc($form['building']) . "',
                            floor = '" . esc($form['floor']) . "',
                            notes = '" . esc($form['notes']) . "',
                            is_default = " . (int)$form['is_default'] . "
                        WHERE id = $saveId AND user_id = " . (int)$me['id'];
                mysqli_query($conn, $sql);
                flash('success', t('Address updated.', 'العنوان اتعدل.'));
                $lastId = $saveId;
            } else {
                $sql = "INSERT INTO addresses (label, recipient_name, phone, city, area, street, building, floor, notes, is_default, user_id)
                        VALUES ('" . esc($label) . "', '" . esc($form['recipient_name']) . "', '" . esc(clean_phone($form['phone'])) . "',
                        '" . esc($form['city']) . "', '" . esc($form['area']) . "', '" . esc($form['street']) . "',
                        '" . esc($form['building']) . "', '" . esc($form['floor']) . "', '" . esc($form['notes']) . "',
                        " . (int)$form['is_default'] . ", " . (int)$me['id'] . ")";
                mysqli_query($conn, $sql);
                flash('success', t('Address added.', 'العنوان اتضاف.'));
                $lastId = mysqli_insert_id($conn);
            }

            // عنوان أساسي واحد بس
            if ($form['is_default'] == 1) {
                mysqli_query($conn, "UPDATE addresses SET is_default = 0 WHERE user_id = " . (int)$me['id'] . " AND id <> $lastId");
            }

            redirect('account/addresses.php');
        }
        $editId = $saveId;
    }
}

$list = array();
$result = mysqli_query($conn, "SELECT * FROM addresses WHERE user_id = " . (int)$me['id'] . " ORDER BY is_default DESC, id DESC");
while ($row = mysqli_fetch_assoc($result)) {
    $list[] = $row;
}

$page_title = t('My addresses', 'عناويني');
include __DIR__ . '/../includes/header.php';
?>

<section class="section-tight pt-4">
    <div class="container">
        <h1 class="section-title mb-1"><?= t('My addresses', 'عناويني') ?></h1>
        <p class="text-secondary mb-4"><?= t('Saved addresses make checkout two clicks instead of ten.', 'العناوين المحفوظة تخلي الطلب كليكين بدل عشر.') ?></p>

        <div class="row g-4">
            <div class="col-lg-7">
                <?php if (!$list): ?>
                    <div class="panel"><div class="empty-state">
                        <i class="bi bi-geo-alt d-block mb-3"></i>
                        <p class="mb-0"><?= t('No addresses saved yet.', 'مفيش عناوين محفوظة لسه.') ?></p>
                    </div></div>
                <?php endif; ?>

                <?php foreach ($list as $address): ?>
                    <div class="panel mb-3">
                        <div class="panel-body d-flex flex-wrap justify-content-between gap-3">
                            <div>
                                <div class="fw-bold">
                                    <?= e($address['label']) ?>
                                    <?php if ($address['is_default'] == 1): ?>
                                        <span class="badge-soft ms-1"><?= t('Default', 'الأساسي') ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="small text-secondary"><?= e($address['recipient_name']) ?> &middot; <span dir="ltr"><?= e($address['phone']) ?></span></div>
                                <div class="small"><?= e($address['street']) ?>، <?= e($address['area']) ?>، <?= e(DELIVERY_CITIES[$address['city']]['ar']) ?><?= $address['building'] ? ' - ' . t('bldg', 'عمارة') . ' ' . e($address['building']) : '' ?></div>
                                <?php if ($address['notes']): ?><div class="small text-secondary mt-1"><?= e($address['notes']) ?></div><?php endif; ?>
                            </div>
                            <div class="d-flex flex-column gap-1 align-items-end">
                                <a class="btn btn-sm btn-ghost" href="<?= e(url('account/addresses.php?edit=' . (int)$address['id'])) ?>"><?= t('Edit', 'تعديل') ?></a>
                                <?php if ($address['is_default'] != 1): ?>
                                    <form method="post">
                                        <input type="hidden" name="action" value="default">
                                        <input type="hidden" name="id" value="<?= (int)$address['id'] ?>">
                                        <button class="btn btn-sm btn-link p-0"><?= t('Make default', 'خليه الأساسي') ?></button>
                                    </form>
                                <?php endif; ?>
                                <form method="post" onsubmit="return confirm('<?= t('Delete this address?', 'تحذف العنوان ده؟') ?>')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int)$address['id'] ?>">
                                    <button class="btn btn-sm btn-link text-danger p-0"><?= t('Delete', 'حذف') ?></button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="col-lg-5">
                <div class="panel">
                    <div class="panel-head">
                        <h2 class="h6 mb-0"><?= $editId ? t('Edit address', 'تعديل عنوان') : t('Add a new address', 'عنوان جديد') ?></h2>
                        <?php if ($editId): ?>
                            <a class="small" href="<?= e(url('account/addresses.php')) ?>"><?= t('Cancel', 'إلغاء') ?></a>
                        <?php endif; ?>
                    </div>
                    <div class="panel-body">
                        <form method="post" novalidate>
                            <input type="hidden" name="action" value="save">
                            <input type="hidden" name="id" value="<?= (int)$editId ?>">
                            <div class="mb-3">
                                <label class="form-label" for="label"><?= t('Label', 'اسم العنوان') ?></label>
                                <input class="form-control" id="label" name="label" value="<?= e($form['label']) ?>" placeholder="<?= t('Home, Work...', 'البيت، الشغل...') ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="recipient_name"><?= t('Recipient', 'المستلم') ?></label>
                                <input class="form-control <?= isset($errors['recipient_name']) ? 'is-invalid' : '' ?>" id="recipient_name" name="recipient_name" value="<?= e($form['recipient_name']) ?>">
                                <?php if (isset($errors['recipient_name'])): ?><div class="invalid-feedback"><?= e($errors['recipient_name']) ?></div><?php endif; ?>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="phone"><?= t('Mobile', 'الموبايل') ?></label>
                                <input class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>" id="phone" name="phone" value="<?= e($form['phone']) ?>" dir="ltr">
                                <?php if (isset($errors['phone'])): ?><div class="invalid-feedback"><?= e($errors['phone']) ?></div><?php endif; ?>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label class="form-label" for="city"><?= t('City', 'المدينة') ?></label>
                                    <select class="form-select" id="city" name="city">
                                        <?php foreach (DELIVERY_CITIES as $key => $label): ?>
                                            <option value="<?= e($key) ?>" <?= $form['city'] == $key ? 'selected' : '' ?>><?= e(is_ar() ? $label['ar'] : $label['en']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label" for="area"><?= t('Area', 'المنطقة') ?></label>
                                    <input class="form-control <?= isset($errors['area']) ? 'is-invalid' : '' ?>" id="area" name="area" value="<?= e($form['area']) ?>">
                                    <?php if (isset($errors['area'])): ?><div class="invalid-feedback"><?= e($errors['area']) ?></div><?php endif; ?>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="street"><?= t('Street', 'الشارع') ?></label>
                                <input class="form-control" id="street" name="street" value="<?= e($form['street']) ?>">
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label class="form-label" for="building"><?= t('Building', 'رقم العمارة') ?></label>
                                    <input class="form-control" id="building" name="building" value="<?= e($form['building']) ?>">
                                </div>
                                <div class="col-6">
                                    <label class="form-label" for="floor"><?= t('Floor', 'الدور') ?></label>
                                    <input class="form-control" id="floor" name="floor" value="<?= e($form['floor']) ?>">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="notes"><?= t('Notes', 'ملاحظات') ?></label>
                                <textarea class="form-control" id="notes" name="notes" rows="2"><?= e($form['notes']) ?></textarea>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="is_default" name="is_default" value="1" <?= $form['is_default'] == 1 ? 'checked' : '' ?>>
                                <label class="form-check-label small" for="is_default"><?= t('Use as my default address', 'خليه عنواني الأساسي') ?></label>
                            </div>
                            <button class="btn btn-brand w-100" type="submit"><?= $editId ? t('Save address', 'احفظ العنوان') : t('Add address', 'ضيف العنوان') ?></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
