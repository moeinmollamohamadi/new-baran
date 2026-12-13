ALTER TABLE `illness_report` CHANGE `title` `title` VARCHAR(500) CHARACTER SET utf8 COLLATE utf8_persian_ci NOT NULL;
ALTER TABLE `illness_report` CHANGE `file_id` `file_id` VARCHAR(2000) CHARACTER SET utf8 COLLATE utf8_persian_ci NOT NULL;
ALTER TABLE `illness_report` CHANGE `file_id` `file_path` VARCHAR(2000) CHARACTER SET utf8 COLLATE utf8_persian_ci NOT NULL;