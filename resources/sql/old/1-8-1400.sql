ALTER TABLE `advices` CHANGE `text` `text` LONGTEXT CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL;

ALTER TABLE `forecast_agricul_public` CHANGE `text` `text` LONGTEXT CHARACTER SET utf8 COLLATE utf8_persian_ci NULL DEFAULT NULL;

ALTER TABLE `advices` CHANGE `text` `text` LONGTEXT CHARACTER SET utf8 COLLATE utf8_persian_ci NULL DEFAULT NULL;
ALTER TABLE `agriculs`
    ADD `national_code` VARCHAR(50) CHARACTER SET utf8 COLLATE utf8_persian_ci NULL DEFAULT NULL AFTER `Lname`;

