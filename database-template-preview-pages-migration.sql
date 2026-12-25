USE cv_maker;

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
