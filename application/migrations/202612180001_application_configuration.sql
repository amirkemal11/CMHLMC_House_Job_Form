CREATE TABLE IF NOT EXISTS application_form_settings (
  id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
  enabled TINYINT(1) NOT NULL DEFAULT 1,
  deadline DATE NULL,
  induction_no INT UNSIGNED NOT NULL DEFAULT 7
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS application_form_configuration (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  parent_id BIGINT UNSIGNED NULL,
  item_type VARCHAR(32) NOT NULL,
  item_key VARCHAR(100) NOT NULL,
  label VARCHAR(255) NOT NULL,
  enabled TINYINT(1) NOT NULL DEFAULT 1,
  required TINYINT(1) NOT NULL DEFAULT 0,
  sort_order INT NOT NULL DEFAULT 0,
  number_value DECIMAL(12,2) NULL,
  minimum_value DECIMAL(12,2) NULL,
  maximum_value DECIMAL(12,2) NULL,
  text_value TEXT NULL,
  KEY idx_application_configuration_parent (parent_id, item_type, enabled),
  UNIQUE KEY uq_application_configuration_item (parent_id, item_type, item_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
