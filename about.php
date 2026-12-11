<?php
/** صفحة حكايتنا */
require_once __DIR__ . '/includes/functions.php';
$page_title = t('Our story', 'حكايتنا');
$active     = 'about';

$rowDishes = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM menu_items"));
$rowCats   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM categories"));

include __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="eyebrow"><?= t('Since 2014', 'من سنة ٢٠١٤') ?></span>
                <h1 class="section-title"><?= t('A kitchen that never takes shortcuts', 'مطبخ مبياخدش اختصارات') ?></h1>
                <p class="text-secondary"><?= t('Sufra began with one koshary pot in a Maadi apartment. Twelve years later we still start the onions at 6 in the morning and still refuse to reheat yesterday\'s rice.', 'سُفرة بدأت بحلة كشري واحدة في شقة في المعادي. بعد ١٢ سنة، لسه بنحمّر البصل الساعة ٦ الصبح ولسه مارضناش نسخّن رز إمبارح.') ?></p>
                <p class="text-secondary"><?= t('Our menu is short on purpose: the dishes we can cook properly, every single day.', 'المنيو بتاعنا قصير بشكل مقصود: الأطباق اللي نقدر نعملها صح، كل يوم.') ?></p>
                <div class="row g-3 mt-4">
                    <div class="col-6">
                        <div class="value-card text-center">
                            <div class="stat-value"><?= (int)$rowDishes['total'] ?>+</div>
                            <div class="stat-label"><?= t('dishes on the menu', 'طبق في المنيو') ?></div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="value-card text-center">
                            <div class="stat-value"><?= (int)$rowCats['total'] ?></div>
                            <div class="stat-label"><?= t('categories', 'أقسام') ?></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <img class="img-rounded" src="<?= e(asset('img/about-chef.jpg')) ?>" alt="<?= t('Inside our kitchen', 'جوه مطبخنا') ?>">
            </div>
        </div>
    </div>
</section>

<section class="section bg-soft">
    <div class="container">
        <div class="text-center mb-5">
            <span class="eyebrow"><?= t('How we work', 'بنشتغل إزاي') ?></span>
            <h2 class="section-title"><?= t('Four rules we do not break', 'أربع قواعد مش بنكسرها') ?></h2>
        </div>
        <div class="row g-4">
            <?php
            $rules = array(
                array('icon' => 'bi-sunrise', 'title' => t('Market every morning', 'السوق كل صباح'), 'text' => t('Vegetables and meat are bought fresh daily, never frozen.', 'الخضار واللحمة بيتشروا طازة كل يوم، مفيش فريزر.')),
                array('icon' => 'bi-hourglass-split', 'title' => t('Slow cooking', 'طبخ على نار هادية'), 'text' => t('Stock simmers for six hours. Molokhia is never rushed.', 'الشوربة تتسوى ٦ ساعات، والملوخية مبتتعملش بسرعة.')),
                array('icon' => 'bi-people', 'title' => t('Family recipes', 'وصفات العيلة'), 'text' => t('Every spice mix comes from a family notebook.', 'كل خلطة بهارات من دفتر العيلة.')),
                array('icon' => 'bi-recycle', 'title' => t('Less waste', 'هدر أقل'), 'text' => t('Recyclable packaging and a kitchen that cooks to order.', 'تغليف بيتعاد تدويره ومطبخ بيطبخ بعد الطلب.')),
            );
            foreach ($rules as $rule): ?>
                <div class="col-md-6 col-lg-3 reveal">
                    <div class="value-card h-100">
                        <div class="value-icon"><i class="bi <?= e($rule['icon']) ?>"></i></div>
                        <h3 class="h6"><?= e($rule['title']) ?></h3>
                        <p class="text-secondary small mb-0"><?= e($rule['text']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-3 g-lg-4">
            <?php
            $gallery = array('main-koshary.jpg', 'grill-mixed.jpg', 'main-molokhia.jpg', 'des-konafa.jpg');
            foreach ($gallery as $img): ?>
                <div class="col-6 col-md-4 col-lg-3 reveal">
                    <img class="img-rounded ratio-4x3 w-100" src="<?= e(asset('img/dishes/' . $img)) ?>" alt="">
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
