-- =====================================================================
--  Sufra Restaurant - demo data
--  Import after schema.sql
--
--  Demo accounts
--    Admin    : admin@sufra.com  / Admin@123
--    Customer : user@sufra.com   / User@123
-- =====================================================================

USE `sufra_db`;
SET NAMES utf8mb4;

-- ---------- users ----------
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password_hash`, `role`) VALUES
(1, 'مدير سُفرة', 'admin@sufra.com', '01001234567',
 '$2y$10$VoGRuRlBgswwcMI7f27YquubebE/a4S7kgDuyVAzVjLTzwcf6uQBW', 'admin'),
(2, 'Ahmed Sh3ir', 'user@sufra.com', '01018299812',
 '$2y$10$6ay8SQY6ltone4OXVDHy3OuwHB3I66AhVIcELv7VgFtPHU7az2J0K', 'customer');

-- ---------- categories ----------
INSERT INTO `categories` (`id`, `name_ar`, `name_en`, `icon`, `image`, `sort_order`, `is_active`) VALUES
(1, 'مقبلات', 'Appetizers', 'bi-basket', 'app-mezze.jpg', 1, 1),
(2, 'مشويات', 'Grills', 'bi-fire', 'grill-mixed.jpg', 2, 1),
(3, 'أطباق رئيسية', 'Main Courses', 'bi-egg-fried', 'main-koshary.jpg', 3, 1),
(4, 'ساندويتشات', 'Sandwiches', 'bi-basket2', 'sand-shawarma.jpg', 4, 1),
(5, 'حلويات', 'Desserts', 'bi-cake2', 'des-konafa.jpg', 5, 1),
(6, 'مشروبات', 'Drinks', 'bi-cup-straw', 'dr-mint-lemonade.jpg', 6, 1);

-- ---------- menu items ----------
INSERT INTO `menu_items`
(`id`, `category_id`, `name_ar`, `name_en`, `description_ar`, `description_en`, `price`, `old_price`, `calories`, `prep_time`, `image`, `is_available`, `is_featured`, `sort_order`) VALUES
-- appetizers
(1, 1, 'حمص بالطحينة', 'Hummus with Tahini',
 'حمص مهروس بالطحينة وزيت الزيتون والصنوبر، ومعاه عيش بلدي سخن.',
 'Creamy chickpea dip with tahini, olive oil and pine nuts, served with warm baladi bread.',
 45.00, NULL, 210, 10, 'app-hummus.jpg', 1, 0, 1),
(2, 1, 'بابا غنوج', 'Baba Ghanoush',
 'باذنجان مشوي على الفحم مهروس مع طحينة وليمون وحبوب رمان.',
 'Charred eggplant mashed with tahini and lemon, topped with pomegranate seeds.',
 50.00, NULL, 180, 12, 'app-baba-ghanoush.jpg', 1, 0, 2),
(3, 1, 'ورق عنب', 'Stuffed Vine Leaves',
 'ورق عنب محشي رز وبقدونس، متسوي على نار هادية ومعاه زبادي.',
 'Vine leaves stuffed with rice and parsley, slow cooked, served with yogurt.',
 65.00, NULL, 240, 15, 'app-vine-leaves.jpg', 1, 0, 3),
(4, 1, 'سمبوسك بالجبنة', 'Cheese Sambousek',
 'ست قطع سمبوسك مقرمشة محشية جبنة ورومي، مع صوص الطماطم الحار.',
 'Six crispy pastries filled with cheese, served with a spicy tomato dip.',
 55.00, NULL, 320, 12, 'app-sambousek.jpg', 1, 0, 4),
(5, 1, 'طبق مقبلات مشكل', 'Mixed Mezze Platter',
 'تشكيلة مقبلات: حمص، بابا غنوج، تبولة، زيتون ومخلل، تكفي شخصين.',
 'A sharing board of hummus, baba ghanoush, tabbouleh, olives and pickles for two.',
 120.00, 140.00, 480, 15, 'app-mezze.jpg', 1, 0, 5),
-- grills
(6, 2, 'مشوي مشكل', 'Mixed Grill Platter',
 'كباب وكفتة وشيش طاووق وريش، على رز بالزعفران مع خضار مشوي. يكفي شخصين.',
 'Kebab, kofta, shish tawook and lamb chops over saffron rice with grilled vegetables. Serves two.',
 320.00, NULL, 980, 30, 'grill-mixed.jpg', 1, 1, 1),
(7, 2, 'كفتة مشوية', 'Grilled Kofta',
 'أربع أسياخ كفتة لحم مفروم بالبقدونس والبصل، مع طحينة وعيش.',
 'Four skewers of minced beef kofta with parsley and onion, tahini and bread.',
 180.00, NULL, 620, 25, 'grill-kofta.jpg', 1, 1, 2),
(8, 2, 'شيش طاووق', 'Shish Tawook',
 'أسياخ فراخ متبلة بالزبادي والليمون، مع صوص الثوم والمخلل.',
 'Chicken skewers marinated in yogurt and lemon, with garlic sauce and pickles.',
 165.00, NULL, 540, 25, 'grill-tawook.jpg', 1, 0, 3),
(9, 2, 'ريش ضاني', 'Lamb Chops',
 'ست ريش ضاني مشوية على الفحم مع روزماري وطماطم مشوية.',
 'Six charcoal grilled lamb chops with rosemary and grilled tomatoes.',
 380.00, 420.00, 760, 30, 'grill-lamb-chops.jpg', 1, 0, 4),
(10, 2, 'نصف فرخة مشوية', 'Half Grilled Chicken',
 'نص فرخة متبلة ومشوية، مع رز بالزعفران وخضار.',
 'Half a marinated grilled chicken with saffron rice and vegetables.',
 140.00, NULL, 650, 25, 'grill-chicken-half.jpg', 1, 0, 5),
(11, 2, 'كباب لحم', 'Beef Kebab',
 'أسياخ كباب لحم بلدي مشوية على الفحم، مع فلفل وسمّاق.',
 'Charcoal grilled beef kebab skewers with peppers and a pinch of sumac.',
 220.00, NULL, 590, 25, 'grill-kebab.jpg', 1, 0, 6),
-- mains
(12, 3, 'كشري', 'Koshary',
 'رز وعدس ومكرونة، مع صوص طماطم متبل وحمص وبصل مقرمش.',
 'Rice, lentils and pasta topped with spiced tomato sauce, chickpeas and crispy onions.',
 75.00, NULL, 560, 15, 'main-koshary.jpg', 1, 1, 1),
(13, 3, 'ملوخية بالفراخ', 'Molokhia with Chicken',
 'ملوخية خضراء بالثوم والكزبرة، مع ربع فرخة ورز أبيض.',
 'Green molokhia cooked with garlic and coriander, served with chicken and white rice.',
 130.00, NULL, 620, 20, 'main-molokhia.jpg', 1, 0, 2),
(14, 3, 'فتة لحم', 'Fattah with Lamb',
 'طبقات عيش محمص ورز ولحم ضاني، مغطاة بزبادي بالثوم والمكسرات.',
 'Layers of toasted bread, rice and lamb, topped with garlic yogurt and nuts.',
 240.00, NULL, 880, 30, 'main-fattah.jpg', 1, 0, 3),
(15, 3, 'حواوشي', 'Hawawshi',
 'لحمة مفرومة متبلة بالبصل والفلفل، متسوية جوه عيش بلدي مقرمش.',
 'Spiced minced beef with onion and pepper baked inside crispy baladi bread.',
 95.00, NULL, 540, 20, 'main-hawawshi.jpg', 1, 0, 4),
(16, 3, 'طاجن فراخ بالزيتون', 'Chicken Tagine',
 'فراخ متسوية في طاجن فخار مع زيتون أخضر وليمون مخلل وكزبرة.',
 'Chicken slow cooked in a clay tagine with green olives, preserved lemon and coriander.',
 175.00, NULL, 610, 35, 'main-tagine.jpg', 1, 0, 5),
(17, 3, 'صيادية سمك', 'Fish Sayadieh',
 'رز متبل بالكمون والبصل المحمر، فوقه فيليه سمك مشوي وصوص الطحينة.',
 'Cumin spiced rice with caramelized onions, topped with grilled fish fillet and tahini sauce.',
 210.00, NULL, 640, 30, 'main-sayadieh.jpg', 1, 0, 6),
-- sandwiches
(18, 4, 'شاورما فراخ', 'Chicken Shawarma',
 'شاورما فراخ متبلة مع صوص الثوم والمخلل، ملفوفة في عيش صاج.',
 'Marinated chicken shawarma with garlic sauce and pickles in flatbread.',
 70.00, NULL, 480, 10, 'sand-shawarma.jpg', 1, 1, 1),
(19, 4, 'فلافل', 'Falafel Sandwich',
 'فلافل مقرمشة بالكزبرة، مع طحينة وطماطم ومخلل.',
 'Crispy coriander falafel with tahini, tomato and pickles.',
 30.00, NULL, 380, 8, 'sand-falafel.jpg', 1, 0, 2),
(20, 4, 'سجق إسكندراني', 'Alexandrian Sausage',
 'سجق حار مشوي مع فلفل وطماطم في عيش فينو.',
 'Spicy grilled sausage with peppers and tomato in a soft roll.',
 65.00, NULL, 520, 12, 'sand-sausage.jpg', 1, 0, 3),
(21, 4, 'كبدة إسكندراني', 'Alexandrian Liver',
 'كبدة متبلة بالفلفل الأخضر والليمون، في عيش بلدي.',
 'Liver sautéed with green pepper and lemon, served in baladi bread.',
 60.00, NULL, 430, 12, 'sand-liver.jpg', 1, 0, 4),
-- desserts
(22, 5, 'أم علي', 'Om Ali',
 'عيش مقرمش باللبن والمكسرات والزبيب، متسوي في طاجن فخار.',
 'Baked pastry with milk, nuts and raisins in a clay dish.',
 70.00, NULL, 460, 15, 'des-omali.jpg', 1, 1, 1),
(23, 5, 'بسبوسة', 'Basbousa',
 'بسبوسة سيمولينا بالشيرة واللوز، طرية من جوه.',
 'Semolina cake soaked in syrup, topped with almonds.',
 45.00, NULL, 390, 10, 'des-basbousa.jpg', 1, 0, 2),
(24, 5, 'كنافة بالقشطة', 'Konafa with Cream',
 'كنافة ذهبية محشية قشطة، مع فستق وشيرة خفيفة.',
 'Golden konafa filled with cream, pistachio and light syrup.',
 85.00, NULL, 520, 15, 'des-konafa.jpg', 1, 0, 3),
(25, 5, 'رز بلبن', 'Rice Pudding',
 'رز بلبن باللبن الطازج، مع قرفة ومكسرات.',
 'Creamy rice pudding with cinnamon and nuts.',
 40.00, NULL, 280, 10, 'des-riz-bil-laban.jpg', 1, 0, 4),
(26, 5, 'مهلبية', 'Mahalabia',
 'مهلبية باللبن مغطاة بالفستق وماء الورد.',
 'Milk pudding topped with pistachio and rose water.',
 40.00, NULL, 260, 10, 'des-mahalabia.jpg', 1, 0, 5),
-- drinks
(27, 6, 'ليمون بالنعناع', 'Mint Lemonade',
 'ليمون طازج مضروب مع نعناع وتلج، منعش جدًا.',
 'Fresh lemon blended with mint and ice. Very refreshing.',
 35.00, NULL, 120, 5, 'dr-mint-lemonade.jpg', 1, 1, 1),
(28, 6, 'كركديه', 'Hibiscus Tea',
 'كركديه بارد أو سخن، محلى على حسب الطلب.',
 'Hibiscus tea, served cold or hot, sweetened to taste.',
 30.00, NULL, 90, 5, 'dr-karkade.jpg', 1, 0, 2),
(29, 6, 'قهوة تركي', 'Turkish Coffee',
 'قهوة تركي محوجة، بتتعمل على الرمل.',
 'Turkish coffee with cardamom, brewed on sand.',
 25.00, NULL, 15, 7, 'dr-turkish-coffee.jpg', 1, 0, 3),
(30, 6, 'عصير مانجو', 'Mango Juice',
 'عصير مانجو طبيعي ١٠٠٪ من غير سكر مضاف.',
 '100% natural mango juice with no added sugar.',
 45.00, NULL, 150, 5, 'dr-mango.jpg', 1, 0, 4),
(31, 6, 'سحلب', 'Sahlab',
 'سحلب سخن باللبن، مغطى بالقرفة والفستق.',
 'Warm creamy sahlab topped with cinnamon and pistachio.',
 40.00, NULL, 240, 8, 'dr-sahlab.jpg', 1, 0, 5);

-- ---------- coupons ----------
INSERT INTO `coupons` (`id`, `code`, `type`, `value`, `min_total`, `expires_at`, `usage_limit`, `used_count`, `is_active`) VALUES
(1, 'SUFRA10', 'percent', 10.00, 100.00, DATE_ADD(NOW(), INTERVAL 90 DAY), 1000, 1, 1),
(2, 'WELCOME50', 'fixed', 50.00, 250.00, DATE_ADD(NOW(), INTERVAL 30 DAY), 200, 0, 1);

-- ---------- addresses of the demo customer ----------
INSERT INTO `addresses` (`id`, `user_id`, `label`, `recipient_name`, `phone`, `city`, `area`, `street`, `building`, `floor`, `notes`, `is_default`) VALUES
(1, 2, 'البيت', 'Ahmed Sh3ir', '01018299812', 'cairo', 'المعادي', 'شارع ٩', '12', 'الدور الثالث', 'الجرس مرتين', 1),
(2, 2, 'الشغل', 'Ahmed Sh3ir', '01018299812', 'giza', 'الدقي', 'شارع التحرير', '40', 'الدور الأول', NULL, 0);

-- ---------- demo orders ----------
INSERT INTO `orders`
(`id`, `order_no`, `user_id`, `address_id`, `customer_name`, `phone`, `alt_phone`, `city`, `area`, `street`, `building`, `floor`, `notes`,
 `subtotal`, `delivery_fee`, `discount`, `total`, `coupon_code`, `payment_method`, `status`, `created_at`) VALUES
(1, 'SF-251209-A1B2', 2, 1, 'Ahmed Sh3ir', '01018299812', NULL, 'cairo', 'المعادي', 'شارع ٩', '12', 'الدور الثالث', 'الجرس مرتين',
 350.00, 0.00, 0.00, 350.00, NULL, 'cod', 'delivered', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(2, 'SF-251210-C3D4', 2, 1, 'Ahmed Sh3ir', '01018299812', NULL, 'cairo', 'المعادي', 'شارع ٩', '12', 'الدور الثالث', NULL,
 460.00, 0.00, 46.00, 414.00, 'SUFRA10', 'card', 'delivering', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(3, 'SF-251211-E5F6', 2, 2, 'Ahmed Sh3ir', '01018299812', NULL, 'giza', 'الدقي', 'شارع التحرير', '40', 'الدور الأول', 'اتصل قبل الوصول',
 200.00, 25.00, 0.00, 225.00, NULL, 'cod', 'pending', NOW());

INSERT INTO `order_items` (`order_id`, `item_id`, `name_ar`, `name_en`, `price`, `qty`, `line_total`) VALUES
(1, 12, 'كشري', 'Koshary', 75.00, 2, 150.00),
(1, 13, 'ملوخية بالفراخ', 'Molokhia with Chicken', 130.00, 1, 130.00),
(1, 27, 'ليمون بالنعناع', 'Mint Lemonade', 35.00, 2, 70.00),
(2, 6, 'مشوي مشكل', 'Mixed Grill Platter', 320.00, 1, 320.00),
(2, 22, 'أم علي', 'Om Ali', 70.00, 2, 140.00),
(3, 18, 'شاورما فراخ', 'Chicken Shawarma', 70.00, 2, 140.00),
(3, 19, 'فلافل', 'Falafel Sandwich', 30.00, 2, 60.00);

INSERT INTO `order_status_history` (`order_id`, `status`, `note`, `changed_by`, `created_at`) VALUES
(1, 'pending', 'الطلب اتعمل من العميل', 2, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(1, 'confirmed', 'كلمنا العميل وأكد', 1, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(1, 'delivered', 'اتسلم', 1, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(2, 'pending', 'الطلب اتعمل من العميل', 2, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(2, 'preparing', 'في المطبخ', 1, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(2, 'delivering', 'خرج مع السواق', 1, DATE_SUB(NOW(), INTERVAL 6 HOUR)),
(3, 'pending', 'الطلب اتعمل من العميل', 2, NOW());

-- ---------- reservations ----------
INSERT INTO `reservations` (`user_id`, `name`, `phone`, `res_date`, `res_time`, `guests`, `notes`, `status`) VALUES
(2, 'Ahmed Sh3ir', '01018299812', DATE_ADD(CURDATE(), INTERVAL 2 DAY), '20:30:00', 4, 'طاولة جنب الشباك لو ممكن', 'pending'),
(NULL, 'Mona Ibrahim', '01112223334', DATE_ADD(CURDATE(), INTERVAL 1 DAY), '14:00:00', 6, 'عيد ميلاد، هنحتاج تورتة', 'confirmed');

-- ---------- contact messages ----------
INSERT INTO `messages` (`name`, `email`, `phone`, `subject`, `body`, `is_read`) VALUES
('Karim Mostafa', 'karim@example.com', '01055566677', 'طلب كبير', 'محتاج أطلب لشركة ٣٠ وجبة يوم الخميس الساعة ١. ينفع؟', 0);

-- ---------- settings ----------
INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('delivery_fee', '25'),
('free_delivery_over', '300'),
('min_order', '50'),
('restaurant_open', '1');
