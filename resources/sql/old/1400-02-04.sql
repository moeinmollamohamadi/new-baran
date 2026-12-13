CREATE TABLE `bargh_ticket`
(
    `id`               INT NOT NULL AUTO_INCREMENT,
    `hole_id`          INT NULL DEFAULT NULL,
    `name`             VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_persian_ci NULL DEFAULT NULL,
    `price`            INT NULL DEFAULT NULL,
    `parvandeh`        VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_persian_ci NULL DEFAULT NULL,
    `id_payment`       VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_persian_ci NULL DEFAULT NULL COMMENT 'شناسه پرداخت',
    `id_ticket`        VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_persian_ci NULL DEFAULT NULL COMMENT 'شناسه قبض',
    `is_pay`           TINYINT(4) NOT NULL DEFAULT '0',
    `link_payment`     VARCHAR(255) NULL DEFAULT NULL,
    `body_contor`      VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_persian_ci NULL DEFAULT NULL,
    `masraf_kol`       INT NOT NULL,
    `payment_deadline` DATE NULL DEFAULT NULL COMMENT 'مهلت پرداخت',
    `from_date`        DATE NULL DEFAULT NULL,
    `to_date`          DATE NULL DEFAULT NULL,
    `refrence_bank`    VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_persian_ci NULL DEFAULT NULL COMMENT 'شماره ارجاع بانک',
    PRIMARY KEY (`id`)
) ENGINE = InnoDB;
UPDATE `device_types`
SET `PIR` = '1'
WHERE `device_types`.`id` = 6
