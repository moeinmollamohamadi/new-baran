UPDATE `setting_notifications`
SET
    `title` = 'تایید افت کشاورز',
    `type` = 'warning',
    `push_at` = 'now',
    `sms_at` = 'now',
    `call_at` = NULL,
    `push_at_default` = 'now',
    `sms_at_default` = 'now',
    `call_at_default` = NULL,
    `disabled` = 0
WHERE `code` = '3001';


INSERT INTO `setting_notifications` (
    `code`,
    `title`,
    `type`,
    `push_at`,
    `sms_at`,
    `call_at`,
    `push_at_default`,
    `sms_at_default`,
    `call_at_default`,
    `disabled`
) VALUES (
             '3004',
             'تایید افت کارشناس',
             'warning',
             'now',
             'now',
             NULL,
             '10:00:00',
             '10:00:00',
             '10:00:00',
             0
         );
ALTER TABLE `setting_notifications` CHANGE `title` `title` VARCHAR(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_persian_ci NOT NULL;
ALTER TABLE `setting_notifications` CHANGE `code` `code` VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_persian_ci NOT NULL;