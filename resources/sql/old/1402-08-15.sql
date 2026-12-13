CREATE TABLE `hole_rain` ( `id` BIGINT NOT NULL AUTO_INCREMENT , `amount_rain` BIGINT NOT NULL COMMENT 'مقدار بارندگی' , `hole_id` BIGINT NOT NULL COMMENT 'آیدی چاه' , `updated_at` DATETIME NULL DEFAULT NULL , `created_at` DATETIME NULL DEFAULT NULL , PRIMARY KEY (`id`)) ENGINE = InnoDB;
ALTER TABLE `hole_rain` ADD `date` DATE NULL DEFAULT NULL AFTER `hole_id`, ADD `time` TIME NULL DEFAULT NULL AFTER `date`, ADD `dev_id` INT NOT NULL AFTER `time`;
ALTER TABLE `hole_rain` CHANGE `amount_rain` `amount_rain` FLOAT(20) NOT NULL COMMENT 'مقدار بارندگی';
ALTER TABLE `hole_rain` CHANGE `dev_id` `dev_id` INT(11) NULL DEFAULT NULL;
ALTER TABLE `hole_rain` CHANGE `date` `start_rain` DATETIME NULL DEFAULT NULL COMMENT 'تاریخ و ساعت شروع بارش', CHANGE `time` `end_rain` DATETIME NULL DEFAULT NULL COMMENT 'تاریخ و ساعت پایان بارش';
INSERT INTO `hole_rain` (`id`, `amount_rain`, `hole_id`, `start_rain`, `end_rain`, `dev_id`, `updated_at`, `created_at`) VALUES (NULL, '2.8', '2169', '2023-11-05 17:42:39', '2023-11-06 23:42:38', NULL, '2023-11-05 21:42:39', '2023-11-05 21:42:39'), (NULL, '3.6', '2170', '2023-11-05 21:42:39', '2023-11-05 23:42:39', NULL, '2023-11-05 21:42:39', '2023-11-05 21:42:39')

