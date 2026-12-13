



CREATE TABLE `weather_day_summery` (`id` BIGINT(20) NOT NULL AUTO_INCREMENT , `lat` DECIMAL(10,8) NOT NULL , `lon` DECIMAL(10,8) NOT NULL , `hole_id` INT(11) NOT NULL , `created_at` DATE NOT NULL , `tz` VARCHAR(255) NOT NULL COMMENT 'timezone' , `cloud_cover` INT NOT NULL , `humidity` INT NOT NULL , `precipitation` INT NOT NULL , `temp_max` DECIMAL(5,2) NOT NULL , `temp_min` DECIMAL(5,2) NOT NULL , `pressure` INT NOT NULL , `wind_max_speed` DECIMAL(6,2) NOT NULL , `wind_max_dir` INT NOT NULL COMMENT 'cardinal direction,degrees (meteorological)' , PRIMARY KEY (`id`)) ENGINE = InnoDB;


RENAME TABLE `etc_history` TO `daily_average_etc_history`;

ALTER TABLE `users` CHANGE `mobile` `mobile` VARCHAR(11) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL;

ALTER TABLE `groups` DROP INDEX `groups_name_unique`;
ALTER TABLE `groups` DROP INDEX `groups_slug_unique`;

ALTER TABLE `groups` ADD UNIQUE(`slug`, `deleted_at`);

ALTER TABLE `users` ADD `last_activity_at` DATETIME NULL AFTER `last_login_at`;