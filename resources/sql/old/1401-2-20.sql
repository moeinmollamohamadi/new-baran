CREATE TABLE `cloudcover`
(
    `id`         INT      NOT NULL AUTO_INCREMENT,
    `hole-id`    INT      NOT NULL,
    `cloudcover` INT      NOT NULL,
    `updated_at` DATETIME NOT NULL,
    `created_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB;
ALTER TABLE `cloudcover` CHANGE `hole-id` `hole_id` INT (11) NOT NULL;
