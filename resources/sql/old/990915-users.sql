ALTER TABLE `users`
    ADD `is_active` BOOLEAN NOT NULL DEFAULT TRUE AFTER `password_api`;
ALTER TABLE `users`
    ADD `name` VARCHAR(200) NULL AFTER `mobile`;
ALTER TABLE `users` CHANGE `name` `name` VARCHAR (200) CHARACTER SET utf8 COLLATE utf8_persian_ci NULL DEFAULT NULL;
