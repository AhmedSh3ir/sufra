<?php
/** الأطباق: القائمة + حذف + تغيير سريع للتوفر والتمييز */
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$admin_active = 'items';
$queryString = isset($_SERVER['QUERY_STRING']) ? $_SERVER['QUERY_STRING'] : '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = post('action');
    $id     = (int)post('id');

    if ($action == 'delete') {
        $result = mysqli_query($conn, "SELECT image FROM menu_items WHERE id = $id LIMIT 1");
        $row = mysqli_fetch_assoc($result);
        if ($row && $row['image']) {
            delete_upload($row['image']);
        }
        mysqli_query($conn, "DELETE FROM menu_items WHERE id = $id");
        flash('success', t('Dish deleted.', 'الطبق اتحذف.'));
    }

    if ($action == 'toggle_available') {
        mysqli_query($conn, "UPDATE menu_items SET is_available = 1 - is_available WHERE id = $id");
        flash('success', t('Dish updated.', 'الطبق اتحدث.'));
    }

    if ($action == 'toggle_featured') {
        mysqli_query($conn, "UPDATE menu_items SET is_featured = 1 - is_featured WHERE id = $id");
        flash('success', t('Dish updated.', 'الطبق اتحدث.'));
    }

    if ($queryString != '') {
        redirect('admin/items.php?' . $queryString);
    }
    redirect('admin/items.php');
}

$catId     = (int)get_param('category', '0');
$available = get_param('available');
$q         = get_param('q');
$page      = (int)get_param('page', '1');

$where = "1 = 1";
if ($catId > 0) {
    $where .= " AND m.category_id = $catId";
}
if ($available != '') {
    $where .= " AND m.is_available = " . (int)$available;
}
if ($q != '') {
    $like = esc($q);
    $where .= " AND (m.name_ar LIKE '%$like%' OR m.name_en LIKE '%$like%')";
}

$countRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM menu_items m WHERE $where"));
$total = $countRow['total'];
$pager = paginate($total, 12, $page);

$items = array();
$result = mysqli_query($conn,
    "SELECT m.*, c.name_ar AS category_ar, c.name_en AS category_en
     FROM menu_items m JOIN categories c ON c.id = m.category_id
     WHERE $where ORDER BY c.sort_order, m.sort_order, m.id
     LIMIT " . $pager['per'] . " OFFSET " . $pager['offset']);
while ($row = mysqli_fetch_assoc($result)) {
    $items[] = $row;
}

$categories = array();
$result = mysqli_query($conn, "SELECT * FROM categories ORDER BY sort_order, id");
while ($row = mysqli_fetch_assoc($result)) {
    $categories[] = $row;
}

$page_title = t('Menu items', 'الأطباق');
require __DIR__ . '/includes/admin-header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 mb-0"><?= t('Menu items', 'الأطباق') ?></h1>
        <p class="text-secondary mb-0"><?= $total ?> <?= t('dishes', 'طبق') ?></p>
    </div>
    <a class="btn btn-brand" href="<?= e(url('admin/item-form.php')) ?>"><i class="bi bi-plus-lg me-1"></i><?= t('Add a dish', 'ضيف طبق') ?></a>
</div>

<div class="panel mb-3">
    <div class="panel-body">
        <form class="row g-2 align-items-end" method="get">
            <div class="col-md-4">
                <label class="form-label small"><?= t('Search', 'بحث') ?></label>
                <input class="form-control form-control-sm" name="q" value="<?= e($q) ?>" placeholder="<?= t('Dish name', 'اسم الطبق') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small"><?= t('Category', 'القسم') ?></label>
                <select class="form-select form-select-sm" name="category">
                    <option value=""><?= t('All categories', 'كل الأقسام') ?></option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int)$cat['id'] ?>" <?= $catId == $cat['id'] ? 'selected' : '' ?>><?= e(pick($cat, 'name')) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small"><?= t('Availability', 'التوفر') ?></label>
                <select class="form-select form-select-sm" name="available">
                    <option value=""><?= t('All', 'الكل') ?></option>
                    <option value="1" <?= $available == '1' ? 'selected' : '' ?>><?= t('Available', 'متاح') ?></option>
                    <option value="0" <?= $available == '0' ? 'selected' : '' ?>><?= t('Sold out', 'خلص') ?></option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-brand btn-sm w-100" type="submit"><?= t('Filter', 'فلتر') ?></button>
            </div>
        </form>
    </div>
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr>
                <th></th>
                <th><?= t('Dish', 'الطبق') ?></th>
                <th><?= t('Category', 'القسم') ?></th>
                <th class="text-end"><?= t('Price', 'السعر') ?></th>
                <th class="text-center"><?= t('Available', 'متاح') ?></th>
                <th class="text-center"><?= t('Popular', 'مميز') ?></th>
                <th></th>
            </tr></thead>
            <tbody>
            <?php if (!$items): ?>
                <tr><td colspan="7" class="text-center text-secondary py-4"><?= t('No dishes found.', 'مفيش أطباق.') ?></td></tr>
            <?php endif; ?>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td style="width:70px"><img src="<?= e(item_image_url($item['image'])) ?>" alt="" style="width:56px;height:46px;object-fit:cover;border-radius:10px"></td>
                    <td>
                        <div class="fw-bold"><?= e($item['name_ar']) ?></div>
                        <div class="small text-secondary"><?= e($item['name_en']) ?></div>
                    </td>
                    <td class="small"><?= e(pick($item, 'category')) ?></td>
                    <td class="text-end fw-bold"><?= money($item['price']) ?></td>
                    <td class="text-center">
                        <form method="post" class="d-inline">
                            <input type="hidden" name="action" value="toggle_available">
                            <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                            <button class="btn btn-sm <?= $item['is_available'] == 1 ? 'btn-success' : 'btn-outline-secondary' ?>" type="submit" title="<?= t('Toggle availability', 'تغيير التوفر') ?>">
                                <i class="bi <?= $item['is_available'] == 1 ? 'bi-check2' : 'bi-x' ?>"></i>
                            </button>
                        </form>
                    </td>
                    <td class="text-center">
                        <form method="post" class="d-inline">
                            <input type="hidden" name="action" value="toggle_featured">
                            <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                            <button class="btn btn-sm <?= $item['is_featured'] == 1 ? 'btn-warning' : 'btn-outline-secondary' ?>" type="submit" title="<?= t('Toggle popular', 'تغيير التمييز') ?>">
                                <i class="bi bi-star<?= $item['is_featured'] == 1 ? '-fill' : '' ?>"></i>
                            </button>
                        </form>
                    </td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-ghost" href="<?= e(url('admin/item-form.php?id=' . (int)$item['id'])) ?>"><i class="bi bi-pencil"></i></a>
                        <form method="post" class="d-inline" onsubmit="return confirm('<?= t('Delete this dish for good?', 'تحذف الطبق نهائي؟') ?>')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                            <button class="btn btn-sm btn-ghost text-danger" type="submit"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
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
