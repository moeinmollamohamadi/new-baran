ALTER TABLE `owrequests`
    ADD `is_enabled` BOOLEAN NOT NULL DEFAULT TRUE AFTER `type`;
INSERT INTO `owrequests` (`id`, `title`, `Price`, `Zaman`, `type`, `is_enabled`)
VALUES (NULL, 'محاسبه تنش ابی', '0', NULL, NULL, '1'),
       (NULL, 'محاسبه سلامت گیاه', NULL, NULL, NULL, '1');
UPDATE `owrequests`
SET `is_enabled`=0
WHERE `id` in (11, 14, 9, 1, 5, 7);

