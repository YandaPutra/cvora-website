USE cv_maker;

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

INSERT INTO hero_showcases (template_id, preview_image, title, description, sort_order, is_active, is_featured)
SELECT t.id, NULL, t.name, COALESCE(t.description, ''), t.sort_order, 1,
  CASE WHEN t.id=(SELECT id FROM templates WHERE is_active=1 ORDER BY sort_order,id LIMIT 1) THEN 1 ELSE 0 END
FROM templates t
WHERE t.is_active=1 AND NOT EXISTS (SELECT 1 FROM hero_showcases);
