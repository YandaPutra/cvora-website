USE cv_maker;

ALTER TABLE templates
  ADD COLUMN description TEXT NULL AFTER preview_image,
  ADD COLUMN price DECIMAL(12,2) UNSIGNED NOT NULL DEFAULT 0 AFTER description;

ALTER TABLE orders
  ADD COLUMN template_price DECIMAL(12,2) UNSIGNED NOT NULL DEFAULT 0 AFTER template_id;

UPDATE templates
SET price = CASE
  WHEN category = 'ATS Friendly' THEN 40000
  WHEN category = 'Modern' OR category = 'Minimalist' THEN 25000
  WHEN category = 'Professional' THEN 35000
  ELSE 35000
END
WHERE price = 0;

UPDATE templates
SET description = CONCAT('Template ', name, ' untuk tampilan CV yang profesional.')
WHERE description IS NULL OR description = '';

UPDATE orders o
JOIN templates t ON t.id = o.template_id
SET o.template_price = t.price
WHERE o.template_price = 0;
