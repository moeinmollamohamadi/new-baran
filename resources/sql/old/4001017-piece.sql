ALTER TABLE `pieces`
    ADD `last_ab_at` DATETIME NULL AFTER `gdd_date`, ADD `last_ab_sum` FLOAT(20,2) NULL AFTER `last_ab_at`;
ALTER TABLE `pieces`
    ADD `last_level_id` BIGINT(11) UNSIGNED NULL AFTER `gdd_date`;
ALTER TABLE `pieces`
    ADD `sat_plat_ndvi_at` DATETIME NULL AFTER `sat_plat_ndwi`, ADD `sat_plat_ndwi_at` DATETIME NULL AFTER `sat_plat_ndvi_at`;
