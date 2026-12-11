<?php
/**
 * كارت الطبق. محتاج $item (صف من menu_items مع بيانات القسم).
 */
$available = ($item['is_available'] == 1);
?>
<div class="col-12 col-sm-6 col-lg-4">
    <article class="dish-card <?= $available ? '' : 'out-of-stock' ?>">
        <div class="dish-media">
            <a href="<?= e(url('item.php?id=' . (int)$item['id'])) ?>">
                <img src="<?= e(item_image_url($item['image'])) ?>" alt="<?= e(pick($item, 'name')) ?>" loading="lazy">
            </a>
            <?php if ($item['is_featured'] == 1): ?>
                <span class="dish-badge hot"><i class="bi bi-fire"></i> <?= t('Popular', 'الأكثر طلبًا') ?></span>
            <?php endif; ?>
            <?php if (!$available): ?>
                <span class="dish-badge"><?= t('Sold out', 'خلص') ?></span>
            <?php endif; ?>
        </div>
        <div class="dish-body">
            <h3 class="dish-name">
                <a class="text-reset" href="<?= e(url('item.php?id=' . (int)$item['id'])) ?>"><?= e(pick($item, 'name')) ?></a>
            </h3>
            <p class="dish-desc"><?= e(pick($item, 'description')) ?></p>
            <div class="dish-foot">
                <div class="dish-price"><?= money($item['price']) ?></div>
                <form class="add-to-cart" method="post" action="<?= e(url('cart.php')) ?>">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="item_id" value="<?= (int)$item['id'] ?>">
                    <button class="add-btn" type="submit" <?= $available ? '' : 'disabled' ?>
                            aria-label="<?= t('Add to cart', 'أضف للسلة') ?>">
                        <i class="bi bi-plus-lg"></i>
                    </button>
                </form>
            </div>
        </div>
    </article>
</div>
