<?php
/**
 * إتمام الطلب: بيانات الدليفري + طريقة الدفع، وبعدها الطلب بيتحفظ في الداتابيز
 * الطلب مربوط باليوزر (orders.user_id) وبعنوانه (orders.address_id)
 */
require_once __DIR__ . '/includes/functions.php';
require_login();
if (setting('restaurant_open', '1') != '1') {
    flash('warning', t('We are closed right now.', 'المطعم مقفول دلوقتي.'));
    redirect('menu.php');
}

$me     = current_user();
$totals = cart_totals();

if (!$totals['lines']) {
    flash('warning', t('Your cart is empty.', 'السلة فاضية.'));
    redirect('menu.php');
}

// عناوين العميل المحفوظة
$addresses = array();
$result = mysqli_query($conn, "SELECT * FROM addresses WHERE user_id = " . (int)$me['id'] . " ORDER BY is_default DESC, id DESC");
while ($row = mysqli_fetch_assoc($result)) {
    $addresses[] = $row;
}

$minOrder = setting_float('min_order', 50);
$errors   = array();

$firstAddress = null;
if (count($addresses) > 0) {
    $firstAddress = $addresses[0];
}

$form = array(
    'address_id'     => post('address_id', $firstAddress ? $firstAddress['id'] : ''),
    'customer_name'  => post('customer_name', $me['name']),
    'phone'          => post('phone', $me['phone']),
    'alt_phone'      => post('alt_phone'),
    'city'           => post('city', $firstAddress ? $firstAddress['city'] : 'cairo'),
    'area'           => post('area', $firstAddress ? $firstAddress['area'] : ''),
    'street'         => post('street', $firstAddress ? $firstAddress['street'] : ''),
    'building'       => post('building', $firstAddress ? $firstAddress['building'] : ''),
    'floor'          => post('floor', $firstAddress ? $firstAddress['floor'] : ''),
    'notes'          => post('notes'),
    'payment_method' => post('payment_method', 'cod'),
    'save_address'   => post('save_address') == '1',
);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $useSaved = ($form['address_id'] != '' && $form['address_id'] != 'new');

    // التحقق من البيانات
    if (!$useSaved) {
        if (strlen($form['customer_name']) < 3) {
            $errors['customer_name'] = t('Please write the full name.', 'اكتب الاسم بالكامل.');
        }
        if (!valid_phone($form['phone'])) {
            $errors['phone'] = t('Write a correct Egyptian mobile number, like 01012345678.', 'اكتب رقم موبايل مصري صح، زي 01012345678.');
        }
        if ($form['area'] == '') {
            $errors['area'] = t('Which area?', 'في أي منطقة؟');
        }
        if ($form['street'] == '') {
            $errors['street'] = t('Street name is required.', 'اسم الشارع مطلوب.');
        }
        if ($form['building'] == '') {
            $errors['building'] = t('Building number is required.', 'رقم العمارة مطلوب.');
        }
    }
    if (!isset(DELIVERY_CITIES[$form['city']])) {
        $errors['city'] = t('Choose a city.', 'اختار المدينة.');
    }
    if ($form['payment_method'] != 'cod' && $form['payment_method'] != 'card') {
        $errors['payment_method'] = t('Choose a payment method.', 'اختار طريقة الدفع.');
    }
    if ($totals['subtotal'] < $minOrder) {
        $errors['cart'] = t('The minimum order is', 'أقل طلب هو') . ' ' . money($minOrder);
    }

    if (!$errors) {

        $addressId = 'NULL';

        if ($useSaved) {
            // بنتأكد إن العنوان بتاع نفس العميل
            $savedId = (int)$form['address_id'];
            $result = mysqli_query($conn, "SELECT * FROM addresses WHERE id = $savedId AND user_id = " . (int)$me['id'] . " LIMIT 1");
            $address = mysqli_fetch_assoc($result);

            if (!$address) {
                $errors['general'] = t('That address is not yours.', 'العنوان ده مش بتاعك.');
            } else {
                $addressId    = (int)$address['id'];
                $customerName = $address['recipient_name'];
                $phone        = $address['phone'];
                $city         = $address['city'];
                $area         = $address['area'];
                $street       = $address['street'];
                $building     = $address['building'];
                $floor        = $address['floor'];
                $notes        = $form['notes'] != '' ? $form['notes'] : $address['notes'];
            }
        } else {
            $customerName = $form['customer_name'];
            $phone        = clean_phone($form['phone']);
            $city         = $form['city'];
            $area         = $form['area'];
            $street       = $form['street'];
            $building     = $form['building'];
            $floor        = $form['floor'];
            $notes        = $form['notes'];

            // حفظ العنوان لو العميل طلب
            if ($form['save_address']) {
                $label = t('Home', 'البيت');
                $sql = "INSERT INTO addresses (user_id, label, recipient_name, phone, city, area, street, building, floor, notes, is_default)
                        VALUES (" . (int)$me['id'] . ", '" . esc($label) . "', '" . esc($customerName) . "', '" . esc($phone) . "',
                        '" . esc($city) . "', '" . esc($area) . "', '" . esc($street) . "', '" . esc($building) . "',
                        '" . esc($floor) . "', '" . esc($notes) . "', 0)";
                if (mysqli_query($conn, $sql)) {
                    $addressId = mysqli_insert_id($conn);
                }
            }
        }

        if (!$errors) {
            // حفظ الطلب
            $orderNo    = new_order_number();
            $altPhone   = $form['alt_phone'] != '' ? "'" . esc(clean_phone($form['alt_phone'])) . "'" : 'NULL';
            $couponCode = $totals['coupon'] ? "'" . esc($totals['coupon']['code']) . "'" : 'NULL';

            $sql = "INSERT INTO orders
                    (order_no, user_id, address_id, customer_name, phone, alt_phone, city, area, street, building, floor,
                     notes, subtotal, delivery_fee, discount, total, coupon_code, payment_method, status)
                    VALUES
                    ('" . esc($orderNo) . "', " . (int)$me['id'] . ", " . $addressId . ",
                     '" . esc($customerName) . "', '" . esc($phone) . "', " . $altPhone . ",
                     '" . esc($city) . "', '" . esc($area) . "', '" . esc($street) . "', '" . esc($building) . "',
                     '" . esc($floor) . "', '" . esc($notes) . "',
                     " . (float)$totals['subtotal'] . ", " . (float)$totals['delivery'] . ", " . (float)$totals['discount'] . ",
                     " . (float)$totals['total'] . ", " . $couponCode . ", '" . esc($form['payment_method']) . "', 'pending')";

            if (!mysqli_query($conn, $sql)) {
                $errors['general'] = mysqli_error($conn);
            } else {
                $orderId = mysqli_insert_id($conn);

                // أطباق الطلب
                foreach ($totals['lines'] as $line) {
                    $sqlLine = "INSERT INTO order_items (order_id, item_id, name_ar, name_en, price, qty, line_total)
                                VALUES (" . $orderId . ", " . (int)$line['id'] . ", '" . esc($line['name_ar']) . "',
                                '" . esc($line['name_en']) . "', " . (float)$line['price'] . ", " . (int)$line['qty'] . ",
                                " . (float)$line['line_total'] . ")";
                    mysqli_query($conn, $sqlLine);
                }

                // سجل الحالة الأولى
                $note = t('Order placed by the customer', 'الطلب اتعمل من العميل');
                mysqli_query($conn, "INSERT INTO order_status_history (order_id, status, note, changed_by)
                                     VALUES ($orderId, 'pending', '" . esc($note) . "', " . (int)$me['id'] . ")");

                // عدد مرات استخدام الكوبون
                if ($totals['coupon']) {
                    $code = esc($totals['coupon']['code']);
                    mysqli_query($conn, "UPDATE coupons SET used_count = used_count + 1 WHERE code = '$code'");
                }

                cart_clear();
                flash('success', t('Your order is in. We will call you to confirm.', 'طلبك وصل. هنكلمك للتأكيد.'));
                redirect('order-success.php?order=' . $orderId);
            }
        }
    }
}

$page_title = t('Checkout', 'إتمام الطلب');
$active     = 'menu';
include __DIR__ . '/includes/header.php';
?>

<section class="section-tight pt-4">
    <div class="container">
        <div class="steps mb-4">
            <span class="step done"><b><i class="bi bi-check"></i></b><?= t('Cart', 'السلة') ?></span>
            <i class="bi bi-chevron-<?= is_ar() ? 'left' : 'right' ?> small text-secondary"></i>
            <span class="step current"><b>2</b><?= t('Delivery', 'الدليفري') ?></span>
            <i class="bi bi-chevron-<?= is_ar() ? 'left' : 'right' ?> small text-secondary"></i>
            <span class="step"><b>3</b><?= t('Done', 'تم') ?></span>
        </div>

        <h1 class="section-title mb-4"><?= t('Delivery details', 'بيانات الدليفري') ?></h1>

        <?php if (!empty($errors['general'])): ?>
            <div class="alert alert-danger"><?= e($errors['general']) ?></div>
        <?php endif; ?>
        <?php if (!empty($errors['cart'])): ?>
            <div class="alert alert-warning"><?= e($errors['cart']) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= e(url('checkout.php')) ?>" novalidate>
            <div class="row g-4">
                <div class="col-lg-7">
                    <?php if ($addresses): ?>
                        <div class="panel mb-4">
                            <div class="panel-head"><h2 class="h6 mb-0"><?= t('Saved addresses', 'العناوين المحفوظة') ?></h2></div>
                            <div class="panel-body">
                                <?php foreach ($addresses as $address): ?>
                                    <label class="d-flex gap-3 align-items-start p-3 rounded-3 border mb-2 <?= $address['id'] == $form['address_id'] ? 'border-2' : '' ?>"
                                           style="cursor:pointer;border-color:var(--line)">
                                        <input class="form-check-input mt-1" type="radio" name="address_id" value="<?= (int)$address['id'] ?>"
                                            <?= $address['id'] == $form['address_id'] ? 'checked' : '' ?>>
                                        <span>
                                            <span class="fw-bold d-block"><?= e($address['label']) ?> - <?= e($address['recipient_name']) ?></span>
                                            <span class="text-secondary small d-block">
                                                <?= e($address['street']) ?>، <?= e($address['area']) ?>،
                                                <?= e(DELIVERY_CITIES[$address['city']]['ar']) ?>
                                                <?= $address['building'] ? ' - ' . t('bldg', 'عمارة') . ' ' . e($address['building']) : '' ?>
                                            </span>
                                            <span class="text-secondary small" dir="ltr"><?= e($address['phone']) ?></span>
                                        </span>
                                    </label>
                                <?php endforeach; ?>
                                <label class="d-flex gap-3 align-items-center p-3 rounded-3 border" style="cursor:pointer;border-color:var(--line)">
                                    <input class="form-check-input" type="radio" name="address_id" value="new"
                                        <?= $form['address_id'] == 'new' ? 'checked' : '' ?>>
                                    <span class="fw-bold"><?= t('Deliver to a new address', 'توصيل لعنوان جديد') ?></span>
                                </label>
                            </div>
                        </div>
                    <?php else: ?>
                        <input type="hidden" name="address_id" value="new">
                    <?php endif; ?>

                    <div class="panel">
                        <div class="panel-head"><h2 class="h6 mb-0"><?= t('New address', 'عنوان جديد') ?></h2></div>
                        <div class="panel-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="customer_name"><?= t('Full name', 'الاسم بالكامل') ?></label>
                                    <input class="form-control <?= isset($errors['customer_name']) ? 'is-invalid' : '' ?>" id="customer_name" name="customer_name" value="<?= e($form['customer_name']) ?>" required>
                                    <?php if (isset($errors['customer_name'])): ?><div class="invalid-feedback"><?= e($errors['customer_name']) ?></div><?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="phone"><?= t('Mobile number', 'رقم الموبايل') ?></label>
                                    <input class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>" id="phone" name="phone" value="<?= e($form['phone']) ?>" dir="ltr" placeholder="01012345678" required>
                                    <?php if (isset($errors['phone'])): ?><div class="invalid-feedback"><?= e($errors['phone']) ?></div><?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="alt_phone"><?= t('Second number (optional)', 'رقم تاني (اختياري)') ?></label>
                                    <input class="form-control" id="alt_phone" name="alt_phone" value="<?= e($form['alt_phone']) ?>" dir="ltr">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="city"><?= t('City', 'المدينة') ?></label>
                                    <select class="form-select <?= isset($errors['city']) ? 'is-invalid' : '' ?>" id="city" name="city">
                                        <?php foreach (DELIVERY_CITIES as $key => $label): ?>
                                            <option value="<?= e($key) ?>" <?= $form['city'] == $key ? 'selected' : '' ?>>
                                                <?= e(is_ar() ? $label['ar'] : $label['en']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?php if (isset($errors['city'])): ?><div class="invalid-feedback"><?= e($errors['city']) ?></div><?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="area"><?= t('Area / district', 'المنطقة') ?></label>
                                    <input class="form-control <?= isset($errors['area']) ? 'is-invalid' : '' ?>" id="area" name="area" value="<?= e($form['area']) ?>" placeholder="<?= t('Maadi, Nasr City...', 'المعادي، مدينة نصر...') ?>" required>
                                    <?php if (isset($errors['area'])): ?><div class="invalid-feedback"><?= e($errors['area']) ?></div><?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="street"><?= t('Street', 'الشارع') ?></label>
                                    <input class="form-control <?= isset($errors['street']) ? 'is-invalid' : '' ?>" id="street" name="street" value="<?= e($form['street']) ?>" required>
                                    <?php if (isset($errors['street'])): ?><div class="invalid-feedback"><?= e($errors['street']) ?></div><?php endif; ?>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="building"><?= t('Building', 'رقم العمارة') ?></label>
                                    <input class="form-control <?= isset($errors['building']) ? 'is-invalid' : '' ?>" id="building" name="building" value="<?= e($form['building']) ?>" required>
                                    <?php if (isset($errors['building'])): ?><div class="invalid-feedback"><?= e($errors['building']) ?></div><?php endif; ?>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="floor"><?= t('Floor / apartment', 'الدور / الشقة') ?></label>
                                    <input class="form-control" id="floor" name="floor" value="<?= e($form['floor']) ?>">
                                </div>
                                <div class="col-md-4 d-flex align-items-end">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="save_address" name="save_address" value="1" <?= $form['save_address'] ? 'checked' : '' ?>>
                                        <label class="form-check-label small" for="save_address"><?= t('Save this address', 'احفظ العنوان') ?></label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="notes"><?= t('Notes for the driver', 'ملاحظات للسواق') ?></label>
                                    <textarea class="form-control" id="notes" name="notes" rows="2" placeholder="<?= t('Ring the bell twice, 3rd floor...', 'دق الجرس مرتين، الدور التالت...') ?>"><?= e($form['notes']) ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="panel mt-4">
                        <div class="panel-head"><h2 class="h6 mb-0"><?= t('Payment method', 'طريقة الدفع') ?></h2></div>
                        <div class="panel-body">
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="d-flex gap-3 align-items-center p-3 rounded-3 border h-100" style="cursor:pointer;border-color:var(--line)">
                                        <input class="form-check-input" type="radio" name="payment_method" value="cod" <?= $form['payment_method'] == 'cod' ? 'checked' : '' ?>>
                                        <span>
                                            <span class="fw-bold d-block"><i class="bi bi-cash-coin me-1"></i><?= t('Cash on delivery', 'كاش عند الاستلام') ?></span>
                                            <span class="small text-secondary"><?= t('Pay the driver when the food arrives.', 'تدفع للسواق لما الأكل يوصل.') ?></span>
                                        </span>
                                    </label>
                                </div>
                                <div class="col-md-6">
                                    <label class="d-flex gap-3 align-items-center p-3 rounded-3 border h-100" style="cursor:pointer;border-color:var(--line)">
                                        <input class="form-check-input" type="radio" name="payment_method" value="card" <?= $form['payment_method'] == 'card' ? 'checked' : '' ?>>
                                        <span>
                                            <span class="fw-bold d-block"><i class="bi bi-credit-card me-1"></i><?= t('Card on delivery', 'فيزا عند الاستلام') ?></span>
                                            <span class="small text-secondary"><?= t('The driver carries a card machine.', 'السواق معاه ماكينة فيزا.') ?></span>
                                        </span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="panel">
                        <div class="panel-head"><h2 class="h6 mb-0"><?= t('Your order', 'طلبك') ?></h2></div>
                        <div class="panel-body">
                            <?php foreach ($totals['lines'] as $line): ?>
                                <div class="d-flex justify-content-between gap-2 py-2 border-bottom" style="border-color:var(--line)!important">
                                    <span class="small"><?= (int)$line['qty'] ?> &times; <?= e(pick($line, 'name')) ?></span>
                                    <span class="small fw-bold"><?= money($line['line_total']) ?></span>
                                </div>
                            <?php endforeach; ?>
                            <div class="summary-row mt-2"><span><?= t('Subtotal', 'الإجمالي الفرعي') ?></span><span><?= money($totals['subtotal']) ?></span></div>
                            <div class="summary-row"><span><?= t('Delivery', 'الدليفري') ?></span><span><?= $totals['delivery'] > 0 ? money($totals['delivery']) : t('Free', 'مجانًا') ?></span></div>
                            <?php if ($totals['discount'] > 0): ?>
                                <div class="summary-row text-success"><span><?= t('Coupon', 'كوبون') ?></span><span>-<?= money($totals['discount']) ?></span></div>
                            <?php endif; ?>
                            <div class="summary-row total"><span><?= t('Total', 'الإجمالي') ?></span><span><?= money($totals['total']) ?></span></div>

                            <button class="btn btn-brand w-100 mt-3 btn-lg" type="submit">
                                <i class="bi bi-check2-circle me-1"></i><?= t('Place order', 'تأكيد الطلب') ?>
                            </button>
                            <a class="btn btn-ghost w-100 mt-2" href="<?= e(url('cart.php')) ?>"><?= t('Back to cart', 'ارجع للسلة') ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
