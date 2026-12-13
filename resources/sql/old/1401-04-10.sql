ALTER TABLE `advices`
    ADD `other_title` VARCHAR(500) NULL DEFAULT NULL AFTER `title_id`;
ALTER TABLE `advices` CHANGE `other_title` `other_title` VARCHAR (500) CHARACTER SET utf8 COLLATE utf8_persian_ci NULL DEFAULT NULL;
ALTER TABLE `advices` CHANGE `title` `title` VARCHAR (255) CHARACTER SET utf8 COLLATE utf8_persian_ci NULL DEFAULT NULL COMMENT 'عنوان قدیمی سیستم';

