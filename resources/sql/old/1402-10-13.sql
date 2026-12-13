ALTER TABLE `device_types` ADD `data_loger` TINYINT NOT NULL DEFAULT '1' COMMENT 'این دستگاه دیتالاگردارد یا نه' AFTER `rotobat_soil`;
UPDATE `device_types` SET `data_loger` = '0' WHERE `device_types`.`id` = 7
UPDATE `device_types` SET `data_loger` = '0' WHERE `device_types`.`id` = 8
UPDATE `device_types` SET `data_loger` = '0' WHERE `device_types`.`id` = 9
UPDATE `device_types` SET `data_loger` = '0' WHERE `device_types`.`id` = 10