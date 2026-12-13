




CREATE TABLE `weather_api` (`id` BIGINT NOT NULL AUTO_INCREMENT , `location` POINT NOT NULL , `min_temp` FLOAT(8,5) NOT NULL , `max_temp` FLOAT(8,5) NOT NULL , `max_wind_speed` FLOAT(8,5) NOT NULL , `rain_chance` FLOAT(8,5) NOT NULL , `snow_chance` FLOAT(8,5) NOT NULL , `created_at` DATETIME NOT NULL , PRIMARY KEY (`id`)) ENGINE = InnoDB;


ALTER TABLE `weather_api` ADD `provider` VARCHAR(255) NOT NULL AFTER `id`;

ALTER TABLE `weather_api` ADD `effective_at` TIMESTAMP NOT NULL AFTER `snow_chance`;
ALTER TABLE `weather_api` CHANGE `created_at` `created_at` TIMESTAMP NOT NULL;
ALTER TABLE `weather_api` ADD INDEX(`provider`);
ALTER TABLE `weather_api` ADD `timerange` VARCHAR(255) NOT NULL AFTER `provider`, ADD INDEX (`timerange`);
ALTER TABLE `weather_api` ADD INDEX(`effective_at`);

ALTER TABLE `weather_api` CHANGE `max_wind_speed` `wind_speed` FLOAT(8,5) NOT NULL;
ALTER TABLE `weather_api` ADD `wind_degrees` INT NULL AFTER `wind_speed`;
ALTER TABLE `weather_api` ADD `extra` JSON NULL AFTER `created_at`;
ALTER TABLE `weather_api`DROP `effective_at`;
ALTER TABLE `weather_api`DROP `created_at`;
ALTER TABLE `weather_api` ADD `created_at` DATETIME NULL DEFAULT NULL AFTER `extra`, ADD `updated_at` DATETIME NULL DEFAULT NULL AFTER `created_at`;
ALTER TABLE `weather_api` ADD `temp` DOUBLE NULL DEFAULT NULL COMMENT 'c' AFTER `max_temp`, ADD `dewpoint` DOUBLE NULL DEFAULT NULL COMMENT 'c' AFTER `temp`, ADD `pressure` DOUBLE NULL DEFAULT NULL COMMENT 'millibars' AFTER `dewpoint`, ADD `uv` DOUBLE NULL DEFAULT NULL AFTER `pressure`, ADD `humidity` DOUBLE NULL DEFAULT NULL COMMENT '%' AFTER `uv`, ADD `cloud_cover` DOUBLE NULL DEFAULT NULL COMMENT '%' AFTER `humidity`;
ALTER TABLE `weather_api` CHANGE `rain_chance` `rain_chance` FLOAT(8,5) NOT NULL COMMENT '%', CHANGE `snow_chance` `snow_chance` FLOAT(8,5) NOT NULL COMMENT '%';
ALTER TABLE `weather_api` CHANGE `min_temp` `min_temp` FLOAT(8,5) NOT NULL COMMENT 'c', CHANGE `max_temp` `max_temp` FLOAT(8,5) NOT NULL COMMENT 'c', CHANGE `temp` `temp` FLOAT NULL DEFAULT NULL COMMENT 'c', CHANGE `dewpoint` `dewpoint` FLOAT NULL DEFAULT NULL COMMENT 'c', CHANGE `pressure` `pressure` FLOAT NULL DEFAULT NULL COMMENT 'millibars', CHANGE `uv` `uv` FLOAT NULL DEFAULT NULL, CHANGE `humidity` `humidity` FLOAT NULL DEFAULT NULL COMMENT '%', CHANGE `cloud_cover` `cloud_cover` FLOAT NULL DEFAULT NULL COMMENT '%', CHANGE `wind_speed` `wind_speed` FLOAT(8,5) NOT NULL COMMENT 'km/h', CHANGE `wind_degrees` `wind_degrees` INT NULL DEFAULT NULL COMMENT 'degree', CHANGE `extra` `extra` JSON NULL DEFAULT NULL COMMENT 'json', CHANGE `created_at` `created_at` DATETIME NULL DEFAULT NULL COMMENT 'زمان ثبت', CHANGE `updated_at` `updated_at` DATETIME NULL DEFAULT NULL COMMENT 'زمان دریافت داده از api';
ALTER TABLE `weather_api` CHANGE `min_temp` `min_temp` FLOAT(8,5) NULL DEFAULT NULL COMMENT 'c', CHANGE `max_temp` `max_temp` FLOAT(8,5) NULL DEFAULT NULL COMMENT 'c', CHANGE `wind_speed` `wind_speed` FLOAT(8,5) NULL DEFAULT NULL COMMENT 'km/h', CHANGE `rain_chance` `rain_chance` FLOAT(8,5) NULL DEFAULT NULL COMMENT '%', CHANGE `snow_chance` `snow_chance` FLOAT(8,5) NULL DEFAULT NULL COMMENT '%';
ALTER TABLE `weather_api` ADD `hole_id` BIGINT NOT NULL COMMENT 'ایدی چاه' AFTER `id`;
ALTER TABLE `weather_api` ADD `icon` VARCHAR(10000) NULL DEFAULT NULL AFTER `provider`;