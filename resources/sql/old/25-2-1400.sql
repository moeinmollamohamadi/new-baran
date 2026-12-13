ALTER TABLE `online_learning`
    ADD `like_number` INT NOT NULL DEFAULT '0' AFTER `updated_at`;

CREATE TABLE `like_online_learning`
(
    `id`       INT NOT NULL AUTO_INCREMENT,
    `ol_id`    INT NULL DEFAULT NULL,
    `agent_id` INT NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB;
