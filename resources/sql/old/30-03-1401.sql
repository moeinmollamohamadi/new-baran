CREATE TABLE `title_advice`
(
    `id`         INT                                                     NOT NULL,
    `title`      VARCHAR(500) CHARACTER SET utf8 COLLATE utf8_persian_ci NOT NULL,
    `created_at` DATETIME NULL DEFAULT NULL,
    `updated_at` DATETIME NULL DEFAULT NULL
) ENGINE = InnoDB;
ALTER TABLE `title_advice` CHANGE `id` `id` INT (11) NOT NULL AUTO_INCREMENT, add PRIMARY KEY (`id`);
INSERT INTO `title_advice` (`id`, `title`, `created_at`, `updated_at`)
VALUES (NULL, 'سرمازدگی', '2022-06-20 09:11:58.000000', '2022-06-20 09:11:58.000000'),
       (NULL, 'گرمازدگی', '2022-06-20 09:11:58.000000', '2022-06-20 09:11:58.000000');
INSERT INTO `title_advice` (`id`, `title`, `created_at`, `updated_at`)
VALUES (NULL, 'نیازسرمایی', '2022-06-20 09:12:35.000000', '2022-06-20 09:12:35.000000'),
       (NULL, 'نیازگرمایی', '2022-06-20 09:12:35.000000', '2022-06-20 09:12:35.000000');
INSERT INTO `title_advice` (`id`, `title`, `created_at`, `updated_at`)
VALUES (NULL, 'نوسانات جوی', '2022-06-20 09:13:20.000000', '2022-06-20 09:13:20.000000'),
       (NULL, 'آفتاب سوختگی', '2022-06-20 09:13:20.000000', '2022-06-20 09:13:20.000000');
INSERT INTO `title_advice` (`id`, `title`, `created_at`, `updated_at`)
VALUES (NULL, 'نیازآبی', '2022-06-20 09:14:27.000000', '2022-06-20 09:14:27.000000'),
       (NULL, 'تنش آبی', '2022-06-20 09:14:27.000000', '2022-06-20 09:14:27.000000');
INSERT INTO `title_advice` (`id`, `title`, `created_at`, `updated_at`)
VALUES (NULL, 'سلامت گیاه', '2022-06-20 09:15:13.000000', '2022-06-20 09:15:13.000000');
ALTER TABLE `advices`
    ADD `title_id` INT NULL DEFAULT NULL AFTER `title`;


