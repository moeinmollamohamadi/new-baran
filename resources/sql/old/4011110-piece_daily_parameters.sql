CREATE TABLE `piece_daily_parameters`
(
    `id`                        INT(11) NOT NULL AUTO_INCREMENT,
    `piece_id`                  INT(11) NOT NULL,
    `product_id`                INT(11) NOT NULL,
    `date`                      DATE NOT NULL,
    `rizesh_javane_probability` FLOAT(5, 3
) NULL ,  PRIMARY KEY (`id`), INDEX `piece_daily_parameters_piece_id_product_id_date_index` (`piece_id`, `date`, `product_id`)) ENGINE = InnoDB;
