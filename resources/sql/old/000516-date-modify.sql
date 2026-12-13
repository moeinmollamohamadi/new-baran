ALTER TABLE `holes`
    ADD `quality_date_modify` DATE NULL AFTER `ph_date_modify`, ADD `water_level_date_modify` DATE NULL AFTER `quality_date_modify`;

ALTER TABLE `holes`
DROP
`PH`,
  DROP
`ph_date_modify`;


CREATE TABLE `hole_water_quality_history`
(
    `id`         int(11) UNSIGNED NOT NULL,
    `hole_id`    int(11) NOT NULL,
    `value`      int(11) NOT NULL,
    `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
ALTER TABLE `hole_water_quality_history`
    ADD PRIMARY KEY (`id`);
--
ALTER TABLE `hole_water_quality_history`
    MODIFY `id` int (11) UNSIGNED NOT NULL AUTO_INCREMENT;

CREATE TABLE `hole_water_level_history`
(
    `id`         INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `hole_id`    INT(11) NOT NULL,
    `value`      INT      NOT NULL,
    `created_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB;

