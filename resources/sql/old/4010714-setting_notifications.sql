CREATE TABLE `setting_notifications`
(
    `id`       INT(11) NOT NULL AUTO_INCREMENT,
    `disabled` BOOLEAN      NOT NULL DEFAULT FALSE,
    `code`     VARCHAR(255) NOT NULL,
    `name`     VARCHAR(255) NOT NULL,
    `type`     VARCHAR(255) NOT NULL,
    `push_at`  VARCHAR(255) NULL DEFAULT '' now '',
    `sms_at`   VARCHAR(255) NULL DEFAULT '' now '',
    `call_at`  VARCHAR(255) NULL DEFAULT '' now '',
    PRIMARY KEY (`id`)
) ENGINE = InnoDB;

ALTER TABLE `setting_notifications` CHANGE `name` `title` VARCHAR (255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL;

