CREATE TABLE `alert_soil_moisture` (`id` INT NOT NULL AUTO_INCREMENT , `soil_moisture_id` INT NOT NULL , `value` INT NOT NULL , `updated_at` DATETIME NULL DEFAULT NULL , `created_at` DATETIME NULL DEFAULT NULL , PRIMARY KEY (`id`)) ENGINE = InnoDB;
ALTER TABLE `alert_soil_moisture` CHANGE `soil_moisture_id` `sensor_id` INT NOT NULL;
ALTER TABLE `alert_soil_moisture` ADD `temp` DOUBLE NULL DEFAULT NULL AFTER `value`;
ALTER TABLE `alert_soil_moisture` ADD `alert_rotobat` TINYINT NULL DEFAULT NULL AFTER `temp`;
ALTER TABLE `alert_soil_moisture` CHANGE `alert_rotobat` `alert_rotobat` TINYINT NULL DEFAULT '0' COMMENT 'درصورت وجود هشدار با کد 30 که مقدار رطوبت خاک زیر 30درصد را بر میگرداند این فیبد یک میشود در غیر این صورت صفر است';