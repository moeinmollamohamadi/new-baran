CREATE TABLE `illness_report`
(
    `id`         INT           NOT NULL AUTO_INCREMENT,
    `title`      VARCHAR(500)  NOT NULL,
    `des`        VARCHAR(1000) NOT NULL,
    `owner_id`   INT           NOT NULL,
    `file_id`    BIGINT        NOT NULL,
    `updated_at` DATETIME NULL DEFAULT NULL,
    `created_at` DATETIME NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB;
ALTER TABLE `illness_report` CHANGE `des` `des` VARCHAR (1000) CHARACTER SET utf8 COLLATE utf8_persian_ci NULL DEFAULT NULL;
