




ALTER TABLE `setting_notifications` ADD `push_at_default` VARCHAR(255) NULL AFTER `call_at`, ADD `call_at_default` VARCHAR(255) NULL AFTER `push_at_default`, ADD `sms_at_default` VARCHAR(255) NULL AFTER `call_at_default`;
