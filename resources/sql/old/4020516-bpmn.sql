CREATE TABLE `process_event_history`
(
    `id`               BIGINT(32) UNSIGNED NOT NULL AUTO_INCREMENT,
    `processable_type` VARCHAR(255) NOT NULL,
    `processable_id`   BIGINT(32) UNSIGNED NOT NULL,
    `user_id`          BIGINT(11) UNSIGNED NULL,
    `type`             VARCHAR(255) NOT NULL,
    `data`             LONGTEXT NULL,
    `consumer_id`      BIGINT(32) NULL,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB;
ALTER TABLE `process_event_history` CHANGE `id` `id` BIGINT(32) UNSIGNED NOT NULL AUTO_INCREMENT, CHANGE `type` `type` VARCHAR (255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL AFTER `processable_id`, CHANGE `consumer_id` `consumer_id` BIGINT(32) NULL DEFAULT NULL AFTER `type`;
ALTER TABLE `process_event_history` CHANGE `id` `id` BIGINT(32) UNSIGNED NOT NULL AUTO_INCREMENT, CHANGE `type` `type` VARCHAR (255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL AFTER `id`;

CREATE TABLE `process_activity_history`
(
    `id`               BIGINT(32) UNSIGNED NOT NULL AUTO_INCREMENT,
    `type`             VARCHAR(255) NOT NULL,
    `processable_type` VARCHAR(255) NOT NULL,
    `processable_id`   BIGINT(32) UNSIGNED NOT NULL,
    `user_id`          BIGINT(11) UNSIGNED NULL,
    `data`             LONGTEXT NULL,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB;
