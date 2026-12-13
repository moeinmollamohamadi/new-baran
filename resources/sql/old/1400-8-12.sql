CREATE TABLE `agricul-registration`
(
    `id`            INT                                                     NOT NULL AUTO_INCREMENT,
    `Name`          VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_persian_ci NOT NULL,
    `Lname`         VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_persian_ci NOT NULL,
    `national_code` VARCHAR(50) CHARACTER SET utf8 COLLATE utf8_persian_ci  NOT NULL,
    `sex`           VARCHAR(50) CHARACTER SET utf8 COLLATE utf8_persian_ci NULL DEFAULT NULL,
    `mobile`        INT(11) NOT NULL,
    `updated_at`    DATETIME NULL DEFAULT NULL,
    `created_at`    DATETIME NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB;

ALTER TABLE `agricul-registration` DROP INDEX `mobile`, ADD UNIQUE `mobile` (`mobile`) USING BTREE;

ALTER TABLE `agricul-registration` CHANGE `mobile` `mobile` INT (11) NOT NULL AFTER `id`;
ALTER TABLE `agricul-registration`
    ADD `madrak` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_persian_ci NULL DEFAULT NULL AFTER `national_code`;
ALTER TABLE `agricul-registration` CHANGE `mobile` `mobile` VARCHAR (255) CHARACTER SET utf8 COLLATE utf8_persian_ci NOT NULL;

ALTER TABLE `agricul-registration` DROP INDEX `mobile`;

ALTER TABLE `agricul-registration` DROP COLUMN `sex`;

ALTER TABLE `agricul-registration` CHANGE `Name` `first_name` VARCHAR (255) CHARACTER SET utf8 COLLATE utf8_persian_ci NOT NULL, CHANGE `Lname` `last_name` VARCHAR (255) CHARACTER SET utf8 COLLATE utf8_persian_ci NOT NULL;

ALTER TABLE `agricul-registration` CHANGE `national_code` `national_code` VARCHAR (50) CHARACTER SET utf8 COLLATE utf8_persian_ci NULL DEFAULT NULL;

ALTER TABLE `advices`
    ADD `title` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_persian_ci NULL DEFAULT NULL AFTER `agent_id`;
