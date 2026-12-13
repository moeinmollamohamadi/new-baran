ALTER TABLE `agriculs`
    ADD `center_code` VARCHAR(20) CHARACTER SET utf8 COLLATE utf8_persian_ci NULL DEFAULT NULL AFTER `national_code`;
ALTER TABLE `agriculs`
    ADD `shaba` VARCHAR(25) CHARACTER SET utf8 COLLATE utf8_persian_ci NULL DEFAULT NULL AFTER `center_code`;
CREATE TABLE `question`
(
    `id`         INT NOT NULL AUTO_INCREMENT,
    `question`   MEDIUMTEXT CHARACTER SET utf8 COLLATE utf8_persian_ci NOT NULL,
    `answer`     LONGTEXT CHARACTER SET utf8 COLLATE utf8_persian_ci NOT NULL,
    `updated_at` DATETIME NULL DEFAULT NULL,
    `created_at` DATETIME NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB;
