ALTER TABLE `ownernafaghe`
    ADD `creat_at` DATETIME NULL DEFAULT NULL AFTER `Bank_ref`, ADD `update_at` DATETIME NULL DEFAULT NULL AFTER `creat_at`;
ALTER TABLE `ownernafaghe` CHANGE `creat_at` `created_at` DATETIME NULL DEFAULT NULL, CHANGE `update_at` `updated_at` DATETIME NULL DEFAULT NULL;
ALTER TABLE `ownernafaghe`
    ADD `hole_id` INT(11) NOT NULL AFTER `oid`;

ALTER TABLE `agentnafaghe`
    ADD `created_at` DATETIME NULL DEFAULT NULL AFTER `description`, ADD `updated_at` DATETIME NULL DEFAULT NULL AFTER `created_at`;
ALTER TABLE `agentnafaghe`
    ADD `sum_price` INT(11) NOT NULL AFTER `unitPrice`;
ALTER TABLE `agentnafaghe`
    ADD `title` VARCHAR(255) NOT NULL AFTER `hid`;
ALTER TABLE `agentnafaghe` CHANGE `title` `title` VARCHAR (255) CHARACTER SET utf8 COLLATE utf8_persian_ci NOT NULL;
