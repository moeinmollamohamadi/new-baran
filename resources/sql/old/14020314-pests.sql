DROP TABLE `pest_history`;
DROP TABLE `pest_acceptances`;

ALTER TABLE `pest_reports` DROP `owner_id`, DROP `piece_id`, DROP `hole_id`, DROP `start_at`, DROP `end_at`;
ALTER TABLE `pest_reports`
    ADD `product_id` INT(11) UNSIGNED NOT NULL AFTER `created_at`, ADD `effective_radius` INT(11) UNSIGNED NOT NULL AFTER `product_id`;
ALTER TABLE `pest_reports`
    ADD `latitude` DECIMAL(10, 8) NOT NULL AFTER `effective_radius`, ADD `longitude` DECIMAL(11,8) NOT NULL AFTER `latitude`;
ALTER TABLE `pest_reports`
    ADD `object_type` VARCHAR(200) NOT NULL AFTER `longitude`, ADD `object_details` LONGTEXT NULL AFTER `object_type`;
ALTER TABLE `pest_reports` CHANGE `product_id` `product_id` INT (11) UNSIGNED NOT NULL AFTER `pest_id`, CHANGE `object_type` `object_type` VARCHAR (200) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL AFTER `product_id`, CHANGE `object_id` `object_id` INT (11) UNSIGNED NOT NULL AFTER `object_type`, CHANGE `object_details` `object_details` LONGTEXT CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL AFTER `object_id`, CHANGE `latitude` `latitude` DECIMAL (10,8) NOT NULL AFTER `object_details`, CHANGE `longitude` `longitude` DECIMAL (11,8) NOT NULL AFTER `latitude`, CHANGE `effective_radius` `effective_radius` INT (11) UNSIGNED NOT NULL AFTER `longitude`
ALTER TABLE `pest_reports` CHANGE `effective_radius` `effective_radius` INT (11) UNSIGNED NOT NULL COMMENT 'meters';
ALTER TABLE `pest_reports` CHANGE `created_at` `occurs_date` DATETIME NOT NULL;
ALTER TABLE `pest_reports` CHANGE `occurs_date` `occurs_date` DATE NOT NULL;
ALTER TABLE `pest_gdd_history`
    ADD `product_id` INT(11) UNSIGNED NOT NULL AFTER `pest_id`;
