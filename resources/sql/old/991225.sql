ALTER TABLE `online_learning`
DROP
`text`,
  DROP
`pic1`,
  DROP
`pic2`,
  DROP
`pic3`,
  DROP
`pic4`;

ALTER TABLE `online_learning`
    ADD `content` TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_persian_ci NOT NULL AFTER `title`;

ALTER TABLE `online_learning` CHANGE `title` `title` VARCHAR (1000) CHARACTER SET utf8 COLLATE utf8_persian_ci NOT NULL;
ALTER TABLE `online_learning` CHANGE `agricul_id` `agricul_id` INT NOT NULL;


CREATE TABLE `conversations`
(
    `id`         BIGINT(11) NOT NULL AUTO_INCREMENT,
    `user_id`    BIGINT(11) NOT NULL,
    `contact_id` BIGINT(11) NOT NULL,
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    INDEX        `conversations_user_id_index` (`user_id`),
    INDEX        `conversation_contact_id_index` (`contact_id`)
) ENGINE = InnoDB;

