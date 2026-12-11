# سُفرة — Sufra Restaurant

مشروع ويب كامل لمطعم، معمول بـ **PHP + MySQL + Bootstrap 5** على **XAMPP**.
الموقع عربي/إنجليزي، فيه وضع ليلي (Dark mode)، سلة مشتريات، دليفري، حسابات، ولوحة تحكم كاملة للمطعم.

A complete restaurant website built with **PHP (PDO) + MySQL + Bootstrap 5**, ready to run on XAMPP.
Bilingual (Arabic / English), light and dark mode, cart, delivery orders, customer accounts and a full admin panel.

---

## 1) المتطلبات — Requirements

- XAMPP (Apache + MySQL + PHP 8.0 أو أحدث)
- متصفح حديث
- مفيش أي مكتبات خارجية محتاجة تنزيل: Bootstrap والأيقونات موجودة جوه `assets/vendor`

---

## 2) التشغيل — Installation (5 steps)

1. **انسخ المشروع** جوه مجلد الويب:
   `C:\xampp\htdocs\sufra` (أو أي اسم، الكود بيتعرف على المسار لوحده).

2. **شغّل Apache و MySQL** من لوحة XAMPP.

3. **اعمل قاعدة البيانات**: افتح <http://localhost/phpmyadmin>
   - تبويب **Import** → اختار `sql/schema.sql` → Go.
   - كرر نفس الخطوة مع `sql/seed.sql` (بيانات جاهزة: 6 أقسام و31 طبق).

4. **اضبط الاتصال** لو محتاج: الملف `config/connect.php`
   ```php
   $host = '127.0.0.1';  $db = 'sufra_db';
   $user = 'root';       $pass = '';   // الإعداد الافتراضي في XAMPP
   ```

5. افتح <http://localhost/sufra/> — كده الموقع شغال.

---

## 3) حسابات الدخول — Demo accounts

| النوع | الإيميل | الباسورد |
|---|---|---|
| **أدمن** (لوحة التحكم) | `admin@sufra.com` | `Admin@123` |
| **عميل** (تجربة الطلب) | `user@sufra.com` | `User@123` |

بعد تسجيل دخول الأدمن: القائمة اللي فوق → **لوحة التحكم** (أو `/admin/index.php`).

---

## 4) اللي موجود في المشروع — What is included

**للعميل**
- صفحة رئيسية (Hero + أقسام + الأكثر طلبًا + آراء)
- المنيو كامل: فلترة بالقسم، بحث، ترتيب بالسعر، صفحات (Pagination)
- صفحة تفاصيل كل طبق + أطباق مقترحة
- سلة مشتريات (إضافة/تعديل كمية/حذف/تفريغ) + كوبونات خصم
- الدليفري: الاسم، رقم الموبايل، رقم تاني، المدينة، المنطقة، الشارع، رقم العمارة، الدور، ملاحظات للسواق
- الدفع: كاش عند الاستلام أو فيزا عند الاستلام
- حساب جديد / تسجيل دخول / خروج (كلمات السر بـ `password_hash`)
- حسابي: بياناتي، تغيير الباسورد، طلباتي وتفاصيل كل طلب ومساره، دفتر العناوين (إضافة/تعديل/حذف/عنوان أساسي)
- حجز طاولة، صفحة "حكايتنا"، صفحة تواصل (الرسائل بتتخزن في الداتابيز)

**للأدمن** (`/admin/`)
- لوحة إحصائيات: إيراد اليوم، عدد الطلبات، العملاء، رسم بياني لآخر 7 أيام، الأكثر مبيعًا
- الطلبات: فلترة بالحالة/البحث، تفاصيل الطلب، تغيير الحالة (قيد المراجعة → تم التأكيد → في المطبخ → في الطريق → تم التسليم / ملغي) مع سجل لكل تغيير
- الأطباق: إضافة/تعديل/حذف، رفع صورة، السعر، السعر قبل الخصم، الكالوري، وقت التحضير، متاح/خلص، مميز/عادي
- الأقسام: إضافة/تعديل/حذف + صورة الغلاف
- الحجوزات، الرسائل، الكوبونات، العملاء (تغيير الصلاحية/حذف)
- الإعدادات: سعر الدليفري، حد الدليفري المجاني، أقل مبلغ للطلب

**تقني**
- **PDO + Prepared Statements** في كل استعلام (زي سلايدات الكورس)
- CSRF token على كل فورم، و`htmlspecialchars` على كل مخرجات المستخدم
- عربي/إنجليزي: زر اللغة، `dir="rtl"` و`bootstrap.rtl.min.css` تلقائيًا
- وضع ليلي/نهاري: `data-bs-theme` + `localStorage` (بيفضل محفوظ)
- تصميم Responsive بالكامل (Bootstrap grid)

---

## 5) الصور — Images

كل صور الأطباق (31 صورة) + صورة الهيرو + صورة الشيف **موجودة جوه المشروع**، مفيش لينكات ناقصة.

- صور الأطباق: `assets/img/dishes/<اسم-الطبق>.jpg` (مقاس 1000×750)
- صورة الهيرو: `assets/img/hero.jpg`
- صورة الشيف: `assets/img/about-chef.jpg`
- اللوجو: `assets/img/logo.svg`

**لو عايز تغيّر صورة أي طبق:**
1. الأسهل: من لوحة التحكم → الأطباق → تعديل → اختار صورة جديدة (بتتحفظ في `uploads/`).
2. أو حط الصورة في `assets/img/dishes/` وسمّيها بنفس الاسم الموجود في الداتابيز (عمود `menu_items.image`).

الصور اللي بترفع من لوحة التحكم بتتخزن في `uploads/` وبيسجل في الداتابيز **اسم الملف بس** (زي ما اتعلمنا في PHP Part 3).

---

## 6) شكل المشروع — Folder structure

```
sufra/
├── index.php            الصفحة الرئيسية
├── menu.php             المنيو + بحث وفلترة
├── item.php             تفاصيل طبق
├── cart.php             السلة (إضافة/تعديل/حذف/كوبون)
├── checkout.php         بيانات الدليفري + إنشاء الطلب
├── order-success.php    تأكيد الطلب
├── login.php / register.php / logout.php
├── account/             حسابي: index.php, orders.php, order.php, addresses.php
├── admin/               لوحة التحكم (index, orders, order, items, item-form,
│                        categories, users, coupons, reservations, messages, settings)
├── includes/            header.php, footer.php, functions.php, dish-card.php
├── config/              config.php (إعدادات الموقع) + connect.php (اتصال PDO)
├── assets/
│   ├── css/style.css    التصميم + الوضع الليلي
│   ├── js/main.js       الوضع الليلي، الكمية، إضافة للسلة AJAX
│   ├── img/             الصور
│   └── vendor/          Bootstrap 5.3 + Bootstrap Icons (offline)
├── uploads/             صور الأطباق المرفوعة من لوحة التحكم
└── sql/                 schema.sql + seed.sql
```

---

## 7) جداول الداتابيز — Database

| الجدول | الوظيفة |
|---|---|
| `users` | العملاء والأدمن (`role`) |
| `categories` | أقسام المنيو (عربي/إنجليزي + صورة + أيقونة) |
| `menu_items` | الأطباق: الاسم والوصف بلغتين، السعر، الصورة، متاح؟، مميز؟ |
| `addresses` | عناوين كل عميل (`user_id` → users) |
| `orders` | الطلبات: بيانات الدليفري وقت الطلب + الإجماليات + الحالة |
| `order_items` | أطباق كل طلب (الاسم والسعر وقت الطلب) |
| `order_status_history` | سجل تغييرات حالة الطلب |
| `coupons` | أكواد الخصم (نسبة أو مبلغ ثابت) |
| `reservations` | حجوزات الطاولات |
| `messages` | رسائل صفحة التواصل |
| `settings` | إعدادات المطعم (الدليفري، أقل مبلغ...) |

**العلاقات:** `orders.user_id → users.id` و`orders.address_id → addresses.id` (كل عنوان مربوط بصاحبه)، و`order_items.order_id → orders.id`.
لما العميل يتحذف، طلباته بتفضل موجودة (بيانات الدليفري محفوظة نسخة في الطلب نفسه).

---

## 8) إزاي تضيف أكل جديد في المستقبل — Adding food later

من لوحة التحكم → **الأطباق → ضيف طبق**:
اسم عربي + إنجليزي، وصف، القسم، السعر، صورة، واختار "متاح للطلب".
الطبق بيظهر فورًا في المنيو وفي الصفحة الرئيسية (لو علّمت عليه "مميز").
نفس الحاجة للأقسام: **الأقسام → ضيف قسم**.

---

## 9) علاقة الكود بمحاضرات الكورس — How it maps to the course

| الدرس | موجود فين |
|---|---|
| HTML / CSS | `includes/header.php`, `includes/footer.php`, `assets/css/style.css` |
| Bootstrap grid | كل الصفحات (`row`, `col-lg-*`, cards, navbar, modals, toasts) |
| PHP syntax, arrays, loops, functions | `includes/functions.php` |
| Form handling (`$_POST`, `$_GET`, validation) | `checkout.php`, `register.php`, `admin/item-form.php` |
| PDO + MySQL (connect.php) | `config/connect.php` بنفس نمط السلايد |
| Insert / Select / Update / Delete | `cart.php`, `checkout.php`, `admin/items.php`, `admin/item-form.php` |
| Storing images | `upload_image()` في `functions.php` + `admin/item-form.php` |
| Sessions | تسجيل الدخول، السلة، اللغة، رسائل الفلاش |
| JavaScript | `assets/js/main.js` (dark mode، AJAX للسلة، العدّاد) |

---

## 10) لو حصلت مشكلة — Troubleshooting

- **"Database connection failed"**: MySQL مش شغال، أو `sql/schema.sql` مش مستورد، أو بيانات الاتصال غلط في `config/connect.php`.
- **صفحة بيضاء**: شغّل Apache، وشوف `xampp/apache/logs/error.log`.
- **رفع صورة كبير**: عدّل `upload_max_filesize` و`post_max_size` في `php.ini` لـ 8M.
- **اللغة/الوضع الليلي مش ثابت**: تأكد إن المتصفح مش مانع `localStorage`.
- **تغيير اسم الفولدر**: مش محتاج تعدل أي حاجة، `BASE_URL` بيتحسب تلقائي.

---

## 11) ملاحظات أمان — Security notes

- كل الاستعلامات Prepared Statements (مفيش SQL Injection من الفورمات).
- كل مخرجات المستخدم بتعدي على `htmlspecialchars`.
- كلمات السر متخزنة بـ `password_hash` (bcrypt) وبتتحقق بـ `password_verify`.
- CSRF token في كل POST، و`session_regenerate_id` بعد تسجيل الدخول.
- رفع الصور بيتحقق من نوع الملف وحجمه، و`uploads/.htaccess` بيمنع تنفيذ أي PHP من الفولدر.
- صفحات الأدمن محمية بـ `require_admin()`.

---

مشروع مادة **Web Programming** — PHP / MySQL / Bootstrap.
