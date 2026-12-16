سُفرة — Sufra Restaurant
مشروع ويب كامل لمطعم، معمول بـ PHP 8 + MySQL (mysqli) + Bootstrap 5 على XAMPP.
الموقع عربي/إنجليزي، فيه وضع ليلي، سلة مشتريات، دليفري، حسابات عملاء، ولوحة تحكم كاملة للمطعم.
A complete restaurant website built with PHP 8 + MySQL (mysqli) + Bootstrap 5, ready to run on XAMPP.
Bilingual (Arabic / English), light and dark mode, cart, delivery orders, customer accounts and a full admin panel.
---
1) المتطلبات — Requirements
XAMPP (Apache + MySQL + PHP 8.0 أو أحدث)
متصفح حديث
مفيش أي مكتبات خارجية محتاجة تنزيل: Bootstrap والأيقونات موجودة جوه `assets/vendor`
---
2) التشغيل — Installation
انسخ المشروع جوه مجلد الويب:
`C:\xampp\htdocs\sufra` — الكود بيتعرف على المسار لوحده، فأي اسم فولدر شغال.
شغّل Apache و MySQL من لوحة XAMPP.
اعمل قاعدة البيانات: افتح http://localhost/phpmyadmin
تبويب Import → اختار `sql/schema.sql` → Go.
كرر نفس الخطوة مع `sql/seed.sql` (بيانات جاهزة: 6 أقسام و31 طبق).
بيانات الاتصال في `config/connect.php`:
```php
   $host = "localhost";
   $user = "root";
   $pass = "";
   $db   = "sufra_db";
   ```
دي القيم الافتراضية لـ XAMPP. لو عندك باسورد لـ root حطه في `$pass`.
افتح http://localhost/sufra/
---
3) حسابات الدخول — Demo accounts
النوع	الإيميل	الباسورد
أدمن (لوحة التحكم)	`admin@sufra.com`	`Admin@123`
عميل (تجربة الطلب)	`user@sufra.com`	`User@123`
بعد تسجيل دخول الأدمن: من القائمة اللي فوق → لوحة التحكم (أو `/admin/index.php`).
أي حد يقدر يعمل حساب جديد من صفحة التسجيل.
---
4) اللي موجود في المشروع — What is included
للعميل
صفحة رئيسية: هيرو، الأقسام، الأكثر طلبًا، آراء العملاء
المنيو كامل: فلترة بالقسم، بحث بالاسم، ترتيب بالسعر، صفحات (9 أطباق في الصفحة)
صفحة تفاصيل كل طبق + أطباق مقترحة من نفس القسم
سلة مشتريات: إضافة، تعديل كمية، حذف طبق، تفريغ السلة، وكوبون خصم
الدليفري: الاسم، الموبايل، رقم تاني، المدينة، المنطقة، الشارع، رقم العمارة، الدور، ملاحظات للسواق
الدفع: كاش عند الاستلام أو فيزا عند الاستلام
حساب جديد / تسجيل دخول / خروج
حسابي: بياناتي، تغيير الباسورد، طلباتي وتفاصيل كل طلب ومساره، دفتر العناوين (إضافة/تعديل/حذف/عنوان أساسي)
حجز طاولة، صفحة "حكايتنا"، صفحة تواصل (الرسائل بتتخزن في الداتابيز)
للأدمن (`/admin/`)
لوحة إحصائيات: إيراد اليوم، عدد الطلبات، العملاء، آخر 7 أيام، الأكثر مبيعًا
الطلبات: فلترة بالحالة، تفاصيل الطلب، تغيير الحالة (قيد المراجعة → تم التأكيد → في المطبخ → في الطريق → تم التسليم / ملغي) مع سجل لكل تغيير
الأطباق: إضافة/تعديل/حذف، رفع صورة، السعر والسعر قبل الخصم، الكالوري، وقت التحضير، متاح/خلص، مميز/عادي
الأقسام: إضافة/تعديل/حذف
الحجوزات: تأكيد / إلغاء / تم / حذف
الرسائل: عرض وحذف
الكوبونات: نسبة أو مبلغ ثابت، حد أدنى للطلب، عدد استخدامات، تاريخ انتهاء
العملاء: تغيير الصلاحية (أدمن/عميل) أو حذف
الإعدادات: سعر الدليفري، حد الدليفري المجاني، أقل مبلغ للطلب، فتح/قفل المطعم
تقني
PHP إجرائي مع mysqli (`mysqli_query` / `mysqli_fetch_assoc`) زي المحاضرة
عربي/إنجليزي: زر اللغة، `dir="rtl"` و`bootstrap.rtl.min.css` تلقائيًا
وضع ليلي/نهاري: `data-bs-theme` + `localStorage` (بيفضل محفوظ)
إضافة للسلة بـ AJAX من غير ما الصفحة تعمل reload
تصميم Responsive بالكامل (Bootstrap grid)
---
5) الصور — Images
كل صور الأطباق (32 صورة) + صورة الهيرو + صورة الشيف موجودة جوه المشروع، مفيش لينكات ناقصة.
صور الأطباق: `assets/img/dishes/<اسم-الطبق>.jpg`
صورة الهيرو: `assets/img/hero.jpg`
صورة الشيف: `assets/img/about-chef.jpg`
اللوجو: `assets/img/logo.svg`
لو عايز تغيّر صورة أي طبق:
الأسهل: من لوحة التحكم → الأطباق → تعديل → اختار صورة جديدة (بتتحفظ في `uploads/`).
أو حط الصورة في `assets/img/dishes/` وسمّيها بنفس الاسم الموجود في عمود `menu_items.image`.
الصور اللي بترفع من لوحة التحكم بتتخزن في `uploads/` وبيسجل في الداتابيز اسم الملف بس.
الحجم الأقصى 3 ميجا، والأنواع المسموحة: JPG / PNG / WEBP / GIF.
---
6) شكل المشروع — Folder structure
```
sufra/
├── index.php            الصفحة الرئيسية
├── menu.php             المنيو + بحث وفلترة
├── item.php             تفاصيل طبق
├── cart.php             السلة (إضافة/تعديل/حذف/كوبون)
├── checkout.php         بيانات الدليفري + إنشاء الطلب
├── order-success.php    تأكيد الطلب
├── login.php / register.php / logout.php
├── about.php / contact.php / reservations.php
├── account/             index.php, orders.php, order.php, addresses.php
├── admin/               index, orders, order, items, item-form, categories,
│                        users, coupons, reservations, messages, settings
│   └── includes/        admin-header.php, admin-footer.php
├── includes/            functions.php, header.php, footer.php, dish-card.php
├── config/              config.php (إعدادات الموقع) + connect.php (اتصال mysqli)
├── assets/
│   ├── css/style.css    التصميم + الوضع الليلي
│   ├── js/main.js       الوضع الليلي، الكمية، إضافة للسلة AJAX
│   ├── img/             الصور
│   └── vendor/          Bootstrap 5.3 + Bootstrap Icons (offline)
├── uploads/             صور الأطباق المرفوعة + .htaccess
└── sql/                 schema.sql + seed.sql
```
---
7) جداول الداتابيز — Database
الجدول	الوظيفة
`users`	العملاء والأدمن (`role` = admin / customer)
`categories`	أقسام المنيو (عربي/إنجليزي + صورة + أيقونة)
`menu_items`	الأطباق: الاسم والوصف بلغتين، السعر، الصورة، متاح؟، مميز؟
`addresses`	عناوين كل عميل (`user_id` → users)
`orders`	الطلبات: بيانات الدليفري وقت الطلب + الإجماليات + الحالة
`order_items`	أطباق كل طلب (الاسم والسعر وقت الطلب)
`order_status_history`	سجل تغييرات حالة الطلب
`coupons`	أكواد الخصم (نسبة أو مبلغ ثابت)
`reservations`	حجوزات الطاولات
`messages`	رسائل صفحة التواصل
`settings`	إعدادات المطعم
العلاقات: `orders.user_id → users.id`، `orders.address_id → addresses.id`، `order_items.order_id → orders.id`، `menu_items.category_id → categories.id`.
لما العميل يتحذف، طلباته بتفضل موجودة لأن بيانات الدليفري محفوظة نسخة في الطلب نفسه.
إعدادات المطعم (`settings`):
المفتاح	المعنى	القيمة الافتراضية
`delivery_fee`	سعر الدليفري	25
`free_delivery_over`	دليفري مجاني فوق كام	300
`min_order`	أقل مبلغ للطلب	50
`restaurant_open`	المطعم شغال؟ (0 = مقفول، التشيك أوت بيتقفل)	1
حالات الطلب: `pending` → `confirmed` → `preparing` → `delivering` → `delivered`، أو `cancelled`.
المدن المتاحة للدليفري: القاهرة، الجيزة، الإسكندرية، القليوبية، أخرى (في `config/config.php`).
---
8) إزاي تضيف أكل جديد — Adding food later
من لوحة التحكم → الأطباق → ضيف طبق:
اسم عربي + إنجليزي، وصف، القسم، السعر، صورة، واختار "متاح للطلب".
الطبق بيظهر فورًا في المنيو وفي الصفحة الرئيسية (لو علّمت عليه "مميز").
نفس الحاجة للأقسام: الأقسام → ضيف قسم.
---
9) علاقة الكود بمحاضرات الكورس — How it maps to the course
الدرس	موجود فين
HTML / CSS	`includes/header.php`, `includes/footer.php`, `assets/css/style.css`
Bootstrap grid	كل الصفحات (`row`, `col-lg-*`, cards, navbar, modals, toasts)
PHP syntax, arrays, loops, functions	`includes/functions.php`
Form handling (`$_POST`, `$_GET`, validation)	`checkout.php`, `register.php`, `admin/item-form.php`
MySQL connect + mysqli	`config/connect.php` بنفس نمط السلايد
Insert / Select / Update / Delete	`cart.php`, `checkout.php`, `admin/items.php`, `admin/item-form.php`
Storing images	`upload_image()` في `functions.php` + `admin/item-form.php`
Sessions	تسجيل الدخول، السلة، اللغة، رسائل الفلاش
Cookies / Sessions	الجلسة واللغة والوضع الليلي
JavaScript	`assets/js/main.js` (dark mode، AJAX للسلة)
---
10) لو حصلت مشكلة — Troubleshooting
صفحة "مش قادر أتصل بقاعدة البيانات": MySQL مش شغال، أو `sql/schema.sql` مش مستورد، أو بيانات الاتصال غلط في `config/connect.php`.
صفحة بيضاء: شغّل Apache، وشوف `xampp/apache/logs/error.log`.
رفع صورة كبير: عدّل `upload_max_filesize` و`post_max_size` في `php.ini` لـ 8M.
الوضع الليلي مش ثابت: تأكد إن المتصفح مش مانع `localStorage`.
تغيير اسم الفولدر: مش محتاج تعدل أي حاجة، `BASE_URL` بيتحسب تلقائي.
---
11) ملاحظات أمان — Security notes
كل الاستعلامات بتعدي على `esc()` (وهي `mysqli_real_escape_string`) قبل ما تدخل في الـ SQL.
كل مخرجات المستخدم بتعدي على `e()` (وهي `htmlspecialchars`) قبل العرض.
كلمات السر متخزنة بـ `password_hash` (bcrypt) وبتتحقق بـ `password_verify`، ومفيش باسورد متخزن نص صريح.
`session_regenerate_id(true)` بعد كل تسجيل دخول.
رفع الصور بيتحقق من النوع والحجم، و`uploads/.htaccess` بيمنع تنفيذ أي PHP من الفولدر ده.
صفحات الأدمن محمية بـ `require_admin()`، وصفحات الحساب بتتأكد إن الطلب بتاع صاحب الحساب مش حد تاني.
لو المطعم مقفول من الإعدادات، التشيك أوت بيتمنع.
---
مشروع مادة Web Programming — PHP / MySQL / Bootstrap.