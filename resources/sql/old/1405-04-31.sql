CREATE TABLE `fcm_tokens` (
                              `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,

                              `user_id` BIGINT UNSIGNED NOT NULL,

                              `token` VARCHAR(512) NOT NULL UNIQUE,

                              `platform` VARCHAR(30) NULL,

                              `device_name` VARCHAR(120) NULL,

                              `app_version` VARCHAR(40) NULL,

                              `last_seen_at` TIMESTAMP NULL,

                              `revoked_at` TIMESTAMP NULL,

                              `created_at` TIMESTAMP NULL,

                              `updated_at` TIMESTAMP NULL,

                              CONSTRAINT `fcm_tokens_user_id_foreign`
                                  FOREIGN KEY (`user_id`)
                                      REFERENCES `users`(`id`)
                                      ON DELETE CASCADE,

                              INDEX `fcm_tokens_user_id_revoked_at_index` (`user_id`, `revoked_at`)
) ENGINE=InnoDB
DEFAULT CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;