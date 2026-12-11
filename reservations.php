<?php
/** حجز طاولة */
require_once __DIR__ . '/includes/functions.php';

$page_title = t('Book a table', 'احجز طاولة');
$active     = 'reservations';

$form = array(
    'name'   => '',
    'phone'  => '',
    'date'   => date('Y-m-d'),
    'time'   => '20:00',
    'guests' => '2',
    'notes'  => '',
);
$errors = array();
$done = false;

if (is_logged_in()) {
    $me = current_user();
    $form['name']  = $me['name'];
    $form['phone'] = $me['phone'];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $form['name']   = post('name', $form['name']);
    $form['phone']  = post('phone', $form['phone']);
    $form['date']   = post('date', $form['date']);
    $form['time']   = post('time', $form['time']);
    $form['guests'] = post('guests', $form['guests']);
    $form['notes']  = post('notes', $form['notes']);

    if (strlen($form['name']) < 3) {
        $errors['name'] = t('Write your name.', 'اكتب اسمك.');
    }
    if (!valid_phone($form['phone'])) {
        $errors['phone'] = t('Write a correct mobile number.', 'اكتب رقم موبايل صح.');
    }
    if (!$form['date'] || strtotime($form['date']) < strtotime(date('Y-m-d'))) {
        $errors['date'] = t('Pick a date from today onwards.', 'اختار تاريخ من النهاردة ورايح.');
    }
    if (!$form['time']) {
        $errors['time'] = t('Pick a time.', 'اختار الوقت.');
    }
    $guests = (int)$form['guests'];
    if ($guests < 1 || $guests > 20) {
        $errors['guests'] = t('Between 1 and 20 guests.', 'من ١ لـ ٢٠ فرد.');
    }

    if (!$errors) {
        $userId = 'NULL';
        if (is_logged_in()) {
            $userId = (int)current_user()['id'];
        }

        $sql = "INSERT INTO reservations (user_id, name, phone, res_date, res_time, guests, notes) VALUES (
                    $userId,
                    '" . esc($form['name']) . "',
                    '" . esc(clean_phone($form['phone'])) . "',
                    '" . esc($form['date']) . "',
                    '" . esc($form['time']) . "',
                    $guests,
                    '" . esc($form['notes']) . "')";

        if (mysqli_query($conn, $sql)) {
            $done = true;
            $form['notes'] = '';
        } else {
            $errors['general'] = mysqli_error($conn);
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<section class="section-tight pt-5">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-5">
                <span class="eyebrow"><?= t('Reservations', 'الحجوزات') ?></span>
                <h1 class="section-title"><?= t('Save your table', 'احفظ طاولتك') ?></h1>
                <p class="text-secondary"><?= t('Book up to 30 days ahead. We hold tables for 20 minutes after the booking time.', 'تقدر تحجز لحد ٣٠ يوم قدام. بنحفظ الطاولة ٢٠ دقيقة بعد الميعاد.') ?></p>
                <img class="img-rounded ratio-4x3 mt-3 d-none d-lg-block" src="<?= e(asset('img/dishes/grill-mixed.jpg')) ?>" alt="">
            </div>
            <div class="col-lg-7">
                <div class="panel">
                    <div class="panel-body">
                        <?php if ($done): ?>
                            <div class="alert alert-success">
                                <i class="bi bi-check2-circle me-1"></i>
                                <?= t('Table requested. We will call you to confirm.', 'الطلب وصل، هنكلمك لتأكيد الحجز.') ?>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($errors['general'])): ?>
                            <div class="alert alert-danger"><?= e($errors['general']) ?></div>
                        <?php endif; ?>
                        <form method="post" action="<?= e(url('reservations.php')) ?>" novalidate>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="name"><?= t('Name', 'الاسم') ?></label>
                                    <input class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" id="name" name="name" value="<?= e($form['name']) ?>" required>
                                    <?php if (isset($errors['name'])): ?><div class="invalid-feedback"><?= e($errors['name']) ?></div><?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="phone"><?= t('Mobile number', 'رقم الموبايل') ?></label>
                                    <input class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>" id="phone" name="phone" value="<?= e($form['phone']) ?>" dir="ltr" required>
                                    <?php if (isset($errors['phone'])): ?><div class="invalid-feedback"><?= e($errors['phone']) ?></div><?php endif; ?>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="date"><?= t('Date', 'التاريخ') ?></label>
                                    <input class="form-control <?= isset($errors['date']) ? 'is-invalid' : '' ?>" type="date" id="date" name="date" value="<?= e($form['date']) ?>" min="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d', strtotime('+30 days')) ?>" required>
                                    <?php if (isset($errors['date'])): ?><div class="invalid-feedback"><?= e($errors['date']) ?></div><?php endif; ?>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="time"><?= t('Time', 'الوقت') ?></label>
                                    <input class="form-control <?= isset($errors['time']) ? 'is-invalid' : '' ?>" type="time" id="time" name="time" value="<?= e($form['time']) ?>" required>
                                    <?php if (isset($errors['time'])): ?><div class="invalid-feedback"><?= e($errors['time']) ?></div><?php endif; ?>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="guests"><?= t('Guests', 'عدد الأفراد') ?></label>
                                    <input class="form-control <?= isset($errors['guests']) ? 'is-invalid' : '' ?>" type="number" id="guests" name="guests" min="1" max="20" value="<?= e($form['guests']) ?>" required>
                                    <?php if (isset($errors['guests'])): ?><div class="invalid-feedback"><?= e($errors['guests']) ?></div><?php endif; ?>
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="notes"><?= t('Anything we should know?', 'في حاجة نحب نعرفها؟') ?></label>
                                    <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="<?= t('Birthday, high chair, window table...', 'عيد ميلاد، كرسي أطفال، طاولة جنب الشباك...') ?>"><?= e($form['notes']) ?></textarea>
                                </div>
                            </div>
                            <button class="btn btn-brand mt-4" type="submit"><i class="bi bi-calendar-check me-1"></i><?= t('Request a table', 'اطلب الحجز') ?></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
