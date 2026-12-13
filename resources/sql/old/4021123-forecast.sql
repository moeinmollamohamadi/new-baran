




CREATE TABLE `weather_forecasts` (`id` BIGINT NOT NULL AUTO_INCREMENT , `location` POINT NOT NULL , `min_temp` FLOAT(8,5) NOT NULL , `max_temp` FLOAT(8,5) NOT NULL , `max_wind_speed` FLOAT(8,5) NOT NULL , `rain_chance` FLOAT(8,5) NOT NULL , `snow_chance` FLOAT(8,5) NOT NULL , `created_at` DATETIME NOT NULL , PRIMARY KEY (`id`)) ENGINE = InnoDB;

ALTER TABLE `weather_forecasts` ADD SPATIAL `weather_forecast_location_index` (`location`);

DROP TABLE `factors`, `factor_items`;

ALTER TABLE `holes` ADD `accuweather_location_key` VARCHAR(255) NULL AFTER `is_active`;
ALTER TABLE `holes` ADD `accuweather_location_data` JSON NULL AFTER `accuweather_location_key`;
ALTER TABLE `pieces` ADD `accuweather_location_key` VARCHAR(255) NULL AFTER `level_services`;
ALTER TABLE `pieces` ADD `accuweather_location_data` JSON NULL AFTER `accuweather_location_key`;

ALTER TABLE `weather_forecasts` ADD `provider` VARCHAR(255) NOT NULL AFTER `id`;

ALTER TABLE `weather_forecasts` ADD `effective_at` TIMESTAMP NOT NULL AFTER `snow_chance`;
ALTER TABLE `weather_forecasts` CHANGE `created_at` `created_at` TIMESTAMP NOT NULL;
ALTER TABLE `weather_forecasts` ADD INDEX(`provider`);
ALTER TABLE `weather_forecasts` ADD `timerange` VARCHAR(255) NOT NULL AFTER `provider`, ADD INDEX (`timerange`);
ALTER TABLE `weather_forecasts` ADD INDEX(`effective_at`);

ALTER TABLE `weather_forecasts` CHANGE `max_wind_speed` `wind_speed` FLOAT(8,5) NOT NULL;
ALTER TABLE `weather_forecasts` ADD `wind_degrees` INT NULL AFTER `wind_speed`;
ALTER TABLE `weather_forecasts` ADD `extra` JSON NULL AFTER `created_at`;