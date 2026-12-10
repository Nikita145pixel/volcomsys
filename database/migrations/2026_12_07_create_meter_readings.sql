CREATE TABLE IF NOT EXISTS meter_readings (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id BIGINT UNSIGNED NOT NULL,
  meter_type ENUM('cold_water','hot_water') NOT NULL,
  meter_number VARCHAR(64) NOT NULL,
  reading_value DECIMAL(12,3) NOT NULL,
  reading_date DATE NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_meter_user_type_date (user_id, meter_type, reading_date),
  CONSTRAINT fk_meter_readings_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
