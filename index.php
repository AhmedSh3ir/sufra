<?php
/**
 * الصفحة الرئيسية: الهيرو، الأقسام، الأكثر طلبًا، ليه إحنا، حكايتنا، آراء
 */
require_once __DIR__ . '/includes/functions.php';

$page_title = t('Home', 'الرئيسية');
$active     = 'home';

// الأقسام وعدد الأطباق في كل قسم
$categories = array();
$result = mysqli_query($conn,
    "SELECT c.*, (SELECT COUNT(*) FROM menu_items m WHERE m.category_id = c.id AND m.is_available = 1) AS items
     FROM categories c WHERE c.is_active = 1 ORDER BY c.sort_order, c.id");
while ($row = mysqli_fetch_assoc($result)) {
    $categories[] = $row;
}

// الأطباق المميزة
$featured = array();
$result = mysqli_query($conn,
    "SELECT m.*, c.name_ar AS category_ar, c.name_en AS category_en
     FROM menu_items m JOIN categories c ON c.id = m.category_id
     WHERE m.is_available = 1 AND m.is_featured = 1
     ORDER BY m.sort_order, m.id LIMIT 6");
while ($row = mysqli_fetch_assoc($result)) {
    $featured[] = $row;
}

// من المطبخ النهاردة
$newest = array();
$result = mysqli_query($conn,
    "SELECT m.*, c.name_ar AS category_ar, c.name_en AS category_en
     FROM menu_items m JOIN categories c ON c.id = m.category_id
     WHERE m.is_available = 1 AND m.is_featured = 1
     ORDER BY m.sort_order, m.id LIMIT 3");
while ($row = mysqli_fetch_assoc($result)) {
    $newest[] = $row;
}

$countRow   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM menu_items WHERE is_available = 1"));
$itemCount  = $countRow['total'];

include __DIR__ . '/includes/header.php';
?>

<!-- ================= HERO ================= -->
<section class="hero">
    <div class="container hero-inner">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="hero-eyebrow"><i class="bi bi-stars"></i> <?= t('Fresh from the kitchen', 'طازة من المطبخ') ?></span>
                <h1><?= t('Real Egyptian food,', 'أكل مصري أصيل،') ?><br><?= t('delivered hot.', 'بيوصلك سخن.') ?></h1>
                <p class="lead"><?= t('Koshary, grills and slow-cooked classics made from scratch every day. Order online and we bring it to your door.', 'كشري ومشويات وأكل بيت على نار هادية، بيتعمل كل يوم من الأول. اطلب أونلاين وإحنا نوصّله لباب البيت.') ?></p>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a href="<?= e(url('menu.php')) ?>" class="btn btn-brand btn-lg">
                        <i class="bi bi-bag-heart me-1"></i><?= t('Order now', 'اطلب دلوقتي') ?>
                    </a>
                    <a href="<?= e(url('reservations.php')) ?>" class="btn btn-outline-light btn-lg">
                        <i class="bi bi-calendar-check me-1"></i><?= t('Book a table', 'احجز طاولة') ?>
                    </a>
                </div>
                <div class="hero-meta">
                    <span><i class="bi bi-truck me-1"></i><?= t('Delivery in 30-45 min', 'دليفري في ٣٠-٤٥ دقيقة') ?></span>
                    <span><i class="bi bi-star-fill me-1"></i><?= t('4.8 from 1,200+ orders', '٤.٨ من أكثر من ١٢٠٠ طلب') ?></span>
                    <span><i class="bi bi-shield-check me-1"></i><?= t('Cash on delivery', 'الدفع عند الاستلام') ?></span>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="hero-float">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="fw-bold"><?= t('Today from the kitchen', 'من المطبخ النهاردة') ?></span>
                        <span class="badge-soft"><?= t('New', 'جديد') ?></span>
                    </div>
                    <?php foreach ($newest as $n): ?>
                        <a class="dish text-reset" href="<?= e(url('item.php?id=' . (int)$n['id'])) ?>">
                            <img src="<?= e(item_image_url($n['image'])) ?>" alt="<?= e(pick($n, 'name')) ?>">
                            <div class="flex-grow-1">
                                <div class="fw-bold small"><?= e(pick($n, 'name')) ?></div>
                                <div class="small opacity-75"><?= e(pick($n, 'category')) ?></div>
                            </div>
                            <div class="fw-bold" dir="ltr"><?= money($n['price']) ?></div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= CATEGORIES ================= -->
<section class="section">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="eyebrow"><?= t('Browse the menu', 'اتفرج على المنيو') ?></span>
                <h2 class="section-title mb-1"><?= t('What are you craving today?', 'نفسك في إيه النهاردة؟') ?></h2>
                <p class="section-sub mb-0"><?= sprintf(t('%d dishes ready to order right now.', '%d طبق جاهز للطلب دلوقتي.'), $itemCount) ?></p>
            </div>
            <a href="<?= e(url('menu.php')) ?>" class="btn btn-outline-brand"><?= t('Full menu', 'المنيو كامل') ?> <i class="bi bi-arrow-<?= is_ar() ? 'left' : 'right' ?>"></i></a>
        </div>

        <div class="row g-3 g-lg-4">
            <?php foreach ($categories as $cat): ?>
                <div class="col-12 col-md-6 col-lg-4 reveal">
                    <a class="cat-card" href="<?= e(url('menu.php?category=' . (int)$cat['id'])) ?>">
                        <img src="<?= e(item_image_url($cat['image'])) ?>" alt="<?= e(pick($cat, 'name')) ?>" loading="lazy">
                        <span class="cat-label">
                            <span>
                                <?= e(pick($cat, 'name')) ?>
                                <small class="d-block"><?= (int)$cat['items'] ?> <?= t('dishes', 'طبق') ?></small>
                            </span>
                            <i class="bi bi-arrow-<?= is_ar() ? 'left' : 'right' ?> fs-5"></i>
                        </span>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ================= POPULAR ================= -->
<section class="section bg-soft">
    <div class="container">
        <div class="text-center mb-5">
            <span class="eyebrow"><?= t('Guest favourites', 'اللي الناس بتحبه') ?></span>
            <h2 class="section-title"><?= t('Most ordered this week', 'الأكثر طلبًا الأسبوع ده') ?></h2>
            <p class="section-sub mx-auto"><?= t('Picked from our best sellers, cooked to order, never reheated.', 'مختارة من الأكثر مبيعًا، بتتعمل بعد الطلب ومفيش تسخين.') ?></p>
        </div>
        <div class="row g-3 g-lg-4">
            <?php foreach ($featured as $item): ?>
                <?php include __DIR__ . '/includes/dish-card.php'; ?>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="<?= e(url('menu.php')) ?>" class="btn btn-brand"><?= t('See all dishes', 'شوف كل الأطباق') ?></a>
        </div>
    </div>
</section>

<!-- ================= WHY US ================= -->
<section class="section">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4 reveal">
                <div class="value-card">
                    <div class="value-icon"><i class="bi bi-fire"></i></div>
                    <h3 class="h5"><?= t('Cooked to order', 'بيتعمل بعد الطلب') ?></h3>
                    <p class="text-secondary mb-0"><?= t('Nothing sits under a lamp. Your plate starts when your order lands.', 'مفيش أكل واقف. طبقك يبدأ يتعمل أول ما طلبك يوصل.') ?></p>
                </div>
            </div>
            <div class="col-md-4 reveal">
                <div class="value-card">
                    <div class="value-icon"><i class="bi bi-truck"></i></div>
                    <h3 class="h5"><?= t('Fast delivery', 'توصيل سريع') ?></h3>
                    <p class="text-secondary mb-0"><?= t('Hot food at your door in 30-45 minutes, free over 300 EGP.', 'أكل سخن لباب البيت في ٣٠-٤٥ دقيقة، ومجانًا فوق ٣٠٠ جنيه.') ?></p>
                </div>
            </div>
            <div class="col-md-4 reveal">
                <div class="value-card">
                    <div class="value-icon"><i class="bi bi-patch-check"></i></div>
                    <h3 class="h5"><?= t('Honest ingredients', 'مكونات نضيفة') ?></h3>
                    <p class="text-secondary mb-0"><?= t('Fresh meat and vegetables from the market every morning.', 'لحمة وخضار طازة من السوق كل صباح.') ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= STORY ================= -->
<section class="section bg-soft">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal">
                <img class="img-rounded ratio-4x3" src="<?= e(asset('img/about-chef.jpg')) ?>" alt="<?= t('Our chef at work', 'الشيف في المطبخ') ?>">
            </div>
            <div class="col-lg-6">
                <span class="eyebrow"><?= t('Our story', 'حكايتنا') ?></span>
                <h2 class="section-title"><?= t('A family kitchen that grew up', 'مطبخ عيلة كبر شوية بشوية') ?></h2>
                <p class="text-secondary"><?= t('Sufra started in 2014 as a small home kitchen in Maadi with one koshary pot and a lot of patience. Today we still cook the same way: real stock, slow onions, and no shortcuts.', 'سُفرة بدأت سنة ٢٠١٤ كمطبخ بيت صغير في المعادي بحلة كشري وصبر كتير. ولسه بنطبخ بنفس الطريقة: شوربة حقيقية وبصل على نار هادية ومن غير اختصارات.') ?></p>
                <ul class="list-unstyled row row-cols-1 row-cols-sm-2 g-2 mt-3">
                    <li class="col"><i class="bi bi-check-circle-fill text-success me-2"></i><?= t('Fresh daily', 'طازة كل يوم') ?></li>
                    <li class="col"><i class="bi bi-check-circle-fill text-success me-2"></i><?= t('Family recipes', 'وصفات العيلة') ?></li>
                    <li class="col"><i class="bi bi-check-circle-fill text-success me-2"></i><?= t('Halal meat', 'لحوم حلال') ?></li>
                    <li class="col"><i class="bi bi-check-circle-fill text-success me-2"></i><?= t('Eco packaging', 'تغليف صديق للبيئة') ?></li>
                </ul>
                <a href="<?= e(url('about.php')) ?>" class="btn btn-outline-brand mt-3"><?= t('Read more', 'اقرأ أكتر') ?></a>
            </div>
        </div>
    </div>
</section>

<!-- ================= REVIEWS ================= -->
<section class="section">
    <div class="container">
        <div class="text-center mb-5">
            <span class="eyebrow"><?= t('Reviews', 'آراء الناس') ?></span>
            <h2 class="section-title"><?= t('What our guests say', 'الناس بتقول إيه') ?></h2>
        </div>
        <div class="row g-4">
            <?php
            $reviews = array(
                array('name' => t('Nour H.', 'نور ح.'), 'text' => t('The koshary tastes exactly like home, and it arrived still hot.', 'الكشري طعمه زي البيت بالظبط، ووصل سخن.'), 'stars' => 5),
                array('name' => t('Karim M.', 'كريم م.'), 'text' => t('Mixed grill for four, everyone was quiet for ten minutes. That says it all.', 'مشوي مشكل لأربعة، الكل سكت عشر دقايق. ده كلام كفاية.'), 'stars' => 5),
                array('name' => t('Salma A.', 'سلمى أ.'), 'text' => t('Ordering from the site is easier than calling. The order history is a nice touch.', 'الطلب من الموقع أسهل من التليفون. وسجل الطلبات حاجة حلوة.'), 'stars' => 4),
            );
            foreach ($reviews as $r): ?>
                <div class="col-md-4 reveal">
                    <div class="value-card h-100">
                        <div class="stars mb-2"><?= str_repeat('<i class="bi bi-star-fill"></i>', $r['stars']) ?></div>
                        <p class="mb-3">"<?= e($r['text']) ?>"</p>
                        <div class="d-flex align-items-center gap-2">
                            <span class="value-icon mb-0" style="width:36px;height:36px;font-size:.9rem"><i class="bi bi-person"></i></span>
                            <span class="fw-bold small"><?= e($r['name']) ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ================= CTA ================= -->
<section class="section-tight pb-5">
    <div class="container">
        <div class="p-4 p-lg-5 rounded-4 text-white" style="background:linear-gradient(120deg,var(--brand),var(--accent))">
            <div class="row align-items-center g-3">
                <div class="col-lg-8">
                    <h2 class="mb-1"><?= t('Hungry? Your table is one click away.', 'جعان؟ طبقك على بعد كليك.') ?></h2>
                    <p class="mb-0 opacity-75"><?= t('Create an account to save your addresses and reorder in two taps.', 'اعمل حساب تحفظ بيه عناوينك وتعيد الطلب في لمستين.') ?></p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="<?= e(url('menu.php')) ?>" class="btn btn-light btn-lg fw-bold"><?= t('Start an order', 'ابدأ طلب') ?></a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
