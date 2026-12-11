<?php
/**
 * إضافة أو تعديل طبق، مع رفع الصورة
 * الصورة بتتحفظ في فولدر uploads والاسم بس بيتسجل في الداتابيز
 */
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$id     = (int)get_param('id', '0');
$isEdit = ($id > 0);
$errors = array();

$item = array(
    'category_id'    => '',
    'name_ar'        => '',
    'name_en'        => '',
    'description_ar' => '',
    'description_en' => '',
    'price'          => '',
    'old_price'      => '',
    'calories'       => '',
    'prep_time'      => '',
    'image'          => '',
    'is_available'   => 1,
    'is_featured'    => 0,
    'sort_order'     => 0,
);

if ($isEdit) {
    $result = mysqli_query($conn, "SELECT * FROM menu_items WHERE id = $id LIMIT 1");
    $found = mysqli_fetch_assoc($result);
    if (!$found) {
        flash('danger', t('That dish does not exist.', 'الطبق ده مش موجود.'));
        redirect('admin/items.php');
    }
    $item = $found;
}

$categories = array();
$result = mysqli_query($conn, "SELECT * FROM categories ORDER BY sort_order, id");
while ($row = mysqli_fetch_assoc($result)) {
    $categories[] = $row;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fields = array('category_id', 'name_ar', 'name_en', 'description_ar', 'description_en',
                    'price', 'old_price', 'calories', 'prep_time', 'sort_order');
    foreach ($fields as $field) {
        $item[$field] = post($field, $item[$field]);
    }
    $item['is_available'] = post('is_available') == '1' ? 1 : 0;
    $item['is_featured']  = post('is_featured') == '1' ? 1 : 0;

    if ((int)$item['category_id'] <= 0) {
        $errors['category_id'] = t('Choose a category.', 'اختار القسم.');
    }
    if ($item['name_ar'] == '') {
        $errors['name_ar'] = t('The Arabic name is required.', 'الاسم بالعربي مطلوب.');
    }
    if ($item['name_en'] == '') {
        $errors['name_en'] = t('The English name is required.', 'الاسم بالإنجليزي مطلوب.');
    }
    if (!is_numeric($item['price']) || $item['price'] <= 0) {
        $errors['price'] = t('Write a price bigger than zero.', 'اكتب سعر أكبر من صفر.');
    }
    if ($item['old_price'] != '' && !is_numeric($item['old_price'])) {
        $errors['old_price'] = t('The old price must be a number.', 'السعر القديم لازم يكون رقم.');
    }

    // الصورة
    if (!empty($_FILES['image']['name'])) {
        $upload = upload_image('image', 'dish');
        if ($upload['ok']) {
            if ($isEdit && $item['image']) {
                delete_upload($item['image']);
            }
            $item['image'] = $upload['file'];
        } elseif ($upload['error'] != 'no_file') {
            $errors['image'] = $upload['error'];
        }
    }
    if (post('remove_image') == '1' && $item['image']) {
        delete_upload($item['image']);
        $item['image'] = '';
    }

    if (!$errors) {
        $catId  = (int)$item['category_id'];
        $price  = (float)$item['price'];
        $oldPrice = $item['old_price'] != '' ? (float)$item['old_price'] : 'NULL';
        $calories = $item['calories'] != '' ? (int)$item['calories'] : 'NULL';
        $prepTime = $item['prep_time'] != '' ? (int)$item['prep_time'] : 'NULL';
        $image    = $item['image'] != '' ? "'" . esc($item['image']) . "'" : 'NULL';
        $available = (int)$item['is_available'];
        $featured  = (int)$item['is_featured'];
        $sortOrder = (int)$item['sort_order'];

        if ($isEdit) {
            $sql = "UPDATE menu_items SET
                        category_id = $catId,
                        name_ar = '" . esc($item['name_ar']) . "',
                        name_en = '" . esc($item['name_en']) . "',
                        description_ar = '" . esc($item['description_ar']) . "',
                        description_en = '" . esc($item['description_en']) . "',
                        price = $price,
                        old_price = $oldPrice,
                        calories = $calories,
                        prep_time = $prepTime,
                        image = $image,
                        is_available = $available,
                        is_featured = $featured,
                        sort_order = $sortOrder
                    WHERE id = $id";
            mysqli_query($conn, $sql);
            flash('success', t('Dish updated.', 'الطبق اتعدل.'));
        } else {
            $sql = "INSERT INTO menu_items
                    (category_id, name_ar, name_en, description_ar, description_en,
                     price, old_price, calories, prep_time, image, is_available, is_featured, sort_order)
                    VALUES ($catId,
                        '" . esc($item['name_ar']) . "',
                        '" . esc($item['name_en']) . "',
                        '" . esc($item['description_ar']) . "',
                        '" . esc($item['description_en']) . "',
                        $price, $oldPrice, $calories, $prepTime, $image,
                        $available, $featured, $sortOrder)";
            mysqli_query($conn, $sql);
            flash('success', t('Dish added to the menu.', 'الطبق اتضاف للمنيو.'));
        }
        redirect('admin/items.php');
    }
}

$page_title   = $isEdit ? t('Edit dish', 'تعديل طبق') : t('Add a dish', 'إضافة طبق');
$admin_active = 'items';
require __DIR__ . '/includes/admin-header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <a class="small" href="<?= e(url('admin/items.php')) ?>"><i class="bi bi-arrow-<?= is_ar() ? 'right' : 'left' ?> me-1"></i><?= t('Menu items', 'الأطباق') ?></a>
        <h1 class="h3 mb-0"><?= e($page_title) ?></h1>
    </div>
    <?php if ($isEdit): ?>
        <a class="btn btn-ghost btn-sm" target="_blank" href="<?= e(url('item.php?id=' . $id)) ?>"><i class="bi bi-box-arrow-up-right me-1"></i><?= t('View on site', 'شوفه على الموقع') ?></a>
    <?php endif; ?>
</div>

<form method="post" enctype="multipart/form-data" novalidate>
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="panel mb-3">
                <div class="panel-head"><h2 class="h6 mb-0"><?= t('Dish details', 'بيانات الطبق') ?></h2></div>
                <div class="panel-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="name_ar"><?= t('Name (Arabic)', 'الاسم بالعربي') ?></label>
                            <input class="form-control <?= isset($errors['name_ar']) ? 'is-invalid' : '' ?>" id="name_ar" name="name_ar" value="<?= e($item['name_ar']) ?>" dir="rtl">
                            <?php if (isset($errors['name_ar'])): ?><div class="invalid-feedback"><?= e($errors['name_ar']) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="name_en"><?= t('Name (English)', 'الاسم بالإنجليزي') ?></label>
                            <input class="form-control <?= isset($errors['name_en']) ? 'is-invalid' : '' ?>" id="name_en" name="name_en" value="<?= e($item['name_en']) ?>" dir="ltr">
                            <?php if (isset($errors['name_en'])): ?><div class="invalid-feedback"><?= e($errors['name_en']) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="description_ar"><?= t('Description (Arabic)', 'الوصف بالعربي') ?></label>
                            <textarea class="form-control" id="description_ar" name="description_ar" rows="3" dir="rtl"><?= e($item['description_ar']) ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="description_en"><?= t('Description (English)', 'الوصف بالإنجليزي') ?></label>
                            <textarea class="form-control" id="description_en" name="description_en" rows="3" dir="ltr"><?= e($item['description_en']) ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="panel">
                <div class="panel-head"><h2 class="h6 mb-0"><?= t('Price and details', 'السعر والتفاصيل') ?></h2></div>
                <div class="panel-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label" for="price"><?= t('Price (EGP)', 'السعر (جنيه)') ?></label>
                            <input class="form-control <?= isset($errors['price']) ? 'is-invalid' : '' ?>" type="number" step="0.01" min="1" id="price" name="price" value="<?= e($item['price']) ?>">
                            <?php if (isset($errors['price'])): ?><div class="invalid-feedback"><?= e($errors['price']) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="old_price"><?= t('Old price (optional)', 'السعر قبل الخصم') ?></label>
                            <input class="form-control <?= isset($errors['old_price']) ? 'is-invalid' : '' ?>" type="number" step="0.01" id="old_price" name="old_price" value="<?= e($item['old_price']) ?>">
                            <?php if (isset($errors['old_price'])): ?><div class="invalid-feedback"><?= e($errors['old_price']) ?></div><?php endif; ?>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="sort_order"><?= t('Order in the list', 'الترتيب في القائمة') ?></label>
                            <input class="form-control" type="number" id="sort_order" name="sort_order" value="<?= e($item['sort_order']) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="calories"><?= t('Calories', 'كالوري') ?></label>
                            <input class="form-control" type="number" id="calories" name="calories" value="<?= e($item['calories']) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="prep_time"><?= t('Prep time (min)', 'وقت التحضير (دقيقة)') ?></label>
                            <input class="form-control" type="number" id="prep_time" name="prep_time" value="<?= e($item['prep_time']) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="category_id"><?= t('Category', 'القسم') ?></label>
                            <select class="form-select <?= isset($errors['category_id']) ? 'is-invalid' : '' ?>" id="category_id" name="category_id">
                                <option value=""><?= t('Choose...', 'اختار...') ?></option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= (int)$cat['id'] ?>" <?= $item['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                                        <?= e(pick($cat, 'name')) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['category_id'])): ?><div class="invalid-feedback"><?= e($errors['category_id']) ?></div><?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="panel mb-3">
                <div class="panel-head"><h2 class="h6 mb-0"><?= t('Photo', 'الصورة') ?></h2></div>
                <div class="panel-body">
                    <img id="imagePreview" src="<?= e(item_image_url($item['image'])) ?>" alt="" class="w-100 mb-3" style="aspect-ratio:4/3;object-fit:cover;border-radius:14px">
                    <input class="form-control <?= isset($errors['image']) ? 'is-invalid' : '' ?>" type="file" name="image" id="image" accept="image/*">
                    <?php if (isset($errors['image'])): ?><div class="invalid-feedback d-block"><?= e($errors['image']) ?></div><?php endif; ?>
                    <div class="form-text"><?= t('JPG, PNG or WEBP, up to 3 MB. Recommended 1200x900.', 'JPG أو PNG أو WEBP، لحد ٣ ميجا. الأفضل ١٢٠٠×٩٠٠.') ?></div>
                    <?php if ($item['image']): ?>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" id="remove_image" name="remove_image" value="1">
                            <label class="form-check-label small" for="remove_image"><?= t('Remove the current photo', 'شيل الصورة الحالية') ?></label>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="panel mb-3">
                <div class="panel-head"><h2 class="h6 mb-0"><?= t('Visibility', 'الظهور') ?></h2></div>
                <div class="panel-body">
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" id="is_available" name="is_available" value="1" <?= $item['is_available'] == 1 ? 'checked' : '' ?>>
                        <label class="form-check-label" for="is_available"><?= t('Available to order', 'متاح للطلب') ?></label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1" <?= $item['is_featured'] == 1 ? 'checked' : '' ?>>
                        <label class="form-check-label" for="is_featured"><?= t('Show in "Most ordered"', 'يظهر في الأكثر طلبًا') ?></label>
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button class="btn btn-brand btn-lg" type="submit"><i class="bi bi-check2 me-1"></i><?= $isEdit ? t('Save changes', 'احفظ التعديلات') : t('Add the dish', 'ضيف الطبق') ?></button>
                <a class="btn btn-ghost" href="<?= e(url('admin/items.php')) ?>"><?= t('Cancel', 'إلغاء') ?></a>
            </div>
        </div>
    </div>
</form>

<script>
    document.getElementById('image').addEventListener('change', function (event) {
        var file = event.target.files && event.target.files[0];
        if (!file) { return; }
        document.getElementById('imagePreview').src = URL.createObjectURL(file);
    });
</script>

<?php require __DIR__ . '/includes/admin-footer.php'; ?>
