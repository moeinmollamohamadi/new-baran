ALTER TABLE `product_grow_levels`
    ADD `kc` FLOAT(8,3) NOT NULL DEFAULT '1' AFTER `sum_gdd`;
DROP TABLE `product_kc`;
