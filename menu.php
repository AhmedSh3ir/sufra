<?php
/**
 * المنيو كامل: فلترة بالقسم، بحث، ترتيب، وصفحات
 */
require_once __DIR__ . '/includes/functions.php';

$page_title = t('Menu', 'المنيو');
$active     = 'menu';

// كل الأقسام
$categories = array();
$result = mysqli_query($conn, "SELECT * FROM categories WHERE is_active = 1 ORDER BY sort_order, id");
while ($row = mysqli_fetch_assoc($result)) {
    $categories[] = $row;
}

$catId = (int)get_param('category', '0');
$q     = get_param('q');
$sort  = get_param('sort', 'default');
$page  = (int)get_param('page', '1');

// شروط البحث
$where = "1 = 1";
if ($catId > 0) {
    $where .= " AND m.category_id = $catId";
}
if ($q != '') {
    $like = esc($q);
    $where .= " AND (m.name_ar LIKE '%$like%' OR m.name_en LIKE '%$like%'
                OR m.description_ar LIKE '%$like%' OR m.description_en LIKE '%$like%')";
}

// الترتيب
if ($sort == 'price_asc') {
    $orderBy = "m.price ASC";
} elseif ($sort == 'price_desc') {
    $orderBy = "m.price DESC";
} elseif ($sort == 'name') {
    $orderBy = "m.name_ar ASC";
} elseif ($sort == 'newest') {
    $orderBy = "m.id DESC";
} else {
    $orderBy = "m.sort_order ASC, m.id ASC";
}

// العدد الكلي
$countRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM menu_items m WHERE $where"));
$total = $countRow['total'];

$pager = paginate($total, ITEMS_PER_PAGE, $page);

// الأطباق في الصفحة الحالية
$items = array();
$result = mysqli_query($conn,
    "SELECT m.*, c.name_ar AS category_ar, c.name_en AS category_en
     FROM menu_items m JOIN categories c ON c.id = m.category_id
     WHERE $where
     ORDER BY $orderBy
     LIMIT " . $pager['per'] . " OFFSET " . $pager['offset']);
while ($row = mysqli_fetch_assoc($result)) {
    $items[] = $row;
}

$activeCategory = null;
foreach ($categories as $c) {
    if ($c['id'] == $catId) {
        $activeCategory = $c;
    }
}

include __DIR__ . '/includes/header.php';
?>

<section class="section-tight pt-4">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small text-secondary">
                <li class="breadcrumb-item"><a href="<?= e(url('index.php')) ?>"><?= t('Home', 'الرئيسية') ?></a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= t('Menu', 'المنيو') ?></li>
                <?php if ($activeCategory): ?>
                    <li class="breadcrumb-item active" aria-current="page"><?= e(pick($activeCategory, 'name')) ?></li>
                <?php endif; ?>
            </ol>
        </nav>

        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <h1 class="section-title mb-1"><?= $activeCategory ? e(pick($activeCategory, 'name')) : t('Our menu', 'المنيو بتاعنا') ?></h1>
                <p class="section-sub mb-0">
                    <?= $total ?> <?= t('dishes', 'طبق') ?>
                    <?php if ($q != ''): ?>
                        <?= t('matching', 'مطابقة لكلمة') ?> "<?= e($q) ?>"
                    <?php endif; ?>
                </p>
            </div>

            <form class="d-flex gap-2" method="get" action="<?= e(url('menu.php')) ?>">
                <?php if ($catId): ?><input type="hidden" name="category" value="<?= $catId ?>"><?php endif; ?>
                <div class="input-icon">
                    <i class="bi bi-search"></i>
                    <input class="form-control" type="search" name="q" value="<?= e($q) ?>" placeholder="<?= t('Search dishes...', 'دوّر على طبق...') ?>">
                </div>
                <select class="form-select w-auto" name="sort" onchange="this.form.submit()">
                    <option value="default" <?= $sort == 'default' ? 'selected' : '' ?>><?= t('Sort: recommended', 'ترتيب: المقترح') ?></option>
                    <option value="price_asc" <?= $sort == 'price_asc' ? 'selected' : '' ?>><?= t('Price: low to high', 'السعر: من الأقل') ?></option>
                    <option value="price_desc" <?= $sort == 'price_desc' ? 'selected' : '' ?>><?= t('Price: high to low', 'السعر: من الأعلى') ?></option>
                    <option value="newest" <?= $sort == 'newest' ? 'selected' : '' ?>><?= t('Newest', 'الأحدث') ?></option>
                </select>
                <button class="btn btn-brand" type="submit"><i class="bi bi-search"></i></button>
            </form>
        </div>

        <div class="chip-row mb-4">
            <a class="chip <?= $catId == 0 ? 'active' : '' ?>" href="<?= e(url('menu.php')) ?>">
                <i class="bi bi-grid"></i> <?= t('All', 'الكل') ?>
            </a>
            <?php foreach ($categories as $cat): ?>
                <a class="chip <?= $catId == $cat['id'] ? 'active' : '' ?>"
                   href="<?= e(url('menu.php?category=' . (int)$cat['id'])) ?>">
                    <?= e(pick($cat, 'name')) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <?php if (!$items): ?>
            <div class="empty-state">
                <i class="bi bi-egg-fried d-block mb-3"></i>
                <h3 class="h5"><?= t('No dishes matched that search', 'مفيش أطباق بالبحث ده') ?></h3>
                <p><?= t('Try another word, or browse the full menu.', 'جرب كلمة تانية أو اتفرج على المنيو كله.') ?></p>
                <a class="btn btn-outline-brand" href="<?= e(url('menu.php')) ?>"><?= t('Clear filters', 'امسح الفلاتر') ?></a>
            </div>
        <?php else: ?>
            <div class="row g-3 g-lg-4">
                <?php foreach ($items as $item): ?>
                    <?php include __DIR__ . '/includes/dish-card.php'; ?>
                <?php endforeach; ?>
            </div>

            <?php if ($pager['pages'] > 1): ?>
                <nav class="mt-5" aria-label="Menu pages">
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?= $pager['current'] <= 1 ? 'disabled' : '' ?>">
                            <a class="page-link" href="<?= e(with_query(array('page' => $pager['current'] - 1))) ?>">&laquo;</a>
                        </li>
                        <?php for ($i = 1; $i <= $pager['pages']; $i++): ?>
                            <li class="page-item <?= $i == $pager['current'] ? 'active' : '' ?>">
                                <a class="page-link" href="<?= e(with_query(array('page' => $i))) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?= $pager['current'] >= $pager['pages'] ? 'disabled' : '' ?>">
                            <a class="page-link" href="<?= e(with_query(array('page' => $pager['current'] + 1))) ?>">&raquo;</a>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
