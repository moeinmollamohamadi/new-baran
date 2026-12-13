ALTER TABLE `users` CHANGE `name` `first_name` VARCHAR (200) CHARACTER SET utf8mb3 COLLATE utf8mb3_persian_ci NULL DEFAULT NULL;

ALTER TABLE `users`
    ADD `last_name` VARCHAR(200) NULL AFTER `first_name`, ADD `national_code` VARCHAR(15) NULL AFTER `last_name`, ADD `birth_day` DATE NULL AFTER `national_code`, ADD `township_id` INT(11) NULL AFTER `birth_day`, ADD `postal_code` VARCHAR(15) NULL AFTER `township_id`, ADD `address` TEXT NULL AFTER `postal_code`;

ALTER TABLE `users`
    ADD `gender` BOOLEAN NOT NULL DEFAULT TRUE AFTER `is_active`;

ALTER TABLE `users` CHANGE `last_name` `last_name` VARCHAR (200) CHARACTER SET utf8mb4 COLLATE utf8mb4_persian_ci NULL DEFAULT NULL, CHANGE `address` `address` TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_persian_ci NULL DEFAULT NULL;
