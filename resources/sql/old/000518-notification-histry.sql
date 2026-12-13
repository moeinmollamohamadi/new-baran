CREATE TABLE `notification_history`
(
    `id`           INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`      INT(11) UNSIGNED NOT NULL,
    `type`         VARCHAR(50) NOT NULL,
    `title`        VARCHAR(200) NULL,
    `content`      TEXT        NOT NULL,
    `created_at`   DATETIME    NOT NULL,
    `sms_at`       DATETIME NULL,
    `push_at`      DATETIME NULL,
    `seen_at`      DATETIME NULL,
    `scheduled_at` DATETIME    NOT NULL,
    `importance`   INT         NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB;

ALTER TABLE `notification_history`
    ADD `call_at` DATETIME NULL AFTER `push_at`;

ALTER TABLE `notification_history` DROP `importance`;

ALTER TABLE `notification_history` DROP `scheduled_at`;

ALTER TABLE `notification_history`
    ADD `scheduled_call_for` DATETIME NULL AFTER `created_at`, ADD `scheduled_sms_for` DATETIME NULL AFTER `scheduled_call_for`, ADD `scheduled_push_for` DATETIME NULL AFTER `scheduled_sms_for`;

ALTER TABLE `notification_history`
    ADD UNIQUE `notification_history_scheduled_call_for` (`scheduled_call_for`);
ALTER TABLE `notification_history`
    ADD UNIQUE `notification_history_scheduled_sms_for` (`scheduled_sms_for`);
ALTER TABLE `notification_history`
    ADD UNIQUE `notification_history_scheduled_push_for` (`scheduled_push_for`);

ALTER TABLE `notification_history` DROP INDEX `notification_history_scheduled_call_for`, ADD INDEX `notification_history_scheduled_call_for` (`scheduled_call_for`) USING BTREE;
ALTER TABLE `notification_history` DROP INDEX `notification_history_scheduled_push_for`, ADD INDEX `notification_history_scheduled_push_for` (`scheduled_push_for`) USING BTREE;
ALTER TABLE `notification_history` DROP INDEX `notification_history_scheduled_sms_for`, ADD INDEX `notification_history_scheduled_sms_for` (`scheduled_sms_for`) USING BTREE;


