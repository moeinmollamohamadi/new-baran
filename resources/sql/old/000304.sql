CREATE TABLE `device_config_history`
(
    `id`         INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `device_id`  INT(11) UNSIGNED NOT NULL,
    `user_id`    INT(11) UNSIGNED NOT NULL,
    `config`     VARCHAR(254) NOT NULL,
    `created_at` DATETIME     NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB;
