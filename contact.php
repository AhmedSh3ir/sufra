<?php
/** صفحة اتصل بنا: الرسالة بتتحفظ في الداتابيز وتظهر للأدمن */
require_once __DIR__ . '/includes/functions.php';

$page_title = t('Contact us', 'اتصل بنا');
$active     = 'contact';

$form = array('name' => '', 'email' => '', 'phone' => '', 'subject' => '', 'body' => '');
$errors = array();
$sent = false;

if (is_logged_in()) {
    $me = current_user();
    $form['name']  = $me['name'];
    $form['email'] = $me['email'];
    $form['phone'] = $me['phone'];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $form['name']    = post('name');
    $form['email']   = post('email');
    $form['phone']   = post('phone');
    $form['subject'] = post('subject');
    $form['body']    = post('body');

    if (strlen($form['name']) < 3) {
        $errors['name'] = t('Write your name.', 'اكتب اسمك.');
    }
    if (strpos($form['email'], '@') === false) {
        $errors['email'] = t('Write a correct email.', 'اكتب إيميل صح.');
    }
    if (strlen($form['subject']) < 3) {
        $errors['subject'] = t('What is it about?', 'الموضوع إيه؟');
    }
    if (strlen($form['body']) < 10) {
        $errors['body'] = t('Tell us a bit more.', 'اكتب تفاصيل أكتر.');
    }

    if (!$errors) {
        $sql = "INSERT INTO messages (name, email, phone, subject, body) VALUES (
                    '" . esc($form['name']) . "',
                    '" . esc($form['email']) . "',
                    '" . esc($form['phone']) . "',
                    '" . esc($form['subject']) . "',
                    '" . esc($form['body']) . "')";

        if (mysqli_query($conn, $sql)) {
            $sent = true;
            $form = array('name' => '', 'email' => '', 'phone' => '', 'subject' => '', 'body' => '');
        } else {
            $errors['general'] = mysqli_error($conn);
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<section class="section-tight pt-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="eyebrow"><?= t('Talk to us', 'كلمنا') ?></span>
            <h1 class="section-title"><?= t('Questions, big orders, feedback', 'أسئلة، طلبات كبيرة، أو ملاحظات') ?></h1>
            <p class="section-sub mx-auto"><?= t('We answer every message, usually within a few hours.', 'بنجاوب على كل رسالة، عادةً في خلال ساعات.') ?></p>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="panel">
                    <div class="panel-body">
                        <?php if ($sent): ?>
                            <div class="alert alert-success">
                                <i class="bi bi-check2-circle me-1"></i>
                                <?= t('Thanks, your message is saved. We will get back to you soon.', 'شكرًا، رسالتك محفوظة وهنرد عليك قريب.') ?>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($errors['general'])): ?>
                            <div class="alert alert-danger"><?= e($errors['general']) ?></div>
                        <?php endif; ?>
                        <form method="post" action="<?= e(url('contact.php')) ?>" novalidate>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="name"><?= t('Name', 'الاسم') ?></label>
                                    <input class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" id="name" name="name" value="<?= e($form['name']) ?>" required>
                                    <?php if (isset($errors['name'])): ?><div class="invalid-feedback"><?= e($errors['name']) ?></div><?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="email"><?= t('Email', 'الإيميل') ?></label>
                                    <input class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" type="email" id="email" name="email" value="<?= e($form['email']) ?>" required>
                                    <?php if (isset($errors['email'])): ?><div class="invalid-feedback"><?= e($errors['email']) ?></div><?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="phone"><?= t('Mobile (optional)', 'الموبايل (اختياري)') ?></label>
                                    <input class="form-control" id="phone" name="phone" value="<?= e($form['phone']) ?>" dir="ltr">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="subject"><?= t('Subject', 'الموضوع') ?></label>
                                    <input class="form-control <?= isset($errors['subject']) ? 'is-invalid' : '' ?>" id="subject" name="subject" value="<?= e($form['subject']) ?>" required>
                                    <?php if (isset($errors['subject'])): ?><div class="invalid-feedback"><?= e($errors['subject']) ?></div><?php endif; ?>
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="body"><?= t('Message', 'الرسالة') ?></label>
                                    <textarea class="form-control <?= isset($errors['body']) ? 'is-invalid' : '' ?>" id="body" name="body" rows="5" required><?= e($form['body']) ?></textarea>
                                    <?php if (isset($errors['body'])): ?><div class="invalid-feedback"><?= e($errors['body']) ?></div><?php endif; ?>
                                </div>
                            </div>
                            <button class="btn btn-brand mt-4" type="submit"><i class="bi bi-send me-1"></i><?= t('Send message', 'ابعت الرسالة') ?></button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="panel mb-3">
                    <div class="panel-body">
                        <h2 class="h6 mb-3"><?= t('Reach us directly', 'تواصل معانا مباشرة') ?></h2>
                        <ul class="list-unstyled mb-0">
                            <li class="d-flex gap-3 mb-3">
                                <span class="value-icon mb-0" style="width:40px;height:40px;font-size:1rem"><i class="bi bi-geo-alt"></i></span>
                                <span><span class="fw-bold d-block"><?= t('Address', 'العنوان') ?></span><?= e(is_ar() ? ADDRESS_AR : ADDRESS_EN) ?></span>
                            </li>
                            <li class="d-flex gap-3 mb-3">
                                <span class="value-icon mb-0" style="width:40px;height:40px;font-size:1rem"><i class="bi bi-telephone"></i></span>
                                <span><span class="fw-bold d-block"><?= t('Phone', 'التليفون') ?></span><span dir="ltr"><?= e(is_ar() ? PHONE_AR : PHONE_EN) ?></span></span>
                            </li>
                            <li class="d-flex gap-3">
                                <span class="value-icon mb-0" style="width:40px;height:40px;font-size:1rem"><i class="bi bi-envelope"></i></span>
                                <span><span class="fw-bold d-block"><?= t('Email', 'الإيميل') ?></span><?= e(EMAIL) ?></span>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="panel">
                    <div class="panel-body">
                        <h2 class="h6 mb-3"><?= t('Opening hours', 'مواعيد العمل') ?></h2>
                        <div class="d-flex justify-content-between border-bottom py-2" style="border-color:var(--line)!important">
                            <span><?= t('Saturday - Thursday', 'السبت - الخميس') ?></span><span class="fw-bold">11:00 - 01:00</span>
                        </div>
                        <div class="d-flex justify-content-between py-2">
                            <span><?= t('Friday', 'الجمعة') ?></span><span class="fw-bold">13:00 - 02:00</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
