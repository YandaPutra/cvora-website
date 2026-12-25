USE cv_maker;

ALTER TABLE orders
  ADD COLUMN service_price DECIMAL(12,2) UNSIGNED NOT NULL DEFAULT 0 AFTER template_price,
  ADD COLUMN discount_amount DECIMAL(12,2) UNSIGNED NOT NULL DEFAULT 0 AFTER service_price,
  MODIFY COLUMN status ENUM('New Order','Paid','Processing','Revision','Completed') NOT NULL DEFAULT 'New Order';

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

UPDATE orders o
LEFT JOIN templates t ON t.id = o.template_id
LEFT JOIN services s ON s.name = o.cv_type
SET o.template_price = CASE WHEN o.template_price=0 THEN COALESCE(t.price,0) ELSE o.template_price END,
    o.service_price = COALESCE(s.price, 0),
    o.discount_amount = 0
WHERE o.service_price = 0;

INSERT INTO payments (order_id, total_amount, payment_method, status)
SELECT o.id, GREATEST(o.template_price + o.service_price - o.discount_amount, 0), 'QRIS', 'Unpaid'
FROM orders o
LEFT JOIN payments p ON p.order_id = o.id
WHERE p.id IS NULL;
