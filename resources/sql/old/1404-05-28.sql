INSERT INTO `setting_notifications` (`id`, `disabled`, `code`, `title`, `type`, `push_at`, `sms_at`, `call_at`, `push_at_default`, `call_at_default`, `sms_at_default`) VALUES (NULL, '0', '2019', 'تغییر نویت آبیاری', 'warning', ' now ', 'now', ' now ', 'now', 'now', 'now');
UPDATE `setting_notifications` SET `push_at` = '', `sms_at` = '', `call_at` = '' WHERE `setting_notifications`.`id` = 78;
UPDATE `setting_notifications` SET `push_at_default` = NULL, `call_at_default` = NULL, `sms_at_default` = NULL WHERE `setting_notifications`.`id` = 78;
UPDATE `setting_notifications` SET `push_at` = 'now', `sms_at` = NULL, `call_at` = NULL, `sms_at_default` = 'now' WHERE `setting_notifications`.`id` = 78;
UPDATE `setting_notifications` SET `push_at_default` = 'now' WHERE `setting_notifications`.`id` = 78;
UPDATE `setting_notifications` SET `title` = 'تغییر نویت آبیاری' WHERE `setting_notifications`.`id` = 78;
UPDATE `setting_notifications` SET `sms_at` = 'now', `call_at` = 'now' WHERE `setting_notifications`.`id` = 78
