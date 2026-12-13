ALTER TABLE `holes` ADD `gif_id` BIGINT NULL DEFAULT NULL AFTER `gif_text`;
ALTER TABLE `holes` CHANGE `gif_id` `user_id_gif` BIGINT NULL DEFAULT NULL;
ALTER TABLE `holes` ADD `voice_file_id` INT NULL DEFAULT NULL AFTER `gif_file_id`;
ALTER TABLE `holes` ADD `weatherAi_data` LONGTEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NULL DEFAULT NULL AFTER `accuweather_location_data`;
