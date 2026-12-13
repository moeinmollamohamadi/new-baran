DELETE FROM `setting_notifications` WHERE `setting_notifications`.`id` = 16;
UPDATE `setting_notifications` SET `title` = 'قطع برق کنترل پمپ' WHERE `setting_notifications`.`id` = 2;
UPDATE `setting_notifications` SET `title` = 'وصل برق کنترل پمپ' WHERE `setting_notifications`.`id` = 6;
UPDATE `setting_notifications` SET `title` = 'نوسان برق کنترل پمپ' WHERE `setting_notifications`.`id` = 10;
INSERT INTO `setting_notifications` (`id`, `disabled`, `code`, `title`, `type`, `push_at`, `sms_at`, `call_at`, `push_at_default`, `call_at_default`, `sms_at_default`) VALUES (NULL, '0', '1055', 'وصل برق دیتالاگر', '', ' now ', 'now', ' now ', NULL, NULL, NULL), (NULL, '0', '1044', 'قطع برق دیتالاگر', '', ' now ', 'now', ' now ', NULL, NULL, NULL);
UPDATE `setting_notifications` SET `type` = 'warning' WHERE `setting_notifications`.`id` = 74;
UPDATE `setting_notifications` SET `type` = 'warning' WHERE `setting_notifications`.`id` = 75;
INSERT INTO `setting_notifications` (`id`, `disabled`, `code`, `title`, `type`, `push_at`, `sms_at`, `call_at`, `push_at_default`, `call_at_default`, `sms_at_default`) VALUES (NULL, '0', '1040', 'شارژ باتری کنترل پمپ', 'warning', ' now ', 'now', ' now ', NULL, NULL, NULL);

