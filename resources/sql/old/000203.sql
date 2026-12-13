ALTER TABLE `admins`
    ADD `national_code` VARCHAR(50) NULL AFTER `Sex`, ADD `birthday` DATE NULL AFTER `national_code`, ADD `township_id` INT(11) NULL AFTER `birthday`;
ALTER TABLE `admins`
    ADD `address` VARCHAR(200) NULL AFTER `township_id`;
