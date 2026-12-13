CREATE TABLE `conversation_messages`
(
    `id`              INT(11) NOT NULL AUTO_INCREMENT,
    `conversation_id` INT(11) NOT NULL,
    `content`         TEXT     NOT NULL,
    `created_at`      DATETIME NOT NULL,
    `updated_at`      DATETIME NOT NULL,
    PRIMARY KEY (`id`),
    INDEX             `conversation_messages_conversation_id_index` (`conversation_id`)
) ENGINE = InnoDB;

ALTER TABLE `conversation_messages`
    ADD `user_id` INT(11) NOT NULL COMMENT 'sender' AFTER `conversation_id`, ADD INDEX `conversation_messages_conversation_user_id_index` (`user_id`);

ALTER TABLE `conversation_messages`
    ADD `seen_at` DATETIME NULL AFTER `content`;

