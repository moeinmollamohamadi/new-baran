CREATE TABLE `empirical_frostbite_history`
(
    `id`          INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `piece_id`    INT(11) UNSIGNED NOT NULL,
    `hole_id`     INT(11) UNSIGNED NOT NULL,
    `possibility` FLOAT(8, 3
) NOT NULL , `location` POINT NOT NULL , `created_at` DATETIME NOT NULL , PRIMARY KEY (`id`)) ENGINE = InnoDB;
