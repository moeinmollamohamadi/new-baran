ALTER TABLE `pest_product`
    ADD `gdd_temp_limit` FLOAT(8,3) NOT NULL DEFAULT '32' AFTER `updated_at`, ADD `gdd_temp_base` FLOAT (8,3) NOT NULL DEFAULT '9.5' AFTER `gdd_temp_limit`, ADD `peak_1` FLOAT (8,3) NOT NULL DEFAULT '1000' AFTER `gdd_temp_base`, ADD `peak_2` FLOAT (8,3) NOT NULL DEFAULT '1000' AFTER `peak_1`, ADD `peak_3` FLOAT (8,3) NOT NULL DEFAULT '1000' AFTER `peak_2`, ADD `peak_4` FLOAT (8,3) NOT NULL DEFAULT '1000' AFTER `peak_3`;

RENAME
TABLE `gdd_history` TO `product_gdd_history`;

CREATE TABLE `pest_gdd_history`
(
    `id`      bigint(11) UNSIGNED NOT NULL,
    `hole_id` bigint(11) NOT NULL,
    `pest_id` bigint(11) NOT NULL,
    `gdd`     float(12, 3
) NOT NULL,
  `date` date NOT NULL DEFAULT current_timestamp(),
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;


CREATE TABLE `pest_sum_gdd`
(
    `id`      bigint(11) UNSIGNED NOT NULL,
    `hole_id` bigint(11) NOT NULL,
    `pest_id` bigint(11) NOT NULL,
    `gdd`     float(12, 3
) NOT NULL,
  `date` date NOT NULL DEFAULT current_timestamp(),
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

ALTER TABLE `pest_sum_gdd` CHANGE `gdd` `sum_gdd` FLOAT (12,3) NOT NULL, CHANGE `date` `last_date` DATE NOT NULL DEFAULT CURRENT_TIMESTAMP;
ALTER TABLE `pest_product` DROP `sum_gdd`;
ALTER TABLE `pest_product`
    ADD `at_census` BOOLEAN NOT NULL DEFAULT FALSE AFTER `census_end`;
ALTER TABLE `pest_sum_gdd`
    ADD `product_id` BIGINT(11) NOT NULL AFTER `pest_id`;

