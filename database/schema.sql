CREATE DATABASE IF NOT EXISTS loganx_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE loganx_store;

CREATE TABLE IF NOT EXISTS users (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 phone VARCHAR(25) NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS admins (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categories (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL UNIQUE,
 slug VARCHAR(150) NOT NULL UNIQUE,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 sort_order INT NOT NULL DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 category_id BIGINT UNSIGNED NULL,
 name VARCHAR(190) NOT NULL,
 slug VARCHAR(210) NOT NULL,
 sku VARCHAR(80) NOT NULL UNIQUE,
 botanical_name VARCHAR(180) NULL,
 origin_grade VARCHAR(120) NULL,
 pack_size VARCHAR(60) NULL,
 ingredients TEXT NULL,
 usage_notes TEXT NULL,
 is_organic TINYINT(1) NOT NULL DEFAULT 1,
 description TEXT NULL,
 price DECIMAL(12,2) NOT NULL,
 compare_price DECIMAL(12,2) NULL,
 stock_qty INT UNSIGNED NOT NULL DEFAULT 0,
 image VARCHAR(255) NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_products_category FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE SET NULL,
 INDEX idx_products_active (is_active,created_at),
 INDEX idx_products_category (category_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 order_number VARCHAR(32) NOT NULL UNIQUE,
 user_id BIGINT UNSIGNED NOT NULL,
 customer_name VARCHAR(120) NOT NULL,
 phone VARCHAR(25) NOT NULL,
 address TEXT NOT NULL,
 city VARCHAR(100) NOT NULL,
 state VARCHAR(100) NOT NULL,
 pincode CHAR(6) NOT NULL,
 subtotal DECIMAL(12,2) NOT NULL,
 shipping DECIMAL(12,2) NOT NULL DEFAULT 0,
 total DECIMAL(12,2) NOT NULL,
 payment_method ENUM('cod','razorpay','manual') NOT NULL DEFAULT 'cod',
 payment_status ENUM('pending','paid','failed','refunded') NOT NULL DEFAULT 'pending',
 razorpay_order_id VARCHAR(64) NULL,
 razorpay_payment_id VARCHAR(64) NULL,
 razorpay_signature VARCHAR(128) NULL,
 order_status ENUM('placed','confirmed','processing','shipped','delivered','cancelled') NOT NULL DEFAULT 'placed',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_orders_user FOREIGN KEY(user_id) REFERENCES users(id),
 INDEX idx_orders_status(order_status,created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_items (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 order_id BIGINT UNSIGNED NOT NULL,
 product_id BIGINT UNSIGNED NULL,
 product_name VARCHAR(190) NOT NULL,
 sku VARCHAR(80) NOT NULL,
 quantity INT UNSIGNED NOT NULL,
 unit_price DECIMAL(12,2) NOT NULL,
 line_total DECIMAL(12,2) NOT NULL,
 CONSTRAINT fk_order_items_order FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE,
 CONSTRAINT fk_order_items_product FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS settings (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 setting_key VARCHAR(120) NOT NULL UNIQUE,
 setting_value TEXT NOT NULL,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT IGNORE INTO categories(name,slug,sort_order) VALUES
('Herbal Oils & Thailam','herbal-oils',1),
('Churanam & Powders','churanam-powders',2),
('Organic Legiyam','organic-legiyam',3),
('Herbal Tablets','herbal-tablets',4),
('Personal & Skin Care','personal-skin-care',5),
('Raw Herbs & Botanicals','raw-herbs',6);

INSERT IGNORE INTO products(category_id,name,slug,sku,botanical_name,origin_grade,pack_size,ingredients,usage_notes,is_organic,description,price,compare_price,stock_qty) VALUES
((SELECT id FROM categories WHERE slug='herbal-oils'),'Neelibringadi Herbal Hair Oil','neelibringadi-herbal-hair-oil','LX-HB-001','Indigofera tinctoria & Eclipta alba','Cold-Pressed Herbal','200 ml','Bhringraj, Neeli, Amla, Brahmi, Cold-Pressed Sesame & Coconut Oil','Warm a small amount and massage gently into scalp 30 minutes before wash, 2–3 times weekly.',1,'Traditional cold-infused botanical scalp oil crafted with whole leaves and roots to nourish hair roots and soothe dryness.',380,460,28),
((SELECT id FROM categories WHERE slug='herbal-oils'),'Karpooradi Pain Relief Thailam','karpooradi-pain-relief-thailam','LX-HB-002','Cinnamomum camphora & Sesamum indicum','Traditional Siddha','100 ml','Natural Camphor, Ajwain Oil, Cold-Pressed Sesame Base','Apply externally over stiff joints or muscles and massage gently with warm hands.',1,'Fast-absorbing herbal massage thailam prepared in small batches for soothing tired joints and muscular comfort.',260,320,22),
((SELECT id FROM categories WHERE slug='churanam-powders'),'Organic Ashwagandha Root Powder','organic-ashwagandha-root-powder','LX-HB-003','Withania somnifera','Certified Organic','200 g','100% Shade-Dried Organic Ashwagandha Root','Mix 1/2 teaspoon (2–3 g) in warm milk or lukewarm water once daily after meals.',1,'Finely stone-milled Nagori ashwagandha root powder with zero fillers, supporting restful sleep, stamina, and daily calm.',349,449,35),
((SELECT id FROM categories WHERE slug='churanam-powders'),'Triphala Detox Herbal Churanam','triphala-detox-herbal-churanam','LX-HB-004','Emblica officinalis, Terminalia chebula & bellirica','100% Pure Botanical','250 g','Equal-part Amla, Haritaki & Bibhitaki Fruits','Stir 1 teaspoon into warm water at bedtime or as advised by a wellness practitioner.',1,'Classic three-fruit digestive and gentle daily cleansing churanam sourced from sun-dried wild forest fruits.',245,310,40),
((SELECT id FROM categories WHERE slug='organic-legiyam'),'Inji Marabba Ginger Legiyam','inji-marabba-ginger-legiyam','LX-HB-005','Zingiber officinale','Small-Batch Organic','250 g','Fresh Organic Ginger, Palm Jaggery, Cardamom, Pure Cow Ghee, Black Pepper','Take 1 teaspoon after heavy meals or in the morning for digestive warmth.',1,'Traditional spiced ginger herbal preserve slow-simmered with unrefined palm jaggery and aromatic kitchen botanicals.',320,390,18),
((SELECT id FROM categories WHERE slug='organic-legiyam'),'Nellikai Amla Chyawan Legiyam','nellikai-amla-chyawan-legiyam','LX-HB-006','Phyllanthus emblica','Organic Wildcrafted','500 g','Wild Forest Amla, Forest Honey, Giloy, Pippali, Ashwagandha, Cinnamon','Enjoy 1 full teaspoon daily every morning with warm milk or water.',1,'Antioxidant-rich organic gooseberry immunity jam crafted with over 25 whole herbs and pure forest honey.',540,650,16),
((SELECT id FROM categories WHERE slug='herbal-tablets'),'Organic Moringa Leaf Tablets','organic-moringa-leaf-tablets','LX-HB-007','Moringa oleifera','Certified Organic','60 Tablets','100% Shade-Dried Organic Moringa Oleifera Leaf Powder (500 mg)','Take 2 tablets daily after breakfast with plain water.',1,'Cold-compressed moringa leaf tablets packed with natural plant iron, amino acids, and daily green phytonutrients.',299,375,30),
((SELECT id FROM categories WHERE slug='herbal-tablets'),'Neem & Giloy Immunity Tablets','neem-giloy-immunity-tablets','LX-HB-008','Azadirachta indica & Tinospora cordifolia','100% Pure Botanical','60 Tablets','Organic Neem Leaf Extract, Guduchi Stem, Tulsi Leaf','Take 1 tablet twice daily after meals with warm water.',1,'Dual-herb purifying botanical blend formulated to support skin clarity and seasonal immune resilience.',285,350,25),
((SELECT id FROM categories WHERE slug='personal-skin-care'),'Kasturi Manjal & Rose Glow Pack','kasturi-manjal-rose-glow-pack','LX-HB-009','Curcuma aromatica & Rosa damascena','100% Natural Care','100 g','Wild Kasturi Turmeric, Sun-Dried Rose Petals, Sandalwood, Chickpea Flour','Mix 1 tablespoon with rose water or milk into a smooth paste, apply for 15 minutes and rinse.',1,'Aromatic traditional herbal ubtan crafted for gentle exfoliation and natural skin radiance without synthetic fragrance.',225,295,32),
((SELECT id FROM categories WHERE slug='personal-skin-care'),'Handmade Neem & Vetiver Bath Bar','handmade-neem-vetiver-bath-bar','LX-HB-010','Azadirachta indica & Chrysopogon zizanioides','Cold-Process Organic','125 g','Cold-Pressed Coconut Oil, Neem Leaf Infusion, Vetiver Root Oil, Shea Butter','Lather gently over damp skin; store on a well-drained soap dish between uses.',1,'Cold-processed herbal cleansing bar enriched with cooling vetiver roots and clarifying neem botanicals.',165,210,45),
((SELECT id FROM categories WHERE slug='raw-herbs'),'Whole Dried Tulsi & Hibiscus Tea','whole-dried-tulsi-hibiscus-tea','LX-HB-011','Ocimum tenuiflorum & Hibiscus sabdariffa','Certified Organic','100 g','Rama & Krishna Tulsi Leaves, Sun-Dried Red Hibiscus Petals, Lemongrass','Steep 1 teaspoon in 200 ml hot water for 4–5 minutes, strain and sip warm.',1,'Caffeine-free herbal infusion blending fragrant sacred tulsi leaves with tangy crimson hibiscus petals.',240,299,26),
((SELECT id FROM categories WHERE slug='raw-herbs'),'Raw Licorice Root (Athimadhuram)','raw-licorice-root-athimadhuram','LX-HB-012','Glycyrrhiza glabra','Sun-Dried Raw Herb','150 g','100% Whole Sun-Dried Unpeeled Licorice Root Sticks','Simmer a small crushed piece in herbal tea or water for soothing throat comfort.',1,'Cleanly washed, whole sun-dried athimadhuram roots prized in traditional herbal teas and soothing decoctions.',195,250,24);

INSERT IGNORE INTO settings(setting_key,setting_value) VALUES
('store_name','LOGAN Herbals'),
('support_email','care@loganherbals.com'),
('shipping_flat_rate','0'),
('free_shipping_threshold','999'),
('store_tagline','Pure Botanicals & Certified Organic Wellness'),
('razorpay_owner','Viknesh Babu'),
('razorpay_account_id','acc_TS8ynI9Qgg2LOH'),
('razorpay_merchant_id','TS8ynI9Qgg2LOH'),
('razorpay_key_id',''),
('razorpay_key_secret',''),
('razorpay_webhook_secret','');
