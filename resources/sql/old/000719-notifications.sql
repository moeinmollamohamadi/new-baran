DROP TABLE `notifications`;
ALTER TABLE `users`
    ADD `notifications_config` TEXT NULL AFTER `photo_id`;
