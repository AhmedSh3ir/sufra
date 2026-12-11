<?php
/**
 * سلة المشتريات
 * بتستقبل إضافة / تعديل كمية / حذف / تفريغ / كوبون، وبعدها بتعرض السلة
 */
require_once __DIR__ . '/includes/functions.php';

$isAjax = false;
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] == 'fetch') {
    $isAjax = true;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $action = post('action');
    $itemId = (int)post('item_id', '0');

    // ---------- إضافة طبق ----------
    if ($action == 'add') {
        $result = mysqli_query($conn, "SELECT id, name_ar, name_en, is_available FROM menu_items WHERE id = $itemId LIMIT 1");
        $row = mysqli_fetch_assoc($result);

        if (!$row || $row['is_available'] != 1) {
            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(array('ok' => false, 'message' => t('This dish is not available right now.', 'الطبق ده مش متاح دلوقتي.')));
                exit;
            }
            flash('danger', t('This dish is not available right now.', 'الطبق ده مش متاح دلوقتي.'));
            redirect('menu.php');
        }

        cart_add($itemId, (int)post('qty', '1'));

        if ($isAjax) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(array(
                'ok'      => true,
                'count'   => cart_count(),
                'message' => t('Added to your cart', 'اتضاف للسلة') . ' - ' . pick($row, 'name'),
            ));
            exit;
        }
        flash('success', t('Added to your cart.', 'اتضاف للسلة.'));
        redirect('cart.php');
    }

    // ---------- تعديل الكميات ----------
    if ($action == 'update') {
        if (isset($_POST['qty']) && is_array($_POST['qty'])) {
            foreach ($_POST['qty'] as $id => $qty) {
                cart_set((int)$id, (int)$qty);
            }
        }
        flash('success', t('Cart updated.', 'السلة اتحدثت.'));
        redirect('cart.php');
    }

    // ---------- حذف طبق ----------
    if ($action == 'remove') {
        cart_remove($itemId);
        flash('success', t('Item removed.', 'الطبق اتشال.'));
        redirect('cart.php');
    }

    // ---------- تفريغ السلة ----------
    if ($action == 'clear') {
        cart_clear();
        flash('success', t('Cart is empty now.', 'السلة فضيت.'));
        redirect('cart.php');
    }

    // ---------- كوبون الخصم ----------
    if ($action == 'coupon') {
        $code = strtoupper(post('code'));

        if ($code == '') {
            unset($_SESSION['coupon']);
            redirect('cart.php');
        }

        $safeCode = esc($code);
        $result = mysqli_query($conn, "SELECT * FROM coupons WHERE code = '$safeCode' AND is_active = 1 LIMIT 1");
        $coupon = mysqli_fetch_assoc($result);
        $totals = cart_totals();

        if (!$coupon) {
            flash('danger', t('That coupon code is not valid.', 'الكود ده مش صحيح.'));
        } elseif ($coupon['expires_at'] && strtotime($coupon['expires_at']) < time()) {
            flash('danger', t('This coupon has expired.', 'الكود ده انتهت صلاحيته.'));
        } elseif ($coupon['usage_limit'] !== null && $coupon['used_count'] >= $coupon['usage_limit']) {
            flash('danger', t('This coupon has been used up.', 'الكود ده خلص عدد مراته.'));
        } elseif ($totals['subtotal'] < $coupon['min_total']) {
            flash('warning', t('This coupon needs a bigger order.', 'الكود ده محتاج طلب أكبر.') . ' ' . money($coupon['min_total']));
        } else {
            $_SESSION['coupon'] = array(
                'code'  => $coupon['code'],
                'type'  => $coupon['type'],
                'value' => $coupon['value'],
            );
            flash('success', t('Coupon applied.', 'الكود اتفعل.') . ' ' . $coupon['code']);
        }
        redirect('cart.php');
    }
}

$totals     = cart_totals();
$page_title = t('Your cart', 'السلة');
$active     = 'menu';

include __DIR__ . '/includes/header.php';
?>

<section class="section-tight pt-4">
    <div class="container">
        <div class="steps mb-4">
            <span class="step current"><b>1</b><?= t('Cart', 'السلة') ?></span>
            <i class="bi bi-chevron-<?= is_ar() ? 'left' : 'right' ?> small text-secondary"></i>
            <span class="step"><b>2</b><?= t('Delivery', 'الدليفري') ?></span>
            <i class="bi bi-chevron-<?= is_ar() ? 'left' : 'right' ?> small text-secondary"></i>
            <span class="step"><b>3</b><?= t('Done', 'تم') ?></span>
        </div>

        <h1 class="section-title mb-4"><?= t('Your cart', 'السلة') ?>
            <span class="text-secondary fs-6 fw-normal">(<?= cart_count() ?> <?= t('items', 'طبق') ?>)</span>
        </h1>

        <?php if (!$totals['lines']): ?>
            <div class="panel">
                <div class="empty-state">
                    <i class="bi bi-bag d-block mb-3"></i>
                    <h2 class="h5"><?= t('Your cart is empty', 'السلة فاضية') ?></h2>
                    <p><?= t('Add something tasty from the menu first.', 'ضيف حاجة حلوة من المنيو الأول.') ?></p>
                    <a class="btn btn-brand" href="<?= e(url('menu.php')) ?>"><?= t('Browse the menu', 'اتفرج على المنيو') ?></a>
                </div>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="panel">
                        <div class="panel-body">
                            <form method="post" action="<?= e(url('cart.php')) ?>" data-autosubmit>
                                <input type="hidden" name="action" value="update">
                                <?php foreach ($totals['lines'] as $line): ?>
                                    <div class="cart-line">
                                        <img src="<?= e(item_image_url($line['image'])) ?>" alt="<?= e(pick($line, 'name')) ?>">
                                        <div>
                                            <a class="fw-bold text-reset d-block" href="<?= e(url('item.php?id=' . (int)$line['id'])) ?>"><?= e(pick($line, 'name')) ?></a>
                                            <div class="text-secondary small mb-2"><?= money($line['price']) ?> &times; <?= (int)$line['qty'] ?></div>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="qty">
                                                    <button type="button" data-step="down" aria-label="-"><i class="bi bi-dash"></i></button>
                                                    <input type="number" name="qty[<?= (int)$line['id'] ?>]" value="<?= (int)$line['qty'] ?>" min="0" max="20">
                                                    <button type="button" data-step="up" aria-label="+"><i class="bi bi-plus"></i></button>
                                                </div>
                                                <button class="btn btn-sm btn-ghost" type="submit"><?= t('Update', 'تحديث') ?></button>
                                            </div>
                                        </div>
                                        <div class="text-end line-total">
                                            <div class="fw-bold"><?= money($line['line_total']) ?></div>
                                            <button class="btn btn-sm btn-link text-danger p-0 mt-1" type="submit"
                                                    form="remove-<?= (int)$line['id'] ?>"><?= t('Remove', 'شيل') ?></button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </form>
                            <?php foreach ($totals['lines'] as $line): ?>
                                <form id="remove-<?= (int)$line['id'] ?>" method="post" action="<?= e(url('cart.php')) ?>" class="d-none">
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="item_id" value="<?= (int)$line['id'] ?>">
                                </form>
                            <?php endforeach; ?>

                            <div class="d-flex justify-content-between mt-3">
                                <a class="btn btn-ghost btn-sm" href="<?= e(url('menu.php')) ?>"><i class="bi bi-plus-lg me-1"></i><?= t('Add more dishes', 'ضيف أطباق تانية') ?></a>
                                <form method="post" action="<?= e(url('cart.php')) ?>">
                                    <input type="hidden" name="action" value="clear">
                                    <button class="btn btn-ghost btn-sm text-danger" type="submit"><?= t('Empty cart', 'فضّي السلة') ?></button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="panel mb-3">
                        <div class="panel-head"><h2 class="h6 mb-0"><?= t('Order summary', 'ملخص الطلب') ?></h2></div>
                        <div class="panel-body">
                            <div class="summary-row"><span><?= t('Subtotal', 'الإجمالي الفرعي') ?></span><span><?= money($totals['subtotal']) ?></span></div>
                            <div class="summary-row">
                                <span><?= t('Delivery', 'الدليفري') ?></span>
                                <span><?= $totals['delivery'] > 0 ? money($totals['delivery']) : t('Free', 'مجانًا') ?></span>
                            </div>
                            <?php if ($totals['discount'] > 0): ?>
                                <div class="summary-row text-success">
                                    <span><?= t('Coupon', 'كوبون') ?> (<?= e($totals['coupon']['code']) ?>)</span>
                                    <span>-<?= money($totals['discount']) ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="summary-row total"><span><?= t('Total', 'الإجمالي') ?></span><span><?= money($totals['total']) ?></span></div>

                            <?php if ($totals['free_over'] > 0 && $totals['subtotal'] < $totals['free_over']): ?>
                                <div class="alert alert-warning small mt-3 mb-0">
                                    <?= t('Add', 'ضيف') ?> <?= money($totals['free_over'] - $totals['subtotal']) ?>
                                    <?= t('more for free delivery.', 'كمان وتاخد دليفري مجاني.') ?>
                                </div>
                            <?php endif; ?>

                            <a class="btn btn-brand w-100 mt-3" href="<?= e(url('checkout.php')) ?>">
                                <?= t('Continue to delivery', 'كمل للدليفري') ?> <i class="bi bi-arrow-<?= is_ar() ? 'left' : 'right' ?>"></i>
                            </a>
                        </div>
                    </div>

                    <div class="panel">
                        <div class="panel-body">
                            <h2 class="h6"><?= t('Have a coupon?', 'عندك كوبون؟') ?></h2>
                            <form method="post" action="<?= e(url('cart.php')) ?>" class="d-flex gap-2">
                                <input type="hidden" name="action" value="coupon">
                                <input class="form-control" name="code" value="<?= $totals['coupon'] ? e($totals['coupon']['code']) : '' ?>" placeholder="SUFRA10">
                                <button class="btn btn-outline-brand" type="submit"><?= t('Apply', 'تفعيل') ?></button>
                            </form>
                            <p class="small text-secondary mb-0 mt-2"><?= t('Try SUFRA10 for 10% off your first order.', 'جرب SUFRA10 وتاخد ١٠٪ خصم على أول طلب.') ?></p>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
