CREATE TABLE `task_schedule_system`
(
    `id`            BIGINT(11) NOT NULL AUTO_INCREMENT,
    `title`         VARCHAR(255) NOT NULL,
    `description`   TEXT NULL DEFAULT NULL,
    `arrival_at`    DATETIME     NOT NULL,
    `user_id`       BIGINT(11) NULL DEFAULT NULL,
    `is_systematic` BOOLEAN      NOT NULL DEFAULT FALSE,
    `created_at`    DATETIME NULL DEFAULT NULL,
    `updated_at`    DATETIME NULL DEFAULT NULL,
    `repetition`    BIGINT       NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB;
ALTER TABLE `task_schedule_system` CHANGE `description` `description` TEXT CHARACTER SET utf32 COLLATE utf32_persian_ci NULL DEFAULT NULL;
ALTER TABLE `task_schedule_system` CHANGE `title` `title` VARCHAR (255) CHARACTER SET utf32 COLLATE utf32_persian_ci NOT NULL;
ALTER TABLE `task_schedule_system` CHANGE `arrival_at` `due_start_at` DATETIME NOT NULL;
ALTER TABLE `task_schedule_system`
    ADD `due_end_at` DATETIME NOT NULL AFTER `due_start_at`;
ALTER TABLE `task_schedule_system`
    ADD `piece_id` BIGINT(11) NOT NULL AFTER `user_id`;
ALTER TABLE `task_schedule_system` CHANGE `piece_id` `piece_id` BIGINT(11) NULL DEFAULT NULL;

INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('عملیات خاکی - نمونه گیری خاک', '2021-09-23', '2021-10-22', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('عملیات کودی - کود ازته', '2021-09-23', '2021-10-22', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('عملیات باغبانی - انتقال نهال گلدانی', '2021-09-23', '2021-10-22', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('محلول پاشی - کلسیم', '2021-10-23', '2021-11-21', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('عملیات خاکی - نمونه گیری خاک', '2021-10-23', '2021-11-21', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('عملیات باغبانی - هرس زمستانه انتقال نهال گلدانی', '2021-10-23', '2021-11-21', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('عملیات خاکی - شخم-ماسه بادی-گچ', '2021-11-22', '2021-12-21', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('عملیات کودی - کود های حیوانی کود های فسفر , پتاس و میکرو', '2021-11-22', '2021-12-21', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('عملیات باغبانی - آبگیری سنگین زمستانه و هرس زمستانه', '2021-11-22', '2021-12-21', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('عملیات خاکی - شخم-ماسه بادی-گچ', '2021-12-22', '2022-1-20', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('عملیات کودی - کود های حیوانی کود های فسفر , پتاس و میکرو', '2021-12-22', '2022-1-20', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('عملیات باغبانی - آبگیری سنگین زمستانه و هرس زمستانه', '2021-12-22', '2022-1-20', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('محلول پاشی - روغن پاشی زمستانه در صورت لزوم', '2022-1-21', '2022-2-19', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('عملیات خاکی - شخم-ماسه بادی-گچ', '2022-1-21', '2022-2-19', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('عملیات کودی - کود های حیوانی کود های فسفر , پتاس و میکرو', '2022-1-21', '2022-2-19', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('عملیات باغبانی - هرس زمستانه انتقال نهال گلدانی', '2022-1-21', '2022-2-19', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('محلول پاشی - روی , ازت و بور', '2022-2-20', '2022-3-20', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('عملیات خاکی - کندن پای درختان', '2022-2-20', '2022-3-20', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('عملیات کودی - کودهای ازته هیومیک اسید و کودهای ضد شوری', '2022-2-20', '2022-3-20', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('عملیات باغبانی - هرس سربرداری یربرداری درختان جهت پیوند انتقال نهال , کاشت بذر در خزانه', '2022-2-20', '2022-3-20', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('محلول پاشی - ازت , روی , بور', '2022-3-21', '2022-4-20', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('عملیات کودی - کود ازته , اسید هیومیک', '2022-3-21', '2022-4-20', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('عملیات باغبانی - کاشت بدر در خزانه گرده افشانی مصنوعی', '2022-3-21', '2022-4-20', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('محلول پاشی - کلسیم , میکروب ها جلبک های دریایی', '2022-4-21', '2022-5-21', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('عملیات خاکی - مبارزه مکانیکی با علف های هرز', '2022-4-21', '2022-5-21', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('عملیات کودی - نیترات کلسیم , کود های NPK', '2022-4-21', '2022-5-21', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('عملیات باغبانی - هرس پاجوش ها مبارزه شیمیایی با علف های هرز', '2022-4-21', '2022-5-21', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('محلول پاشی - کودهای پتاسه و کلسیم', '2022-5-22', '2022-6-21', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('عملیات خاکی - مبارزه مکانیکی با علف های هرز', '2022-5-22', '2022-6-21', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('عملیات کودی - کود ازته , کود سلوپتاس کود های ضد شوری', '2022-5-22', '2022-6-21', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('عملیات باغبانی - هرس پاجوش , پیوند مبارزه با علف های هرز', '2022-5-22', '2022-6-21', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('عملیات کودی - کود سلوپتاس کود های NPK', '2022-6-22', '2022-7-22', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('عملیات باغبانی - هرس پاجوش , نمونه گیری برگ', '2022-6-22', '2022-7-22', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('عملیات کودی - کود های ضد شوری', '2021-7-23', '2021-8-22', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('عملیات باغبانی - هرس پاجوش , نمونه گیری برگ', '2021-7-23', '2021-8-22', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('عملیات کودی - کود ازته', '2021-8-23', '2021-9-22', '1', '525600'); INSERT INTO task_schedule_system(title, due_start_at, due_end_at, is_systematic, repetition) VALUES ('عملیات باغبانی - هرس پاجوش , مبارزه با علف های هرز', '2021-8-23', '2021-9-22', '1', '525600');

UPDATE task_schedule_system
SET
    due_start_at = DATE_ADD(due_start_at, INTERVAL 4 YEAR),
    due_end_at   = DATE_ADD(due_end_at, INTERVAL 4 YEAR);
UPDATE task_schedule_system
SET
    due_start_at = DATE_ADD(due_start_at, INTERVAL 1 YEAR),
    due_end_at   = DATE_ADD(due_end_at, INTERVAL 1 YEAR);
UPDATE task_schedule_system
SET repetition = repetition / 1440;


ALTER TABLE `task_schedule_system`DROP `piece_id`;
ALTER TABLE `task_schedule_system`
DROP `is_systematic`;
CREATE TABLE `taskschedulesystemproduct` (`id` INT NOT NULL AUTO_INCREMENT , `product_id` BIGINT NOT NULL , `task_id` BIGINT NOT NULL , `updated_at` DATETIME NULL DEFAULT NULL , `created_at` DATETIME NULL DEFAULT NULL , PRIMARY KEY (`id`)) ENGINE = InnoDB;
RENAME TABLE `taskschedulesystemproduct` TO `task_schedule_system_product`;

ALTER TABLE `task_schedule_system` ADD `day_start` INT NULL DEFAULT NULL AFTER `description`, ADD `month_start` INT NULL DEFAULT NULL AFTER `day_start`, ADD `day_end` INT NULL DEFAULT NULL AFTER `month_start`, ADD `month_end` INT NULL DEFAULT NULL AFTER `day_end`;
ALTER TABLE `task_schedule_system` CHANGE `due_start_at` `due_start_at` DATETIME NULL DEFAULT NULL, CHANGE `due_end_at` `due_end_at` DATETIME NULL DEFAULT NULL;
UPDATE `task_schedule_system` SET `day_start` = '1', `month_start` = '8', `day_end` = '30', `month_end` = '8' WHERE `task_schedule_system`.`id` = 1;
TRUNCATE TABLE `task`;
TRUNCATE TABLE `task_schedule`;
RENAME TABLE `task_schedule` TO `task_schedule_user`;
CREATE TABLE `task_types` (`id` INT NOT NULL AUTO_INCREMENT , `name` VARCHAR(1000) CHARACTER SET utf8mb3 COLLATE utf8mb3_persian_ci NOT NULL , `created_at` DATETIME NOT NULL , `updated_at` DATETIME NOT NULL , PRIMARY KEY (`id`)) ENGINE = InnoDB;
CREATE TABLE `task_items` (`id` INT NOT NULL AUTO_INCREMENT , `name` VARCHAR(1000) CHARACTER SET utf8mb3 COLLATE utf8mb3_persian_ci NOT NULL , `task_type_id` INT NOT NULL , `updated_at` DATETIME NULL DEFAULT NULL , `created_at` DATETIME NULL DEFAULT NULL , PRIMARY KEY (`id`)) ENGINE = InnoDB;
INSERT INTO `task_types` (`id`, `name`, `created_at`, `updated_at`) VALUES (NULL, 'کود', '2026-08-26 05:39:11.000000', '2026-08-26 05:39:11.000000'), (NULL, 'سم', '2026-08-26 05:39:11.000000', '2026-08-26 05:39:11.000000');
INSERT INTO `task_types` (`id`, `name`, `created_at`, `updated_at`) VALUES (NULL, 'آبیاری', '2026-08-26 05:39:57.000000', '2026-08-26 05:39:57.000000');
INSERT INTO `task_items` (`id`, `name`, `task_type_id`, `updated_at`, `created_at`) VALUES (NULL, 'کود آلی', '1', '2026-08-26 09:10:55', '2026-08-26 09:10:55'), (NULL, 'کود شیمیایی', '1', '2026-08-26 09:10:55', '2026-08-26 09:10:55'), (NULL, 'کود زیستی', '1', '2026-08-26 09:10:55', '2026-08-26 09:10:55');
INSERT INTO `task_items` (`id`, `name`, `task_type_id`, `updated_at`, `created_at`) VALUES (NULL, 'سم حشره کش', '2', '2026-08-26 09:12:45', '2026-08-26 09:12:45'), (NULL, 'سم قارچ کش ', '2', '2026-08-26 09:12:45', '2026-08-26 09:12:45'), (NULL, 'سم علف کش', '2', '2026-08-26 09:13:24', '2026-08-26 09:13:24');
INSERT INTO `task_items` (`id`, `name`, `task_type_id`, `updated_at`, `created_at`) VALUES (NULL, 'آبیاری قطره ای', '3', '2026-08-26 09:14:59', '2026-08-26 09:14:59'), (NULL, 'آبیاری بارانی', '3', '2026-08-26 09:14:59', '2026-08-26 09:14:59'), (NULL, 'آبیاری غرقابی', '3', '2026-08-26 09:14:59', '2026-08-26 09:14:59');
DROP TABLE IF EXISTS `task`;
DROP TABLE IF EXISTS `task_schedule_user`;



CREATE TABLE `task_schedule_user`
(
    `id`            BIGINT(11) NOT NULL AUTO_INCREMENT,
    `title`         VARCHAR(255) NOT NULL,
    `description`   TEXT NULL DEFAULT NULL,
    `arrival_at`    DATETIME     NOT NULL,
    `user_id`       BIGINT(11) NULL DEFAULT NULL,
    `is_systematic` BOOLEAN      NOT NULL DEFAULT FALSE,
    `created_at`    DATETIME NULL DEFAULT NULL,
    `updated_at`    DATETIME NULL DEFAULT NULL,
    `repetition`    BIGINT       NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB;
ALTER TABLE `task_schedule_user` CHANGE `description` `description` TEXT CHARACTER SET utf32 COLLATE utf32_persian_ci NULL DEFAULT NULL;
ALTER TABLE `task_schedule_user` CHANGE `title` `title` VARCHAR (255) CHARACTER SET utf32 COLLATE utf32_persian_ci NOT NULL;
ALTER TABLE `task_schedule_user` CHANGE `arrival_at` `due_start_at` DATETIME NOT NULL;
ALTER TABLE `task_schedule_user`
    ADD `due_end_at` DATETIME NOT NULL AFTER `due_start_at`;
ALTER TABLE `task_schedule_user`
    ADD `piece_id` BIGINT(11) NOT NULL AFTER `user_id`;
ALTER TABLE `task_schedule_user` CHANGE `piece_id` `piece_id` BIGINT(11) NULL DEFAULT NULL;
ALTER TABLE `task_schedule_user`DROP `piece_id`;
ALTER TABLE `task_schedule_user`
DROP `is_systematic`;
ALTER TABLE `task_schedule_user` ADD `day_start` INT NULL DEFAULT NULL AFTER `description`, ADD `month_start` INT NULL DEFAULT NULL AFTER `day_start`, ADD `day_end` INT NULL DEFAULT NULL AFTER `month_start`, ADD `month_end` INT NULL DEFAULT NULL AFTER `day_end`;
ALTER TABLE `task_schedule_user` CHANGE `due_start_at` `due_start_at` DATETIME NULL DEFAULT NULL, CHANGE `due_end_at` `due_end_at` DATETIME NULL DEFAULT NULL;
ALTER TABLE `task_schedule_user`
DROP `due_start_at`,
  DROP `due_end_at`;
ALTER TABLE `task_schedule_user` ADD `task_item_id` INT NULL DEFAULT NULL AFTER `description`, ADD `task_type_id` INT NULL DEFAULT NULL AFTER `task_item_id`;
ALTER TABLE `task_schedule_user` ADD `consumption_amount` INT NULL DEFAULT NULL COMMENT 'مصرف نهاده(کیلوگرم یا لیتر)' AFTER `task_type_id`, ADD `time_water` TIME NULL DEFAULT NULL AFTER `consumption_amount`;
ALTER TABLE `task_schedule_user` ADD `unit_price` BIGINT NULL DEFAULT NULL AFTER `consumption_amount`, ADD `total_price` BIGINT NULL DEFAULT NULL AFTER `unit_price`;
CREATE TABLE `task_user` (`id` INT NOT NULL AUTO_INCREMENT , `task_id` INT NOT NULL , `user_id` BIGINT NOT NULL , `updated_at` DATETIME NULL DEFAULT NULL , `created_at` DATETIME NULL DEFAULT NULL , PRIMARY KEY (`id`)) ENGINE = InnoDB;
ALTER TABLE `task_schedule_user` ADD `is_active` BOOLEAN NOT NULL DEFAULT TRUE AFTER `consumption_amount`;
ALTER TABLE `task_schedule_user` ADD `product_id` BIGINT NULL DEFAULT NULL AFTER `is_active`;
