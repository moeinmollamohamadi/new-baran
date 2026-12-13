CREATE TABLE `grow_level_history`
(
    `id`            BIGINT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `piece_id`      BIGINT(11) NOT NULL,
    `grow_level_id` BIGINT(11) NOT NULL,
    `created_at`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB;
DROP TABLE ` growlevel`;
CREATE TABLE `gdd_history`
(
    `id`         BIGINT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `hole_id`    BIGINT(11) NOT NULL,
    `product_id` BIGINT(11) NOT NULL,
    `gdd`        BIGINT(11) NOT NULL,
    `date`       DATE     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB;
ALTER TABLE `gdd_history` CHANGE `gdd` `gdd` FLOAT (12,3) NOT NULL;
