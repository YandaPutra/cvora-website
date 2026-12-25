CREATE DATABASE IF NOT EXISTS cv_maker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cv_maker;

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  name VARCHAR(100) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS customers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(150) NOT NULL,
  whatsapp VARCHAR(30) NOT NULL,
  email VARCHAR(150) NOT NULL,
  birth_place VARCHAR(100),
  birth_date DATE NULL,
  address TEXT,
  phone VARCHAR(30),
  linkedin VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_customer_email (email)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS templates (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  category VARCHAR(100) NOT NULL,
  preview_image VARCHAR(255),
  description TEXT,
  price DECIMAL(12,2) UNSIGNED NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS template_preview_pages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  template_id INT NOT NULL,
  image_file VARCHAR(255) NOT NULL,
  page_order INT NOT NULL DEFAULT 1,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_template_preview_pages_template FOREIGN KEY (template_id) REFERENCES templates(id) ON DELETE CASCADE,
  INDEX idx_template_preview_pages_display (template_id, is_active, page_order)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS hero_showcase_settings (
  id TINYINT UNSIGNED PRIMARY KEY,
  max_items TINYINT UNSIGNED NOT NULL DEFAULT 3,
  is_enabled TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

INSERT IGNORE INTO hero_showcase_settings (id, max_items, is_enabled) VALUES (1, 3, 1);

CREATE TABLE IF NOT EXISTS hero_showcases (
  id INT AUTO_INCREMENT PRIMARY KEY,
  template_id INT NOT NULL,
  preview_image VARCHAR(255) NULL,
  title VARCHAR(150) NOT NULL,
  description VARCHAR(500) NOT NULL DEFAULT '',
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  is_featured TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_hero_showcases_template FOREIGN KEY (template_id) REFERENCES templates(id) ON DELETE CASCADE,
  INDEX idx_hero_showcases_display (is_active, is_featured, sort_order)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  description TEXT,
  price DECIMAL(12,2) NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_code VARCHAR(30) NOT NULL UNIQUE,
  customer_id INT NOT NULL,
  template_id INT NULL,
  template_price DECIMAL(12,2) UNSIGNED NOT NULL DEFAULT 0,
  service_price DECIMAL(12,2) UNSIGNED NOT NULL DEFAULT 0,
  discount_amount DECIMAL(12,2) UNSIGNED NOT NULL DEFAULT 0,
  cv_language ENUM('Indonesia','Inggris') NOT NULL,
  cv_type VARCHAR(100) NOT NULL,
  notes TEXT,
  status ENUM('New Order','Paid','Processing','Revision','Completed') NOT NULL DEFAULT 'New Order',
  admin_note TEXT,
  photo_file VARCHAR(255),
  old_cv_file VARCHAR(255),
  supporting_file VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_orders_customer FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE RESTRICT,
  CONSTRAINT fk_orders_template FOREIGN KEY (template_id) REFERENCES templates(id) ON DELETE SET NULL,
  INDEX idx_orders_status (status),
  INDEX idx_orders_created (created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL UNIQUE,
  total_amount DECIMAL(12,2) UNSIGNED NOT NULL,
  payment_method VARCHAR(30) NOT NULL DEFAULT 'QRIS',
  proof_file VARCHAR(255),
  payment_date DATETIME NULL,
  access_token_hash CHAR(64),
  status ENUM('Unpaid','Waiting Verification','Paid','Rejected') NOT NULL DEFAULT 'Unpaid',
  verified_at DATETIME NULL,
  admin_note TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_payments_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  INDEX idx_payments_status (status)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS payment_settings (
  id TINYINT UNSIGNED PRIMARY KEY,
  qris_file VARCHAR(255),
  merchant_name VARCHAR(150) NOT NULL DEFAULT '',
  instructions TEXT,
  is_active TINYINT(1) NOT NULL DEFAULT 0,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT IGNORE INTO payment_settings (id, qris_file, merchant_name, instructions, is_active)
VALUES (1, NULL, '', 'Scan QRIS menggunakan aplikasi mobile banking atau e-wallet Anda.', 0);

CREATE TABLE IF NOT EXISTS education (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  institution VARCHAR(150) NOT NULL,
  major VARCHAR(150),
  year_start VARCHAR(10),
  year_end VARCHAR(10),
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS work_experience (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  company VARCHAR(150) NOT NULL,
  position VARCHAR(150),
  year_start VARCHAR(10),
  year_end VARCHAR(10),
  description TEXT,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS skills (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  hard_skills TEXT,
  soft_skills TEXT,
  languages TEXT,
  certificates TEXT,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS cv_files (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  file_name VARCHAR(255) NOT NULL,
  original_name VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS revisions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  file_name VARCHAR(255) NOT NULL,
  note TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO templates (name, category, preview_image, description, price, is_active, sort_order)
SELECT 'Classic Executive','Professional','template-classic.svg','Tampilan profesional klasik untuk berbagai bidang karier.',35000,1,1
WHERE NOT EXISTS (SELECT 1 FROM templates WHERE name='Classic Executive');
INSERT INTO templates (name, category, preview_image, description, price, is_active, sort_order)
SELECT 'Modern Minimal','Modern','template-modern.svg','Desain minimal dan rapi untuk profil profesional modern.',25000,1,2
WHERE NOT EXISTS (SELECT 1 FROM templates WHERE name='Modern Minimal');
INSERT INTO templates (name, category, preview_image, description, price, is_active, sort_order)
SELECT 'ATS Clean','ATS Friendly','template-ats.svg','Format bersih yang mudah dibaca sistem rekrutmen ATS.',40000,1,3
WHERE NOT EXISTS (SELECT 1 FROM templates WHERE name='ATS Clean');
INSERT INTO templates (name, category, preview_image, description, price, is_active, sort_order)
SELECT 'Creative Elegant','Creative','template-creative.svg','Tampilan elegan dengan aksen kreatif yang tetap profesional.',35000,1,4
WHERE NOT EXISTS (SELECT 1 FROM templates WHERE name='Creative Elegant');

INSERT INTO hero_showcases (template_id, preview_image, title, description, sort_order, is_active, is_featured)
SELECT t.id, NULL, t.name, COALESCE(t.description, ''), t.sort_order, 1,
  CASE WHEN t.id=(SELECT id FROM templates WHERE is_active=1 ORDER BY sort_order,id LIMIT 1) THEN 1 ELSE 0 END
FROM templates t
WHERE t.is_active=1 AND NOT EXISTS (SELECT 1 FROM hero_showcases);

INSERT INTO services (name, description, price, is_active)
SELECT 'CV Bahasa Indonesia','CV profesional dalam bahasa Indonesia yang jelas dan menarik.',75000,1
WHERE NOT EXISTS (SELECT 1 FROM services WHERE name='CV Bahasa Indonesia');
INSERT INTO services (name, description, price, is_active)
SELECT 'CV Bahasa Inggris','CV berbahasa Inggris untuk melamar pekerjaan lokal maupun internasional.',95000,1
WHERE NOT EXISTS (SELECT 1 FROM services WHERE name='CV Bahasa Inggris');
INSERT INTO services (name, description, price, is_active)
SELECT 'CV ATS Friendly','Format CV yang mudah dibaca sistem seleksi dan rekrutmen otomatis.',85000,1
WHERE NOT EXISTS (SELECT 1 FROM services WHERE name='CV ATS Friendly');
