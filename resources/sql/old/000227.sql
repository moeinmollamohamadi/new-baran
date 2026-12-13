DELETE
FROM `agentholes`
WHERE (select id from agents where id = agentholes.agent_id) is null;
ALTER TABLE `conversation_messages` CHANGE `content` `content` TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_persian_ci NOT NULL;
ALTER TABLE `users`
    ADD `password_owner` VARCHAR(255) NULL AFTER `password`;
ALTER TABLE `users`
    ADD `username` VARCHAR(100) NULL AFTER `name`;
ALTER TABLE `users`
    ADD `photo_id` INT(11) NULL DEFAULT NULL AFTER `last_login_at`;
ALTER TABLE `users` CHANGE `username` `username` VARCHAR (100) CHARACTER SET utf8mb4 COLLATE utf8mb4_persian_ci NULL DEFAULT NULL;

