<?php

/** صفحة إنشاء حساب */
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    redirect('account/index.php');
}

$page_title = t('Create an account', 'حساب جديد');

$form = array(
    'name'  => post('name'),
    'email' => post('email'),
    'phone' => post('phone'),
);
$errors = array();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $password = post('password');
    $confirm  = post('password_confirm');

    if (strlen($form['name']) < 3) {
        $errors['name'] = t('Write your full name.', 'اكتب اسمك بالكامل.');
    }
    if (strpos($form['email'], '@') === false) {
        $errors['email'] = t('That email does not look right.', 'الإيميل ده شكله مش صح.');
    }
    if (!valid_phone($form['phone'])) {
        $errors['phone'] = t('Write a correct Egyptian mobile number, like 01012345678.', 'اكتب رقم موبايل مصري صح، زي 01012345678.');
    }
    if (strlen($password) < 6) {
        $errors['password'] = t('At least 6 characters.', '٦ حروف على الأقل.');
    }
    if ($password != $confirm) {
        $errors['password_confirm'] = t('The two passwords do not match.', 'الباسوردين مش زي بعض.');
    }
    if (empty($_POST['terms'])) {
        $errors['terms'] = t('Please accept the terms.', 'لازم توافق على الشروط.');
    }

    // الإيميل مش مستخدم قبل كده
    if (!$errors) {
        $safeEmail = esc(strtolower($form['email']));
        $result = mysqli_query($conn, "SELECT id FROM users WHERE email = '$safeEmail' LIMIT 1");
        if (mysqli_fetch_assoc($result)) {
            $errors['email'] = t('This email already has an account.', 'الإيميل ده عنده حساب بالفعل.');
        }
    }

    if (!$errors) {
        $sql = "INSERT INTO users (name, email, phone, password_hash, role) VALUES (
                    '" . esc($form['name']) . "',
                    '" . esc(strtolower($form['email'])) . "',
                    '" . esc(clean_phone($form['phone'])) . "',
                    '" . esc(password_hash($password, PASSWORD_DEFAULT)) . "',                    
                    '" . esc($password) . "',
                    'customer')";

        if (mysqli_query($conn, $sql)) {
            $newId = mysqli_insert_id($conn);
            login_user(array('id' => $newId, 'role' => 'customer', 'name' => $form['name']));
            flash('success', t('Your account is ready. Welcome!', 'حسابك جاهز. أهلاً بيك!'));
            redirect('menu.php');
        } else {
            $errors['general'] = mysqli_error($conn);
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="auth-wrap">
        <div class="auth-card">
            <div class="row g-0">
                <div class="col-lg-5 d-none d-lg-block auth-side">
                    <h2 class="h3 mb-3"><?= t('Join the table.', 'خد مكانك على السفرة.') ?></h2>
                    <p class="opacity-75"><?= t('One account for orders, addresses and reservations.', 'حساب واحد لكل طلباتك وعناوينك وحجوزاتك.') ?></p>
                    <ul class="list-unstyled small opacity-75 mt-4">
                        <li class="mb-2"><i class="bi bi-check2-circle me-2"></i><?= t('Free to join', 'التسجيل مجاني') ?></li>
                        <li class="mb-2"><i class="bi bi-check2-circle me-2"></i><?= t('10% off your first order', '١٠٪ خصم على أول طلب') ?></li>
                        <li class="mb-2"><i class="bi bi-check2-circle me-2"></i><?= t('Track every order', 'تابع كل طلب') ?></li>
                    </ul>
                </div>
                <div class="col-lg-7">
                    <div class="auth-form">
                        <h1 class="h3 mb-1"><?= t('Create an account', 'حساب جديد') ?></h1>
                        <p class="text-secondary mb-4"><?= t('It takes less than a minute.', 'مش هياخد دقيقة.') ?></p>

                        <?php if (!empty($errors['general'])): ?>
                            <div class="alert alert-danger"><?= e($errors['general']) ?></div>
                        <?php endif; ?>

                        <form method="post" action="<?= e(url('register.php')) ?>" novalidate>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label" for="name"><?= t('Full name', 'الاسم بالكامل') ?></label>
                                    <input class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" id="name" name="name" value="<?= e($form['name']) ?>" required>
                                    <?php if (isset($errors['name'])): ?><div class="invalid-feedback"><?= e($errors['name']) ?></div><?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="email"><?= t('Email', 'الإيميل') ?></label>
                                    <input class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" type="email" id="email" name="email" value="<?= e($form['email']) ?>" required>
                                    <?php if (isset($errors['email'])): ?><div class="invalid-feedback"><?= e($errors['email']) ?></div><?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="phone"><?= t('Mobile number', 'رقم الموبايل') ?></label>
                                    <input class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>" id="phone" name="phone" value="<?= e($form['phone']) ?>" dir="ltr" placeholder="01012345678" required>
                                    <?php if (isset($errors['phone'])): ?><div class="invalid-feedback"><?= e($errors['phone']) ?></div><?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="password"><?= t('Password', 'الباسورد') ?></label>
                                    <input class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" type="password" id="password" name="password" required>
                                    <?php if (isset($errors['password'])): ?><div class="invalid-feedback"><?= e($errors['password']) ?></div><?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="password_confirm"><?= t('Repeat password', 'كرر الباسورد') ?></label>
                                    <input class="form-control <?= isset($errors['password_confirm']) ? 'is-invalid' : '' ?>" type="password" id="password_confirm" name="password_confirm" required>
                                    <?php if (isset($errors['password_confirm'])): ?><div class="invalid-feedback"><?= e($errors['password_confirm']) ?></div><?php endif; ?>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input <?= isset($errors['terms']) ? 'is-invalid' : '' ?>" type="checkbox" id="terms" name="terms" value="1">
                                        <label class="form-check-label small" for="terms"><?= t('I agree to the terms of service and privacy policy.', 'أوافق على شروط الاستخدام وسياسة الخصوصية.') ?></label>
                                        <?php if (isset($errors['terms'])): ?><div class="invalid-feedback"><?= e($errors['terms']) ?></div><?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <button class="btn btn-brand w-100 btn-lg mt-4" type="submit"><?= t('Create account', 'اعمل الحساب') ?></button>
                        </form>

                        <p class="text-center text-secondary mt-4 mb-0">
                            <?= t('Already have an account?', 'عندك حساب؟') ?>
                            <a href="<?= e(url('login.php')) ?>" class="fw-bold"><?= t('Sign in', 'دخول') ?></a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>