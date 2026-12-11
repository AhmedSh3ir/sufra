<?php
/**
 * صفحة الطبق: الصورة والوصف والكمية وأطباق مقترحة
 */
require_once __DIR__ . '/includes/functions.php';

$id = (int)get_param('id', '0');

$result = mysqli_query($conn,
    "SELECT m.*, c.name_ar AS category_ar, c.name_en AS category_en, c.id AS cat_id
     FROM menu_items m JOIN categories c ON c.id = m.category_id
     WHERE m.id = $id LIMIT 1");
$item = mysqli_fetch_assoc($result);

if (!$item) {
    $page_title = t('Dish not found', 'الطبق مش موجود');
    include __DIR__ . '/includes/header.php';
    echo '<div class="container section"><div class="empty-state"><i class="bi bi-emoji-frown d-block mb-3"></i>'
        . '<h1 class="h3">' . t('This dish is not on the menu', 'الطبق ده مش في المنيو') . '</h1>'
        . '<a class="btn btn-brand mt-3" href="' . e(url('menu.php')) . '">' . t('Back to menu', 'ارجع للمنيو') . '</a>'
        . '</div></div>';
    include __DIR__ . '/includes/footer.php';
    exit;
}

$page_title = pick($item, 'name');
$active     = 'menu';

$catId = (int)$item['cat_id'];

$relatedItems = array();
$result = mysqli_query($conn,
    "SELECT m.*, c.name_ar AS category_ar, c.name_en AS category_en
     FROM menu_items m JOIN categories c ON c.id = m.category_id
     WHERE m.category_id = $catId AND m.id <> $id AND m.is_available = 1
     ORDER BY RAND() LIMIT 3");
while ($row = mysqli_fetch_assoc($result)) {
    $relatedItems[] = $row;
}

include __DIR__ . '/includes/header.php';
?>

<section class="section-tight pt-4">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small text-secondary">
                <li class="breadcrumb-item"><a href="<?= e(url('index.php')) ?>"><?= t('Home', 'الرئيسية') ?></a></li>
                <li class="breadcrumb-item"><a href="<?= e(url('menu.php')) ?>"><?= t('Menu', 'المنيو') ?></a></li>
                <li class="breadcrumb-item"><a href="<?= e(url('menu.php?category=' . $catId)) ?>"><?= e(pick($item, 'category')) ?></a></li>
            </ol>
        </nav>

        <div class="row g-4 g-lg-5 align-items-start">
            <div class="col-lg-6">
                <img class="img-rounded ratio-4x3" src="<?= e(item_image_url($item['image'])) ?>" alt="<?= e(pick($item, 'name')) ?>">
            </div>
            <div class="col-lg-6">
                <span class="badge-soft mb-2 d-inline-block"><?= e(pick($item, 'category')) ?></span>
                <h1 class="section-title"><?= e(pick($item, 'name')) ?></h1>
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="dish-price fs-3"><?= money($item['price']) ?></span>
                    <?php if (!empty($item['old_price']) && $item['old_price'] > $item['price']): ?>
                        <span class="text-secondary text-decoration-line-through"><?= money($item['old_price']) ?></span>
                    <?php endif; ?>
                    <?php if ($item['is_available'] == 1): ?>
                        <span class="badge text-bg-success"><?= t('Available', 'متاح') ?></span>
                    <?php else: ?>
                        <span class="badge text-bg-secondary"><?= t('Sold out', 'خلص') ?></span>
                    <?php endif; ?>
                </div>
                <p class="text-secondary fs-6"><?= nl2br(e(pick($item, 'description'))) ?></p>

                <div class="d-flex flex-wrap gap-4 my-4 text-secondary small">
                    <?php if (!empty($item['calories'])): ?>
                        <span><i class="bi bi-fire me-1"></i><?= (int)$item['calories'] ?> <?= t('kcal', 'كالوري') ?></span>
                    <?php endif; ?>
                    <?php if (!empty($item['prep_time'])): ?>
                        <span><i class="bi bi-clock me-1"></i><?= (int)$item['prep_time'] ?> <?= t('min', 'دقيقة') ?></span>
                    <?php endif; ?>
                    <span><i class="bi bi-truck me-1"></i><?= t('Delivery 30-45 min', 'التوصيل ٣٠-٤٥ دقيقة') ?></span>
                </div>

                <?php if ($item['is_available'] == 1): ?>
                    <form class="add-to-cart d-flex flex-wrap align-items-center gap-3" method="post" action="<?= e(url('cart.php')) ?>">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="item_id" value="<?= (int)$item['id'] ?>">
                        <div class="qty">
                            <button type="button" data-step="down" aria-label="-"><i class="bi bi-dash"></i></button>
                            <input type="number" name="qty" value="1" min="1" max="20" aria-label="<?= t('Quantity', 'الكمية') ?>">
                            <button type="button" data-step="up" aria-label="+"><i class="bi bi-plus"></i></button>
                        </div>
                        <button class="btn btn-brand btn-lg" type="submit">
                            <i class="bi bi-bag-plus me-1"></i><?= t('Add to cart', 'أضف للسلة') ?>
                        </button>
                        <a class="btn btn-ghost btn-lg" href="<?= e(url('cart.php')) ?>"><?= t('View cart', 'شوف السلة') ?></a>
                    </form>
                <?php else: ?>
                    <div class="alert alert-secondary"><?= t('This dish is sold out today, try something else from the menu.', 'الطبق ده خلص النهاردة، جرب حاجة تانية من المنيو.') ?></div>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($relatedItems): ?>
            <div class="mt-5 pt-4 border-top">
                <h2 class="section-title h3 mb-4"><?= t('Goes well with', 'بيناسب مع') ?></h2>
                <div class="row g-3 g-lg-4">
                    <?php foreach ($relatedItems as $item): ?>
                        <?php include __DIR__ . '/includes/dish-card.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
