ALTER TABLE `pieces`
    ADD `sat_plat_id` VARCHAR(200) NULL DEFAULT NULL AFTER `hole_id`;
ALTER TABLE `pieces`
    ADD `sat_plat_ndvi` TEXT NULL AFTER `sat_plat_id`, ADD `sat_plat_ndwi` TEXT NULL AFTER `sat_plat_ndvi`;
ALTER TABLE `owrequests`
    ADD `command` VARCHAR(200) NULL AFTER `type`;
UPDATE `owrequests`
SET `title` = 'محاسبه سلامت و تراکم گیاه'
WHERE `owrequests`.`id` = 16;
UPDATE `owrequests`
SET `command` = 'satplat:ndvi'
WHERE `owrequests`.`id` = 16;
UPDATE `owrequests`
SET `command` = 'satplat:ndwi'
WHERE `owrequests`.`id` = 15;
