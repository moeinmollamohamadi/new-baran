ALTER TABLE `data_device_water_level` ADD `volt_solar` FLOAT NULL DEFAULT NULL COMMENT 'ولتاژسولار [0.0،12.0]' AFTER `anten`, ADD `temp` BIGINT NULL DEFAULT NULL COMMENT 'دما(سانتی متر)' AFTER `volt_solar`, ADD `astane` BIGINT NULL DEFAULT NULL COMMENT 'آستانه تغییر(پیش فرض 10 سانتی متر)' AFTER `temp`;
ALTER TABLE `data_device_water_level` CHANGE `astane` `astane` BIGINT NULL DEFAULT '10' COMMENT 'آستانه تغییر(پیش فرض 10 سانتی متر)';
ALTER TABLE `data_soil_moisture` ADD `value2` INT NULL DEFAULT NULL COMMENT 'رطوبت سنسوردوم' AFTER `value`;
ALTER TABLE `data_soil_moisture` ADD `volt_solar` FLOAT NULL DEFAULT NULL COMMENT 'ولتاژسولار [0.0،12.0]' AFTER `value2`;
ALTER TABLE `data_soil_moisture`  ADD `astane` BIGINT NULL DEFAULT NULL COMMENT 'آستانه تغییر(پیش فرض 10 سانتی متر)' AFTER `temp`;
ALTER TABLE `data_soil_moisture` ADD `anten` INT NULL DEFAULT NULL COMMENT 'درصدآنتن دستگاه' AFTER `temp`, ADD `sim_charge` INT NULL DEFAULT NULL COMMENT ' درصد شارژباطری' AFTER `anten`;
ALTER TABLE `data_soil_moisture` CHANGE `temp` `temp` DOUBLE NULL DEFAULT NULL COMMENT 'دمای خاک';
ALTER TABLE `data_soil_moisture` CHANGE `volt_solar` `volt_solar` DOUBLE NULL DEFAULT NULL COMMENT 'ولتاژسولار [0.0،12.0]';
ALTER TABLE `data_device_water_level` CHANGE `volt_solar` `volt_solar` DOUBLE NULL DEFAULT NULL COMMENT 'ولتاژسولار [0.0،12.0]';
ALTER TABLE `data_soil_moisture` CHANGE `astane` `astane` BIGINT NULL DEFAULT '10' COMMENT 'آستانه تغییر(پیش فرض 10 سانتی متر)';

