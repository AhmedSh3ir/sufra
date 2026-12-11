<?php
/** Page footer + scripts */
?>
</main>

<footer class="sufra-footer mt-5">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <img src="<?= e(asset('img/logo.svg')) ?>" alt="" width="42" height="42">
                    <span class="fs-4 fw-bold"><?= e(is_ar() ? SITE_NAME_AR : SITE_NAME_EN) ?></span>
                </div>
                <p class="text-secondary mb-3"><?= t('Slow-cooked Egyptian classics, made fresh every day and delivered hot to your door.', 'أكل مصري بيتطبخ على مهله، طازة كل يوم وبيوصلك سخن لحد باب البيت.') ?></p>
                <div class="d-flex gap-2">
                    <a class="social-btn" href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a class="social-btn" href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a class="social-btn" href="#" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
                    <a class="social-btn" href="#" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>

            <div class="col-6 col-lg-2">
                <h6 class="footer-title"><?= t('Explore', 'اتفرج') ?></h6>
                <ul class="list-unstyled footer-links">
                    <li><a href="<?= e(url('menu.php')) ?>"><?= t('Menu', 'المنيو') ?></a></li>
                    <li><a href="<?= e(url('about.php')) ?>"><?= t('Our story', 'حكايتنا') ?></a></li>
                    <li><a href="<?= e(url('reservations.php')) ?>"><?= t('Book a table', 'احجز طاولة') ?></a></li>
                    <li><a href="<?= e(url('contact.php')) ?>"><?= t('Contact', 'اتصل بنا') ?></a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-3">
                <h6 class="footer-title"><?= t('Opening hours', 'مواعيد العمل') ?></h6>
                <ul class="list-unstyled footer-links">
                    <li class="d-flex justify-content-between"><span><?= t('Sat - Thu', 'السبت - الخميس') ?></span><span>11:00 - 01:00</span></li>
                    <li class="d-flex justify-content-between"><span><?= t('Friday', 'الجمعة') ?></span><span>13:00 - 02:00</span></li>
                    <li class="mt-2 text-secondary small"><?= t('Delivery until midnight', 'الدليفري لحد ١٢ بالليل') ?></li>
                </ul>
            </div>

            <div class="col-lg-3">
                <h6 class="footer-title"><?= t('Find us', 'مكاننا') ?></h6>
                <ul class="list-unstyled footer-links">
                    <li><i class="bi bi-geo-alt me-2"></i><?= e(is_ar() ? ADDRESS_AR : ADDRESS_EN) ?></li>
                    <li><i class="bi bi-telephone me-2"></i><span dir="ltr"><?= e(is_ar() ? PHONE_AR : PHONE_EN) ?></span></li>
                    <li><i class="bi bi-envelope me-2"></i><?= e(EMAIL) ?></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 py-3">
            <span class="small text-secondary">&copy; <?= date('Y') ?> <?= e(is_ar() ? SITE_NAME_AR : SITE_NAME_EN) ?>. <?= t('All rights reserved.', 'كل الحقوق محفوظة.') ?></span>
            <span class="small text-secondary"><?= t('Built with PHP, MySQL and Bootstrap', 'اتعمل بـ PHP و MySQL و Bootstrap') ?></span>
        </div>
    </div>
</footer>

<button class="btn btn-brand to-top" id="toTop" aria-label="<?= t('Back to top', 'لفوق') ?>"><i class="bi bi-arrow-up"></i></button>

<script src="<?= e(asset('vendor/bootstrap/js/bootstrap.bundle.min.js')) ?>"></script>
<script src="<?= e(asset('js/main.js')) ?>"></script>
</body>
</html>
