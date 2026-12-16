<?php

/** صفحة تسجيل الدخول */
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    redirect('account/index.php');
}

$page_title = t('Sign in', 'تسجيل الدخول');
$email  = post('email');
$errors = array();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $password = post('password');

    if ($email == '' || $password == '') {
        $errors['general'] = t('Write your email and password.', 'اكتب الإيميل والباسورد.');
    } else {
        $safeEmail = esc(strtolower($email));
        $result = mysqli_query($conn, "SELECT * FROM users WHERE email = '$safeEmail' LIMIT 1");
        $user = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user['password_hash'])) {
            login_user($user);
            flash('success', t('Welcome back,', 'نورت يا') . ' ' . explode(' ', $user['name'])[0] . '!');

            $after = '';
            if (!empty($_SESSION['after_login'])) {
                $after = $_SESSION['after_login'];
                unset($_SESSION['after_login']);
            }
            if ($after != '') {
                header('Location: ' . $after);
                exit;
            }
            if (is_admin()) {
                redirect('admin/index.php');
            }
            redirect('account/index.php');
        }

        $errors['general'] = t('Wrong email or password.', 'الإيميل أو الباسورد غلط.');
    }
}

include __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="auth-wrap">
        <div class="auth-card">
            <div class="row g-0">
                <div class="col-lg-5 d-none d-lg-block auth-side">
                    <h2 class="h3 mb-3"><?= t('Good food is waiting.', 'الأكل الحلو مستنيك.') ?></h2>
                    <p class="opacity-75"><?= t('Sign in to reorder your favourites, save addresses and follow your delivery.', 'سجل دخول تعيد طلب اللي بتحبه، تحفظ عناوينك وتتابع طلبك.') ?></p>
                    <ul class="list-unstyled small opacity-75 mt-4">
                        <li class="mb-2"><i class="bi bi-check2-circle me-2"></i><?= t('Order history', 'سجل الطلبات') ?></li>
                        <li class="mb-2"><i class="bi bi-check2-circle me-2"></i><?= t('Saved addresses', 'عناوين محفوظة') ?></li>
                        <li class="mb-2"><i class="bi bi-check2-circle me-2"></i><?= t('Faster checkout', 'دفع أسرع') ?></li>
                    </ul>
                </div>
                <div class="col-lg-7">
                    <div class="auth-form">
                        <h1 class="h3 mb-1"><?= t('Sign in', 'تسجيل الدخول') ?></h1>
                        <p class="text-secondary mb-4"><?= t('Welcome back to', 'نورت تاني في') ?> <?= e(is_ar() ? SITE_NAME_AR : SITE_NAME_EN) ?></p>

                        <?php if (!empty($errors['general'])): ?>
                            <div class="alert alert-danger"><?= e($errors['general']) ?></div>
                        <?php endif; ?>

                        <form method="post" action="<?= e(url('login.php')) ?>">
                            <div class="mb-3">
                                <label class="form-label" for="email"><?= t('Email', 'الإيميل') ?></label>
                                <div class="input-icon">
                                    <i class="bi bi-envelope"></i>
                                    <input class="form-control" type="email" id="email" name="email" value="<?= e($email) ?>" required autofocus>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="password"><?= t('Password', 'الباسورد') ?></label>
                                <div class="input-icon">
                                    <i class="bi bi-lock"></i>
                                    <input class="form-control" type="password" id="password" name="password" required>
                                </div>
                            </div>
                            <button class="btn btn-brand w-100 btn-lg" type="submit"><?= t('Sign in', 'دخول') ?></button>
                        </form>

                        <p class="text-center text-secondary mt-4 mb-2">
                            <?= t('New here?', 'أول مرة معانا؟') ?>
                            <a href="<?= e(url('register.php')) ?>" class="fw-bold"><?= t('Create an account', 'اعمل حساب') ?></a>
                        </p>

                        <div class="alert alert-secondary small mt-4 mb-0">
                            <b><?= t('Demo accounts', 'حسابات للتجربة') ?></b><br>
                            <?= t('Admin', 'أدمن') ?>: <code>admin@sufra.com</code> / <code>Admin@123</code><br>
                            <?= t('Customer', 'عميل') ?>: <code>user@sufra.com</code> / <code>User@123</code>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>