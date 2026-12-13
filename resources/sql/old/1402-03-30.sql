CREATE TABLE `api_json`
(
    `id`         INT                                                     NOT NULL AUTO_INCREMENT,
    `lat`        VARCHAR(500) CHARACTER SET utf8 COLLATE utf8_persian_ci NOT NULL,
    `lon`        VARCHAR(500) CHARACTER SET utf8 COLLATE utf8_persian_ci NOT NULL,
    `json`       LONGTEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
    `created_at` DATETIME NULL DEFAULT NULL,
    `updated_at` DATETIME NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB;
ALTER TABLE `api_json`
    ADD `today_color` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_persian_ci NULL DEFAULT NULL AFTER `json`, ADD `tomorrow_color` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_persian_ci NULL DEFAULT NULL AFTER `today_color`, ADD `two_days_later_color` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_persian_ci NULL DEFAULT NULL AFTER `tomorrow_color`;
