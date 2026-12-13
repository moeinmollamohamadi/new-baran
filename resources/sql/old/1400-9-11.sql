ALTER TABLE `agricul-registration`
    ADD `madrak` VARCHAR(255) NULL DEFAULT NULL AFTER `created_at`;

ALTER TABLE `agricul-registration` CHANGE `madrak` `madrak` VARCHAR (255) CHARACTER SET utf32 COLLATE utf32_persian_ci NULL DEFAULT NULL;

ALTER TABLE `advices`
    ADD `reason_refused` VARCHAR(255) NULL DEFAULT NULL AFTER `is_refused`;

