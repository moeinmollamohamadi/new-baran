CREATE TABLE `waterlevel_configs` (`id` INT NOT NULL AUTO_INCREMENT , `device_id` BIGINT NOT NULL , `mobile` VARCHAR(11) CHARACTER SET utf8mb3 COLLATE utf8mb3_persian_ci NOT NULL , `key` VARCHAR(500) CHARACTER SET utf16 COLLATE utf16_persian_ci NOT NULL , `lasted_command` VARCHAR(50) CHARACTER SET utf16 COLLATE utf16_persian_ci NOT NULL , `updated_at` DATETIME NULL DEFAULT NULL , `created_at` DATETIME NULL DEFAULT NULL , PRIMARY KEY (`id`)) ENGINE = InnoDB;
ALTER TABLE `waterlevel_configs` CHANGE `device_id` `device_id` INT NOT NULL;

CREATE TABLE `soil_moisture_configs` (`id` INT NOT NULL AUTO_INCREMENT , `device_id` BIGINT NOT NULL , `mobile` VARCHAR(11) CHARACTER SET utf8mb3 COLLATE utf8mb3_persian_ci NOT NULL , `key` VARCHAR(500) CHARACTER SET utf16 COLLATE utf16_persian_ci NOT NULL , `lasted_command` VARCHAR(50) CHARACTER SET utf16 COLLATE utf16_persian_ci NOT NULL , `updated_at` DATETIME NULL DEFAULT NULL , `created_at` DATETIME NULL DEFAULT NULL , PRIMARY KEY (`id`)) ENGINE = InnoDB;
ALTER TABLE `soil_moisture_configs` CHANGE `device_id` `device_id` INT NOT NULL;

CREATE TABLE `device_loger_configs` (`id` INT NOT NULL AUTO_INCREMENT , `device_id` BIGINT NOT NULL , `mobile` VARCHAR(11) CHARACTER SET utf8mb3 COLLATE utf8mb3_persian_ci NOT NULL , `key` VARCHAR(500) CHARACTER SET utf16 COLLATE utf16_persian_ci NOT NULL , `lasted_command` VARCHAR(50) CHARACTER SET utf16 COLLATE utf16_persian_ci NOT NULL , `updated_at` DATETIME NULL DEFAULT NULL , `created_at` DATETIME NULL DEFAULT NULL , PRIMARY KEY (`id`)) ENGINE = InnoDB;
ALTER TABLE `device_loger_configs` CHANGE `device_id` `device_id` INT NOT NULL;

CREATE TABLE `controlpump_configs` (`id` INT NOT NULL AUTO_INCREMENT , `device_id` BIGINT NOT NULL , `mobile` VARCHAR(11) CHARACTER SET utf8mb3 COLLATE utf8mb3_persian_ci NOT NULL , `key` VARCHAR(500) CHARACTER SET utf16 COLLATE utf16_persian_ci NOT NULL , `lasted_command` VARCHAR(50) CHARACTER SET utf16 COLLATE utf16_persian_ci NOT NULL , `updated_at` DATETIME NULL DEFAULT NULL , `created_at` DATETIME NULL DEFAULT NULL , PRIMARY KEY (`id`)) ENGINE = InnoDB;
ALTER TABLE `controlpump_configs` CHANGE `device_id` `device_id` INT NOT NULL;
