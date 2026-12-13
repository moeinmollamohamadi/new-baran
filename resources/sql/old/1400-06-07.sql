CREATE TABLE `forecast_technical_owner_accept`
(
    `id`            INT NOT NULL AUTO_INCREMENT,
    `owner_id`      INT(11) NOT NULL,
    `forecast_t_id` INT(11) NOT NULL,
    `updated_at`    DATETIME NULL,
    `created_at`    DATETIME NULL,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB;
CREATE TABLE `forecast_public_owner_accept`
(
    `id`            INT NOT NULL AUTO_INCREMENT,
    `owner_id`      INT(11) NOT NULL,
    `forecast_p_id` INT(11) NOT NULL,
    `updated_at`    DATETIME NULL,
    `created_at`    DATETIME NULL,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB;
CREATE TABLE `advice_owner_accept`
(
    `id`         INT NOT NULL AUTO_INCREMENT,
    `owner_id`   INT(11) NOT NULL,
    `advice_id`  INT(11) NOT NULL,
    `updated_at` DATETIME NULL,
    `created_at` DATETIME NULL,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB;

