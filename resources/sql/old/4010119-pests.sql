CREATE TABLE `pests`
(
    `id`         INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`       VARCHAR(250) NOT NULL,
    `created_at` DATETIME     NOT NULL,
    `updated_at` DATETIME     NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB;
CREATE TABLE `pest_product`
(
    `id`         int(11) UNSIGNED NOT NULL,
    `pest_id`    int(11) UNSIGNED NOT NULL,
    `product_id` int(11) UNSIGNED NOT NULL,
    `sum_gdd`    float(8, 3
) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `pests` CHANGE `name` `name` VARCHAR (250) CHARACTER SET utf8mb4 COLLATE utf8mb4_persian_ci NOT NULL;

ALTER TABLE `pest_product`
    ADD `census_start` DATETIME NOT NULL AFTER `sum_gdd`, ADD `census_end` DATETIME NOT NULL AFTER `census_start`;
