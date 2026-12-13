CREATE TABLE `todo_list`
(
    `id`    INT           NOT NULL AUTO_INCREMENT,
    `work`  VARCHAR(1000) NOT NULL,
    `month` INT(11) NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB;
ALTER TABLE `todo_list` CHANGE `work` `work` VARCHAR (1000) CHARACTER SET utf32 COLLATE utf32_persian_ci NOT NULL;
INSERT INTO `todo_list`(`work`, `month`)
VALUES ('عملیات خاکی - نمونه گیری خاک', '7');
INSERT INTO `todo_list`(`work`, `month`)
VALUES ('عملیات کودی - کود ازته', '7');
INSERT INTO `todo_list`(`work`, `month`)
VALUES ('عملیات باغبانی - انتقال نهال گلدانی', '7');

INSERT INTO `todo_list`(`work`, `month`)
VALUES ('محلول پاشی - کلسیم', '8');
INSERT INTO `todo_list`(`work`, `month`)
VALUES ('عملیات خاکی - نمونه گیری خاک', '8');
INSERT INTO `todo_list`(`work`, `month`)
VALUES ('عملیات باغبانی - هرس زمستانه انتقال نهال گلدانی', '8');

INSERT INTO `todo_list`(`work`, `month`)
VALUES ('عملیات خاکی - شخم-ماسه بادی-گچ', '9');
INSERT INTO `todo_list`(`work`, `month`)
VALUES ('عملیات کودی - کود های حیوانی کود های فسفر , پتاس و میکرو', '9');
INSERT INTO `todo_list`(`work`, `month`)
VALUES ('عملیات باغبانی - آبگیری سنگین زمستانه و هرس زمستانه', '9');

INSERT INTO `todo_list`(`work`, `month`)
VALUES ('عملیات خاکی - شخم-ماسه بادی-گچ', '10');
INSERT INTO `todo_list`(`work`, `month`)
VALUES ('عملیات کودی - کود های حیوانی کود های فسفر , پتاس و میکرو', '10');
INSERT INTO `todo_list`(`work`, `month`)
VALUES ('عملیات باغبانی - آبگیری سنگین زمستانه و هرس زمستانه', '10');

INSERT INTO `todo_list`(`work`, `month`)
VALUES ('محلول پاشی - روغن پاشی زمستانه در صورت لزوم', '11');
INSERT INTO `todo_list`(`work`, `month`)
VALUES ('عملیات خاکی - شخم-ماسه بادی-گچ', '11');
INSERT INTO `todo_list`(`work`, `month`)
VALUES ('عملیات کودی - کود های حیوانی کود های فسفر , پتاس و میکرو', '11');
INSERT INTO `todo_list`(`work`, `month`)
VALUES ('عملیات باغبانی - هرس زمستانه انتقال نهال گلدانی', '11');

INSERT INTO `todo_list`(`work`, `month`)
VALUES ('محلول پاشی -  روی , ازت و بور', '12');
INSERT INTO `todo_list`(`work`, `month`)
VALUES ('عملیات خاکی - کندن پای درختان', '12');
INSERT INTO `todo_list`(`work`, `month`)
VALUES ('عملیات کودی - کودهای ازته هیومیک اسید و کودهای ضد شوری', '12');
INSERT INTO `todo_list`(`work`, `month`)
VALUES ('عملیات باغبانی - هرس سربرداری یربرداری درختان جهت پیوند انتقال نهال , کاشت بذر در خزانه', '12');

INSERT INTO `todo_list`(`work`, `month`)
VALUES ('محلول پاشی -  ازت , روی , بور', '1');
INSERT INTO `todo_list`(`work`, `month`)
VALUES ('عملیات کودی - کود ازته , اسید هیومیک', '1');
INSERT INTO `todo_list`(`work`, `month`)
VALUES ('عملیات باغبانی - کاشت بدر در خزانه گرده افشانی مصنوعی', '1');

INSERT INTO `todo_list`(`work`, `month`)
VALUES ('محلول پاشی -  کلسیم , میکروب ها جلبک های دریایی', '2');
INSERT INTO `todo_list`(`work`, `month`)
VALUES ('عملیات خاکی - مبارزه مکانیکی با علف های هرز', '2');
INSERT INTO `todo_list`(`work`, `month`)
VALUES ('عملیات کودی - نیترات کلسیم , کود های NPK', '2');
INSERT INTO `todo_list`(`work`, `month`)
VALUES ('عملیات باغبانی - هرس پاجوش ها مبارزه شیمیایی با علف های هرز', '2');

INSERT INTO `todo_list`(`work`, `month`)
VALUES ('محلول پاشی -  کودهای پتاسه و کلسیم', '3');
INSERT INTO `todo_list`(`work`, `month`)
VALUES ('عملیات خاکی - مبارزه مکانیکی با علف های هرز', '3');
INSERT INTO `todo_list`(`work`, `month`)
VALUES ('عملیات کودی - کود ازته , کود سلوپتاس کود های ضد شوری', '3');
INSERT INTO `todo_list`(`work`, `month`)
VALUES ('عملیات باغبانی - هرس پاجوش , پیوند مبارزه با علف های هرز', '3');

INSERT INTO `todo_list`(`work`, `month`)
VALUES ('عملیات کودی - کود سلوپتاس کود های NPK', '4');
INSERT INTO `todo_list`(`work`, `month`)
VALUES ('عملیات باغبانی - هرس پاجوش , نمونه گیری برگ', '4');

INSERT INTO `todo_list`(`work`, `month`)
VALUES ('عملیات کودی - کود های ضد شوری', '5');
INSERT INTO `todo_list`(`work`, `month`)
VALUES ('عملیات باغبانی - هرس پاجوش , نمونه گیری برگ', '5');

INSERT INTO `todo_list`(`work`, `month`)
VALUES ('عملیات کودی - کود ازته', '6');
INSERT INTO `todo_list`(`work`, `month`)
VALUES ('عملیات باغبانی - هرس پاجوش , مبارزه با علف های هرز', '6');

ALTER TABLE `todo_list` CHANGE `work` `job` VARCHAR (1000) CHARACTER SET utf32 COLLATE utf32_persian_ci NOT NULL;


CREATE TABLE `todo_work_owner`
(
    `id`         INT      NOT NULL AUTO_INCREMENT,
    `job_id`     INT(11) NOT NULL,
    `owner_id`   INT(11) NOT NULL,
    `pid`        INT(11) NOT NULL,
    `created_at` DATETIME NOT NULL,
    `updated_at` DATETIME NOT NULL,
    `note_id`    INT      NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB;

ALTER TABLE `todo_work_owner` CHANGE `note_id` `note_id` INT (11) NULL DEFAULT NULL;
*
/

CREATE TABLE `task_schedule`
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
ALTER TABLE `task_schedule` CHANGE `description` `description` TEXT CHARACTER SET utf32 COLLATE utf32_persian_ci NULL DEFAULT NULL;
ALTER TABLE `task_schedule` CHANGE `title` `title` VARCHAR (255) CHARACTER SET utf32 COLLATE utf32_persian_ci NOT NULL;
ALTER TABLE `task_schedule` CHANGE `arrival_at` `due_start_at` DATETIME NOT NULL;
ALTER TABLE `task_schedule`
    ADD `due_end_at` DATETIME NOT NULL AFTER `due_start_at`;
ALTER TABLE `task_schedule`
    ADD `piece_id` BIGINT(11) NOT NULL AFTER `user_id`;
ALTER TABLE `task_schedule` CHANGE `piece_id` `piece_id` BIGINT(11) NULL DEFAULT NULL;

CREATE TABLE `task`
(
    `id`            BIGINT(11) NOT NULL AUTO_INCREMENT,
    `piece_id`      BIGINT(11) NOT NULL,
    `title`         VARCHAR(255) CHARACTER SET utf32 COLLATE utf32_persian_ci NOT NULL,
    `created_at`    DATETIME NULL DEFAULT NULL,
    `updated_at`    DATETIME NULL DEFAULT NULL,
    `due_start_at`  DATETIME                                                  NOT NULL,
    `due_end_at`    DATETIME                                                  NOT NULL,
    `done_at`       BOOLEAN NULL DEFAULT FALSE,
    `user_id`       BIGINT(11) NOT NULL,
    `description`   TEXT CHARACTER SET utf32 COLLATE utf32_persian_ci NULL DEFAULT NULL,
    `is_systematic` BOOLEAN                                                   NOT NULL DEFAULT FALSE,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB;

ALTER TABLE `task`
    ADD `do_date` DATETIME NULL DEFAULT NULL AFTER `is_systematic`;

INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('عملیات خاکی - نمونه گیری خاک', '2021-09-23', '2021-10-22', '1', '525600');
INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('عملیات کودی - کود ازته', '2021-09-23', '2021-10-22', '1', '525600');
INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('عملیات باغبانی - انتقال نهال گلدانی', '2021-09-23', '2021-10-22', '1', '525600');

INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('محلول پاشی - کلسیم', '2021-10-23', '2021-11-21', '1', '525600');
INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('عملیات خاکی - نمونه گیری خاک', '2021-10-23', '2021-11-21', '1', '525600');
INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('عملیات باغبانی - هرس زمستانه انتقال نهال گلدانی', '2021-10-23', '2021-11-21', '1', '525600');

INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('عملیات خاکی - شخم-ماسه بادی-گچ', '2021-11-22', '2021-12-21', '1', '525600');
INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('عملیات کودی - کود های حیوانی کود های فسفر , پتاس و میکرو', '2021-11-22', '2021-12-21', '1', '525600');
INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('عملیات باغبانی - آبگیری سنگین زمستانه و هرس زمستانه', '2021-11-22', '2021-12-21', '1', '525600');

INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('عملیات خاکی - شخم-ماسه بادی-گچ', '2021-12-22', '2022-1-20', '1', '525600');
INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('عملیات کودی - کود های حیوانی کود های فسفر , پتاس و میکرو', '2021-12-22', '2022-1-20', '1', '525600');
INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('عملیات باغبانی - آبگیری سنگین زمستانه و هرس زمستانه', '2021-12-22', '2022-1-20', '1', '525600');

INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('محلول پاشی - روغن پاشی زمستانه در صورت لزوم', '2022-1-21', '2022-2-19', '1', '525600');
INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('عملیات خاکی - شخم-ماسه بادی-گچ', '2022-1-21', '2022-2-19', '1', '525600');
INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('عملیات کودی - کود های حیوانی کود های فسفر , پتاس و میکرو', '2022-1-21', '2022-2-19', '1', '525600');
INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('عملیات باغبانی - هرس زمستانه انتقال نهال گلدانی', '2022-1-21', '2022-2-19', '1', '525600');

INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('محلول پاشی -  روی , ازت و بور', '2022-2-20', '2022-3-20', '1', '525600');
INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('عملیات خاکی - کندن پای درختان', '2022-2-20', '2022-3-20', '1', '525600');
INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('عملیات کودی - کودهای ازته هیومیک اسید و کودهای ضد شوری', '2022-2-20', '2022-3-20', '1', '525600');
INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('عملیات باغبانی - هرس سربرداری یربرداری درختان جهت پیوند انتقال نهال , کاشت بذر در خزانه', '2022-2-20',
        '2022-3-20', '1', '525600');

INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('محلول پاشی -  ازت , روی , بور', '2022-3-21', '2022-4-20', '1', '525600');
INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('عملیات کودی - کود ازته , اسید هیومیک', '2022-3-21', '2022-4-20', '1', '525600');
INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('عملیات باغبانی - کاشت بدر در خزانه گرده افشانی مصنوعی', '2022-3-21', '2022-4-20', '1', '525600');

INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('محلول پاشی -  کلسیم , میکروب ها جلبک های دریایی', '2022-4-21', '2022-5-21', '1', '525600');
INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('عملیات خاکی - مبارزه مکانیکی با علف های هرز', '2022-4-21', '2022-5-21', '1', '525600');
INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('عملیات کودی - نیترات کلسیم , کود های NPK', '2022-4-21', '2022-5-21', '1', '525600');
INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('عملیات باغبانی - هرس پاجوش ها مبارزه شیمیایی با علف های هرز', '2022-4-21', '2022-5-21', '1', '525600');

INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('محلول پاشی -  کودهای پتاسه و کلسیم', '2022-5-22', '2022-6-21', '1', '525600');
INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('عملیات خاکی - مبارزه مکانیکی با علف های هرز', '2022-5-22', '2022-6-21', '1', '525600');
INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('عملیات کودی - کود ازته , کود سلوپتاس کود های ضد شوری', '2022-5-22', '2022-6-21', '1', '525600');
INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('عملیات باغبانی - هرس پاجوش , پیوند مبارزه با علف های هرز', '2022-5-22', '2022-6-21', '1', '525600');

INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('عملیات کودی - کود سلوپتاس کود های NPK', '2022-6-22', '2022-7-22', '1', '525600');
INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('عملیات باغبانی - هرس پاجوش , نمونه گیری برگ', '2022-6-22', '2022-7-22', '1', '525600');

INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('عملیات کودی - کود های ضد شوری', '2021-7-23', '2021-8-22', '1', '525600');
INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('عملیات باغبانی - هرس پاجوش , نمونه گیری برگ', '2021-7-23', '2021-8-22', '1', '525600');

INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('عملیات کودی - کود ازته', '2021-8-23', '2021-9-22', '1', '525600');
INSERT INTO `task_schedule`(`title`, `due_start_at`, `due_end_at`, `is_systematic`, `repetition`)
VALUES ('عملیات باغبانی - هرس پاجوش , مبارزه با علف های هرز', '2021-8-23', '2021-9-22', '1', '525600');

