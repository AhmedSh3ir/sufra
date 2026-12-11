<?php
/** الأقسام: إضافة وتعديل وحذف مع صورة الغلاف */
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$admin_active = 'categories';
$errors = array();
$editId = (int)get_param('edit', '0');

$form = array('name_ar' => '', 'name_en' => '', 'icon' => 'bi-egg-fried', 'sort_order' => 0, 'is_active' => 1, 'image' => '');

if ($editId > 0) {
    $result = mysqli_query($conn, "SELECT * FROM categories WHERE id = $editId LIMIT 1");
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
        $countRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM menu_items WHERE category_id = $id"));
        if ($countRow['total'] > 0) {
            flash('warning', t('Move or delete the dishes in this category first.', 'انقل أو احذف أطباق القسم ده الأول.'));
        } else {
            $result = mysqli_query($conn, "SELECT image FROM categories WHERE id = $id LIMIT 1");
            $row = mysqli_fetch_assoc($result);
            if ($row && $row['image']) {
                delete_upload($row['image']);
            }
            mysqli_query($conn, "DELETE FROM categories WHERE id = $id");
            flash('success', t('Category deleted.', 'القسم اتحذف.'));
        }
        redirect('admin/categories.php');
    }

    if ($action == 'save') {
        $saveId = (int)post('id', '0');
        $form['name_ar']    = post('name_ar', $form['name_ar']);
        $form['name_en']    = post('name_en', $form['name_en']);
        $form['icon']       = post('icon', $form['icon']);
        $form['sort_order'] = post('sort_order', $form['sort_order']);
        $form['is_active']  = post('is_active') == '1' ? 1 : 0;

        if ($form['name_ar'] == '') {
            $errors['name_ar'] = t('Arabic name is required.', 'الاسم بالعربي مطلوب.');
        }
        if ($form['name_en'] == '') {
            $errors['name_en'] = t('English name is required.', 'الاسم بالإنجليزي مطلوب.');
        }

        if (!empty($_FILES['image']['name'])) {
            $upload = upload_image('image', 'cat');
            if ($upload['ok']) {
                if ($saveId > 0 && $form['image']) {
                    delete_upload($form['image']);
                }
                $form['image'] = $upload['file'];
            } elseif ($upload['error'] != 'no_file') {
                $errors['image'] = $upload['error'];
            }
        }

        if (!$errors) {
            $image = $form['image'] != '' ? "'" . esc($form['image']) . "'" : 'NULL';
            $icon  = esc($form['icon']);
            $sort  = (int)$form['sort_order'];
            $active = (int)$form['is_active'];

            if ($saveId > 0) {
                $sql = "UPDATE categories SET
                            name_ar = '" . esc($form['name_ar']) . "',
                            name_en = '" . esc($form['name_en']) . "',
                            icon = '$icon',
                            sort_order = $sort,
                            is_active = $active,
                            image = $image
                        WHERE id = $saveId";
                mysqli_query($conn, $sql);
                flash('success', t('Category updated.', 'القسم اتعدل.'));
            } else {
                $sql = "INSERT INTO categories (name_ar, name_en, icon, sort_order, is_active, image)
                        VALUES ('" . esc($form['name_ar']) . "', '" . esc($form['name_en']) . "', '$icon', $sort, $active, $image)";
                mysqli_query($conn, $sql);
                flash('success', t('Category added.', 'القسم اتضاف.'));
            }
            redirect('admin/categories.php');
        }
        $editId = $saveId;
    }
}

$categories = array();
$result = mysqli_query($conn,
    "SELECT c.*, (SELECT COUNT(*) FROM menu_items m WHERE m.category_id = c.id) AS items
     FROM categories c ORDER BY c.sort_order, c.id");
while ($row = mysqli_fetch_assoc($result)) {
    $categories[] = $row;
}

$page_title = t('Categories', 'الأقسام');
require __DIR__ . '/includes/admin-header.php';
?>

<h1 class="h3 mb-4"><?= t('Categories', 'الأقسام') ?></h1>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="panel">
            <div class="panel-head">
                <h2 class="h6 mb-0"><?= $editId ? t('Edit category', 'تعديل قسم') : t('Add a category', 'قسم جديد') ?></h2>
                <?php if ($editId): ?><a class="small" href="<?= e(url('admin/categories.php')) ?>"><?= t('Cancel', 'إلغاء') ?></a><?php endif; ?>
            </div>
            <div class="panel-body">
                <form method="post" enctype="multipart/form-data" novalidate>
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="id" value="<?= (int)$editId ?>">
                    <div class="mb-3">
                        <label class="form-label" for="name_ar"><?= t('Name (Arabic)', 'الاسم بالعربي') ?></label>
                        <input class="form-control <?= isset($errors['name_ar']) ? 'is-invalid' : '' ?>" id="name_ar" name="name_ar" value="<?= e($form['name_ar']) ?>" dir="rtl">
                        <?php if (isset($errors['name_ar'])): ?><div class="invalid-feedback"><?= e($errors['name_ar']) ?></div><?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="name_en"><?= t('Name (English)', 'الاسم بالإنجليزي') ?></label>
                        <input class="form-control <?= isset($errors['name_en']) ? 'is-invalid' : '' ?>" id="name_en" name="name_en" value="<?= e($form['name_en']) ?>" dir="ltr">
                        <?php if (isset($errors['name_en'])): ?><div class="invalid-feedback"><?= e($errors['name_en']) ?></div><?php endif; ?>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label" for="icon"><?= t('Icon', 'الأيقونة') ?></label>
                            <input class="form-control" id="icon" name="icon" value="<?= e($form['icon']) ?>" placeholder="bi-egg-fried">
                            <div class="form-text"><a href="https://icons.getbootstrap.com" target="_blank"><?= t('Bootstrap icons', 'أيقونات Bootstrap') ?></a></div>
                        </div>
                        <div class="col-6">
                            <label class="form-label" for="sort_order"><?= t('Order', 'الترتيب') ?></label>
                            <input class="form-control" type="number" id="sort_order" name="sort_order" value="<?= e($form['sort_order']) ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="image"><?= t('Cover photo', 'صورة القسم') ?></label>
                        <?php if ($form['image'] != ''): ?>
                            <img src="<?= e(item_image_url($form['image'])) ?>" alt="" class="w-100 mb-2" style="aspect-ratio:4/3;object-fit:cover;border-radius:12px">
                        <?php endif; ?>
                        <input class="form-control <?= isset($errors['image']) ? 'is-invalid' : '' ?>" type="file" id="image" name="image" accept="image/*">
                        <?php if (isset($errors['image'])): ?><div class="invalid-feedback d-block"><?= e($errors['image']) ?></div><?php endif; ?>
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" <?= $form['is_active'] == 1 ? 'checked' : '' ?>>
                        <label class="form-check-label" for="is_active"><?= t('Visible on the site', 'ظاهر على الموقع') ?></label>
                    </div>
                    <button class="btn btn-brand w-100" type="submit"><?= $editId ? t('Save changes', 'احفظ') : t('Add category', 'ضيف القسم') ?></button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="panel">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr>
                        <th></th><th><?= t('Category', 'القسم') ?></th><th class="text-center"><?= t('Dishes', 'أطباق') ?></th>
                        <th class="text-center"><?= t('Visible', 'ظاهر') ?></th><th></th>
                    </tr></thead>
                    <tbody>
                    <?php foreach ($categories as $cat): ?>
                        <tr>
                            <td style="width:64px"><img src="<?= e(item_image_url($cat['image'])) ?>" alt="" style="width:52px;height:44px;object-fit:cover;border-radius:10px"></td>
                            <td>
                                <div class="fw-bold"><i class="bi <?= e($cat['icon']) ?> me-1"></i><?= e($cat['name_ar']) ?></div>
                                <div class="small text-secondary"><?= e($cat['name_en']) ?> &middot; #<?= (int)$cat['sort_order'] ?></div>
                            </td>
                            <td class="text-center"><?= (int)$cat['items'] ?></td>
                            <td class="text-center">
                                <i class="bi <?= $cat['is_active'] == 1 ? 'bi-check-circle-fill text-success' : 'bi-x-circle text-secondary' ?>"></i>
                            </td>
                            <td class="text-end text-nowrap">
                                <a class="btn btn-sm btn-ghost" href="<?= e(url('admin/categories.php?edit=' . (int)$cat['id'])) ?>"><i class="bi bi-pencil"></i></a>
                                <form method="post" class="d-inline" onsubmit="return confirm('<?= t('Delete this category?', 'تحذف القسم ده؟') ?>')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int)$cat['id'] ?>">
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
